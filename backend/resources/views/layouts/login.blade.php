
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodMate | Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background: #eef0ee;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #171717;
        }

        button,
        input {
            font-family: inherit;
        }

        a {
            text-decoration: none;
        }

        .app-frame {
            width: 430px;
            max-width: 100%;
            min-height: 100vh;
            background: #f8f9f8;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 45px rgba(0, 0, 0, 0.10);
        }

        .hero {
            height: 310px;
            background: #ffc900;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 42px;
            border-bottom-right-radius: 42px;
        }

        .hero-circle-one {
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255,255,255,0.13);
            top: -105px;
            right: -70px;
        }

        .hero-circle-two {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 28px solid rgba(255,255,255,0.10);
            bottom: -75px;
            left: -55px;
        }

        .top-header {
            position: relative;
            z-index: 5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 27px 25px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            color: #171717;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: #ffffff;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            box-shadow: 0 7px 18px rgba(0,0,0,0.08);
        }

        .brand-icon i {
            color: #f5b900;
            font-size: 18px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-name span {
            color: #ffffff;
        }

        .help-button {
            width: 38px;
            height: 38px;
            border: none;
            background: rgba(255,255,255,0.75);
            border-radius: 50%;
            color: #171717;
            cursor: pointer;
            transition: 0.2s;
        }

        .help-button:hover {
            background: #ffffff;
            transform: scale(1.05);
        }

        .food-visual {
            position: absolute;
            z-index: 3;
            width: 235px;
            height: 235px;
            right: 50%;
            transform: translateX(50%);
            top: 67px;
        }

        .food-shadow {
            position: absolute;
            width: 190px;
            height: 35px;
            background: rgba(0,0,0,0.13);
            border-radius: 50%;
            bottom: 10px;
            left: 22px;
            filter: blur(8px);
        }

        .food-image {
            position: absolute;
            width: 205px;
            height: 205px;
            border-radius: 50%;
            object-fit: cover;
            left: 15px;
            top: 0;
            border: 9px solid #fff;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .mini-food {
            position: absolute;
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 17px;
            border: 4px solid #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .mini-one {
            left: -5px;
            top: 50px;
            transform: rotate(-12deg);
        }

        .mini-two {
            right: -8px;
            top: 90px;
            transform: rotate(12deg);
        }

        .login-content {
            position: relative;
            margin-top: -1px;
            background: #f8f9f8;
            min-height: 520px;
            padding: 32px 27px 35px;
            border-top-left-radius: 38px;
            border-top-right-radius: 38px;
            z-index: 10;
        }

        .welcome {
            margin-bottom: 24px;
        }

        .welcome small {
            display: block;
            color: #f0af00;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 7px;
        }

        .welcome h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: #171717;
            margin-bottom: 6px;
        }

        .welcome p {
            color: #8a8d8c;
            font-size: 12px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-label {
            display: block;
            color: #333635;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .input-box {
            height: 53px;
            background: #ffffff;
            border: 1px solid #e5e7e5;
            border-radius: 16px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            transition: 0.25s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.025);
        }

        .input-box:focus-within {
            border-color: #ffc900;
            box-shadow: 0 0 0 4px rgba(255,201,0,0.13);
        }

        .input-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #fff7d7;
            color: #e8ae00;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .input-icon i {
            font-size: 13px;
        }

        .input-box input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            min-width: 0;
            height: 100%;
            font-size: 12px;
            color: #202120;
        }

        .input-box input::placeholder {
            color: #a8aaa8;
        }

        .password-toggle {
            border: none;
            background: transparent;
            color: #9b9d9b;
            cursor: pointer;
            padding: 5px;
            transition: 0.2s;
        }

        .password-toggle:hover {
            color: #e8ae00;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 5px 2px 23px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #858886;
            font-size: 10px;
            cursor: pointer;
        }

        .remember input {
            width: 14px;
            height: 14px;
            accent-color: #ffc900;
        }

        .forgot {
            color: #e5aa00;
            font-size: 10px;
            font-weight: 700;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 17px;
            background: #ffc900;
            color: #171717;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(255,201,0,0.25);
            transition: 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
        }

        .login-button:hover {
            background: #f3bc00;
            transform: translateY(-2px);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:disabled {
            cursor: not-allowed;
            opacity: 0.75;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #a0a3a1;
            font-size: 9px;
            margin: 23px 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            background: #e5e7e5;
            flex: 1;
        }

        .register {
            text-align: center;
            color: #888c89;
            font-size: 11px;
        }

        .register a {
            color: #e4a900;
            font-weight: 800;
            margin-left: 3px;
        }

        .register a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fff0ee;
            border: 1px solid #ffd5cf;
            color: #c94d3d;
            border-radius: 12px;
            padding: 11px 13px;
            font-size: 11px;
            margin-bottom: 17px;
        }

        .security {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            color: #a2a5a3;
            font-size: 9px;
            margin-top: 22px;
        }

        .security i {
            color: #58a56d;
        }

        .loader {
            display: none;
            width: 17px;
            height: 17px;
            border: 2px solid rgba(0,0,0,0.18);
            border-top-color: #171717;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .loading .button-text {
            display: none;
        }

        .loading .loader {
            display: block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (min-width: 600px) {
            body {
                padding: 25px;
            }

            .app-frame {
                min-height: 850px;
                height: 900px;
                border-radius: 35px;
                overflow-y: auto;
            }
        }

        @media (max-width: 360px) {
            .hero {
                height: 285px;
            }

            .food-visual {
                transform: translateX(50%) scale(0.88);
                top: 58px;
            }

            .login-content {
                padding-left: 20px;
                padding-right: 20px;
            }

            .welcome h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="app-frame">

    <section class="hero">

        <div class="hero-circle-one"></div>
        <div class="hero-circle-two"></div>

        <div class="top-header">

            <a href="{{ route('login') }}" class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-utensils"></i>
                </div>

                <div class="brand-name">
                    Food<span>Mate</span>
                </div>
            </a>

            <button class="help-button" type="button" onclick="showHelp()">
                <i class="fa-solid fa-question"></i>
            </button>

        </div>

        <div class="food-visual">

            <div class="food-shadow"></div>

            <img
                class="food-image"
                src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=85"
                alt="Healthy food"
            >

            <img
                class="mini-food mini-one"
                src="https://images.unsplash.com/photo-1568901346375-23c9450c58bd?auto=format&fit=crop&w=200&q=80"
                alt="Burger"
            >

            <img
                class="mini-food mini-two"
                src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=200&q=80"
                alt="Pizza"
            >

        </div>

    </section>

    <section class="login-content">

        <div class="welcome">

            <small>Welcome to FoodMate</small>

            <h1>Welcome Back! 👋</h1>

            <p>
                Login to your account and discover
                delicious food around you.
            </p>

        </div>

        @if ($errors->any())
            <div class="error-message" id="errorMessage">
                <i class="fa-solid fa-circle-exclamation"></i>
                &nbsp; {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="error-message" style="background:#effaf0;border-color:#c9e8ce;color:#287b3a;">
                {{ session('success') }}
            </div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('login.submit') }}">

            @csrf

            <div class="form-group">

                <label class="form-label" for="email">
                    Email Address or Username
                </label>

                <div class="input-box">

                    <div class="input-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </div>

                    <input
                        type="text"
                        id="email"
                        name="identity"
                        value="{{ old('identity') }}"
                        placeholder="Enter your email or username"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <div class="form-group">

                <label class="form-label" for="password">
                    Password
                </label>

                <div class="input-box">

                    <div class="input-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                        aria-label="Show or hide password"
                    >
                        <i class="fa-regular fa-eye"></i>
                    </button>

                </div>

            </div>

            <div class="form-options">

                <label class="remember">

                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        value="1"
                    >

                    Remember me

                </label>

                <a href="#" class="forgot" onclick="return false;">
                    Forgot password?
                </a>

            </div>

            <button
                type="submit"
                class="login-button"
                id="loginButton"
            >

                <span class="button-text">
                    Login
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

                <span class="loader"></span>

            </button>

        </form>

        <div class="divider">OR</div>

        <div class="register">
            Don't have an account?
            <a href="{{ url('/register') }}">Create account</a>
        </div>

        <div class="security">
            <i class="fa-solid fa-shield-halved"></i>
            Secure &amp; protected by FoodMate
        </div>

    </section>

</div>

<script>
    const passwordInput = document.getElementById("password");
    const passwordToggle = document.getElementById("passwordToggle");
    const loginForm = document.getElementById("loginForm");
    const loginButton = document.getElementById("loginButton");

    passwordToggle.addEventListener("click", function () {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            this.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
        } else {
            passwordInput.type = "password";
            this.innerHTML = '<i class="fa-regular fa-eye"></i>';
        }
    });

    loginForm.addEventListener("submit", function () {
        loginButton.classList.add("loading");
        loginButton.disabled = true;
    });

    function showHelp() {
        alert("Enter your registered email or username and password. Only an admin account can access the admin dashboard.");
    }
</script>

</body>
</html>
