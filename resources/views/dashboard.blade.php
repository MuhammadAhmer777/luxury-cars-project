
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container">
    <div class="card">
        <h1>Welcome, {{ auth()->user()->name }}!</h1>

        <p style="margin-top:20px;">
            You are successfully logged in to Ahmer Motors.
        </p>

        <a href="{{ route('cars') }}" class="btn"
           style="display:inline-block;margin-top:20px;">
            Explore Cars
        </a>
    </div>
</div>

@endsection
