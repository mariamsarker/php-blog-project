<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}
?>

<h2>Welcome, <?php echo $_SESSION['user_name']; ?> 🎉</h2>
<?php
include(__DIR__ . "/config/db.php");

$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<h3>" . $row['title'] . "</h3>";
    echo "<p>" . $row['content'] . "</p>";
    echo "<hr>";
}
?>
<a href="posts/create.php">Create Post</a>
<a href="auth/logout.php">Logout</a>