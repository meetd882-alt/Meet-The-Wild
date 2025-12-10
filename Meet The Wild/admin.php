<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: index.php"); exit; }
$conn = new mysqli("localhost","root","","meet_wild");

// Handle adding park
if(isset($_POST['add_park'])){
    $name = $_POST['park_name'];
    $cover = $_FILES['cover_image']['name'];
    move_uploaded_file($_FILES['cover_image']['tmp_name'], "images/".$cover);
    $conn->query("INSERT INTO parks(name, cover_image) VALUES('$name','$cover')");
}

// Handle adding visit
if(isset($_POST['add_visit'])){
    $park_id = $_POST['park_id'];
    $date = $_POST['visit_date'];
    $icon = $_POST['icon'];
    $conn->query("INSERT INTO visits(park_id, visit_date, icon) VALUES($park_id,'$date','$icon')");
}

// Handle adding picture
if(isset($_POST['add_pic'])){
    $visit_id = $_POST['visit_id'];
    $desc = $_POST['description'];
    $cam = $_POST['camera_settings'];
    $file = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "images/".$file);
    $conn->query("INSERT INTO pictures(visit_id, filename, description, camera_settings) VALUES($visit_id,'$file','$desc','$cam')");
}

$parks = $conn->query("SELECT * FROM parks");
$visits = $conn->query("SELECT * FROM visits");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Meet The Wild</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Admin Panel</h1>
<a href="logout.php">Logout</a>

<h2>Add Park</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="park_name" placeholder="Park Name" required>
    <input type="file" name="cover_image" required>
    <input type="submit" name="add_park" value="Add Park">
</form>

<h2>Add Visit</h2>
<form method="POST">
    <select name="park_id" required>
        <?php while($p = $parks->fetch_assoc()): ?>
            <option value="<?php echo $p['id']; ?>"><?php echo $p['name']; ?></option>
        <?php endwhile; ?>
    </select>
    <input type="date" name="visit_date" required>
    <input type="text" name="icon" placeholder="FontAwesome icon e.g. fa-tree">
    <input type="submit" name="add_visit" value="Add Visit">
</form>

<h2>Add Picture</h2>
<form method="POST" enctype="multipart/form-data">
    <select name="visit_id" required>
        <?php
        $visits = $conn->query("SELECT visits.id, visits.visit_date, parks.name AS park_name FROM visits JOIN parks ON visits.park_id=parks.id");
        while($v = $visits->fetch_assoc()):
        ?>
            <option value="<?php echo $v['id']; ?>"><?php echo $v['park_name']." - ".$v['visit_date']; ?></option>
        <?php endwhile; ?>
    </select>
    <input type="file" name="image" required>
    <input type="text" name="description" placeholder="Description">
    <input type="text" name="camera_settings" placeholder="Camera Settings">
    <input type="submit" name="add_pic" value="Add Picture">
</form>
</body>
</html>
