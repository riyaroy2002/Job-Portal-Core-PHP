<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
    <a href="index.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
        <h1 class="m-0 text-primary">JobEntry</h1>
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="index.php" class="nav-item nav-link active">Home</a>
            <a href="about.php" class="nav-item nav-link">About Us</a>

            <?php if (isset($_SESSION['user_id'])): ?>
            
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Jobs</a>
                    <div class="dropdown-menu rounded-0 m-0">
                        <a href="job-list.php" class="dropdown-item">Job Lists</a>
                       
                    </div>
                </div>
               
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu rounded-0 m-0">
                        <a href="category.php" class="dropdown-item">Job Categories</a>
                        <a href="testimonial.php" class="dropdown-item">Testimonials</a>
                    </div>
                </div>
                <a href="contact.php" class="nav-item nav-link">Contact Us</a>
            <?php else: ?>
                
                <a href="contact.php" class="nav-item nav-link">Contact Us</a>
            <?php endif; ?>
        </div>

        <!-- Auth Section -->
        <div class="nav-item dropdown">
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Show username and logout -->
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <?= isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : '' ?>
                </a>
                <div class="dropdown-menu rounded-0 m-0">
                   
                    <a href="logout.php" class="dropdown-item text-danger">Logout</a>
                </div>
            <?php else: ?>
                <!-- Show Login/Register -->
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Registration</a>
                <div class="dropdown-menu rounded-0 m-0">
                    <a href="register.php" class="dropdown-item">Register</a>
                    <a href="login.php" class="dropdown-item">Login</a>
                </div>
            <?php endif; ?>
        </div>

        <a href="" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block">
            Post A Job<i class="fa fa-arrow-right ms-3"></i>
        </a>
    </div>
</nav>