<table class="table">
    <thead>
        <tr>
            <th scope="col">{{ __('messages.name')}}</th>
            {{-- <th scope="col">Name EN</th> --}}
            <th scope="col">Email</th>
            <th scope="col">actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                {{-- <td>{{ $user->name }}</td> --}}
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>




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
<div>
    {{ $users->links() }}</div>
