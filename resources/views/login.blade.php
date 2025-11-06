@extends('layout')
@section('title', 'User Login')
@section('content')
<div class="container mt-3">
  <form action="{{ route('login.post') }}" method="POST" class="card card-body">
    @csrf
    <div class="mb-3">
      <label for="userEmail" class="form-label">Email address</label>
      <input type="email" class="form-control" id="userEmail" name="email" value="{{ old('email') }}">
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password">
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
      <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
    <p class="mt-3">Don't have an account? <a href="{{ route('registration') }}">Register</a></p>
  </form>
</div>
@endsection
