
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login | Canteen Connect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background-color: #1b2533;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: bold;
            color: #ffae42;
        }

        .navbar-brand:hover {
            color: white;
        }

        .nav-link {
            color: white;
        }

        .nav-link:hover {
            color: #ffae42;
        }

        /* Login Section */
        .login-section {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 15px;
        }

        .login-card {
            width: 80%;
            max-width: 1100px;
            min-height: 530px;
            display: flex;
            background-color: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
        }

        /* Left Image Section */
        .login-image {
            width: 50%;
            background-image: url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFLhOIGqzgScBAo4qB8iDxDAlwOadoZsDG1ZDaabNNTw&s=10);
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-start;
            padding: 40px;
            color: white;
        }



        .login-image h2 {
    color: #202b3c;
    font-size: 34px;
    font-weight: bold;
}

.login-image p {
    color: #1b2533;
    font-size: 12px;
    line-height: 1;
}

        /* Right Login Form */
        .login-form {
            width: 50%;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #202b3c;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-form .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: bold;
            color: #202b3c;
        }

        .form-control {
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 7px;
        }

        .form-control:focus {
            border-color: #ff8c00;
            box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.15);
        }

        .login-btn {
            background-color: #ff8c00;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            width: 100%;
            margin-top: 10px;
        }

        .login-btn:hover {
            background-color: #e07800;
            color: white;
        }

        .back-link {
            color: #ff8c00;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            color: #e07800;
        }

        /* Responsive Design */
        @media (max-width: 768px) {

            .login-card {
                width: 95%;
                flex-direction: column;
            }

            .login-image,
            .login-form {
                width: 100%;
            }

            .login-image {
                min-height: 250px;
                padding: 25px;
            }

            .login-image h2 {
                font-size: 27px;
            }

            .login-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand text-decoration-none" href="../index.php">
                Canteen Connect
            </a>

            <a href="../index.php" class="nav-link">
                Home
            </a>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="login-section">

        <div class="login-card">

            <!-- Left Image -->
            <div class="login-image">
                <div>
                    <h2>Welcome Back!</h2>

                    <p>
                        Enjoy a smarter and more convenient campus dining experience.
                    </p>
                </div>
            </div>

            <!-- Right Login Form -->
            <div class="login-form">

                <h2>Teacher Login</h2>

                <p class="subtitle">
                    Login to access your teacher account.
                </p>

                <form action="teacher_login_process.php" method="POST">

                    <div class="mb-4">
                        <label class="form-label">College Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your college email"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="login-btn">
                        Login
                    </button>

                </form>

                <p class="text-muted text-center mt-4 mb-2">
    Don't have an account?
    <a href="teacher_registration.php">Register Here</a>
</p>

                <div class="text-center mt-3">
                    <--<a href="../index.php">Back to Home</a>
                </div>

            </div>

        </div>

    </section>

</body>
</html>
