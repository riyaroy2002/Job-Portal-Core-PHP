<?php
// job-details.php
session_start();
require_once('./config/config.php'); // Your PDO connection

// Check if job id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid job ID.");
}
$jobId = intval($_GET['id']);

// Fetch job from database
$stmt = $pdo->prepare("SELECT * FROM job WHERE id = :id");
$stmt->execute([':id' => $jobId]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    die("Job not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>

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
        <?php include('./layouts/navbar.php'); ?>
        <!-- Navbar End -->

        <!-- Header Start -->
        <div class="container-xxl py-5 bg-dark page-header mb-5">
            <div class="container my-5 pt-5 pb-4">
                <h1 class="display-3 text-white mb-3 animated slideInDown"><?= htmlspecialchars($job['title']) ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-uppercase">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="jobs.php">Jobs</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?= htmlspecialchars($job['title']) ?></li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Header End -->

        <!-- Job Detail Start -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="row gy-5 gx-4">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-5">
                            <?php if ($job['image'] && file_exists("./" . $job['image'])): ?>
                                <img class="flex-shrink-0 img-fluid border rounded" src="<?= htmlspecialchars($job['image']) ?>" alt="" style="width: 80px; height: 80px;">
                            <?php else: ?>
                                <img class="flex-shrink-0 img-fluid border rounded" src="./public/img/default-job.png" alt="" style="width: 80px; height: 80px;">
                            <?php endif; ?>
                            <div class="text-start ps-4">
                                <h3 class="mb-3"><?= htmlspecialchars($job['title']) ?></h3>
                                <span class="text-truncate me-3"><i class="fa fa-map-marker-alt text-primary me-2"></i><?= htmlspecialchars($job['city']) ?></span>
                                <span class="text-truncate me-3"><i class="far fa-clock text-primary me-2"></i><?= htmlspecialchars($job['job_type']) ?></span>
                                <span class="text-truncate me-0"><i class="far fa-money-bill-alt text-primary me-2"></i><?= htmlspecialchars($job['salary']) ?></span>
                                <span class="text-truncate me-0">
                                    &nbsp; Vacancies :
                                    (<b><?= $job['vacancy'] ?></b>)
                                </span>
                            </div>
                        </div>

                        <div class="mb-5">
                            <h4 class="mb-3">Job Description</h4>
                            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>

                            <h4 class="mb-3">Responsibilities</h4>
                            <p><?= nl2br(htmlspecialchars($job['responsibility'])) ?></p>

                            <h4 class="mb-3">Qualifications</h4>
                            <p><?= nl2br(htmlspecialchars($job['qualification'])) ?></p>
                        </div>

                        <div class="">
                            <h4 class="mb-4">Apply For The Job</h4>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-12 col-sm-6"><input type="text" name="name" class="form-control" placeholder="Your Name"></div>
                                    <div class="col-12 col-sm-6"><input type="email" name="email" class="form-control" placeholder="Your Email"></div>
                                    <div class="col-12 col-sm-6"><input type="text" name="portfolio" class="form-control" placeholder="Portfolio Website"></div>
                                    <div class="col-12 col-sm-6"><input type="file" name="resume" class="form-control bg-white"></div>
                                    <div class="col-12"><textarea name="coverletter" class="form-control" rows="5" placeholder="Cover Letter"></textarea></div>
                                    <div class="col-12"><button class="btn btn-primary w-100" type="submit">Apply Now</button></div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="bg-light rounded p-5 mb-4 wow slideInUp" data-wow-delay="0.1s">
                            <h4 class="mb-4">Job Summary</h4>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Published On: <?= date('d M, Y', strtotime($job['post_date'])) ?></p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Vacancy: <?= htmlspecialchars($job['vacancy']) ?> Position</p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Job Nature: <?= htmlspecialchars($job['job_type']) ?></p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Salary: <?= htmlspecialchars($job['salary']) ?></p>
                            <p><i class="fa fa-angle-right text-primary me-2"></i>Location: <?= htmlspecialchars($job['city']) ?></p>
                            <p class="m-0"><i class="fa fa-angle-right text-primary me-2"></i>Deadline: <?= date('d M, Y', strtotime($job['post_date'])) ?></p>
                        </div>
                        <div class="bg-light rounded p-5 wow slideInUp" data-wow-delay="0.1s">
                            <h4 class="mb-4">Company Details</h4>
                            <p class="m-0">Company details can go here...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Job Detail End -->

        <!-- Footer Start -->
        <?php include('./layouts/footer.php'); ?>
        <!-- Footer End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="./public/js/main.js"></script>
</body>

</html>