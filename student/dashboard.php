<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("location:login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard - CanteenConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="dashboard.css">

</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark cc-navbar">

        <div class="container">

            <a class="navbar-brand" href="dashboard.php">
                CanteenConnect
            </a>

            <div class="d-flex align-items-center gap-3">

                <a href="profile.php" class="profile-icon">
                    <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                </a>

                <a href="logout.php" class="btn logout-btn">
                    Logout
                </a>

            </div>

        </div>

    </nav>


    <!-- Dashboard Section -->
    <div class="container dashboard-container">

        <div class="card dashboard-card">

            <div class="card-body">

                <div class="welcome-section text-center">

                    <h2>Welcome to Student Dashboard</h2>

                    <h4>
                        Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!
                    </h4>

                    <p>
                        Welcome to CanteenConnect Student Module.
                    </p>

                </div>

                <hr>


                <!-- Dashboard Buttons -->
                <div class="text-center dashboard-actions">

                    <h4>Student Services</h4>

                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

                        <a href="menu.php" class="btn dashboard-btn">
                            View Today's Menu
                        </a>

                        <a href="food_preference.php" class="btn dashboard-btn">
                            Select Food Preference
                        </a>

                        <a href="../student/my_preferences.php" class="btn dashboard-btn">
                            My Food Preferences
                        </a>

                    </div>

                </div>

                <hr>


                <!-- Student Information -->
                <div class="student-info">

                    <h4>Student Information</h4>

                    <p>
                        <strong>Student ID:</strong>
                        <?php echo htmlspecialchars($_SESSION['id']); ?>
                    </p>

                    <p>
                        <strong>Name:</strong>
                        <?php echo htmlspecialchars($_SESSION['name']); ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?php echo htmlspecialchars($_SESSION['email']); ?>
                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>