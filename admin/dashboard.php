<?php
  session_start();
  require_once '../config/config.php';
  function getTotalUsers($pdo)
  {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    return $stmt->fetchColumn();
  }

  function getTotalcategory($pdo)
  {
    $stmt = $pdo->query("SELECT COUNT(*) FROM category");
    return $stmt->fetchColumn();
  }

  if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
  }

  $totalUsers    = getTotalUsers($pdo);
  $totalcategory = getTotalcategory($pdo);

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<?php include('./layout/head.php') ?>

<body class="w3-light-grey">
  <input id="sidebar-control" type="checkbox" class="w3-hide">
  <div id="app">
    <?php include('./layout/navbar.php') ?>
    <?php include('./layout/sidebar.php') ?>
    <div class="w3-main" style="margin-top:54px">
      <div class="w3-padding-large">

        <h3 class="w3-margin-bottom">Welcome to Admin Dashboard</h3>

        <div class="w3-row-padding w3-margin-top">

          <!-- Total Users -->
          <div class="w3-third">
            <div class="w3-card w3-white w3-padding w3-round">
              <h6 class="w3-text-grey">Total Registered Users</h6>
              <h2 class="w3-text-blue"><?= $totalUsers ?></h2>
            </div>
          </div>

          <!-- Total Categories -->
          <div class="w3-third">
            <div class="w3-card w3-white w3-padding w3-round">
              <h6 class="w3-text-grey">Total Categories</h6>
              <h2 class="w3-text-green"><?= $totalcategory ?></h2>
            </div>
          </div>

          

        </div>

        <!-- Logout -->
        <div class="w3-margin-top">
          <a href="logout.php" class="w3-button w3-red w3-round">
            Logout
          </a>
        </div>

      </div>
    </div>


  </div>
  <script src="./assets/plugins/chartjs/Chart.min.js"></script>
  <script src="./assets/plugins/chartjs/dashboard.js"></script>
</body>

</html>