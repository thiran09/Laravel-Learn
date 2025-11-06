@extends('layout')
@section('title','Dashboard')
@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Dashboard</h3>
    <a class="btn btn-success" href="{{ route('posts.create') }}">+ New Post</a>
  </div>
  <p class="text-muted">Welcome, {{ auth()->user()->name }}.</p>

  <h5 class="mt-4">Recent Posts</h5>
  <ul class="list-group">
    @forelse($posts as $post)
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <a href="{{ route('posts.show',$post) }}">{{ $post->title }}</a>
        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
      </li>
    @empty
      <li class="list-group-item">No posts yet.</li>
    @endforelse
  </ul>
</div>
@endsection
