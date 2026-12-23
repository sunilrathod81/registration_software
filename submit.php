<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$labels = [
    'name' => 'Full name', 'email' => 'Email', 'phone' => 'Mobile', 'dob' => 'Date of birth',
    'gender' => 'Gender', 'branch' => 'Branch', 'semester' => 'Semester', 'address' => 'Address'
];
$data = [];
$errors = [];

foreach ($labels as $key => $label) {
    $value = $_POST[$key] ?? '';
    $data[$key] = is_string($value) ? trim($value) : '';
    if ($data[$key] === '') $errors[] = "$label is required.";
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
if (!preg_match('/^[0-9]{10}$/', $data['phone'])) $errors[] = 'Mobile must be 10 digits.';
if (!preg_match('/^[1-8]$/', $data['semester'])) $errors[] = 'Semester must be 1 to 8.';

if ($errors) {
    http_response_code(422);
    foreach (array_unique($errors) as $e) {
        echo '<p class="error">' . htmlspecialchars($e) . '</p>';
    }
    exit;
}

echo '<h2>Registration successful</h2><table>';
foreach ($labels as $key => $label) {
    echo "<tr><th>$label</th><td>" . htmlspecialchars($data[$key]) . '</td></tr>';
}
echo '</table>';