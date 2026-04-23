@extends('admin.master')

@section('content')
<div class="container">
    <h1>{{ $attraction->name }}</h1>
    <p>{{ $attraction->description }}</p>
    <p><strong>Price Range:</strong> {{ $attraction->price_range }}</p>
    <img src="{{ asset('storage/images/' . $attraction->image) }}" alt="{{ $attraction->name }}" width="300">
@endsection