@extends('layouts.app')

@section('title','create Post')

@section('content')
<form action="{{ route('posts.update',['lang'=>app()->getLocale(),'id'=> $post->id]) }}" method="post" class="container">
  @csrf
  @method('put')
  <div class="mb-3">
    <label for="title">Title</label>
    <input type="text" class="form-control" placeholder="Title" id="title" name="title" value="{{ $post['title'] }}">
  </div>
  <div class="mb-3">
    <label for="description">description</label>
    <input type="text" class="form-control" placeholder="description" id="description" name="description"
      value="{{ $post['description'] }}">
  </div>

  <input type="submit" class="btn btn-primary">
</form>

@endsection