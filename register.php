<?php
require_once './config/config.php'; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (!empty($name) && !empty($email) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
            $stmt->bindParam(':name' , $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);

            // Execute query
            if ($stmt->execute()) {
                echo "<script>alert('Registration successful! You can now login.'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Error: Could not register user.');</script>";
            }

        } catch (PDOException $e) {
            echo "<script>alert('Database Error: " . $e->getMessage() . "');</script>";
        }
    } else {
        echo "<script>alert('All fields are required.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>
<body>
    <!-- Navigation-->
    <?php include('./layouts/navbar.php'); ?>

   <!-- Header -->
        <div class="container-xxl py-5 bg-dark page-header mb-5">
            <div class="container my-5 pt-5 pb-4">
                <h1 class="display-3 text-white mb-3 animated slideInDown">Register</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-uppercase">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Register</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Header End -->

    <!-- Main Content-->
   <div class="container mt-5" style="max-width: 500px;">
  <form method="POST" class="border p-4 rounded shadow-sm bg-light">
    <h2 class="text-center text-success mb-4">Register</h2>

    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Choose a password" required>
    </div>

    

    <div class="d-grid">
      <button type="submit" class="btn btn-success">Register</button>
    </div>

    <p class="mt-3 text-center">
      Already have an account?
      <a href="login.php" class="text-decoration-none text-primary">Login here</a>
    </p>
  </form>
</div>


    <!-- Footer-->
    <?php include('./layouts/footer.php'); ?>
</body>
</html>