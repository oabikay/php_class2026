
<?php

$img = array(
    "images/lu.jpg",
    "images/apata4.jpg",
    "images/mary_anthony.jpg"
);

shuffle($img);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Acheteur Pixels</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0d47a1, #1976d2);
        }

        /* HEADER */
        .header {
            width: 100%;
            background: #ffffff;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-area img {
            width: 65px;
            height: auto;
            object-fit: contain;
        }

        .logo-area h2 {
            color: #0d47a1;
            font-size: 24px;
            font-weight: bold;
        }

        .header-text {
            color: #666;
            font-size: 14px;
        }

        /* MAIN CONTENT */
        .main-content {
            min-height: calc(100vh - 100px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 500px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        }

        .welcome-panel {
            flex: 1;
            background: #0d47a1;
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .welcome-panel h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .welcome-panel p {
            font-size: 16px;
            line-height: 1.8;
            color: #e3f2fd;
        }

        .welcome-panel img {
            margin-top: 30px;
            width: 100%;
            max-width: 250px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .login-panel {
            flex: 1;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-panel h2 {
            font-size: 27px;
            margin-bottom: 10px;
            color: #222;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #1976d2;
        }

        .forgot-password {
            display: block;
            text-align: right;
            margin-top: -8px;
            margin-bottom: 22px;
            font-size: 13px;
            color: #1976d2;
            text-decoration: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0d47a1;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .register-link a {
            color: #1976d2;
            font-weight: bold;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #999;
        }

        /* MOBILE RESPONSIVENESS */
        @media(max-width: 700px) {

            .header {
                padding: 15px 20px;
            }

            .logo-area img {
                width: 50px;
            }

            .logo-area h2 {
                font-size: 19px;
            }

            .header-text {
                display: none;
            }

            .login-container {
                flex-direction: column;
            }

            .welcome-panel {
                padding: 35px 25px;
                min-height: 200px;
            }

            .welcome-panel h1 {
                font-size: 26px;
            }

            .welcome-panel img {
                max-width: 100%;
                height: 200px;
            }

            .login-panel {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<?php include('header.php'); ?>


<!-- MAIN CONTENT -->
<main class="main-content">

    <div class="login-container">

        <!-- Welcome Section -->
        <div class="welcome-panel">

            <h1>Welcome Back!</h1>

            <p>
                We're glad to have you here.
                Sign in to your account and enjoy
                a seamless experience on our platform.
            </p>

            <img src="<?php echo htmlspecialchars($img[0]); ?>"
                 alt="Welcome Image">

        </div>


        <!-- Login Section -->
        <div class="login-panel">

            <h2>Login</h2>

            <p class="subtitle">
                Enter your login details to continue.
            </p>

            <form action="proc-login.php" method="POST">

                <div class="form-group">
                    <label for="username">Username or Email</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username or email"
                                     >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                       >
                </div>

                <a href="forgot-password.php" class="forgot-password">
                    Forgot Password?
                </a>

                <button type="submit">Sign In</button>

            </form>

            <div class="register-link">
                Don't have an account?
                <a href="register.php">Create Account</a>
            </div>

            <div class="footer">
                &copy; <?php echo date('Y'); ?> Acheteur Pixels. All Rights Reserved.
            </div>

        </div>

    </div>

</main>

</body>
</html>
