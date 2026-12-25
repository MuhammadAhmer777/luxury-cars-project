
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AHMER MOTORS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:Poppins,sans-serif}
        body{background:#080909;color:#fff}
        a{text-decoration:none}
        .navbar{min-height:80px;background:#111313;border-bottom:1px solid #333;display:flex;align-items:center;justify-content:space-between;padding:15px 7%;gap:20px;flex-wrap:wrap}
        .logo{font-size:25px;color:#d6b36a;font-weight:700;letter-spacing:2px}
        .navlinks{display:flex;align-items:center;gap:24px;flex-wrap:wrap}
        .navlinks a{color:#eee;font-size:14px}
        .navlinks a:hover{color:#d6b36a}
        .logout-form{display:inline}
        .logout-btn{background:#d6b36a;border:0;padding:9px 16px;border-radius:5px;cursor:pointer;font-weight:600}
        .page{min-height:70vh}
        .footer{background:#111313;border-top:1px solid #333;padding:30px;text-align:center;color:#999;margin-top:50px}
        .footer span{color:#d6b36a}
        .gold-btn{display:inline-block;background:#d6b36a;color:#080909;padding:12px 22px;border-radius:5px;font-weight:700}
        .gold-btn:hover{background:#f0ce83}
        .section{padding:55px 7%}
        .section h2{font-size:30px;margin-bottom:10px}
        .section h2 span{color:#d6b36a}
        .muted{color:#aaa}
        .cars-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:25px;margin-top:30px}
        .car-card{background:#151818;border:1px solid #292d2d;border-radius:12px;overflow:hidden;transition:.3s}
        .car-card:hover{transform:translateY(-6px);border-color:#d6b36a}
        .car-card img{width:100%;height:220px;object-fit:cover;display:block}
        .car-info{padding:20px}
        .car-info h3{font-size:18px;margin-bottom:8px}
        .car-info p{color:#aaa;font-size:13px;margin-bottom:15px}
        .hero{min-height:390px;background:linear-gradient(90deg,#080909 5%,rgba(0,0,0,.65)),url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=85') center/cover;display:flex;flex-direction:column;justify-content:center;padding:50px 7%}
        .hero h1{font-size:clamp(32px,5vw,55px);color:#d6b36a}
        .hero p{color:#ddd;margin:15px 0 25px}
        .content-box{max-width:1000px;margin:50px auto;padding:35px;background:#151818;border:1px solid #333;border-radius:12px}
        .content-box h1{color:#d6b36a;margin-bottom:15px}
        .content-box p{color:#bbb;line-height:1.9;margin:12px 0}
        .detail-img{width:100%;max-height:480px;object-fit:cover;border-radius:10px;margin:20px 0}
        .form-field{width:100%;padding:13px;margin:8px 0 18px;background:#090b0b;color:white;border:1px solid #444;border-radius:5px}
        @media(max-width:850px){.cars-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:550px){.navbar{justify-content:center}.navlinks{justify-content:center;gap:15px}.cars-grid{grid-template-columns:1fr}.section{padding:35px 5%}.hero{min-height:300px}}
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar">
    <a class="logo" href="{{ route('home') }}">AHMER MOTORS.</a>

    <div class="navlinks">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('cars') }}">Cars</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>

        @auth
            <form class="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<main class="page">
    @yield('content')
</main>

<footer class="footer">
    © {{ date('Y') }} <span>AHMER MOTORS</span>. All Rights Reserved.
</footer>

@stack('scripts')
</body>
</html>
