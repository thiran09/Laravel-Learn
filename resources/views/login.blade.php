@extends('layout')
@section('title', 'User Login')
@section('content')
<div class="container mt-3">
    <form action="{{route('login.post')}}" method="POST">
    @csrf
  <div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="email" class="form-control" id="userEmail" name="email" >
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password">
  </div>

  <button type="submit" class="btn btn-primary">Register</button>
      <p class="signin">Don't have an account ? <a href="/registration">Register</a> </p>

</form>
</div>
@endsection