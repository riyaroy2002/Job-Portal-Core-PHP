<?php
session_start();
require_once('../config/config.php');

// Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Add Category
if (isset($_POST['add'])) {
    $categoryname = trim($_POST['category_name']);
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $pdo->prepare(
        "INSERT INTO category (category_name, status, created_at)
         VALUES (:category_name, :status, NOW())"
    );
    $stmt->execute([
        ':category_name' => $categoryname,
        ':status' => $status
    ]);
    header("Location: category.php");
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $pdo->prepare("DELETE FROM category WHERE id=?")->execute([$id]);
    header("Location: category.php");
    exit;
}

// Update
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $categoryname = trim($_POST['category_name']);
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $pdo->prepare(
        "UPDATE category SET category_name=?, status=? WHERE id=?"
    );
    $stmt->execute([$categoryname, $status, $id]);
    header("Location: category.php");
    exit;
}

// Fetch categories
$categories = $pdo
    ->query("SELECT * FROM category ORDER BY id DESC")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<?php include('./layout/head.php') ?>

<body class="w3-light-grey">

    <div id="app">
        <?php include('./layout/navbar.php') ?>
        <?php include('./layout/sidebar.php') ?>

        <div class="w3-main" style="margin-top:54px">
            <div class="w3-container w3-padding">

                <!-- Header -->
                <div class="w3-bar w3-margin-bottom">
                    <h3 class="w3-bar-item">Category Management</h3>
                    <a href="dashboard.php"
                        class="w3-bar-item w3-button w3-small w3-gray w3-right">
                        ← Dashboard
                    </a>
                </div>

                <!-- Add Category Card -->
                <div class="w3-card w3-white w3-margin-bottom">
                    <header class="w3-container w3-blue">
                        <h5>Add New Category</h5>
                    </header>

                    <div class="w3-container w3-padding">
                        <form method="POST" class="w3-row-padding">
                            <div class="w3-col m6">
                                <input class="w3-input w3-border"
                                    type="text"
                                    name="category_name"
                                    placeholder="Category name"
                                    required>
                            </div>

                            <div class="w3-col m3 w3-padding-top">
                                <input class="w3-check" type="checkbox" name="status" id="status">
                                <label for="status">Active</label>
                            </div>

                            <div class="w3-col m3">
                                <button name="add"
                                    class="w3-button w3-green w3-right">
                                    Add Category
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Category List Card -->
                <div class="w3-card w3-white">
                    <header class="w3-container w3-dark-grey">
                        <h5>Categories List</h5>
                    </header>

                    <div class="w3-container w3-padding-0">
                        <table class="w3-table w3-striped w3-bordered">
                            <thead>
                                <tr class="w3-light-grey">
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($categories): foreach ($categories as $cat): ?>
                                        <tr>
                                            <td><?= $cat['id'] ?></td>
                                            <td><?= htmlspecialchars($cat['category_name']) ?></td>
                                            <td>
                                                <?php if ($cat['status']): ?>
                                                    <span class="w3-tag w3-green">Active</span>
                                                <?php else: ?>
                                                    <span class="w3-tag w3-red">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $cat['created_at'] ?></td>
                                            <td>
                                                <button onclick="document.getElementById('edit<?= $cat['id'] ?>').style.display='block'"
                                                    class="w3-button w3-small w3-warning">
                                                    Edit
                                                </button>
                                                <a href="?delete=<?= $cat['id'] ?>"
                                                    onclick="return confirm('Delete this category?')"
                                                    class="w3-button w3-small w3-red">
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- W3 Modal -->
                                        <div id="edit<?= $cat['id'] ?>" class="w3-modal">
                                            <div class="w3-modal-content w3-animate-top w3-card-4" style="max-width:500px">

                                                <!-- Header -->
                                                <header class="w3-container w3-amber">
                                                    <span onclick="document.getElementById('edit<?= $cat['id'] ?>').style.display='none'"
                                                        class="w3-button w3-display-topright w3-hover-red">&times;</span>
                                                    <h4>Edit Category</h4>
                                                </header>

                                                <!-- Body -->
                                                <form method="POST" class="w3-container w3-padding">
                                                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">

                                                    <label class="w3-text-grey">Category Name</label>
                                                    <input
                                                        class="w3-input w3-border w3-round w3-margin-bottom"
                                                        type="text"
                                                        name="category_name"
                                                        value="<?= htmlspecialchars($cat['category_name']) ?>"
                                                        required>

                                                    <p class="w3-margin-top">
                                                        <input class="w3-check" type="checkbox" name="status"
                                                            <?= $cat['status'] ? 'checked' : '' ?>>
                                                        <label>Active</label>
                                                    </p>

                                                    <div class="w3-bar w3-margin-top">
                                                        <button type="button"
                                                            onclick="document.getElementById('edit<?= $cat['id'] ?>').style.display='none'"
                                                            class="w3-button w3-light-grey">
                                                            Cancel
                                                        </button>

                                                        <button name="update"
                                                            class="w3-button w3-blue w3-right">
                                                            Save Changes
                                                        </button>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>

                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="5" class="w3-center w3-padding">
                                            No categories found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>