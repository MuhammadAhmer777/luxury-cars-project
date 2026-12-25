
@extends('layouts.app')

@section('content')

<style>
/* REGISTER DESIGN */

.auth-register-page,
.auth-register-page * {
    box-sizing: border-box;
}

.auth-register-page {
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

.auth-register-card {
    width: 100%;
    max-width: 440px;
    padding: 38px 35px;

    background: rgba(12,12,12,.94);
    border: 1px solid rgba(218,176,66,.25);
    border-radius: 22px;

    box-shadow: 0 20px 65px rgba(0,0,0,.65);
    color: white;
}

.auth-register-brand {
    text-align: center;
    color: #e4bd62;

    font-size: 25px;
    font-weight: 800;
    letter-spacing: 2px;

    margin-bottom: 8px;
}

.auth-register-tagline {
    text-align: center;
    color: #aaa;
    font-size: 12px;
    margin-bottom: 28px;
}

.auth-register-heading {
    text-align: center;
    font-size: 27px;
    font-weight: 700;
    color: white;
    margin-bottom: 10px;
}

.auth-register-description {
    text-align: center;
    color: #999;
    font-size: 12px;
    margin-bottom: 26px;
}

.auth-register-field {
    margin-bottom: 17px;
}

.auth-register-field label {
    display: block;
    color: #ddd;
    font-size: 13px;
    margin-bottom: 8px;
}

.auth-register-input {
    display: block;

    width: 100%;
    height: 47px;
    padding: 0 15px;

    background: #1b1b1b;
    border: 1px solid #333;
    border-radius: 11px;

    color: white;
    font-size: 14px;
    outline: none;
}

.auth-register-input:focus {
    border-color: #e4bd62;
    box-shadow: 0 0 12px rgba(228,189,98,.15);
}

.auth-register-input::placeholder {
    color: #777;
}

.auth-register-password {
    position: relative;
}

.auth-register-password .auth-register-input {
    padding-right: 65px;
}

.auth-register-toggle {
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

.auth-register-button {
    display: block;

    width: 100%;
    height: 51px;
    margin-top: 23px;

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

.auth-register-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(218,176,66,.45);
}

.auth-register-bottom {
    text-align: center;
    margin-top: 24px;
    color: #aaa;
    font-size: 13px;
}

.auth-register-bottom a {
    color: #e4bd62;
    text-decoration: none;
    font-weight: 700;
}

.auth-register-error {
    padding: 12px;
    margin-bottom: 18px;

    border: 1px solid #a94442;
    border-radius: 8px;

    background: rgba(169,68,66,.15);
    color: #ffaaaa;
    font-size: 13px;
}

@media(max-width:480px) {

    .auth-register-card {
        padding: 30px 22px;
    }

    .auth-register-heading {
        font-size: 23px;
    }

    .auth-register-brand {
        font-size: 22px;
    }

}
</style>


<div class="auth-register-page">

    <div class="auth-register-card">

        <div class="auth-register-brand">
            AHMER MOTORS.
        </div>

        <div class="auth-register-tagline">
            PREMIUM CARS • LUXURY DRIVING
        </div>

        <h2 class="auth-register-heading">
            Create Your Account
        </h2>

        <p class="auth-register-description">
            Join Ahmer Motors and discover premium cars.
        </p>


        @if ($errors->any())

            <div class="auth-register-error">

                @foreach ($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif


        <form action="{{ route('register.submit') }}" method="POST">

            @csrf


            <!-- FULL NAME -->

            <div class="auth-register-field">

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    class="auth-register-input"
                    placeholder="Enter your full name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                >

            </div>


            <!-- EMAIL -->

            <div class="auth-register-field">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="auth-register-input"
                    placeholder="Enter your email address"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                >

            </div>


            <!-- PASSWORD -->

            <div class="auth-register-field">

                <label>Password</label>

                <div class="auth-register-password">

                    <input
                        type="password"
                        name="password"
                        id="registerPassword"
                        class="auth-register-input"
                        placeholder="Create your password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="auth-register-toggle"
                        onclick="toggleRegisterPassword('registerPassword', this)"
                    >
                        SHOW
                    </button>

                </div>

            </div>


            <!-- CONFIRM PASSWORD -->

            <div class="auth-register-field">

                <label>Confirm Password</label>

                <div class="auth-register-password">

                    <input
                        type="password"
                        name="password_confirmation"
                        id="confirmPassword"
                        class="auth-register-input"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="auth-register-toggle"
                        onclick="toggleRegisterPassword('confirmPassword', this)"
                    >
                        SHOW
                    </button>

                </div>

            </div>


            <!-- CREATE ACCOUNT -->

            <button type="submit" class="auth-register-button">
                CREATE ACCOUNT →
            </button>

        </form>


        <div class="auth-register-bottom">

            Already have an account?

            <a href="{{ route('login') }}">
                Sign In
            </a>

        </div>

    </div>

</div>


<script>

function toggleRegisterPassword(inputId, button) {

    const password = document.getElementById(inputId);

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
