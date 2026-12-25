
@extends('layouts.app')

@section('content')

<style>
.catalog-hero {
    background: linear-gradient(90deg, #080808, #292015);
    padding: 75px 7%;
    color: white;
    text-align: center;
    border-bottom: 2px solid #c9a45c;
}

.catalog-hero h1 {
    font-size: clamp(35px, 5vw, 58px);
    margin-bottom: 15px;
}

.catalog-hero h1 span {
    color: #c9a45c;
}

.catalog-hero p {
    color: #ccc;
}

.catalog-area {
    background: #101010;
    color: white;
    padding: 65px 6%;
}

.catalog-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 35px;
}

.catalog-top h2 span {
    color: #c9a45c;
}

.catalog-count {
    color: #c9a45c;
}

.catalog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
    gap: 25px;
}

.catalog-card {
    background: #1b1b1b;
    border: 1px solid #333;
    overflow: hidden;
    transition: .3s;
}

.catalog-card:hover {
    transform: translateY(-7px);
    border-color: #c9a45c;
}

.catalog-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
}

.catalog-info {
    padding: 20px;
}

.catalog-info h3 {
    font-size: 20px;
    margin-bottom: 10px;
}

.catalog-info .type {
    color: #aaa;
    margin-bottom: 12px;
}

.catalog-price {
    color: #d4af37;
    font-size: 17px;
    font-weight: bold;
    margin-bottom: 18px;
}

.catalog-button {
    display: block;
    text-align: center;
    background: #c9a45c;
    color: #111;
    text-decoration: none;
    padding: 12px;
    font-weight: bold;
}

.catalog-button:hover {
    background: white;
}

@media(max-width:600px) {
    .catalog-area {
        padding: 40px 5%;
    }
}
</style>

<section class="catalog-hero">
    <h1>OUR <span>CAR COLLECTION</span></h1>
    <p>Explore all 15 cars available in our collection.</p>
</section>

<section class="catalog-area">

    <div class="catalog-top">
        <h2>EXPLORE <span>ALL CARS</span></h2>

        <div class="catalog-count">
            {{ count($cars) }} VEHICLES
        </div>
    </div>

    <div class="catalog-grid">

        @foreach($cars as $car)

            <div class="catalog-card">

                <a href="{{ route('cars.show', $car['slug']) }}">
                    <img
                        src="{{ asset('images/cars/'.$car['image']) }}"
                        alt="{{ $car['name'] }}"
                    >
                </a>

                <div class="catalog-info">

                    <h3>{{ $car['name'] }}</h3>

                    <p class="type">
                        {{ $car['type'] }}
                    </p>

                    <div class="catalog-price">
                        {{ $car['price'] }}
                    </div>

                    <a
                        class="catalog-button"
                        href="{{ route('cars.show', $car['slug']) }}"
                    >
                        VIEW DETAILS →
                    </a>

                </div>

            </div>

        @endforeach

    </div>

</section>

@endsection
