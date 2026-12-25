
@extends('layouts.app')

@section('title', 'Our Cars | AHMER MOTORS')

@section('content')
<section class="hero">
    <h1>Our Car Collection</h1>
    <p>Find your next favourite car.</p>
</section>

<section class="section">
    <h2>All <span>15 Cars</span></h2>
    <p class="muted">Select any car to view its details.</p>

    <div class="cars-grid">
        @foreach($cars as $car)
            <div class="car-card">
                <a href="{{ route('cars.show', $car['slug']) }}">
                    <img src="{{ asset('images/cars/'.$car['image']) }}" alt="{{ $car['name'] }}">
                </a>
                <div class="car-info">
                    <h3>{{ $car['name'] }}</h3>
                    <p>{{ $car['type'] }} | {{ $car['price'] }}</p>
                    <a class="gold-btn" href="{{ route('cars.show', $car['slug']) }}">VIEW DETAILS</a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
