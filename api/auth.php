<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/config.php';

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents('php://input'), true);
$db = getDB();

/* ================= REGISTER ================= */
if ($action === 'register') {

    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (!$name || !$email || !$password) {
        echo json_encode(['success'=>false,'error'=>'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success'=>false,'error'=>'Invalid email']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['success'=>false,'error'=>'Password must be 6+ chars']);
        exit;
    }

    $stmt = $db->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        echo json_encode(['success'=>false,'error'=>'Email already exists']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->execute([$name,$email,$hash]);

    $_SESSION['user'] = [
        'id'=>$db->lastInsertId(),
        'name'=>$name,
        'email'=>$email
    ];

    echo json_encode(['success'=>true,'name'=>$name]);
    exit;
}

/* ================= LOGIN ================= */
elseif ($action === 'login') {

    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (!$email || !$password) {
        echo json_encode(['success'=>false,'error'=>'Email & password required']);
        exit;
    }

    $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success'=>false,'error'=>'Invalid credentials']);
        exit;
    }

    $_SESSION['user'] = [
        'id'=>$user['id'],
        'name'=>$user['name'],
        'email'=>$user['email']
    ];

    echo json_encode(['success'=>true,'name'=>$user['name']]);
    exit;
}

/* ================= LOGOUT ================= */
elseif ($action === 'logout') {
    session_destroy();
    echo json_encode(['success'=>true]);
    exit;
}

/* ================= STATUS ================= */
elseif ($action === 'status') {
    if (isset($_SESSION['user'])) {
        echo json_encode(['success'=>true,'loggedIn'=>true,'user'=>$_SESSION['user']]);
    } else {
        echo json_encode(['success'=>true,'loggedIn'=>false]);
    }
    exit;
}

/* ================= ERROR ================= */
echo json_encode(['success'=>false,'error'=>'Invalid request']);