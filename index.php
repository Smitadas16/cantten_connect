<?php
require "header.php";
?>

<!-- Home Section -->
<section id="home" class="hero-section">

    <div class="container">
        <div class="row align-items-center">

            <!-- Left Side Content -->
            <div class="col-md-7">

                <h1>
                    Welcome to <span>Canteen Connect</span>
                </h1>

                <h3>Order. Enjoy. Repeat.</h3>

                <p>
                    Your campus canteen is now just a click away!
                    Explore delicious food, place your orders and
                    enjoy a simple and convenient canteen experience.
                </p>

                <a href="#roles" class="btn main-btn">
                    Explore Now
                </a>

            </div>

            <!-- Right Side Image -->
            <div class="col-md-5 text-center">

                <div class="food-image">
                    <img src="images/CCdash1.jpeg" alt="Delicious Food">
                </div>

            </div>

        </div>
    </div>

</section>





<!-- About Section -->
<section id="about" class="about-section">

    <div class="container text-center">

        <h2>About <span>Canteen Connect</span></h2>

        <p>
            Canteen Connect is a simple and convenient platform
            designed to make campus food ordering easier.

            It connects students, teachers and canteen staff
            through one platform.

            Users can explore available food items and place
            orders without standing in long queues.
        </p>

    </div>

</section>


<!-- Features Section -->
<section id="features" class="features-section">

    <div class="container">

        <h2 class="text-center">
            Our <span>Features</span>
        </h2>

        <p class="section-description text-center">
            Making your canteen experience easier and better.
        </p>

        <div class="row">

            <!-- Feature 1 -->
            <div class="col-md-4 mb-4">

                <div class="feature-card">

                    <div class="feature-icon">📋</div>

                    <h4>Easy Food Menu</h4>

                    <p>
                        Explore the available food items
                        and their prices easily.
                    </p>

                </div>

            </div>


            <!-- Feature 2 -->
            <div class="col-md-4 mb-4">

                <div class="feature-card">

                    <div class="feature-icon">🛒</div>

                    <h4>Easy Ordering</h4>

                    <p>
                        Select your favourite food items
                        and place your order conveniently.
                    </p>

                </div>

            </div>


            <!-- Feature 3 -->
            <div class="col-md-4 mb-4">

                <div class="feature-card">

                    <div class="feature-icon">⏱️</div>

                    <h4>Save Time</h4>

                    <p>
                        Reduce waiting time and enjoy
                        a smoother canteen experience.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Role Selection Section -->
<section id="roles" class="roles-section">

    <div class="container">

        <h2 class="text-center">
            Get Started with <span>Canteen Connect</span>
        </h2>

        <p class="section-description text-center">
            Please select your role to continue.
        </p>

        <div class="row justify-content-center">

            <!-- Student -->
            <div class="col-md-4 mb-4">

                <div class="role-card">

                    <div class="role-icon">🎓</div>

                    <h4>Student</h4>

                    <p>
                        Explore the food menu and
                        manage your food orders.
                    </p>

                    <a href="student/login.php" class="btn role-btn">
                        Student Login
                    </a>

                </div>

            </div>


            <!-- Teacher -->
            <div class="col-md-4 mb-4">

                <div class="role-card">

                    <div class="role-icon">👩‍🏫</div>

                    <h4>Teacher</h4>

                    <p>
                        Access the canteen menu and
                        manage your orders easily.
                    </p>

                    <a href="teacher/teacher_login.php" class="btn role-btn">
                        Teacher Login
                    </a>

                </div>

            </div>


            <!-- Canteen Staff -->
            <div class="col-md-4 mb-4">

                <div class="role-card">

                    <div class="role-icon">👨‍🍳</div>

                    <h4>Canteen Staff</h4>

                    <p>
                        Manage food items and
                        handle customer orders.
                    </p>

                    <a href="stafflogin.php" class="btn role-btn">
                        Staff Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<?php
require 'footer.php';
?>