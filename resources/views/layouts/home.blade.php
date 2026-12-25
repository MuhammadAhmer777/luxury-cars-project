
@extends('layouts.app')

@section('title', 'Home | AHMER MOTORS')

@section('content')
<section class="hero">
    <h1>Discover Your Dream Car</h1>
    <p>Explore Pakistan's popular cars with AHMER MOTORS.</p>
    <div><a href="{{ route('cars') }}" class="gold-btn">EXPLORE COLLECTION</a></div>
</section>

<section class="section">
    <h2>Featured <span>Cars</span></h2>
    <p class="muted">Explore our collection of 15 popular cars in Pakistan.</p>

    <div class="cars-grid">
        @foreach($cars as $car)
            <div class="car-card">
                <a href="{{ route('cars.show', $car['slug']) }}">
                    <img src="{{ asset('images/cars/'.$car['image']) }}" alt="{{ $car['name'] }}">
                </a>
                <div class="car-info">
                    <h3>{{ $car['name'] }}</h3>
                    <p>{{ $car['type'] }} | {{ $car['price'] }}</p>
                    <a href="{{ route('cars.show', $car['slug']) }}" class="gold-btn">VIEW DETAILS</a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
