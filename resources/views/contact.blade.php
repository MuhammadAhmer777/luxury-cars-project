
@extends('layouts.app')

@section('title', 'Contact Us | AHMER MOTORS')

@section('content')
<div class="content-box">
    <h1>Contact AHMER MOTORS</h1>
    <p>Interested in a vehicle? Send us your inquiry.</p>

    <form action="mailto:ahmermotors@example.com" method="GET" enctype="text/plain">
        <label>Your Name</label>
        <input class="form-field" type="text" name="name" placeholder="Enter your name" required>

        <label>Your Email</label>
        <input class="form-field" type="email" name="email" placeholder="Enter your email" required>

        <label>Car Name</label>
        <input class="form-field" type="text" name="car" placeholder="Which car are you interested in?">

        <label>Message</label>
        <textarea class="form-field" name="body" rows="5" placeholder="Write your message"></textarea>

        <button class="gold-btn" type="submit">SEND INQUIRY</button>
    </form>

    <p>Location: Karachi, Pakistan</p>
</div>
@endsection
