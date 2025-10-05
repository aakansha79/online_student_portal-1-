<?php
session_start();
include 'db.php';

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if($row['password'] == $password){
            $_SESSION['username'] = $username;
            header("Location: index.php");
        } else {
            $error = "Wrong password!";
        }
    } else {
        $sql = "INSERT INTO users(username,password) VALUES('$username','$password')";
        if($conn->query($sql) === TRUE){
            $_SESSION['username'] = $username;
            header("Location: index.php");
        } else {
            $error = "Error creating account!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login/Register</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="login-box">
<h2>Login / Register</h2>
<form method="POST">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button type="submit" name="submit">Submit</button>
</form>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</div>
</body>
</html>
