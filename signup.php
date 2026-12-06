<?php
include "db.php";
$msg = "";

if (isset($_POST['signup'])) {

    $name  = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $role  = $_POST['role'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);



    if ($role != 'professor' && $role != 'student') {

        $msg = "Invalid role.";
        
    } elseif ($role == 'professor' && $_POST['code'] != $professor_code) {
        $msg = "Wrong professor code.";
    } else {
        $check = mysqli_query($con, "select id from users where email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "This email is already registered.";
        } else {
            $sql = "insert into users(name,email,password,role) values('$name','$email','$pass','$role')";
            mysqli_query($con, $sql);
            header('location:login.php?ok=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign up - Exam Site</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="box">
    <h1>Exam Site</h1>
    <h2>Create an account</h2>

    <?php if ($msg != "") echo "<p class='error'>$msg</p>"; ?>

    <form method="post">
      <label>Full name</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <label>I am a</label>
      <select name="role">
        <option value="student">Student</option>
        <option value="professor">Professor</option>
      </select>
      <label>Professor code (professors only)</label>
      <input type="text" name="code">
      <button type="submit" name="signup">Sign up</button>
    </form>

    <p class="small">Already registered? <a href="login.php">Log in</a></p>
  </div>
</body>
</html>
