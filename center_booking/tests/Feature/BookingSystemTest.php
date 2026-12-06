
<?php

use App\Models\Booking;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Space;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function demoSpace(array $attributes = [], array $centerAttributes = []): Space
{
    $center = Center::factory()->create(
        array_merge(['status' => 'Active'], $centerAttributes)
    );

    return Space::factory()->create(array_merge([
        'center_id' => $center->id,
        'status' => 'Available',
        'maximum_capacity' => 10,
        'hourly_price' => 40,
    ], $attributes));
}

function demoRequest(Space $space, array $attributes = []): array
{
    return array_merge([
        'space_id' => $space->id,
        'booking_date' => now()->addDays(2)->toDateString(),
        'start_time' => '10:00',
        'end_time' => '11:30',
        'number_of_people' => 4,
    ], $attributes);
}

function demoBooking(Customer $customer, Space $space, array $attributes = []): Booking
{
    return Booking::factory()->create(array_merge(
        demoRequest($space, [
            'start_time' => '10:00:00',
            'end_time' => '11:30:00',
        ]),
        [
            'customer_id' => $customer->id,
            'total_price' => 60,
            'status' => 'Pending',
        ],
        $attributes
    ));
}

// Guest protection
test('guests cannot browse customer endpoints', function () {

    $this->getJson('/api/centers')->assertUnauthorized();

    $this->getJson('/api/spaces/available')
        ->assertUnauthorized();

    $this->getJson('/api/bookings')->assertUnauthorized();
});

// Staff cannot use customer APIs
test('staff cannot use customer APIs', function (string $type) {

    Sanctum::actingAs(
        User::factory()->create(['type' => $type])
    );

    $this->getJson('/api/centers')->assertForbidden();
    $this->getJson('/api/bookings')->assertForbidden();

})->with(['employee', 'super_admin']);

// Employee permissions
test('employees manage centers and spaces but not employees', function () {

    $this->actingAs(
        User::factory()->create(['type' => 'employee'])
    );

    $this->get('/dashboard')->assertOk()
        ->assertSee('Rejected Bookings');

    $this->get('/centers')->assertOk();
    $this->get('/spaces')->assertOk();
    $this->get('/employees')->assertForbidden();
});

// Customer dashboard protection
test('customers cannot access dashboard', function () {

    $this->actingAs(Customer::factory()->create()->user);

    $this->get('/dashboard')->assertForbidden();
});

// Registration and authentication
test('registration login and logout work', function () {

    $data = [
        'name' => 'API Customer',
        'email' => 'new@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ];

    $this->postJson('/api/register', $data)
        ->assertCreated()
        ->assertJsonPath('user.type', 'customer');

    $login = $this->postJson('/api/login', $data)
        ->assertOk();

    $token = $login->json('token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('user.email', $data['email']);

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk();

    $this->assertDatabaseMissing('personal_access_tokens', [
        'token' => hash('sha256', explode('|', $token, 2)[1])
    ]);
});

// Create booking and calculate price
test('booking is pending and server calculates price', function () {

    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer->user);

    $space = demoSpace();

    $response = $this->postJson('/api/bookings', demoRequest($space, [
        'total_price' => 1,
        'status' => 'Confirmed',
        'customer_id' => 999,
    ]))
        ->assertCreated()
        ->assertJsonPath('booking.status', 'Pending');

    expect((float) $response->json('booking.total_price'))
        ->toBe(60.0);

    $this->assertDatabaseHas('bookings', [
        'id' => $response->json('booking.id'),
        'customer_id' => $customer->id,
    ]);
});

// Invalid booking conditions
test('invalid booking conditions are rejected', function () {

    Sanctum::actingAs(Customer::factory()->create()->user);

    $space = demoSpace();

    $this->postJson('/api/bookings', demoRequest($space, [
        'number_of_people' => 11
    ]))->assertUnprocessable();

    $this->postJson('/api/bookings', demoRequest($space, [
        'booking_date' => now()->subDay()->toDateString()
    ]))->assertUnprocessable();

    $this->postJson('/api/bookings', demoRequest($space, [
        'end_time' => '09:00'
    ]))->assertUnprocessable();

    $this->postJson('/api/bookings', demoRequest(
        demoSpace(['status' => 'Maintenance'])
    ))->assertUnprocessable();

    $this->postJson('/api/bookings', demoRequest(
        demoSpace([], ['status' => 'Inactive'])
    ))->assertUnprocessable();

    $this->assertDatabaseCount('bookings', 0);
});

// Bonus available spaces
test('available space search excludes invalid spaces', function () {

    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer->user);

    $good = demoSpace();
    $busy = demoSpace();

    demoBooking($customer, $busy, [
        'status' => 'Confirmed'
    ]);

    demoSpace(['status' => 'Maintenance']);
    demoSpace(['maximum_capacity' => 2]);
    demoSpace([], ['status' => 'Inactive']);

    $query = http_build_query(demoRequest($good));

    $this->getJson('/api/spaces/available?'.$query)
        ->assertOk()
        ->assertJsonCount(1, 'spaces')
        ->assertJsonPath('spaces.0.id', $good->id);

    $this->postJson('/api/bookings', demoRequest($busy))
        ->assertUnprocessable();
});

// Confirm and reject bookings
test('staff cannot confirm conflicting or cancelled bookings', function () {

    $customer = Customer::factory()->create();
    $space = demoSpace();

    $first = demoBooking($customer, $space);
    $second = demoBooking($customer, $space);

    $cancelled = demoBooking($customer, $space, [
        'status' => 'Cancelled'
    ]);

    $this->actingAs(
        User::factory()->create(['type' => 'employee'])
    );

    $this->post("/bookings/{$first->id}/confirm")
        ->assertRedirect();

    expect($first->fresh()->status)->toBe('Confirmed');

    $this->post("/bookings/{$second->id}/confirm")
        ->assertSessionHasErrors('booking');

    $this->post("/bookings/{$cancelled->id}/confirm")
        ->assertSessionHasErrors('booking');

    $this->post("/bookings/{$second->id}/reject")
        ->assertRedirect();

    expect($second->fresh()->status)->toBe('Rejected');

    $this->post("/bookings/{$second->id}/confirm")
        ->assertSessionHasErrors('booking');
});

// Booking ownership and cancellation
test('customers cancel only their own eligible bookings', function () {

    $customer = Customer::factory()->create();

    Sanctum::actingAs($customer->user);

    $space = demoSpace();

    $pending = demoBooking($customer, $space);

    $confirmed = demoBooking($customer, $space, [
        'status' => 'Confirmed'
    ]);

    $rejected = demoBooking($customer, $space, [
        'status' => 'Rejected'
    ]);

    $other = demoBooking(Customer::factory()->create(), $space);

    $this->getJson("/api/bookings/{$other->id}")
        ->assertNotFound();

    $this->patchJson("/api/bookings/{$other->id}/cancel")
        ->assertNotFound();

    $this->patchJson("/api/bookings/{$pending->id}/cancel")
        ->assertOk()
        ->assertJsonPath('booking.status', 'Cancelled');

    $this->patchJson("/api/bookings/{$confirmed->id}/cancel")
        ->assertOk()
        ->assertJsonPath('booking.status', 'Cancelled');

    $this->patchJson("/api/bookings/{$rejected->id}/cancel")
        ->assertUnprocessable();
});
