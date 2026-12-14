<?php
header('Content-Type: application/json');

function postField($key) {
  return trim($_POST[$key] ?? '');
}

$submission = [
  'name' => postField('name'),
  'email' => postField('email'),
  'phone' => postField('phone'),
  'college' => postField('college'),
  'usn' => postField('usn'),
  'semester' => (int) postField('semester'),
  'interests' => array_map('trim', $_POST['interests'] ?? []),
  'experience' => postField('experience'),
  'github' => postField('github'),
  'reason' => postField('reason'),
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
  // BulkWrite is the driver's write object; here it holds just one insert.
  $write = new MongoDB\Driver\BulkWrite();
  $write->insert($submission);
  $manager->executeBulkWrite($namespace, $write);
  echo json_encode(['ok' => true]);
} catch (Exception $exception) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not save. Please try again.']);
}
