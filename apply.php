<!DOCTYPE html>
<html lang="en">
    <?php
       include('./layouts/head.php')
       ?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Application</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

   <?php
       include('./layouts/navbar.php')
       ?>

        <!-- Header End -->
        <div class="container-xxl py-5 bg-dark page-header mb-5">
            <div class="container my-5 pt-5 pb-4">
                <h1 class="display-3 text-white mb-3 animated slideInDown">Apply Now</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-uppercase">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Header End -->

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Apply for a Job</h2>
        <form action="submit.php" method="POST" enctype="multipart/form-data">

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" placeholder="10-digit number" required>
            </div>

            <!-- CV Upload -->
            <div class="mb-3">
                <label class="form-label">Upload CV <span class="text-danger">*</span></label>
                <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Submit Application</button>
        </form>
    </div>
</div>

        <!-- Footer Start -->
         <?php
       include('./layouts/footer.php')
       ?>

        <!-- Footer End -->

</body>
</html>
