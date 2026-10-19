

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodMate - Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            color: #222222;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
        }

        /* App Name */
        .brand {
            text-align: center;
            margin-bottom: 35px;
        }

        .brand h1 {
            font-size: 30px;
            font-weight: 700;
            color: #FF6B35;
            margin-bottom: 10px;
        }

        .brand h2 {
            font-size: 25px;
            font-weight: 600;
            color: #222222;
            margin-bottom: 8px;
        }

        .brand p {
            font-size: 14px;
            color: #777777;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            height: 50px;

            border: 1px solid #dddddd;
            border-radius: 10px;

            padding: 0 14px;

            font-size: 15px;
            color: #222222;

            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #FF6B35;
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.10);
        }

        .form-group input::placeholder {
            color: #aaaaaa;
        }

        /* Forgot Password */
        .forgot-password {
            text-align: right;
            margin-top: -5px;
            margin-bottom: 22px;
        }

        .forgot-password a {
            color: #FF6B35;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        /* Login Button */
        .login-button {
            width: 100%;
            height: 50px;

            border: none;
            border-radius: 10px;

            background: #FF6B35;
            color: #ffffff;

            font-size: 16px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.2s;
        }

        .login-button:hover {
            background: #E85A28;
        }

        /* Register */
        .register-text {
            text-align: center;
            margin-top: 25px;

            font-size: 14px;
            color: #777777;
        }

        .register-text a {
            color: #FF6B35;
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* Mobile */
        @media (max-width: 480px) {

            body {
                padding: 20px;
            }

            .brand {
                margin-bottom: 30px;
            }

            .brand h1 {
                font-size: 27px;
            }

            .brand h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- Brand / Heading -->
        <div class="brand">

            <h1>FoodMate</h1>

            <h2>Welcome back</h2>

            <p>Login to your account</p>

        </div>


        <!-- Login Form -->
        <form>

            <!-- Email -->
            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>


            <!-- Password -->
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <!-- Forgot Password -->
            <div class="forgot-password">

                <a href="#">
                    Forgot password?
                </a>

            </div>


            <!-- Login -->
            <button
                type="submit"
                class="login-button"
            >
                Login
            </button>

        </form>


        <!-- Register -->
        <div class="register-text">

            Don't have an account?
            <a href="#">
                Register
            </a>

        </div>

    </div>

</body>
</html>

