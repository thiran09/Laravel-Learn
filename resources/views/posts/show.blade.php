@extends('layout')
@section('title', $post->title)
@section('content')
<div class="container">
  <h3>{{ $post->title }}</h3>
  <p class="text-muted">By {{ $post->user->name }} • {{ $post->created_at->toDayDateTimeString() }}</p>
  <div class="mb-4">{!! nl2br(e($post->content)) !!}</div>

  @if($post->user_id === auth()->id())
    <a class="btn btn-warning" href="{{ route('posts.edit',$post) }}">Edit</a>
    <form action="{{ route('posts.destroy',$post) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Delete this post?');">
      @csrf @method('DELETE')
      <button class="btn btn-danger">Delete</button>
    </form>
  @endif

  <a class="btn btn-link" href="{{ route('posts.index') }}">Back</a>
</div>
@endsection
