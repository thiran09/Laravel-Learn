@extends('layout')
@section('title','Edit Post')
@section('content')
<div class="container">
  <form action="{{ route('posts.update',$post) }}" method="POST" class="card card-body">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title',$post->title) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea name="content" rows="6" class="form-control">{{ old('content',$post->content) }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
