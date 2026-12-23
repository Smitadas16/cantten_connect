
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style_css/login.css">
    <link rel="stylesheet" href="style_css/headerfooter.css">
    <style>
        .navbar {
            background: #1b2533;
            padding: 15px 35px;
        }

        .navbar-brand {
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #ffae42;
        }

        .navbar .nav-link {
            color: white;
            margin-left: 20px;
        }

        .navbar .nav-link:hover {
            color: #ff8c00;
        }

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">

        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Canteen Connect
            </a>

            <button class="navbar-toggler bg-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>



    <div class="container login-container">

        <div class="login-box">

            <div class="row g-0 align-items-stretch">

                <!-- Left Side Image -->
                <div class="col-md-6 image-section">

                    <img src="images/adminloginimage.png"
                         class="login-image"
                         alt="Canteen Connect">

                </div>

                <!-- Right Side Login Form -->
                <div class="col-md-6 form-section">

                    <div class="form-content">

                        <div class="text-center mb-4">

                            <h2 class="login-heading">
                                Admin Login
                            </h2>

                            <p class="text-muted">
                                Welcome back! Please login to your account.
                            </p>

                        </div>

                        <div id="errorMessage"
                             class="text-danger text-center mb-3">
                        </div>

                        <form action="admin.php" method="POST" autocomplete="off">

                            <div class="mb-4">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input type="email"
                                       name="email"
                                       id="emailbox"
                                       class="form-control"
                                       placeholder="Enter your email"
                                       required>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Password
                                </label>

                                <input type="password"
                                       name="password"
                                       id="psswordbox"
                                       class="form-control"
                                       placeholder="Enter your password"
                                       required>

                            </div>

                            <button type="submit" class="btn login-btn w-100">
                                Login
                            </button>

                        </form>

                        <p class="portal-text text-center mt-4 mb-0">
                            Canteen Connect Admin Portal
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="bootStrap/js/bootstrap.bundle.min.js"></script>

    <script>
        if (window.location.search.includes("error")) {
            document.getElementById("errorMessage").textContent =
                "Invalid credentials!";
        }
       window.history.replaceState({}, "", "adminlogin.php");
       
       document.getElementById("emailbox").value()="";
       document.getElementById("passwordbox").value()="";
      
    </script>

</body>
</html>
