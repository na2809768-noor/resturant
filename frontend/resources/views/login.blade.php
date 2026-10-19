<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate | Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DM Sans", sans-serif;
            background: #e9e9e6;
            color: #202020;
        }

        button,
        input {
            font-family: inherit;
        }

        /* =========================
           MOBILE APP SCREEN
        ========================= */

        .app-screen {
            width: 430px;
            max-width: 100%;
            min-height: 100vh;
            margin: 0 auto;
            background: #f8f8f6;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 45px rgba(0, 0, 0, .12);
        }

        .login-container {
            min-height: 100vh;
            padding: 42px 24px 30px;
            display: flex;
            flex-direction: column;
        }

        /* =========================
           TOP
        ========================= */

        .top-area {
            text-align: center;
            margin-bottom: 38px;
        }

        .logo {
            width: 62px;
            height: 62px;
            margin: 0 auto 16px;

            background: #ffc900;
            border-radius: 20px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #202020;
            font-size: 27px;

            box-shadow: 0 10px 25px rgba(255, 201, 0, .25);
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-name span {
            color: #d8a400;
        }

        .tagline {
            margin-top: 6px;
            color: #999;
            font-size: 12px;
        }

        /* =========================
           LOGIN HEADING
        ========================= */

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #929292;
            font-size: 13px;
            line-height: 1.5;
        }

        /* =========================
           INPUTS
        ========================= */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #444;
        }

        .input-box {
            height: 52px;
            width: 100%;

            background: white;
            border: 1px solid #eeeeeb;
            border-radius: 15px;

            display: flex;
            align-items: center;

            padding: 0 15px;
            gap: 11px;

            transition: .2s ease;
        }

        .input-box:focus-within {
            border-color: #ffc900;
            box-shadow: 0 0 0 3px rgba(255, 201, 0, .12);
        }

        .input-box i {
            color: #aaa;
            font-size: 14px;
        }

        .input-box input {
            width: 100%;
            height: 100%;

            border: none;
            outline: none;

            background: transparent;

            font-size: 13px;
            color: #222;
        }

        .input-box input::placeholder {
            color: #aaa;
        }

        .password-toggle {
            border: none;
            background: transparent;
            color: #999;
            cursor: pointer;
            font-size: 14px;
        }

        /* =========================
           FORGOT PASSWORD
        ========================= */

        .form-options {
            display: flex;
            justify-content: flex-end;
            margin-top: -4px;
            margin-bottom: 22px;
        }

        .forgot-password {
            border: none;
            background: transparent;
            color: #c29400;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        /* =========================
           LOGIN BUTTON
        ========================= */

        .login-btn {
            width: 100%;
            height: 53px;

            border: none;
            border-radius: 15px;

            background: #ffc900;
            color: #202020;

            font-size: 14px;
            font-weight: 800;

            cursor: pointer;

            box-shadow: 0 9px 20px rgba(255, 201, 0, .23);

            transition: .2s ease;
        }

        .login-btn:hover {
            background: #eab500;
        }

        .login-btn:active {
            transform: scale(.98);
        }

        /* =========================
           DIVIDER
        ========================= */

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 27px 0;
        }

        .divider span {
            height: 1px;
            background: #e5e5e2;
            flex: 1;
        }

        .divider p {
            color: #aaa;
            font-size: 10px;
            font-weight: 600;
        }

        /* =========================
           DEMO SOCIAL BUTTON
        ========================= */

        .google-btn {
            width: 100%;
            height: 50px;

            border: 1px solid #e7e7e4;
            background: white;

            border-radius: 15px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            color: #444;
            font-size: 12px;
            font-weight: 700;

            cursor: pointer;
        }

        .google-btn i {
            color: #4285f4;
            font-size: 15px;
        }

        /* =========================
           REGISTER
        ========================= */

        .register-area {
            margin-top: auto;
            padding-top: 30px;
            text-align: center;
        }

        .register-area p {
            color: #999;
            font-size: 12px;
        }

        .register-link {
            color: #c29400;
            font-weight: 800;
            text-decoration: none;
        }

        /* =========================
           ERROR
        ========================= */

        .error-message {
            display: none;

            background: #fff0ee;
            color: #d74b3d;

            border-radius: 12px;

            padding: 10px 12px;
            margin-bottom: 15px;

            font-size: 11px;
            font-weight: 600;
        }

        /* =========================
           TOAST
        ========================= */

        .toast {
            position: fixed;
            left: 50%;
            bottom: 25px;

            transform: translateX(-50%) translateY(20px);

            background: #202020;
            color: white;

            padding: 10px 15px;
            border-radius: 10px;

            font-size: 11px;
            font-weight: 600;

            opacity: 0;
            pointer-events: none;

            transition: .25s ease;

            z-index: 100;
            white-space: nowrap;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* =========================
           SMALL PHONES
        ========================= */

        @media (max-width: 360px) {

            .login-container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .top-area {
                margin-bottom: 30px;
            }

            .heading h1 {
                font-size: 24px;
            }

        }

    </style>
</head>

<body>

<div class="app-screen">

    <main class="login-container">

        <!-- BRAND -->
        <section class="top-area">

            <div class="logo">
                <i class="fa-solid fa-utensils"></i>
            </div>

            <div class="brand-name">
                Food<span>Mate</span>
            </div>

            <p class="tagline">
                Your food, your way.
            </p>

        </section>


        <!-- HEADING -->
        <section class="heading">

            <h1>Welcome back 👋</h1>

            <p>
                Login to continue ordering your favorite food.
            </p>

        </section>


        <!-- ERROR -->
        <div class="error-message" id="errorMessage">
            Please enter your email and password.
        </div>


        <!-- LOGIN FORM -->
        <form id="loginForm">

            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">
                    Email address
                </label>

                <div class="input-box">

                    <i class="fa-regular fa-envelope"></i>

                    <input
                        type="email"
                        id="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                    >

                </div>

            </div>


            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                    >
                        <i class="fa-regular fa-eye"></i>
                    </button>

                </div>

            </div>


            <!-- FORGOT -->
            <div class="form-options">

                <button
                    type="button"
                    class="forgot-password"
                    onclick="showToast('Password recovery will be connected later')"
                >
                    Forgot password?
                </button>

            </div>


            <!-- LOGIN -->
            <button
                type="submit"
                class="login-btn"
            >
                Login
            </button>

        </form>


        <!-- DIVIDER -->
        <div class="divider">

            <span></span>

            <p>OR</p>

            <span></span>

        </div>


        <!-- GOOGLE -->
        <button
            class="google-btn"
            type="button"
            onclick="showToast('Google login will be connected later')"
        >
            <i class="fa-brands fa-google"></i>
            Continue with Google
        </button>


        <!-- REGISTER -->
        <div class="register-area">

            <p>
                Don't have an account?
                <a href="{{ route('register') }}" class="register-link">
                    Create account
                </a>
            </p>

        </div>

    </main>

</div>


<div class="toast" id="toast"></div>


<script>

    /* =========================
       PASSWORD SHOW / HIDE
    ========================= */

    const togglePassword =
        document.getElementById("togglePassword");

    const password =
        document.getElementById("password");

    togglePassword.addEventListener("click", function () {

        const icon = this.querySelector("i");

        if (password.type === "password") {

            password.type = "text";

            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");

        } else {

            password.type = "password";

            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");

        }

    });


    /* =========================
       LOGIN FORM
    ========================= */

    const loginForm =
        document.getElementById("loginForm");

    const errorMessage =
        document.getElementById("errorMessage");

    loginForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const email =
            document.getElementById("email").value.trim();

        const passwordValue =
            document.getElementById("password").value.trim();


        if (email === "" || passwordValue === "") {

            errorMessage.style.display = "block";

            return;
        }


        errorMessage.style.display = "none";


        /*
         * TEMPORARY FRONTEND LOGIN
         *
         * Real authentication will be connected
         * with Laravel backend/database later.
         */

        window.location.href = "{{ route('home') }}";

    });


    /* =========================
       TOAST
    ========================= */

    let toastTimer;

    function showToast(message) {

        const toast =
            document.getElementById("toast");

        toast.textContent = message;

        toast.classList.add("show");

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {

            toast.classList.remove("show");

        }, 2000);

    }

</script>

</body>
</html>