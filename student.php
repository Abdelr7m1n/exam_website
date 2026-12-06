<?php
include "db.php";

if (!isset($_SESSION['u']) || $_SESSION['role'] != 'student') {
    header('location:login.php');
    exit;
}

$questions = mysqli_query($con, "select * from questions order by id");
$total     = mysqli_num_rows($questions);
$score     = null;

if (isset($_POST['submit_exam']) && $total > 0) {
    $score = 0;
    while ($row = mysqli_fetch_assoc($questions)) {
        $field = "q" . $row['id'];
        if (isset($_POST[$field]) && $_POST[$field] == $row['correct']) {
            $score++;
        }
    }
    $sid = (int)$_SESSION['id'];
    mysqli_query($con, "insert into results(student_id,score,total) values($sid,$score,$total)");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="top">
    <span>Student: <?php echo htmlspecialchars($_SESSION['name']); ?></span>
    <a href="logout.php">Log out</a>
  </div>

  <div class="page">
    <h1>Exam</h1>

    <?php if ($score !== null) { ?>

      <div class="card">
        <h2>Your result</h2>
        <p class="big"><?php echo $score . " / " . $total; ?></p>
        <p>Your score has been saved. <a href="student.php">Back</a></p>
      </div>

    <?php } elseif ($total == 0) { ?>

      <div class="card"><p>The professor has not added any questions yet. Check back later.</p></div>

    <?php } else { ?>

      <form method="post">
        <?php $n = 1; while ($row = mysqli_fetch_assoc($questions)) { $name = "q" . $row['id']; ?>
          <div class="card">
            <p><b><?php echo $n++; ?>. <?php echo htmlspecialchars($row['question']); ?></b></p>
            <label class="choice"><input type="radio" name="<?php echo $name; ?>" value="a" required> <?php echo htmlspecialchars($row['a']); ?></label>
            <label class="choice"><input type="radio" name="<?php echo $name; ?>" value="b"> <?php echo htmlspecialchars($row['b']); ?></label>
            <label class="choice"><input type="radio" name="<?php echo $name; ?>" value="c"> <?php echo htmlspecialchars($row['c']); ?></label>
            <label class="choice"><input type="radio" name="<?php echo $name; ?>" value="d"> <?php echo htmlspecialchars($row['d']); ?></label>
          </div>
        <?php } ?>
        <button type="submit" name="submit_exam">Submit exam</button>
      </form>

    <?php } ?>
  </div>
</body>
</html>
