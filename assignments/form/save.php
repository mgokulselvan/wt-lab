<?php
header('Content-Type: application/json');

$submission = [
  'name' => $_POST['name'] ?? '',
  'email' => $_POST['email'] ?? '',
  'phone' => $_POST['phone'] ?? '',
  'college' => $_POST['college'] ?? '',
  'usn' => $_POST['usn'] ?? '',
  'semester' => (int) ($_POST['semester'] ?? 0),
  'interests' => $_POST['interests'] ?? [],
  'experience' => $_POST['experience'] ?? '',
  'github' => $_POST['github'] ?? '',
  'reason' => $_POST['reason'] ?? [],
];

foreach (['name', 'email', 'phone', 'college', 'usn', 'experience', 'reason'] as $requiredField) {
  if ($submission[$requiredField] === '' || $submission['semester'] === 0 || !$submission['interests']) {
    http_response_code(422);
    echo json_encode(['error' => 'Please fill in all required fields.']);
    exit;
  }
}

try {
  require 'db.php';
  $write = new MongoDB\Driver\BulkWrite();
  $write->insert($submission);
  $manager->executeBulkWrite($namespace, $write);
  echo json_encode(['ok' => true]);
} catch (Exception $exception) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not save. Please try again.']);
}
