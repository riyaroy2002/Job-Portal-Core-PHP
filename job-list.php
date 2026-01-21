<?php
require_once './config/config.php';

// URL থেকে category_id নেওয়া
$category_id = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

try {
    if ($category_id > 0) {
        // Category-wise jobs
        $stmt = $pdo->prepare("
            SELECT 
                job.*, 
                category.category_name
            FROM job
            LEFT JOIN category 
                ON job.category_id = category.id
            WHERE job.category_id = :category_id
            ORDER BY job.id DESC
        ");
        $stmt->execute([':category_id' => $category_id]);
    } else {
        // All jobs (fallback)
        $stmt = $pdo->query("
            SELECT 
                job.*, 
                category.category_name
            FROM job
            LEFT JOIN category 
                ON job.category_id = category.id
            ORDER BY job.id DESC
        ");
    }

    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error loading jobs: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<?php
include('./layouts/head.php')
?>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar Start -->
        <?php
        include('./layouts/navbar.php')
        ?>
        <!-- Navbar End -->


        <!-- Header End -->
        <div class="container-xxl py-5 bg-dark page-header mb-5">
            <div class="container my-5 pt-5 pb-4">
                <h1 class="display-3 text-white mb-3 animated slideInDown">Job Lists</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-uppercase">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Job Lists</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Header End -->


        <!-- Jobs Start -->
        <!-- Jobs Start -->
        <div class="container">
            <?php if ($jobs): foreach ($jobs as $job): ?>
                    <div class="job-item p-4 mb-4">
                        <div class="row g-4">

                            <!-- Left -->
                            <div class="col-sm-12 col-md-8 d-flex align-items-center">
                                <img class="flex-shrink-0 img-fluid border rounded"
                                    src="<?= !empty($job['image']) ? htmlspecialchars($job['image']) : './public/img/no-image.jpg' ?>"
                                    alt="Job Image"
                                    style="width: 80px; height: 80px;">

                                <div class="text-start ps-4">
                                    <h5 class="mb-2"><?= htmlspecialchars($job['title']) ?></h5>

                                    <span class="text-truncate me-3">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i>
                                        <?= htmlspecialchars($job['city']) ?>
                                    </span>

                                    <span class="text-truncate me-3">
                                        <i class="far fa-clock text-primary me-2"></i>
                                        <?= htmlspecialchars($job['job_type']) ?>
                                    </span>


                                    <span class="text-truncate me-0">
                                        <i class="far fa-money-bill-alt text-primary me-2"></i>
                                        ₹<?= number_format($job['salary']) ?>
                                    </span>

                                    <span class="text-truncate me-0">
                                        &nbsp; Vacancies :
                                        (<b><?= $job['vacancy'] ?></b>)
                                    </span>
                                </div>
                            </div>

                            <!-- Right -->
                            <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
                                <div class="d-flex mb-3">
                                    <a class="btn btn-light btn-square me-3" href="#">
                                        <i class="far fa-heart text-primary"></i>
                                    </a>
                                    <a class="btn btn-primary" href="apply.php?id=<?= $job['id'] ?>">
                                        Apply Now
                                    </a>
                                </div>

                                <a class="btn btn-outline-primary mb-2"
                                    href="job-detail.php?id=<?= $job['id'] ?>">
                                    Job Details
                                </a>

                                <small class="text-truncate">
                                    <i class="far fa-calendar-alt text-primary me-2"></i>
                                    Posted: <?= date('d M, Y', strtotime($job['post_date'] ?? $job['created_at'])) ?>
                                </small>
                            </div>

                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <p class="text-center text-muted">No jobs found.</p>
            <?php endif; ?>
        </div>
        <!-- Jobs End -->
        <!-- Jobs End -->


        <!-- Footer Start -->
        <?php
        include('./layouts/footer.php')
        ?>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="./public/js/main.js"></script>
</body>

</html>