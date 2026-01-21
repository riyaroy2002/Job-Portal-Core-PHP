<?php
session_start();
require_once './config/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $pass     = trim($_POST['password']);

    if (!empty($email) && !empty($pass)) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            if ($user['role'] === 'user') {
                header("Location: category.php");
            } else {
                header("Location: ../job-portal/admin/dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<?php
include('./layouts/head.php')
?>

<body>
    <!-- Navigation-->
    <?php
    include('./layouts/navbar.php')
    ?>
    <!-- Header -->
    <div class="container-xxl py-5 bg-dark page-header mb-5">
        <div class="container my-5 pt-5 pb-4">
            <h1 class="display-3 text-white mb-3 animated slideInDown">Login</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb text-uppercase">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="login.php">Login</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Login</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Header End -->

    <!-- Main Content-->
    <div class="container">
        <main class="mb-4">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <h3>Login</h3>
                        <div class="my-5">

                            <!-- Fixed form: sends data to PHP using POST -->
                            <form method="POST" action="">

                                <!-- Email Field -->
                                <div class="form-floating">
                                    <input class="form-control" id="email" type="email" name="email" required />
                                    <label for="email">Email</label>
                                </div>

                                <br />

                                <!-- Password Field -->
                                <div class="form-floating">
                                    <input class="form-control" id="password" type="password" name="password" required />
                                    <label for="password">Password</label>
                                </div>

                                <br />

                                <!-- Submit Button -->
                                <button class="btn btn-primary text-uppercase" id="submitButton" type="submit">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer-->
    <?php
        include('./layouts/footer.php')
    ?>