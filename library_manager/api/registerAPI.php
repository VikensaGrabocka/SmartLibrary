<?php
require_once '../database.php'; 
header('Content-Type: application/json');

$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$birthdate = trim($_POST['birthdate']);
$phone = trim($_POST['phone']);
$street = trim($_POST['street']);
$city = trim($_POST['city']);
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

//Input validation
if (!$username || !$email || !$phone || !$password || !$firstname || !$lastname || !$birthdate || !$street || !$city) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit;
}

$today = new DateTime();
$dateOfBirth = new DateTime($birthdate);
$yearToday = (int) $today ->format('Y');
$birthYear = (int) $dateOfBirth ->format('Y');

if($dateOfBirth > $today){
     echo json_encode(['success' => false, 'message' => 'Birthdate must be in the past']);
}

if(($yearToday - $birthYear) < 6){
     echo json_encode (['success' => false, 'message' => 'You should be at least 6 years old to create an account!']);
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->execute([ $username, $email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Username or email already exists.']);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, email, phone, password, name, surname, birth_date, street, city) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$success = $stmt->execute([$username, $email, $phone, $hashedPassword, $firstname , $lastname, $birthdate, $street, $city]);

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Signup successful. You can now log in.']);
    $user_id = $pdo->lastInsertId();
    session_start();
    $_SESSION['user_id'] = $user_id;
} else {
    echo json_encode(['success' => false, 'message' => 'Signup failed.']);
}
       
?>
