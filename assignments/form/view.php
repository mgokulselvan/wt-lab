<?php
require 'db.php';

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$one = isset($_GET['id']);

try {
  $query = $one
    ? new MongoDB\Driver\Query(['_id' => new MongoDB\BSON\ObjectId($_GET['id'])])
    : new MongoDB\Driver\Query([], ['sort' => ['_id' => -1]]);
  $docs = $manager->executeQuery($namespace, $query)->toArray();
} catch (Exception $ex) {
  $docs = [];
}

$s = $one ? ($docs[0] ?? null) : null;
?>
<!doctype html>
<html lang="en">
<head>
  <title>Submissions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="view.php">Tech Club</a>
    <nav><a href="http://localhost:8080/">Register</a></nav>
  </header>

  <main>
    <?php if ($one && $s): ?>
      <h1><?= e($s->name) ?></h1>
      <p><strong>Full Name</strong><?= e($s->name) ?></p>
      <p><strong>Email</strong><?= e($s->email) ?></p>
      <p><strong>Phone</strong><?= e($s->phone) ?></p>
      <p><strong>College</strong><?= e($s->college) ?></p>
      <p><strong>USN / Student ID</strong><?= e($s->usn) ?></p>
      <p><strong>Semester</strong><?= e($s->semester) ?></p>
      <p><strong>Interests</strong><?= e(implode(', ', (array) $s->interests)) ?></p>
      <p><strong>Experience</strong><?= e($s->experience) ?></p>
      <p><strong>GitHub</strong><?php if ($s->github): ?><a href="<?= e($s->github) ?>" target="_blank" rel="noopener"><?= e($s->github) ?></a><?php else: ?>Not provided<?php endif; ?></p>
      <p><strong>Why join</strong><?= e($s->reason) ?></p>
      <p><a href="view.php">All submissions</a></p>
    <?php elseif ($one): ?>
      <h1>Submission not found</h1>
      <p><a href="view.php">All submissions</a></p>
    <?php elseif (!$docs): ?>
      <h1>Submissions</h1>
      <p>No submissions yet.</p>
    <?php else: ?>
      <h1>Submissions</h1>
      <ul>
        <?php foreach ($docs as $s): ?>
          <li><a href="view.php?id=<?= e($s->_id) ?>"><?= e($s->name) ?></a> -- <?= e($s->email) ?> | Semester <?= e($s->semester) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>
</body>
</html>
