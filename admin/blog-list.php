<?php 
session_start();
require_once('../config/config.php'); 
include('./layout/head.php'); 
?>

<body class="w3-light-grey">
<input id="sidebar-control" type="checkbox" class="w3-hide">
<div id="app">
    <?php include('./layout/navbar.php'); ?>
    <?php include('./layout/sidebar.php'); ?>

    <div class="w3-main" style="margin-top:54px">
        <div class="container">
            <div class="w3-row-padding w3-stretch">
                <div class="w3-col">
                    <div class="w3-white w3-round w3-margin-bottom w3-border">
                        <header class="w3-padding-large w3-large w3-border-bottom" style="font-weight: 500">
                            Job Table
                        </header>
                        <div class="w3-padding-large">
                            <table class="w3-table w3-bordered w3-small">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Job Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th colspan="2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    try {
                                        $stmt = $pdo->query("SELECT * FROM job ORDER BY id DESC");
                                        $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        $count = 1;

                                        if (count($jobs) > 0) {
                                            foreach ($jobs as $job) {
                                                echo "<tr>";
                                                echo "<td>{$count}</td>";
                                                echo "<td>" . htmlspecialchars($job['title']) . "</td>";

                                                // Show only first 50 chars of description
                                                $descPreview = isset($job['description']) ? substr($job['description'], 0, 50) . "..." : "No description";
                                                echo "<td>" . htmlspecialchars($descPreview) . "</td>";

                                                // Image handling
                                                $imagePath = !empty($job['image']) ? "../" . ltrim($job['image'], "/") : "";
                                                if (empty($imagePath) || !file_exists(__DIR__ . "/" . $imagePath)) {
                                                    $imagePath = "https://via.placeholder.com/80x60?text=No+Image";
                                                }
                                                echo "<td><img src='" . htmlspecialchars($imagePath) . "' width='80' height='60' alt='job-img'></td>";

                                                // Status dropdown for admin
                                                echo "<td>";
                                                if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
                                                    echo "<form method='POST' action='jobaction.php' style='display:inline-block'>
                                                            <input type='hidden' name='job_id' value='" . htmlspecialchars($job['id']) . "'>
                                                            <select name='status' onchange='this.form.submit()'>
                                                                <option value='pending'" . (isset($job['status']) && $job['status'] === 'pending' ? ' selected' : '') . ">Pending</option>
                                                                <option value='approved'" . (isset($job['status']) && $job['status'] === 'approved' ? ' selected' : '') . ">Approved</option>
                                                                <option value='rejected'" . (isset($job['status']) && $job['status'] === 'rejected' ? ' selected' : '') . ">Rejected</option>
                                                            </select>
                                                        </form>";
                                                } else {
                                                    echo isset($job['status']) ? htmlspecialchars($job['status']) : "N/A";
                                                }
                                                echo "</td>";

                                                // Action buttons
                                                echo "<td><a href='edit-blog.php?id={$job['id']}' class='btn btn-primary btn-sm'>Edit</a></td>";
                                                echo "<td><a href='delete-blog.php?id={$job['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?');\">Delete</a></td>";
                                                echo "</tr>";

                                                $count++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='7'>No job entries found.</td></tr>";
                                        }
                                    } catch (Exception $e) {
                                        echo "<tr><td colspan='7'>Error fetching jobs: " . $e->getMessage() . "</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./assets/plugins/chartjs/Chart.min.js"></script>
<script src="./assets/plugins/chartjs/dashboard.js"></script>
</body>
</html>
