<?php
session_start();
$conn = new mysqli("localhost","root","","meet_wild");
$id = intval($_GET['id']);
$park = $conn->query("SELECT * FROM parks WHERE id=$id")->fetch_assoc();
$visits = $conn->query("SELECT * FROM visits WHERE park_id=$id ORDER BY visit_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $park['name']; ?> - Meet The Wild</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<h1><?php echo $park['name']; ?></h1>

<div class="visit-icons">
    <?php while($visit = $visits->fetch_assoc()): ?>
        <a href="visit.php?id=<?php echo $visit['id']; ?>" class="visit-icon" title="<?php echo $visit['visit_date']; ?>">
            <i class="fas <?php echo $visit['icon']; ?>"></i>
        </a>
    <?php endwhile; ?>
</div>

<a href="index.php" class="back-home">Back to Home</a>
</body>
</html>
