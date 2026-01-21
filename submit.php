<?php
// Database connection
$host = "localhost";
$dbname = "jobportal";
$username = "root";
$password = "password";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Database Connection Failed: " . $e->getMessage() . "</div>");
}

// Include Bootstrap
echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';

// Container start
echo '<div class="container mt-5">';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    // Handle CV upload
    $cvDir = "uploads/cv/";
    if (!is_dir($cvDir)) {
        mkdir($cvDir, 0777, true);
    }

    $cvName = time() . "_" . basename($_FILES["cv"]["name"]);
    $cvPath = $cvDir . $cvName;

    if (move_uploaded_file($_FILES["cv"]["tmp_name"], $cvPath)) {
        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO job_applications (name, phone, cv) VALUES (:name, :phone, :cv)");
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':cv' => $cvName
        ]);

        // Success alert
        echo "<div class='alert alert-success'>✅ Application Submitted Successfully!</div>";

        // Display submitted details in Bootstrap card
        echo "
        <div class='card shadow mt-3'>
            <div class='card-header bg-primary text-white'>
                Submitted Details
            </div>
            <div class='card-body'>
                <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
                <p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>
                <p><strong>CV:</strong> <a class='btn btn-sm btn-outline-success' href='" . htmlspecialchars($cvPath) . "' target='_blank'>📄 Download CV</a></p>
            </div>
        </div>
        ";
    } else {
        echo "<div class='alert alert-danger'>❌ Failed to upload CV!</div>";
    }
}

// Back button
echo "<a href='category.php' class='btn btn-secondary mt-4'>← Back to Category</a>";

// Container end
echo '</div>';
?>
