
@extends('layouts.app')

@section('title', 'About Us | AHMER MOTORS')

@section('content')
<div class="content-box">
    <h1>About AHMER MOTORS</h1>
    <p>Welcome to AHMER MOTORS, your online destination for exploring popular cars available in Pakistan.</p>

    <p>Our goal is to make it easier for visitors to explore different vehicle models, compare vehicle types and discover their favourite cars.</p>

    <p>Our collection includes hatchbacks, sedans, SUVs and pickup vehicles from popular automotive brands.</p>

    <a href="{{ route('cars') }}" class="gold-btn">EXPLORE OUR CARS</a>
</div>
@endsection
