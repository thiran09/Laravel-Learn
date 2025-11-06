@extends('layout')
@section('title','Create Post')
@section('content')
<div class="container">
  <form action="{{ route('posts.store') }}" method="POST" class="card card-body">
    @csrf
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Content</label>
      <textarea name="content" rows="6" class="form-control">{{ old('content') }}</textarea>
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
@endsection
