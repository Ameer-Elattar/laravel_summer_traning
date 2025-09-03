@extends('layouts.app')


@section('content')
<form action="{{ route('categories.update',$category['id']) }}" method="post" class="container">
  @csrf
  @method('put')
  <div class="mb-3">
    <label for="name">name</label>
    <input type="text" class="form-control" placeholder="name" id="name" name="name" value="{{ $category['name'] }}">
  </div>
  <input type="submit" class="btn btn-primary">
</form>

@endsection