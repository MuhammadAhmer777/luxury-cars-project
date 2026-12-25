
@extends('layouts.app')

@section('content')

<style>
.home-hero {
    min-height: 620px;
    display: flex;
    align-items: center;
    padding: 70px 8%;
    background:
        linear-gradient(90deg, #080808 5%, rgba(0,0,0,.78) 48%, transparent),
        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1800')
        center/cover;
}

.home-hero-content { max-width: 650px; }

.home-hero small {
    color: #d4af37;
    letter-spacing: 6px;
}

.home-hero h1 {
    color: white;
    font-size: clamp(45px, 7vw, 82px);
    line-height: 1.08;
    margin: 25px 0;
}

.home-hero h1 span { color: #d4af37; }

.home-hero p {
    color: #ddd;
    line-height: 1.9;
    max-width: 500px;
}

.home-btn {
    display: inline-block;
    background: #d4af37;
    color: #111;
    padding: 16px 32px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 25px;
}

.home-section {
    background: #101010;
    color: white;
    padding: 85px 7%;
}

.home-heading {
    font-size: 38px;
    margin-bottom: 20px;
}

.home-heading span { color: #d4af37; }

.home-intro {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.home-intro img {
    width: 100%;
    height: 380px;
    object-fit: cover;
}

.home-intro p {
    color: #bbb;
    line-height: 2;
}

.home-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    text-align: center;
    gap: 20px;
    margin-top: 65px;
}

.home-stat {
    border-top: 1px solid #8d733b;
    padding: 25px;
}

.home-stat h2 {
    color: #d4af37;
    font-size: 35px;
}

.home-stat p { color: #aaa; }

.home-featured {
    background: #171717;
    padding: 85px 7%;
    color: white;
}

.home-featured-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 35px;
}

.home-featured-header h2 {
    font-size: 36px;
}

.home-featured-header span { color: #d4af37; }

.home-featured-grid {
    display: grid;
    grid-template-columns: 1.3fr 1fr 1fr;
    gap: 20px;
}

.home-feature-card {
    position: relative;
    min-height: 310px;
    overflow: hidden;
    background: #222;
}

.home-feature-card img {
    width: 100%;
    height: 100%;
    min-height: 310px;
    object-fit: cover;
    transition: .4s;
}

.home-feature-card:hover img {
    transform: scale(1.06);
}

.home-feature-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 45px 20px 20px;
    background: linear-gradient(transparent, #000);
}

.home-feature-info h3 { color: white; }

.home-feature-info a {
    color: #d4af37;
    text-decoration: none;
}

.home-location {
    background: #101010;
    color: white;
    padding: 75px 7%;
    text-align: center;
}

.home-location iframe {
    width: 100%;
    height: 360px;
    border: 0;
    margin-top: 30px;
}

.home-location p { color: #bbb; }

.home-cta {
    padding: 75px 20px;
    text-align: center;
    background: #c9a45c;
    color: #111;
}

.home-cta h2 { font-size: 35px; }

.home-cta a {
    display: inline-block;
    background: #111;
    color: white;
    text-decoration: none;
    padding: 15px 35px;
    margin-top: 20px;
}

@media(max-width:750px) {
    .home-intro { grid-template-columns: 1fr; }
    .home-featured-grid { grid-template-columns: 1fr; }
    .home-stats { grid-template-columns: 1fr; }
    .home-hero { min-height: 520px; }
}
</style>

<!-- HERO -->
<section class="home-hero">
    <div class="home-hero-content">
        <small>WELCOME TO AHMER MOTORS</small>

        <h1>
            THE ART OF<br>
            <span>DRIVING LUXURY.</span>
        </h1>

        <p>
            Discover an exceptional collection of cars.
            Explore modern designs, premium vehicles and
            your next dream car at AHMER MOTORS.
        </p>

        <a href="{{ route('cars') }}" class="home-btn">
            EXPLORE COLLECTION →
        </a>
    </div>
</section>

<!-- INTRODUCTION -->
<section class="home-section">
    <div class="home-intro">

        <div>
            <h2 class="home-heading">
                MORE THAN <span>JUST CARS.</span>
            </h2>

            <p>
                Welcome to AHMER MOTORS, your destination
                for discovering popular vehicles in Pakistan.
                From stylish sedans to powerful SUVs,
                explore a collection designed for every journey.
            </p>

            <a href="{{ route('about') }}" class="home-btn">
                DISCOVER OUR STORY
            </a>
        </div>

        <div>
            <img
                src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1000"
                alt="Luxury automobile"
            >
        </div>

    </div>

    <div class="home-stats">
        <div class="home-stat">
            <h2>15+</h2>
            <p>Car Models</p>
        </div>

        <div class="home-stat">
            <h2>08+</h2>
            <p>Popular Brands</p>
        </div>

        <div class="home-stat">
            <h2>01</h2>
            <p>Destination for Car Discovery</p>
        </div>
    </div>
</section>

<!-- FEATURED MODELS -->
<section class="home-featured">

    <div class="home-featured-header">
        <h2>HANDPICKED <span>COLLECTION</span></h2>

        <a href="{{ route('cars') }}" class="home-btn">
            VIEW ALL CARS →
        </a>
    </div>

    <div class="home-featured-grid">

        @foreach(array_slice($cars, 0, 3) as $car)

            <div class="home-feature-card">

                <img
                    src="{{ asset('images/cars/'.$car['image']) }}"
                    alt="{{ $car['name'] }}"
                >

                <div class="home-feature-info">
                    <h3>{{ $car['name'] }}</h3>

                    <a href="{{ route('cars.show', $car['slug']) }}">
                        DISCOVER VEHICLE →
                    </a>
                </div>

            </div>

        @endforeach

    </div>

</section>

<!-- LOCATION -->
<section class="home-location">

    <h2 class="home-heading">
        FIND <span>OUR LOCATION</span>
    </h2>

    <p>AHMER MOTORS – Karachi, Pakistan</p>

    <iframe
        src="https://maps.google.com/maps?q=Karachi%20Pakistan&t=&z=11&ie=UTF8&iwloc=&output=embed"
        loading="lazy"
        allowfullscreen>
    </iframe>

    <p>General city map. Exact showroom address to be added.</p>

</section>

<!-- CONTACT -->
<section class="home-cta">
    <h2>YOUR NEXT JOURNEY STARTS HERE.</h2>
    <p>Explore our car collection today.</p>

    <a href="{{ route('contact') }}">
        CONTACT AHMER MOTORS
    </a>
</section>

@endsection
