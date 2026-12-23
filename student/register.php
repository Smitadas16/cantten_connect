<?php
require "../db.php";

$msg = "";
$error = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $sic = $_POST['sic'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $phone = $_POST['phone'];

if (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $error = "Name should contain only letters and spaces.";
}
else if (!preg_match("/^[0-9]{2}[A-Z]{4}[0-9]{2}$/", $sic)) {
    $error = "Invalid SIC. Enter SIC in format 25MMCE33.";
}
    

    // Password validation
    else if ($password != $confirm_password) {

        $error = "Password and Confirm Password do not match.";

    } else {

        try {

            $conn = get_connection();

            $sql = "INSERT INTO students
                    (name, sic, email, password, department, semester, phone)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "sssssis",
                $name,
                $sic,
                $email,
                $password,
                $department,
                $semester,
                $phone
            );

            $stmt->execute();

            header("Location: login.php");
            exit();

        } catch (mysqli_sql_exception $se) {

            $error = "Registration Error: " . $se->getMessage();

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration - CanteenConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="register.css">

</head>

<body>

    <div class="container mt-5 registration-section">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow registration-card">

                    <div class="card-header text-center bg-primary text-white registration-header">

                        <h3>Student Registration</h3>

                    </div>

                    <div class="card-body registration-body">

                        <?php
                        if ($error != "") {
                            echo "<div class='alert alert-danger'>$error</div>";
                        }
                        ?>

                        <form action="register.php" method="POST">

                            <!-- Full Name -->
                            <div class="mb-3">

                                <label class="form-label">Full Name</label>

                                <input type="text" name="name" class="form-control"
       pattern="[A-Za-z ]+"
       title="Name should contain only letters and spaces"
       placeholder="Enter Full Name" required>
                            </div>

                            <!-- SIC -->
                            <div class="mb-3">

                                <label class="form-label">SIC</label>

                                <input type="text"
                                       name="sic"
                                       id="sic"
                                       class="form-control"
                                       placeholder="Enter SIC (25MMCE33)"
                                       required>

                                <div id="sic_message" class="validation-message"></div>

                            </div>

                            <!-- Email -->
                            <div class="mb-3">

                                <label class="form-label">Email</label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                                       title="Please enter a valid email address"
                                       placeholder="Enter Email"
                                       required>

                            </div>

                            <!-- Password -->
                            <div class="mb-3">

                                <label class="form-label">Password</label>

                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       placeholder="Enter Password"
                                       required>

                                <div id="strength" class="validation-message"></div>

                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">

                                <label class="form-label">Confirm Password</label>

                                <input type="password"
                                       name="confirm_password"
                                       id="confirm_password"
                                       class="form-control"
                                       placeholder="Confirm Password"
                                       required>

                                <div id="confirm_message" class="validation-message"></div>

                            </div>

                            <!-- Department -->
                            <div class="mb-3">

                                <label class="form-label">Department</label>

                                <select name="department" class="form-select" required>

                                    <option value="">Select Department</option>
                                    <option value="MCA">MCA</option>
                                    <option value="BCA">BCA</option>
                                    <option value="B.Tech">B.Tech</option>

                                </select>

                            </div>

                            <!-- Semester -->
                            <div class="mb-3">

                                <label class="form-label">Semester</label>

                                <select name="semester" class="form-select" required>

                                    <option value="">Select Semester</option>
                                    <option value="1">1st Semester</option>
                                    <option value="2">2nd Semester</option>
                                    <option value="3">3rd Semester</option>
                                    <option value="4">4th Semester</option>
                                    <option value="5">5th Semester</option>
                                    <option value="6">6th Semester</option>

                                </select>

                            </div>

                            <!-- Phone Number -->
                            <div class="mb-3">

                                <label class="form-label">Phone Number</label>

                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       placeholder="Enter Phone Number"
                                       required>

                            </div>

                            <!-- Register Button -->
                            <div class="d-grid">

                                <button type="submit"
                                        name="submit"
                                        class="btn btn-primary register-btn">

                                    Register

                                </button>

                            </div>

                        </form>

                        <div class="text-center mt-3">

                            Already registered?

                            <a href="login.php" class="login-link">
                                Login Here
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- JavaScript Validation -->
    <script>

        // SIC Validation

        let sic = document.getElementById("sic");

        let sicMessage = document.getElementById("sic_message");

        sic.addEventListener("input", function () {

            let pattern = /^[0-9]{2}[A-Z]{4}[0-9]{2,5}$/;

            if (sic.value == "") {

                sicMessage.innerHTML = "";

            }
            else if (pattern.test(sic.value)) {

                sicMessage.innerHTML = "Valid SIC";
                sicMessage.style.color = "green";

            }
            else {

                sicMessage.innerHTML = "Enter SIC in format 25MMCE33";
                sicMessage.style.color = "red";

            }

        });


        // Password Strength

        let password = document.getElementById("password");

        let strength = document.getElementById("strength");

        password.addEventListener("input", function () {

            let value = password.value;

            let hasNumber = /[0-9]/.test(value);

            let hasUpper = /[A-Z]/.test(value);

            let hasLower = /[a-z]/.test(value);

            let hasSpecial = /[^A-Za-z0-9]/.test(value);


            if (value.length == 0) {

                strength.innerHTML = "";

            }
            else if (value.length < 6) {

                strength.innerHTML = "Weak Password";
                strength.style.color = "red";

            }
            else if (hasNumber && hasUpper && hasLower && hasSpecial) {

                strength.innerHTML = "Strong Password";
                strength.style.color = "green";

            }
            else {

                strength.innerHTML = "Medium Password";
                strength.style.color = "orange";

            }

        });


        // Confirm Password Validation

        let confirmPassword = document.getElementById("confirm_password");

        let confirmMessage = document.getElementById("confirm_message");

        confirmPassword.addEventListener("input", function () {

            if (confirmPassword.value == "") {

                confirmMessage.innerHTML = "";

            }
            else if (password.value == confirmPassword.value) {

                confirmMessage.innerHTML = "Password Matched";
                confirmMessage.style.color = "green";

            }
            else {

                confirmMessage.innerHTML = "Password Does Not Match";
                confirmMessage.style.color = "red";

            }

        });

    </script>

</body>
</html>