<?php
header('Content-Type: application/json; charset=utf-8');

// Simple sanitization helpers
function get_post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function sanitize_text($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$firstName = sanitize_text(get_post('firstName'));
$lastName = sanitize_text(get_post('lastName'));
$email = sanitize_text(get_post('email'));
$phone = sanitize_text(get_post('phone'));
$dob = sanitize_text(get_post('dob'));
$gender = sanitize_text(get_post('gender'));
$address = sanitize_text(get_post('address'));
$course = sanitize_text(get_post('course'));
$interests = [];
if (isset($_POST['interests']) && is_array($_POST['interests'])) {
    foreach ($_POST['interests'] as $i) {
        $interests[] = sanitize_text($i);
    }
}

$errors = [];
if ($firstName === '') $errors[] = 'First name is required.';
if ($lastName === '') $errors[] = 'Last name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$data = [
    'firstName' => $firstName,
    'lastName' => $lastName,
    'email' => $email,
    'phone' => $phone,
    'dob' => $dob,
    'gender' => $gender,
    'address' => $address,
    'course' => $course,
    'interests' => $interests,
];

// In a real app we'd persist to DB. Here we just return the sanitized data.
echo json_encode(['success' => true, 'data' => $data]);
