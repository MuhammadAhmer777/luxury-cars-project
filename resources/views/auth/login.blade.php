
@extends('layouts.app')

@section('content')

<style>
/* LOGIN DESIGN */

.auth-login-page,
.auth-login-page * {
    box-sizing: border-box;
}

.auth-login-page {
    min-height: 78vh;
    padding: 55px 18px;
    display: flex;
    justify-content: center;
    align-items: center;

    background:
        linear-gradient(90deg, rgba(0,0,0,.88), rgba(0,0,0,.55)),
        url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1800')
        center / cover no-repeat;
}

.auth-login-card {
    width: 100%;
    max-width: 440px;
    padding: 42px 35px;

    background: rgba(12,12,12,.92);
    border: 1px solid rgba(218,176,66,.25);
    border-radius: 22px;

    box-shadow: 0 20px 65px rgba(0,0,0,.65);
    color: #fff;
}

.auth-login-brand {
    text-align: center;
    color: #e4bd62;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 8px;
}

.auth-login-tagline {
    text-align: center;
    color: #aaa;
    font-size: 12px;
    margin-bottom: 32px;
}

.auth-login-heading {
    text-align: center;
    font-size: 28px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 10px;
}

.auth-login-description {
    text-align: center;
    color: #999;
    font-size: 12px;
    margin-bottom: 28px;
}

.auth-login-field {
    margin-bottom: 20px;
}

.auth-login-field label {
    display: block;
    color: #ddd;
    font-size: 13px;
    margin-bottom: 9px;
}

.auth-login-input {
    display: block;
    width: 100%;
    height: 49px;
    padding: 0 15px;

    background: #1b1b1b;
    border: 1px solid #333;
    border-radius: 11px;

    color: white;
    font-size: 14px;
    outline: none;
}

.auth-login-input:focus {
    border-color: #e4bd62;
    box-shadow: 0 0 12px rgba(228,189,98,.15);
}

.auth-login-input::placeholder {
    color: #777;
}

.auth-login-password {
    position: relative;
}

.auth-login-password .auth-login-input {
    padding-right: 65px;
}

.auth-login-toggle {
    position: absolute;
    right: 13px;
    top: 50%;
    transform: translateY(-50%);

    background: transparent;
    border: none;
    color: #e4bd62;
    cursor: pointer;
    font-size: 12px;
}

.auth-login-forgot {
    display: block;
    text-align: right;
    margin-top: 12px;
    color: #d8b45d;
    font-size: 12px;
    text-decoration: none;
}

.auth-login-button {
    width: 100%;
    height: 51px;
    margin-top: 12px;

    background: linear-gradient(135deg,#d7a92f,#ffe28a,#d7a92f);
    border: none;
    border-radius: 30px;

    color: #17120a;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: 1px;

    cursor: pointer;
    box-shadow: 0 5px 22px rgba(218,176,66,.3);
    transition: .3s;
}

.auth-login-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(218,176,66,.45);
}

.auth-login-bottom {
    text-align: center;
    margin-top: 25px;
    color: #aaa;
    font-size: 13px;
}

.auth-login-bottom a {
    color: #e4bd62;
    text-decoration: none;
    font-weight: 700;
}

.auth-login-error {
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #a94442;
    border-radius: 8px;
    background: rgba(169,68,66,.15);
    color: #ffaaaa;
    font-size: 13px;
}

@media(max-width:480px) {
    .auth-login-card {
        padding: 32px 22px;
    }

    .auth-login-heading {
        font-size: 24px;
    }
}
</style>


<div class="auth-login-page">

    <div class="auth-login-card">

        <div class="auth-login-brand">
            AHMER MOTORS.
        </div>

        <div class="auth-login-tagline">
            PREMIUM CARS • LUXURY DRIVING
        </div>

        <h2 class="auth-login-heading">
            Welcome Back
        </h2>

        <p class="auth-login-description">
            Sign in to your account and explore luxury.
        </p>


        @if ($errors->any())
            <div class="auth-login-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="auth-login-error">
                {{ session('success') }}
            </div>
        @endif


        <form action="{{ route('login.submit') }}" method="POST">

            @csrf

            <div class="auth-login-field">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="auth-login-input"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                >

            </div>


            <div class="auth-login-field">

                <label>Password</label>

                <div class="auth-login-password">

                    <input
                        type="password"
                        name="password"
                        id="loginPassword"
                        class="auth-login-input"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="auth-login-toggle"
                        onclick="toggleLoginPassword()"
                    >
                        SHOW
                    </button>

                </div>

                <a href="#" class="auth-login-forgot">
                    Forgot Password?
                </a>

            </div>


            <button type="submit" class="auth-login-button">
                SIGN IN →
            </button>

        </form>


        <div class="auth-login-bottom">
            Don't have an account?

            <a href="{{ route('register') }}">
                Create Account
            </a>
        </div>

    </div>

</div>


<script>
function toggleLoginPassword() {

    const password = document.getElementById('loginPassword');
    const button = document.querySelector('.auth-login-toggle');

    if (password.type === 'password') {
        password.type = 'text';
        button.innerText = 'HIDE';
    } else {
        password.type = 'password';
        button.innerText = 'SHOW';
    }
}
</script>

@endsection
