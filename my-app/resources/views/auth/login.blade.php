
@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <h2>Login</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                   class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Login
        </button>
    </form>

    <p class="mt-3">
        Don't have an account?
        <a href="{{ route('register') }}">Register</a>
    </p>
</div>

@endsection
