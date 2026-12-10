@extends('layouts.app')

@section('content')
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>name en</label>
        <input type="file" name="image">

        <label>password</label>
        <input type="password" name= "password">

        <label>email</label>
        <input type="email" name= "email">

        <button>submit</button>
    </form>

    <x-button text="create"></x-button>

    
@endsection
