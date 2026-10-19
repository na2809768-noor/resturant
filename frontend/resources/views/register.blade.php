<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate - Create Account</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        :root {

            --primary: #FFC900;
            --primary-light: #FFF7D5;
            --primary-dark: #E9AD00;

            --black: #171717;
            --dark: #222222;

            --text: #202020;
            --muted: #737373;

            --border: #E4E4E4;
            --input-bg: #F8F8F6;

            --white: #FFFFFF;
        }


        body {

            min-height: 100vh;

            background:
                radial-gradient(
                    circle at 8% 15%,
                    rgba(255, 201, 0, 0.16),
                    transparent 28%
                ),

                radial-gradient(
                    circle at 92% 85%,
                    rgba(0, 0, 0, 0.08),
                    transparent 30%
                ),

                #F3F3F0;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 15px;

            position: relative;

            overflow-x: hidden;
        }


        /* Decorative Background */

        body::before {

            content: "";

            position: fixed;

            width: 230px;
            height: 230px;

            background: var(--primary-light);

            border-radius: 50%;

            top: -80px;
            left: -90px;

            z-index: -1;
        }


        body::after {

            content: "";

            position: fixed;

            width: 260px;
            height: 260px;

            background: #ECECE7;

            border-radius: 50%;

            bottom: -110px;
            right: -100px;

            z-index: -1;
        }


        /* Main Card */

        .register-card {

            width: 100%;

            max-width: 420px;

            background: var(--white);

            border-radius: 24px;

            padding: 28px 26px 30px;

            box-shadow:
                0 20px 55px rgba(0, 0, 0, 0.12),
                0 6px 20px rgba(255, 201, 0, 0.08);

            border: 1px solid rgba(228, 228, 228, 0.8);
        }


        /* Top Bar */

        .top-bar {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 28px;
        }


        .back-button {

            width: 42px;
            height: 42px;

            border-radius: 50%;

            background: var(--black);

            color: white;

            display: flex;

            align-items: center;
            justify-content: center;

            text-decoration: none;

            font-size: 22px;

            transition: 0.2s;

            box-shadow:
                0 6px 15px rgba(0, 0, 0, 0.15);
        }


        .back-button:hover {

            background: var(--primary);

            color: var(--black);

            transform: translateX(-2px);
        }


        .top-title {

            font-size: 17px;

            font-weight: 700;

            color: var(--black);
        }


        .top-space {

            width: 42px;
        }


        /* Heading */

        .heading {

            margin-bottom: 25px;
        }


        .heading h1 {

            font-size: 28px;

            font-weight: 800;

            color: var(--black);

            margin-bottom: 7px;

            letter-spacing: -0.5px;
        }


        .heading p {

            font-size: 14px;

            color: var(--muted);
        }


        /* Form */

        .form-group {

            margin-bottom: 17px;
        }


        .form-group label.main-label {

            display: block;

            font-size: 14px;

            font-weight: 600;

            color: var(--black);

            margin-bottom: 8px;
        }


        /* Inputs */

        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select,
        .form-group textarea {

            width: 100%;

            border: 1px solid var(--border);

            background: var(--input-bg);

            border-radius: 11px;

            padding: 13px 14px;

            font-size: 14px;

            color: var(--text);

            outline: none;

            transition: 0.2s;
        }


        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select {

            height: 48px;
        }


        .form-group textarea {

            min-height: 85px;

            resize: vertical;
        }


        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {

            border-color: var(--primary);

            background: #ffffff;

            box-shadow:
                0 0 0 3px rgba(255, 201, 0, 0.15);
        }


        .form-group input::placeholder,
        .form-group textarea::placeholder {

            color: #A0A0A0;
        }


        /* Password */

        .password-wrapper {

            position: relative;
        }


        .password-wrapper input {

            padding-right: 60px !important;
        }


        .show-password {

            position: absolute;

            right: 14px;

            top: 50%;

            transform: translateY(-50%);

            color: #9A7800;

            font-size: 12px;

            font-weight: 700;

            cursor: pointer;

            user-select: none;
        }


        .show-password:hover {

            color: var(--black);
        }


        /* Gender */

        .gender-options {

            width: 100%;

            min-height: 50px;

            border: 1px solid var(--border);

            background: var(--input-bg);

            border-radius: 11px;

            display: flex;

            align-items: center;

            gap: 30px;

            padding: 0 15px;
        }


        .gender-option {

            display: flex;

            align-items: center;

            gap: 9px;

            font-size: 14px;

            color: var(--black);

            cursor: pointer;
        }


        /* Radio */

        .gender-option input {

            appearance: none;

            -webkit-appearance: none;

            width: 19px;

            height: 19px;

            border: 2px solid #B8B8B8;

            border-radius: 50%;

            background: #ffffff;

            position: relative;

            cursor: pointer;

            transition: 0.2s;
        }


        .gender-option input:checked {

            border-color: var(--primary-dark);
        }


        .gender-option input:checked::after {

            content: "";

            position: absolute;

            width: 9px;

            height: 9px;

            background: var(--primary);

            border-radius: 50%;

            top: 3px;

            left: 3px;
        }


        /* Country */

        .country-select {

            cursor: pointer;
        }


        /* File Upload */

        .upload-box {

            width: 100%;

            height: 50px;

            border: 1px solid var(--border);

            background: var(--input-bg);

            border-radius: 11px;

            display: flex;

            align-items: center;

            padding: 5px;

            gap: 10px;
        }


        .choose-file {

            height: 38px;

            padding: 0 15px;

            border-radius: 8px;

            background: var(--primary-light);

            color: #8A6A00;

            font-size: 13px;

            font-weight: 700;

            display: flex;

            align-items: center;

            justify-content: center;

            cursor: pointer;

            white-space: nowrap;

            transition: 0.2s;
        }


        .choose-file:hover {

            background: #FFEBA0;
        }


        .file-name {

            font-size: 12px;

            color: var(--muted);

            overflow: hidden;

            white-space: nowrap;

            text-overflow: ellipsis;
        }


        #photo {

            display: none;
        }


        /* Terms */

        .terms {

            display: flex;

            align-items: flex-start;

            gap: 9px;

            margin: 5px 0 20px;

            font-size: 12px;

            line-height: 1.5;

            color: var(--muted);
        }


        .terms input {

            width: 16px;

            height: 16px;

            margin-top: 1px;

            accent-color: var(--primary);

            flex-shrink: 0;

            cursor: pointer;
        }


        .terms label {

            cursor: pointer;
        }


        .terms a {

            color: #9A7800;

            text-decoration: none;

            font-weight: 700;
        }


        .terms a:hover {

            text-decoration: underline;
        }


        /* Create Account */

        .create-button {

            width: 100%;

            height: 50px;

            border: none;

            border-radius: 11px;

            background: var(--primary);

            color: var(--black);

            font-size: 15px;

            font-weight: 800;

            cursor: pointer;

            transition: 0.2s;

            box-shadow:
                0 8px 20px rgba(255, 201, 0, 0.25);
        }


        .create-button:hover {

            background: var(--primary-dark);

            transform: translateY(-1px);

            box-shadow:
                0 12px 25px rgba(255, 201, 0, 0.30);
        }


        .create-button:active {

            transform: translateY(0);
        }


        /* Login */

        .login-text {

            text-align: center;

            margin-top: 20px;

            font-size: 13px;

            color: var(--muted);
        }


        .login-text a {

            color: #9A7800;

            font-weight: 700;

            text-decoration: none;
        }


        .login-text a:hover {

            text-decoration: underline;
        }


        /* Error */

        .error-message {

            display: none;

            background: #FFF3F3;

            color: #C62828;

            border: 1px solid #FFD4D4;

            border-radius: 10px;

            padding: 10px 12px;

            margin-bottom: 15px;

            font-size: 12px;

            line-height: 17px;
        }


        /* Success */

        .success-message {

            display: none;

            background: #FFF9DC;

            color: #806400;

            border: 1px solid #FFE58A;

            border-radius: 10px;

            padding: 10px 12px;

            margin-bottom: 15px;

            font-size: 12px;

            text-align: center;
        }


        /* Mobile */

        @media (max-width: 480px) {

            body {

                padding: 15px 10px;

                align-items: flex-start;
            }


            .register-card {

                margin-top: 5px;

                padding: 23px 19px 25px;

                border-radius: 20px;
            }


            .top-bar {

                margin-bottom: 23px;
            }


            .heading h1 {

                font-size: 25px;
            }


            .gender-options {

                gap: 22px;
            }

        }

    </style>

