@extends('layouts.app')

@section('title','create Post')

@section('content')
@if ($errors->any())
<div class="alert alert-danger">
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<form action="{{ route('posts.store',['lang'=>app()->getLocale()]) }}" method="post" class="container">
  @csrf
  <div class="mb-3">
    <label for="title">Title</label>
    <input type="text" class="form-control" placeholder="Title" id="title" name="title">
  </div>
  <div class="mb-3">
    <label for="description">description</label>
    <input type="text" class="form-control" placeholder="description" id="description" name="description">
  </div>
  <select class="form-select mb-3" aria-label="Default select example" name="category_id">
    <option selected>Select category</option>
    @foreach ($categories as $category )
    <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
  </select>
  <input type="submit" class="btn btn-primary">
</form>

@endsection