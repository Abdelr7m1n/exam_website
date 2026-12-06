<?php
include "db.php";
$msg = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $sql   = "select * from users where email='$email'";
    $res   = mysqli_query($con, $sql);
    $row   = mysqli_fetch_assoc($res);

    if ($row && password_verify($_POST['password'], $row['password'])) {
        $_SESSION['u']    = $row['email'];
        $_SESSION['id']   = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == 'professor') { header('location:professor.php'); }
        else                             { header('location:student.php'); }
        exit;
    } else {
        $msg = "Wrong email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Exam Site</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="box">
    <h1>Exam Site</h1>
    <h2>Log in</h2>

    <?php if (isset($_GET['ok'])) echo "<p class='ok'>Account created. Please log in.</p>"; ?>
    <?php if ($msg != "") echo "<p class='error'>$msg</p>"; ?>

    <form method="post">
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit" name="login">Log in</button>
    </form>

    <p class="small">No account? <a href="signup.php">Sign up</a></p>
  </div>
</body>
</html>
