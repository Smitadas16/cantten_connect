
<?php

require_once "teacher_login_db_connect.php";

$conn = get_connection();

if (!$conn) {
    die("Database connection failed.");
}

$message = "";
$message_type = "";

$name = "";
$email = "";
$department = "";
$phone = "";


if (isset($_POST['register'])) {

    // Get form values

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];


    // PHP Server-side validation

    if (
        empty($name) || empty($email) ||
        empty($department) || empty($phone) ||
        empty($password) || empty($confirm_password)
    ) {

        $message = "All fields are required.";
        $message_type = "danger";

    } elseif (!preg_match("/^[a-zA-Z ]{2,100}$/", $name)) {

        $message = "Please enter a valid name.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } elseif (!preg_match("/^[a-zA-Z ]{2,100}$/", $department)) {

        $message = "Please enter a valid department.";
        $message_type = "danger";

    } elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {

        $message = "Please enter a valid 10 digit phone number.";
        $message_type = "danger";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $message_type = "danger";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "danger";

    } else {

        try {

            // Check whether email already exists

            $sql = "SELECT teacher_id FROM teachers WHERE email = ?";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param("s", $email);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                $message = "This email is already registered.";
                $message_type = "danger";

                $stmt->close();

            } else {

                $stmt->close();

                // Insert teacher details into existing table

                $sql = "INSERT INTO teachers
                        (name, email, password, department, phone)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                // Storing password as entered

                $stmt->bind_param(
                    "sssss",
                    $name,
                    $email,
                    $password,
                    $department,
                    $phone
                );

                if ($stmt->execute()) {

                    $message = "Registration successful! You can now login.";
                    $message_type = "success";

                    // Clear form values

                    $name = "";
                    $email = "";
                    $department = "";
                    $phone = "";

                } else {

                    $message = "Registration failed. Please try again.";
                    $message_type = "danger";

                }

                $stmt->close();

            }

        } catch (mysqli_sql_exception $e) {

            $message = "Something went wrong. Please try again.";
            $message_type = "danger";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Registration | Canteen Connect</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f9fa;
            font-family: Arial, sans-serif;
        }


        /* Navbar */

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


        /* Main section */

        .login-section {
            min-height: calc(100vh - 65px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 15px;
        }


        /* Registration card */

        .login-card {
            width: 80%;
            max-width: 1100px;
            min-height: 600px;
            background: white;
            display: flex;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }


        /* Left image section */

        .login-image {
            width: 50%;
            background-image: url('../images/teacher_registration.avif');
            background-size: cover;
            background-position: center;
            background-color: #202b3c;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            color: white;
            position: relative;
        }

        .login-image::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(20, 30, 45, 0.65);
        }

        .image-content {
            position: relative;
            z-index: 1;
        }

        .image-content h2 {
            font-weight: bold;
            font-size: 32px;
        }

        .image-content p {
            font-size: 16px;
            line-height: 1.7;
        }

        .image-bottom {
            position: relative;
            z-index: 1;
        }

        .image-bottom span {
            color: #ffae42;
            font-weight: bold;
        }


        /* Right form section */

        .login-form {
            width: 50%;
            padding: 40px 50px;
        }

        .login-form h2 {
            color: #202b3c;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .login-form .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .form-label {
            color: #202b3c;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 7px;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: #ff8c00;
            box-shadow: 0 0 0 0.2rem rgba(255,140,0,0.15);
        }

        .form-group {
            margin-bottom: 15px;
        }


        /* Password Show/Hide button */

        .input-group .form-control {
            border-radius: 7px 0 0 7px;
        }

        .input-group .btn {
            border-radius: 0 7px 7px 0;
        }

        .show-btn {
            background: #f1f3f5;
            border: 1px solid #ced4da;
            color: #202b3c;
            padding: 0 15px;
        }

        .show-btn:hover {
            background: #e2e6ea;
        }


        /* Password strength */

        .strength-bar {
            height: 7px;
            width: 100%;
            background: #e9ecef;
            border-radius: 10px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 10px;
            transition: 0.3s;
        }

        .strength-fill.weak {
            background: #dc3545;
        }

        .strength-fill.medium {
            background: #ffc107;
        }

        .strength-fill.strong {
            background: #198754;
        }

        .strength-text {
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .error-text {
            font-size: 12px;
        }


        /* Register button */

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #ff8c00;
            border: none;
            border-radius: 7px;
            color: white;
            font-weight: bold;
            font-size: 16px;
            margin-top: 8px;
        }

        .login-btn:hover {
            background: #e67e00;
        }


        /* Links */

        .register-link {
            color: #ff8c00;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link:hover {
            color: #202b3c;
            text-decoration: underline;
        }


        /* Responsive design */

        @media(max-width: 768px) {

            .login-card {
                width: 95%;
                flex-direction: column;
            }

            .login-image {
                width: 100%;
                min-height: 230px;
                padding: 30px;
            }

            .login-form {
                width: 100%;
                padding: 35px 25px;
            }

            .navbar {
                padding: 12px 18px;
            }

        }

    </style>

