<?php
$interests = ['Web Development', 'AI/ML', 'Cybersecurity', 'App Development'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
?>
<!doctype html>
<html lang="en">
<head>
  <title>Tech Club Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="index.php">Tech Club</a>
  </header>

  <main>
    <h1>Join the Tech Club</h1>
    <p id="msg"></p>

    <form novalidate>
      <label>Full Name *<input name="name" required></label>
      <label>Email Address *<input name="email" type="email" required></label>
      <label>Phone Number *<input name="phone" type="tel" required></label>
      <label>College Name *<input name="college" required></label>
      <label>USN / Student ID *<input name="usn" required></label>

      <label>Current Semester *
        <select name="semester" required>
          <option value="">Select semester</option>
          <?php for ($sem = 1; $sem <= 8; $sem++) echo "<option>$sem</option>"; ?>
        </select>
      </label>

      <p>Areas of Interest *<br>
        <?php foreach ($interests as $interest): ?>
          <label><input type="checkbox" name="interests[]" value="<?= $interest ?>"> <?= $interest ?></label><br>
        <?php endforeach; ?>
      </p>

      <p>Programming Experience *<br>
        <?php foreach ($levels as $level): ?>
          <label><input type="radio" name="experience" value="<?= $level ?>"> <?= $level ?></label><br>
        <?php endforeach; ?>
      </p>

      <label>GitHub Profile<input name="github" type="url"></label>
      <label>Why do you want to join the club? *<textarea name="reason" required></textarea></label>

      <button>Submit</button>
      <button type="reset">Reset</button>
    </form>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
