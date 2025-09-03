@extends('layouts.app')
@section('title','show one post')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/showOne.css') }}">
@endpush
@section('content')
<style>

</style>
<ul>
  <li>{{ $category['id'] }}</li>
  <li>{{ $category['name'] }}</li>
</ul>
@endsection

@push('scripts')
<script>
  console.log('test')
</script>
@endpush