@extends('layouts.app')
@section('title','show one post')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/showOne.css') }}">
@endpush
@section('content')
<style>

</style>
<ul>
  <li>{{ $post['id'] }}</li>
  <li>{{ $post['title'] }}</li>
  <li>{{ $post['description'] }}</li>
</ul>
@endsection

@push('scripts')
<script>
  console.log('test')
</script>
@endpush