</head>


<body>


    <!-- Navbar -->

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



    <!-- Registration Section -->

    <section class="login-section">

        <div class="login-card">


            <!-- Left Image -->

            <div class="login-image">

                <div class="image-content">

                    <h2>Join Canteen Connect!</h2>

                    <p>
                        Create your teacher account and enjoy
                        a simple and convenient canteen
                        ordering experience.
                    </p>

                </div>

                <div class="image-bottom">

                    <h5>Welcome to <span>Canteen Connect</span></h5>

                    <p>Smart Ordering. Easy Management.</p>

                </div>

            </div>



            <!-- Right Registration Form -->

            <div class="login-form">

                <h2>Teacher Registration</h2>

                <p class="subtitle">
                    Create your account to get started.
                </p>



                <!-- PHP Message -->

                <?php if (!empty($message)) { ?>

                    <div class="alert alert-<?php echo $message_type; ?>">

                        <?php echo htmlspecialchars($message); ?>

                    </div>

                <?php } ?>



                <form method="POST"
                      action=""
                      id="registerForm"
                      onsubmit="return validateForm()">



                    <!-- Full Name -->

                    <div class="form-group">

                        <label class="form-label">Full Name</label>

                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               placeholder="Enter your full name"
                               value="<?php echo htmlspecialchars($name); ?>"
                               required>

                        <small class="text-danger error-text"
                               id="nameError"></small>

                    </div>



                    <!-- Email -->

                    <div class="form-group">

                        <label class="form-label">Email Address</label>

                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               placeholder="Enter your email"
                               value="<?php echo htmlspecialchars($email); ?>"
                               required>

                        <small class="text-danger error-text"
                               id="emailError"></small>

                    </div>



                    <!-- Department -->

                    <div class="form-group">

                        <label class="form-label">Department</label>

                        <input type="text"
                               class="form-control"
                               id="department"
                               name="department"
                               placeholder="Enter your department"
                               value="<?php echo htmlspecialchars($department); ?>"
                               required>

                        <small class="text-danger error-text"
                               id="departmentError"></small>

                    </div>



                    <!-- Phone -->

                    <div class="form-group">

                        <label class="form-label">Phone Number</label>

                        <input type="text"
                               class="form-control"
                               id="phone"
                               name="phone"
                               placeholder="Enter 10 digit phone number"
                               maxlength="10"
                               value="<?php echo htmlspecialchars($phone); ?>"
                               required>

                        <small class="text-danger error-text"
                               id="phoneError"></small>

                    </div>



                    <!-- Password -->

                    <div class="form-group">

                        <label class="form-label">Password</label>

                        <div class="input-group">

                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   placeholder="Create a password"
                                   required>

                            <button type="button"
                                    class="btn show-btn"
                                    onclick="togglePassword('password', this)">

                                Show

                            </button>

                        </div>


                        <!-- Strength Bar -->

                        <div class="strength-bar">

                            <div id="strengthFill"
                                 class="strength-fill">
                            </div>

                        </div>

                        <div id="strengthText" class="strength-text">
                            Password strength
                        </div>

                        <small class="text-danger error-text"
                               id="passwordError"></small>

                    </div>



                    <!-- Confirm Password -->

                    <div class="form-group">

                        <label class="form-label">Confirm Password</label>

                        <div class="input-group">

                            <input type="password"
                                   class="form-control"
                                   id="confirm_password"
                                   name="confirm_password"
                                   placeholder="Confirm your password"
                                   required>

                            <button type="button"
                                    class="btn show-btn"
                                    onclick="togglePassword('confirm_password', this)">

                                Show

                            </button>

                        </div>

                        <small class="text-danger error-text"
                               id="confirmError"></small>

                    </div>



                    <!-- Register Button -->

                    <button type="submit"
                            name="register"
                            class="login-btn">

                        Register

                    </button>



                    <!-- Login Link -->

                    <p class="text-center mt-4 mb-0">

                        Already have an account?

                        <a href="teacher_login.php" class="register-link">
                            Login Here
                        </a>

                    </p>


                </form>

            </div>

        </div>

    </section>



    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>



    <!-- JavaScript -->

    <script>


        // Show and Hide Password

        function togglePassword(id, button) {

            let passwordField = document.getElementById(id);

            if (passwordField.type === "password") {

                passwordField.type = "text";

                button.innerHTML = "Hide";

            } else {

                passwordField.type = "password";

                button.innerHTML = "Show";

            }

        }



        // Password Strength Checker

        function checkPasswordStrength() {

            let password = document.getElementById("password").value;

            let strengthFill = document.getElementById("strengthFill");

            let strengthText = document.getElementById("strengthText");

            let score = 0;


            // Check password conditions

            if (password.length >= 8) {
                score++;
            }

            if (/[A-Z]/.test(password)) {
                score++;
            }

            if (/[a-z]/.test(password)) {
                score++;
            }

            if (/[0-9]/.test(password)) {
                score++;
            }

            if (/[^a-zA-Z0-9]/.test(password)) {
                score++;
            }


            // Display password strength

            if (password.length === 0) {

                strengthFill.style.width = "0%";

                strengthFill.className = "strength-fill";

                strengthText.innerHTML = "Password strength";

                strengthText.style.color = "#777";

            }

            else if (score <= 2) {

                strengthFill.style.width = "33%";

                strengthFill.className = "strength-fill weak";

                strengthText.innerHTML = "Weak Password";

                strengthText.style.color = "#dc3545";

            }

            else if (score <= 4) {

                strengthFill.style.width = "66%";

                strengthFill.className = "strength-fill medium";

                strengthText.innerHTML = "Medium Password";

                strengthText.style.color = "#d99b00";

            }

            else {

                strengthFill.style.width = "100%";

                strengthFill.className = "strength-fill strong";

                strengthText.innerHTML = "Strong Password";

                strengthText.style.color = "#198754";

            }

        }


        // Check strength whenever the user types

        document.getElementById("password").addEventListener(
            "input",
            checkPasswordStrength
        );



        // Form Validation

        function validateForm() {

            let valid = true;


            // Get values

            let name = document.getElementById("name").value.trim();

            let email = document.getElementById("email").value.trim();

            let department = document.getElementById("department").value.trim();

            let phone = document.getElementById("phone").value.trim();

            let password = document.getElementById("password").value;

            let confirmPassword =
                document.getElementById("confirm_password").value;



            // Clear previous errors

            document.querySelectorAll(".error-text").forEach(function(error) {

                error.innerHTML = "";

            });



            // Name validation

            let namePattern = /^[a-zA-Z ]{2,100}$/;

            if (name === "") {

                document.getElementById("nameError").innerHTML =
                    "Name is required.";

                valid = false;

            } else if (!namePattern.test(name)) {

                document.getElementById("nameError").innerHTML =
                    "Enter a valid name.";

                valid = false;

            }



            // Email validation

            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (email === "") {

                document.getElementById("emailError").innerHTML =
                    "Email is required.";

                valid = false;

            } else if (!emailPattern.test(email)) {

                document.getElementById("emailError").innerHTML =
                    "Enter a valid email address.";

                valid = false;

            }



            // Department validation

            if (department === "") {

                document.getElementById("departmentError").innerHTML =
                    "Department is required.";

                valid = false;

            }



            // Phone validation

            let phonePattern = /^[6-9][0-9]{9}$/;

            if (phone === "") {

                document.getElementById("phoneError").innerHTML =
                    "Phone number is required.";

                valid = false;

            } else if (!phonePattern.test(phone)) {

                document.getElementById("phoneError").innerHTML =
                    "Enter a valid 10 digit phone number.";

                valid = false;

            }



            // Password validation

            if (password.length < 8) {

                document.getElementById("passwordError").innerHTML =
                    "Password must contain at least 8 characters.";

                valid = false;

            }



            // Confirm Password validation

            if (confirmPassword === "") {

                document.getElementById("confirmError").innerHTML =
                    "Please confirm your password.";

                valid = false;

            } else if (password !== confirmPassword) {

                document.getElementById("confirmError").innerHTML =
                    "Passwords do not match.";

                valid = false;

            }


            return valid;

        }


    </script>


</body>

</html>
