<?php
session_start();
$conn = new mysqli("localhost","root","","meet_wild");
$id = intval($_GET['id']);
$visit = $conn->query("SELECT * FROM visits WHERE id=$id")->fetch_assoc();
$pictures = $conn->query("SELECT * FROM pictures WHERE visit_id=$id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Visit <?php echo $visit['visit_date']; ?> - Meet The Wild</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Visit Date: <?php echo $visit['visit_date']; ?></h1>

<?php while($pic = $pictures->fetch_assoc()): ?>
    <div class="pic-block">
        <img src="images/<?php echo $pic['filename']; ?>" alt="photo">
        <p><?php echo $pic['description']; ?></p>
        <p><?php echo $pic['camera_settings']; ?></p>
    </div>
<?php endwhile; ?>

<a href="index.php" class="back-home">Back to Home</a>
</body>
</html>
