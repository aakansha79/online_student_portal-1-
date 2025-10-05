<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
include 'db.php';

// Fetch notes
$notes_sql = "SELECT * FROM notes";
$notes_result = $conn->query($notes_sql);

// Fetch announcements
$ann_sql = "SELECT * FROM announcements";
$ann_result = $conn->query($ann_sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Portal</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <h1>Welcome <?php echo $_SESSION['username']; ?></h1>
  <a href="logout.php">Logout</a>
</header>

<main>
<section>
<h2>Notes</h2>
<ul>
<?php while($row = $notes_result->fetch_assoc()): ?>
<li><a href="<?php echo $row['link']; ?>"><?php echo $row['title']; ?></a></li>
<?php endwhile; ?>
</ul>

<form method="POST" action="add_note.php">
<input type="text" name="title" placeholder="Note Title" required>
<input type="text" name="link" placeholder="Note Link" required>
<button type="submit">Add Note</button>
</form>
</section>

<section>
<h2>Announcements</h2>
<ul>
<?php while($row = $ann_result->fetch_assoc()): ?>
<li><?php echo $row['message']; ?></li>
<?php endwhile; ?>
</ul>

<form method="POST" action="add_announcement.php">
<input type="text" name="message" placeholder="Announcement Message" required>
<button type="submit">Add Announcement</button>
</form>
</section>
</main>
</body>
</html>
