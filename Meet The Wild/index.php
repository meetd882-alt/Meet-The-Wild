<?php
session_start();
$conn = new mysqli("localhost","root","","meet_wild");
if($conn->connect_error) die("DB Connection failed");

$parks = $conn->query("SELECT * FROM parks");
$hero_pics = $conn->query("SELECT filename FROM pictures ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Meet The Wild</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="js/script.js" defer></script>
</head>
<body>
<header>
    <h1>Meet The Wild</h1>
    <div id="hero-slideshow">
        <?php while($row = $hero_pics->fetch_assoc()): ?>
            <img src="images/<?php echo $row['filename']; ?>" class="hero-slide">
        <?php endwhile; ?>
    </div>
</header>

<main>
    <div class="parks-list">
        <?php while($park = $parks->fetch_assoc()): ?>
            <div class="park">
                <a href="park.php?id=<?php echo $park['id']; ?>">
                    <img src="images/<?php echo $park['cover_image'] ?: 'default.jpg'; ?>" class="park-cover" alt="<?php echo $park['name']; ?>">
                    <h2><?php echo $park['name']; ?></h2>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<footer>
    <p>@meet._.photography</p>
</footer>

<div id="admin-login-footer">
    <form action="login.php" method="POST">
        <input type="password" name="password" placeholder="Admin Password">
        <input type="submit" value="Login">
    </form>
</div>

<script>
let refreshCount = parseInt(localStorage.getItem('refreshCount')||0);
refreshCount++;
localStorage.setItem('refreshCount', refreshCount);
const adminDiv = document.getElementById('admin-login-footer');
if(refreshCount >= 3){
    adminDiv.style.display = 'block';
}else{
    adminDiv.style.display = 'none';
}
</script>
</body>
</html>
