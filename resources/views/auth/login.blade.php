@extends('layouts.app')

@section('title', 'login')


@section('content')
<section class="container mt-4">
  <x-alert />
  <form action="/login" method="post">
    @csrf

    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label">Email address</label>
      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
    </div>
    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label">Password</label>
      <input type="password" class="form-control" id="exampleInputPassword1" name="password">
    </div>
    @error('email')
    <p class="text-danger">{{ $message }}</p>
    @enderror
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</section>

@endsection