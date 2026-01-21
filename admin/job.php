<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once('../config/config.php');

$imageDir = "../uploads/jobs/";
if (!is_dir($imageDir)) {
    mkdir($imageDir, 0777, true);
}

if (isset($_POST['add'])) {

    $category_id    = trim($_POST['category_id']);
    $title          = trim($_POST['title']);
    $city           = trim($_POST['city']);
    $job_type       = trim($_POST['job_type']);
    $salary         = trim($_POST['salary']);
    $description    = trim($_POST['description']);
    $responsibility = trim($_POST['responsibility']);
    $post_date      = $_POST['post_date'];
    $vacancy        = intval($_POST['vacancy']);
    $qualification  = trim($_POST['qualification']);

    $imagePath = "";
    if (!empty($_FILES['image']['name'])) {
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $imageDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = "uploads/jobs/" . $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO job (
        category_id, title, image, city, job_type, salary,
        description, responsibility, post_date, vacancy, qualification
    ) VALUES (
        :category_id, :title, :image, :city, :job_type, :salary,
        :description, :responsibility, :post_date, :vacancy, :qualification
    )");
    $stmt->execute([
        ':category_id'    => $category_id,
        ':title'          => $title,
        ':image'          => $imagePath,
        ':city'           => $city,
        ':job_type'       => $job_type,
        ':salary'         => $salary,
        ':description'    => $description,
        ':responsibility' => $responsibility,
        ':post_date'      => $post_date,
        ':vacancy'        => $vacancy,
        ':qualification'  => $qualification
    ]);
    header("Location: job.php");
    exit;
}

// Handle Delete Job
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("SELECT image FROM job WHERE id = ?");
    $stmt->execute([$id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($job && !empty($job['image']) && file_exists("../" . $job['image'])) {
        unlink("../" . $job['image']);
    }

    $stmt = $pdo->prepare("DELETE FROM job WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: job.php");
    exit;
}

// Handle Update Job
if (isset($_POST['update'])) {
    $id               = intval($_POST['id']);
    $category_id      = trim($_POST['category_id']);
    $title            = trim($_POST['title']);
    $city             = trim($_POST['city']);
    $job_type         = trim($_POST['job_type']);
    $salary           = trim($_POST['salary']);
    $description      = trim($_POST['description']);
    $responsibility   = trim($_POST['responsibility']);
    $post_date        = $_POST['post_date'];
    $vacancy          = intval($_POST['vacancy']);
    $qualification    = trim($_POST['qualification']);

    // Handle image upload
    $imagePath = $_POST['current_image'];
    if (!empty($_FILES['image']['name'])) {
        if (!empty($imagePath) && file_exists("../" . $imagePath)) {
            unlink("../" . $imagePath);
        }
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $imageDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = "uploads/jobs/" . $filename;
        }
    }

    $stmt = $pdo->prepare("UPDATE job SET 
            category_id    = :category_id,
            title          = :title,
            image          = :image,
            city           = :city,
            job_type       = :job_type,
            salary         = :salary,
            description    = :description,
            responsibility = :responsibility,
            post_date      = :post_date,
            vacancy        = :vacancy,
            qualification  = :qualification
        WHERE id           = :id");

    $stmt->execute([
        ':category_id'    => $category_id,
        ':title'          => $title,
        ':image'          => $imagePath,
        ':city'           => $city,
        ':job_type'       => $job_type,
        ':salary'         => $salary,
        ':description'    => $description,
        ':responsibility' => $responsibility,
        ':post_date'      => $post_date,
        ':vacancy'        => $vacancy,
        ':qualification'  => $qualification,
        ':id'             => $id
    ]);
    header("Location: job.php");
    exit;
}


$stmt = $pdo->query("
    SELECT job.*, category.category_name AS category_name
    FROM job
    LEFT JOIN category ON job.category_id = category.id
    ORDER BY job.post_date DESC
");

$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catStmt    = $pdo->query("SELECT * FROM category ORDER BY category_name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Job Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="mb-4 text-end">
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>

        <h2 class="mb-4 text-center">Jobs Management</h2>

        <!-- Add Job Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">Add New Job</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-6">
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id']; ?>">
                                    <?= htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Job Title" required></div>
                    <div class="col-md-6"><input type="file" name="image" class="form-control"></div>
                    <div class="col-md-4"><input type="text" name="city" class="form-control" placeholder="City" required></div>
                    <div class="col-md-4"><input type="text" name="job_type" class="form-control" placeholder="Job Type" required></div>
                    <div class="col-md-4"><input type="text" name="salary" class="form-control" placeholder="Salary" required></div>
                    <div class="col-md-6"><textarea name="description" class="form-control" placeholder="Description" required></textarea></div>
                    <div class="col-md-6"><textarea name="responsibility" class="form-control" placeholder="Responsibility" required></textarea></div>
                    <div class="col-md-4"><input type="date" name="post_date" class="form-control" required></div>
                    <div class="col-md-4"><input type="number" name="vacancy" class="form-control" placeholder="Vacancy" required></div>
                    <div class="col-md-4"><input type="text" name="qualification" class="form-control" placeholder="Qualification" required></div>
                    <div class="col-md-12 text-end"><button type="submit" name="add" class="btn btn-success">Add Job</button></div>
                </form>
            </div>
        </div>

        <!-- Jobs Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Jobs List</div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Job Title</th>
                            <th>City</th>
                            <th>Job Type</th>
                            <th>Salary</th>
                            <th>Post Date</th>
                            <th>Vacancy</th>
                            <th>Qualification</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($jobs): ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td><?= $job['id'] ?></td>
                                    <td><?= htmlspecialchars($job['category_name']) ?></td>
                                    <td><?= htmlspecialchars($job['title']) ?></td>
                                    <td><?= htmlspecialchars($job['city']) ?></td>
                                    <td><?= htmlspecialchars($job['job_type']) ?></td>
                                    <td><?= htmlspecialchars($job['salary']) ?></td>
                                    <td><?= htmlspecialchars($job['post_date']) ?></td>
                                    <td><?= htmlspecialchars($job['vacancy']) ?></td>
                                    <td><?= htmlspecialchars($job['qualification']) ?></td>
                                    <td><?php if ($job['image']): ?><img src="../<?= htmlspecialchars($job['image']) ?>" width="50"><?php endif; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $job['id'] ?>">Edit</button>
                                        <a href="job.php?delete=<?= $job['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">Delete</a>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal<?= $job['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning">
                                                <h5 class="modal-title">Edit Job</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" enctype="multipart/form-data">
                                                    <input type="hidden" name="id" value="<?= $job['id'] ?>">
                                                    <input type="hidden" name="current_image" value="<?= $job['image'] ?>">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <select name="category_id" class="form-control" required>
                                                                <option value="">Select Category</option>
                                                                <?php foreach ($categories as $cat): ?>
                                                                    <option value="<?= $cat['id']; ?>"
                                                                        <?= ($cat['id'] == $job['category_id']) ? 'selected' : ''; ?>>
                                                                        <?= htmlspecialchars($cat['category_name']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6"><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']) ?>" required></div>
                                                        <div class="col-md-6"><input type="file" name="image" class="form-control"></div>
                                                        <div class="col-md-4"><input type="text" name="city" class="form-control" value="<?= htmlspecialchars($job['city']) ?>" required></div>
                                                        <div class="col-md-4"><input type="text" name="job_type" class="form-control" value="<?= htmlspecialchars($job['job_type']) ?>" required></div>
                                                        <div class="col-md-4"><input type="text" name="salary" class="form-control" value="<?= htmlspecialchars($job['salary']) ?>" required></div>
                                                        <div class="col-md-6"><textarea name="description" class="form-control" required><?= htmlspecialchars($job['description']) ?></textarea></div>
                                                        <div class="col-md-6"><textarea name="responsibility" class="form-control" required><?= htmlspecialchars($job['responsibility']) ?></textarea></div>
                                                        <div class="col-md-4"><input type="date" name="post_date" class="form-control" value="<?= htmlspecialchars($job['post_date']) ?>" required></div>
                                                        <div class="col-md-4"><input type="number" name="vacancy" class="form-control" value="<?= htmlspecialchars($job['vacancy']) ?>" required></div>
                                                        <div class="col-md-4"><input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($job['qualification']) ?>" required></div>
                                                        <div class="col-md-12 text-end"><button type="submit" name="update" class="btn btn-primary">Update</button></div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No jobs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>