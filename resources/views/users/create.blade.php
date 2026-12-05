@extends('layouts.app')

@section('content')
    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label>name en</label>
        <input type="text" name="name[en]">

        <label>password</label>
        <input type="password" name= "password">

        <label>email</label>
        <input type="email" name= "email">

        <button>submit</button>
    </form>

    <x-button text="create"></x-button>

    
@endsection
