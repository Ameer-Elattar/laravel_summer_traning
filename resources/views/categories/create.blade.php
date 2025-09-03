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

<form action="{{ route('categories.store') }}" method="post" class="container">
  @csrf
  <div class="mb-3">
    <label for="name">name</label>
    <input type="text" class="form-control" placeholder="name" id="name" name="name">
  </div>
  <input type="submit" class="btn btn-primary">
</form>

@endsection