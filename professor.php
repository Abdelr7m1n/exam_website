<?php
include "db.php";

if (!isset($_SESSION['u']) || $_SESSION['role'] != 'professor') {
    header('location:login.php');
    exit;
}

if (isset($_POST['add'])) {
    $q  = mysqli_real_escape_string($con, $_POST['question']);
    $a  = mysqli_real_escape_string($con, $_POST['a']);
    $b  = mysqli_real_escape_string($con, $_POST['b']);
    $c  = mysqli_real_escape_string($con, $_POST['c']);
    $d  = mysqli_real_escape_string($con, $_POST['d']);
    $ok = $_POST['correct'];
    $sql = "insert into questions(question,a,b,c,d,correct) values('$q','$a','$b','$c','$d','$ok')";
    mysqli_query($con, $sql);
}

if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    mysqli_query($con, "delete from questions where id=$id");
}

$questions = mysqli_query($con, "select * from questions order by id");
$results   = mysqli_query($con, "select users.name, results.score, results.total, results.taken_at
                                 from results join users on users.id = results.student_id
                                 order by results.id desc");
?>







<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Professor Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="top">
    <span>Professor: <?php echo htmlspecialchars($_SESSION['name']); ?></span>
    <a href="logout.php">Log out</a>
  </div>

  <div class="page">
    <h1>Make the exam</h1>

    <div class="card">
      <h2>Add a question</h2>
      <form method="post">
        <label>Question</label>
        <input type="text" name="question" required>
        <label>Answer A</label>
        <input type="text" name="a" required>
        <label>Answer B</label>
        <input type="text" name="b" required>
        <label>Answer C</label>
        <input type="text" name="c" required>
        <label>Answer D</label>
        <input type="text" name="d" required>
        <label>Correct answer</label>
        <select name="correct">
          <option value="a">A</option>
          <option value="b">B</option>
          <option value="c">C</option>
          <option value="d">D</option>
        </select>
        <button type="submit" name="add">Add question</button>
      </form>
    </div>

    <div class="card">
      <h2>Questions in the exam</h2>
      <?php if (mysqli_num_rows($questions) == 0) echo "<p>No questions yet. Add the first one above.</p>"; ?>
      <?php $n = 1; while ($row = mysqli_fetch_assoc($questions)) { ?>
        <div class="question">
          <p><b><?php echo $n++; ?>. <?php echo htmlspecialchars($row['question']); ?></b></p>
          <p>A) <?php echo htmlspecialchars($row['a']); ?><br>
             B) <?php echo htmlspecialchars($row['b']); ?><br>
             C) <?php echo htmlspecialchars($row['c']); ?><br>
             D) <?php echo htmlspecialchars($row['d']); ?></p>
          <p class="small">Correct answer: <?php echo strtoupper($row['correct']); ?></p>
          <form method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit" name="delete" class="danger">Delete</button>
          </form>
        </div>
      <?php } ?>
    </div>

    <div class="card">
      <h2>Student results</h2>
      <?php if (mysqli_num_rows($results) == 0) echo "<p>No student has taken the exam yet.</p>"; else { ?>
      <table>
        <tr><th>Student</th><th>Score</th><th>Date</th></tr>
        <?php while ($r = mysqli_fetch_assoc($results)) { ?>
          <tr>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo $r['score'] . " / " . $r['total']; ?></td>
            <td><?php echo $r['taken_at']; ?></td>
          </tr>
        <?php } ?>
      </table>
      <?php } ?>
    </div>
  </div>
</body>
</html>
