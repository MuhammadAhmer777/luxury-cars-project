
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Cars | AHMER MOTORS</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f5f5f5;
    color: #171717;
}

.navbar {
    height: 80px;
    background: #101010;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 7%;
}

.logo {
    color: #d4ad62;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: 2px;
}

.nav-links {
    display: flex;
    gap: 32px;
    align-items: center;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: .3s;
}

.nav-links a:hover,
.nav-links a.active {
    color: #d4ad62;
}

.logout {
    background: #d4ad62;
    color: #111 !important;
    padding: 10px 20px;
    border-radius: 4px;
    font-weight: 600;
}

.hero {
    background: linear-gradient(90deg, rgba(0,0,0,.88), rgba(0,0,0,.25)),
    url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1800') center/cover;
    min-height: 350px;
    display: flex;
    align-items: center;
    padding: 50px 8%;
    color: white;
}

.hero-content {
    max-width: 650px;
}

.hero small {
    color: #d4ad62;
    letter-spacing: 4px;
    font-weight: 600;
}

.hero h1 {
    font-size: 52px;
    line-height: 1.2;
    margin: 15px 0;
}

.hero p {
    color: #ddd;
    line-height: 1.8;
    font-size: 15px;
}

.hero span {
    color: #d4ad62;
}

.inventory {
    max-width: 1250px;
    margin: 55px auto;
    padding: 0 25px;
}

.section-heading {
    text-align: center;
    margin-bottom: 35px;
}

.section-heading small {
    color: #b38b43;
    letter-spacing: 3px;
    font-weight: 600;
}

.section-heading h2 {
    font-size: 34px;
    margin-top: 8px;
}

.section-heading p {
    color: #777;
    margin-top: 8px;
}

.filters {
    display: flex;
    gap: 15px;
    justify-content: space-between;
    margin-bottom: 30px;
    background: white;
    padding: 18px;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,.05);
}

.filters input,
.filters select {
    padding: 13px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    outline: none;
    font-size: 14px;
    background: white;
}

.filters input {
    flex: 1;
}

.filters select {
    width: 210px;
}

.car-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.car-card {
    background: white;
    border-radius: 9px;
    overflow: hidden;
    box-shadow: 0 5px 25px rgba(0,0,0,.07);
    transition: .35s;
}

.car-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,.13);
}

.car-image {
    height: 220px;
    background: #eee;
    overflow: hidden;
    position: relative;
}

.car-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .5s;
}

.car-card:hover .car-image img {
    transform: scale(1.07);
}

.car-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #d4ad62;
    color: #111;
    padding: 6px 13px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 3px;
}

.car-info {
    padding: 22px;
}

.car-info h3 {
    font-size: 18px;
    margin-bottom: 7px;
}

.car-type {
    color: #888;
    font-size: 13px;
}

.car-bottom {
    border-top: 1px solid #eee;
    margin-top: 18px;
    padding-top: 17px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.price {
    color: #a77c32;
    font-size: 16px;
    font-weight: 700;
}

.details-btn {
    text-decoration: none;
    background: #171717;
    color: white;
    padding: 10px 14px;
    border-radius: 4px;
    font-size: 12px;
    transition: .3s;
}

.details-btn:hover {
    background: #d4ad62;
    color: #111;
}

.no-results {
    display: none;
    text-align: center;
    padding: 40px;
    color: #777;
    grid-column: 1/-1;
}

.footer {
    background: #101010;
    color: #aaa;
    text-align: center;
    padding: 25px;
    margin-top: 70px;
    font-size: 13px;
}

.footer span {
    color: #d4ad62;
}

@media(max-width: 900px) {
    .car-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero h1 {
        font-size: 40px;
    }
}

@media(max-width: 600px) {
    .navbar {
        height: auto;
        padding: 20px;
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero {
        min-height: 300px;
        padding: 35px 25px;
    }

    .hero h1 {
        font-size: 32px;
    }

    .filters {
        flex-direction: column;
    }

    .filters select {
        width: 100%;
    }

    .car-grid {
        grid-template-columns: 1fr;
    }

    .section-heading h2 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">AHMER MOTORS.</div>

    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('cars') }}" class="active">Cars</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/contact') }}">Contact</a>

        <a href="{{ route('logout') }}"
           class="logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <small>THE PREMIUM COLLECTION</small>
        <h1>Find Your <span>Dream Car</span></h1>
        <p>
            Explore our exclusive collection of luxury and premium
            vehicles. Discover your perfect drive with AHMER MOTORS.
        </p>
    </div>
</section>

<section class="inventory">

    <div class="section-heading">
        <small>OUR SHOWROOM</small>
        <h2>Explore Our Cars</h2>
        <p>Choose your favourite car from our collection.</p>
    </div>

    <div class="filters">
        <input type="text" id="searchCar"
               placeholder="Search your favourite car...">

        <select id="categoryFilter">
            <option value="all">All Categories</option>
            <option value="sedan">Sedan</option>
            <option value="suv">SUV</option>
            <option value="hatchback">Hatchback</option>
            <option value="pickup">Pickup</option>
        </select>
    </div>

    <div class="car-grid" id="carGrid">

        @foreach($cars as $car)
        <div class="car-card"
             data-name="{{ strtolower($car['name']) }}"
             data-type="{{ strtolower($car['type']) }}">

            <div class="car-image">
                <img src="{{ asset('images/cars/'.$car['image']) }}"
                     alt="{{ $car['name'] }}"
                     loading="lazy">

                <div class="car-tag">PREMIUM</div>
            </div>

            <div class="car-info">
                <h3>{{ $car['name'] }}</h3>

                <p class="car-type">
                    {{ $car['type'] }} | Premium Collection
                </p>

                <div class="car-bottom">
                    <div class="price">{{ $car['price'] }}</div>

                    <a href="{{ route('cars.show', $car['slug']) }}"
                       class="details-btn">
                       VIEW DETAILS →
                    </a>
                </div>
            </div>

        </div>
        @endforeach

        <div class="no-results" id="noResults">
            <h3>No Cars Found!</h3>
            <p>Try another car name or category.</p>
        </div>

    </div>
</section>

<footer class="footer">
    © 2026 <span>AHMER MOTORS</span> | All Rights Reserved.
</footer>

<script>
const searchInput = document.getElementById('searchCar');
const categoryFilter = document.getElementById('categoryFilter');
const cards = document.querySelectorAll('.car-card');
const noResults = document.getElementById('noResults');

function filterCars() {
    const search = searchInput.value.toLowerCase().trim();
    const category = categoryFilter.value;

    let visible = 0;

    cards.forEach(card => {
        const name = card.dataset.name;
        const type = card.dataset.type;

        const matchesName = name.includes(search);
        const matchesCategory = category === 'all' ||
            type.includes(category);

        if (matchesName && matchesCategory) {
            card.style.display = 'block';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });

    noResults.style.display = visible === 0 ? 'block' : 'none';
}

searchInput.addEventListener('input', filterCars);
categoryFilter.addEventListener('change', filterCars);
</script>

</body>
</html>
