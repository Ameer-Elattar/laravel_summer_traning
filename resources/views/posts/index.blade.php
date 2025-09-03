@extends('layouts.app')

@section('content')
<a href="{{ route('posts.create',['lang'=>app()->getLocale()]) }}" class="btn btn-primary">@lang('content.createPost')</a>

@php
$msg = "test";
@endphp
<x-alert />
@if ($posts)
<table class="table table-striped container">
  <thead>
    <th>id</th>
    <th>title</th>
    <th>description</th>
    <th>category</th>
    <th>view</th>
    <th>edit</th>
    <th>delete</th>
  </thead>
  <tbody>
    @foreach ($posts as $post )
    <tr>
      <td>{{ $post['id'] }}</td>
      <td>{{ $post['title'] }}</td>
      <td>{{ $post['description'] }}</td>
      <td>{{ $post->category?->name }}</td>
      <td><a href="{{ route('posts.show',['lang'=>app()->getLocale(),'post'=> $post->id]) }}" class="btn btn-info"> View</a></td>
      <td><a href="{{ route('posts.edit',['lang'=>app()->getLocale(),'post'=> $post->id]) }}" class="btn btn-warning"> edit</a></td>
      <td>
        <form action="{{ route('posts.destroy',['lang'=>app()->getLocale(),'post'=> $post->id]) }}" method="post">
          @csrf
          @method('delete')
          <input type="submit" value="delete" class="btn btn-danger">
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endif
@endsection