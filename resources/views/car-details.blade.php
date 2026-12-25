
@extends('layouts.app')

@section('title', $car['name'].' | AHMER MOTORS')

@section('content')
<div class="content-box">
    <a href="{{ route('cars') }}" class="gold-btn">← BACK TO CARS</a>

    <img class="detail-img"
         src="{{ asset('images/cars/'.$car['image']) }}"
         alt="{{ $car['name'] }}">

    <h1>{{ $car['name'] }}</h1>

    <p><strong>Vehicle Type:</strong> {{ $car['type'] }}</p>
    <p><strong>Price:</strong> {{ $car['price'] }}</p>
    <p>{{ $car['description'] }}</p>

    <p>For availability and the latest price, please contact AHMER MOTORS.</p>

    <a href="{{ route('contact') }}" class="gold-btn">CONTACT US</a>
</div>
@endsection
