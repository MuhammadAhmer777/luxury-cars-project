</section>

<section style="background:#142d2c; padding:60px 7%; text-align:center;">

    <h2 style="color:#c9a45c; font-size:35px;">
        OUR PAKISTAN CAR COLLECTION
    </h2>

    <p style="color:white; margin-top:15px;">
        Explore Corolla, Civic, Prado, Land Cruiser
        and Double Cabin.
    </p>

    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">

        @foreach([
            'Toyota Corolla',
            'Honda Civic',
            'Toyota Prado',
            'Land Cruiser',
            'Toyota Revo',
            'Toyota Fortuner',
            'Honda City',
            'Toyota Yaris',
            'Suzuki Alto',
            'Kia Sportage',
            'Haval H6',
            'Hyundai Tucson',
            'Suzuki Swift',
            'Toyota Hilux',
            'Changan Oshan X7'
        ] as $car)

        <div style="background:#203b37; padding:25px; border-radius:10px;">
            <h3 style="color:white;">{{ $car }}</h3>
        </div>

        @endforeach

    </div>

</section>
