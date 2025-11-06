@extends('layout')
@section('title','Posts')
@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Posts</h3>
    <a class="btn btn-success" href="{{ route('posts.create') }}">+ New Post</a>
  </div>
  <div class="list-group">
    @forelse($posts as $post)
      <a href="{{ route('posts.show',$post) }}" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1">{{ $post->title }}</h5>
          <small>{{ $post->created_at->diffForHumans() }}</small>
        </div>
        <small>By {{ $post->user->name }}</small>
      </a>
    @empty
      <div class="alert alert-secondary">No posts found.</div>
    @endforelse
  </div>
  <div class="mt-3">{{ $posts->links() }}</div>
</div>
@endsection