</head>


<body>


<div class="register-card">


    <!-- Top Bar -->

    <div class="top-bar">

        <a href="{{ route('login') }}" class="back-button">
            ←
        </a>

        <div class="top-title">
            Create Account
        </div>

        <div class="top-space"></div>

    </div>


    <!-- Heading -->

    <div class="heading">

        <h1>
            Welcome!
        </h1>

        <p>
            Let's get you started with FoodMate
        </p>

    </div>


    <!-- Error -->

    <div
        id="errorMessage"
        class="error-message">
    </div>


    <!-- Success -->

    <div
        id="successMessage"
        class="success-message">
        Account created successfully!
    </div>


    <!-- Register Form -->

    <form
        id="registerForm"
        onsubmit="createAccount(event)"
    >

        @csrf


        <!-- Full Name -->

        <div class="form-group">

            <label
                class="main-label"
                for="name"
            >
                Full name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                required
            >

        </div>


        <!-- Phone -->

        <div class="form-group">

            <label
                class="main-label"
                for="phone"
            >
                Phone number
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="Enter phone number"
                required
            >

        </div>


        <!-- Email -->

        <div class="form-group">

            <label
                class="main-label"
                for="email"
            >
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="you@example.com"
                required
            >

        </div>


        <!-- Password -->

        <div class="form-group">

            <label
                class="main-label"
                for="password"
            >
                Password
            </label>

            <div class="password-wrapper">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

                <span
                    class="show-password"
                    onclick="togglePassword()"
                >
                    Show
                </span>

            </div>

        </div>


        <!-- Gender -->

        <div class="form-group">

            <label class="main-label">
                Gender
            </label>

            <div class="gender-options">

                <label class="gender-option">

                    <input
                        type="radio"
                        name="gender"
                        value="male"
                    >

                    <span>
                        Male
                    </span>

                </label>


                <label class="gender-option">

                    <input
                        type="radio"
                        name="gender"
                        value="female"
                    >

                    <span>
                        Female
                    </span>

                </label>

            </div>

        </div>


        <!-- Country -->

        <div class="form-group">

            <label
                class="main-label"
                for="country"
            >
                Select country
            </label>

            <select
                id="country"
                name="country"
                class="country-select"
                required
            >

                <option
                    value=""
                    selected
                    disabled
                >
                    Choose your country
                </option>

                <option value="Pakistan">
                    Pakistan
                </option>

                <option value="India">
                    India
                </option>

                <option value="United Arab Emirates">
                    United Arab Emirates
                </option>

                <option value="Saudi Arabia">
                    Saudi Arabia
                </option>

                <option value="United Kingdom">
                    United Kingdom
                </option>

                <option value="United States">
                    United States
                </option>

                <option value="Other">
                    Other
                </option>

            </select>

        </div>


        <!-- Profile Photo -->

        <div class="form-group">

            <label class="main-label">
                Profile photo
            </label>

            <div class="upload-box">

                <label
                    for="photo"
                    class="choose-file"
                >
                    Choose File
                </label>

                <span
                    class="file-name"
                    id="file-name"
                >
                    No file chosen
                </span>

                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/*"
                >

            </div>

        </div>


        <!-- Address -->

        <div class="form-group">

            <label
                class="main-label"
                for="address"
            >
                Address
            </label>

            <textarea
                id="address"
                name="address"
                placeholder="Street, city, postal code"
                required
            ></textarea>

        </div>


        <!-- Terms -->

        <div class="terms">

            <input
                type="checkbox"
                id="terms"
                name="terms"
                required
            >

            <label for="terms">

                I agree to the

                <a href="#">
                    Terms of Service
                </a>

                and

                <a href="#">
                    Privacy Policy
                </a>.

            </label>

        </div>


        <!-- Create Account -->

        <button
            type="submit"
            class="create-button"
        >
            Create account
        </button>


    </form>


    <!-- Login -->

    <div class="login-text">

        Already have an account?

        <a href="{{ route('login') }}">
            Log in
        </a>

    </div>


</div>


<script>


    /* Password Show / Hide */

    function togglePassword() {

        const password =
            document.getElementById("password");

        const button =
            document.querySelector(".show-password");


        if (password.type === "password") {

            password.type = "text";

            button.textContent = "Hide";

        } else {

            password.type = "password";

            button.textContent = "Show";

        }

    }



    /* File Name */

    const photoInput =
        document.getElementById("photo");

    const fileName =
        document.getElementById("file-name");


    photoInput.addEventListener(
        "change",
        function () {

            if (this.files.length > 0) {

                fileName.textContent =
                    this.files[0].name;

            } else {

                fileName.textContent =
                    "No file chosen";

            }

        }
    );



    /* Register */

    function createAccount(event) {

        event.preventDefault();


        const name =
            document.getElementById("name").value.trim();

        const phone =
            document.getElementById("phone").value.trim();

        const email =
            document.getElementById("email").value.trim();

        const password =
            document.getElementById("password").value;

        const country =
            document.getElementById("country").value;

        const address =
            document.getElementById("address").value.trim();

        const terms =
            document.getElementById("terms").checked;


        const error =
            document.getElementById("errorMessage");

        const success =
            document.getElementById("successMessage");


        error.style.display = "none";

        success.style.display = "none";


        /* Validation */


        if (name === "") {

            showError("Please enter your full name.");

            return;
        }


        if (phone === "") {

            showError("Please enter your phone number.");

            return;
        }


        if (email === "") {

            showError("Please enter your email.");

            return;
        }


        if (password.length < 6) {

            showError(
                "Password must be at least 6 characters."
            );

            return;
        }


        if (country === "") {

            showError("Please select your country.");

            return;
        }


        if (address === "") {

            showError("Please enter your address.");

            return;
        }


        if (!terms) {

            showError(
                "Please accept the Terms of Service."
            );

            return;
        }


        /* Success */

        success.style.display = "block";


        /*
         * Frontend phase:
         * After successful registration,
         * open FoodMate Home page.
         */

        setTimeout(function () {

            window.location.href =
                "{{ route('home') }}";

        }, 700);

    }



    /* Error Message */

    function showError(message) {

        const error =
            document.getElementById("errorMessage");

        error.innerHTML = message;

        error.style.display = "block";

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }

</script>


</body>
</html>