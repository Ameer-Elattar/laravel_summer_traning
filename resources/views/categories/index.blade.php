@extends('layouts.app')

@section('content')
<a href="{{ route('categories.create') }}" class="btn btn-primary">Create category</a>
<x-alert message="Message from categories " />
@if ($categories)
<table class="table table-striped container">
  <thead>
    <th>id</th>
    <th>name</th>
    <th>view</th>
    <th>edit</th>
    <th>delete</th>
  </thead>
  <tbody>
    @foreach ($categories as $category )
    <tr>
      <td>{{ $category['id'] }}</td>
      <td>{{ $category->name }}</td>
      <td><a href="{{ route('categories.show',$category['id']) }}" class="btn btn-info"> View</a></td>
      <td><a href="{{ route('categories.edit',$category['id']) }}" class="btn btn-warning"> edit</a></td>
      <td>
        <form action="{{ route('categories.destroy',$category['id']) }}" method="post">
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