<table class="table">
    <thead>
        <tr>
            <th scope="col">Name</th>
            <th scope="col">image</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
            <tr>
                {{-- <td>{{ $product->name }}</td> --}}
                <td>{{ $product->name }}</td>
                <td style="vertical-align: middle;">
                    <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->name }}"
                        style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #ddd;">
                </td>


                <img src="{{ $product->getFirstMediaUrl('images') }}">




            </tr>
        @endforeach

        {{-- @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}">edit</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button>delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach --}}
    </tbody>
</table>

<a href="{{ route('products.create') }}">create</a>
