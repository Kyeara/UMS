<?php
header('Content-Type: application/json');
session_start();

// Database connection - TODO: move to separate config file
$host = 'localhost';
$dbname = 'user_management';
$username = 'root';
$password = ''; // TODO: use environment variables in production

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // TODO: log this error properly
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$action = $_GET['action'] ?? '';

switch($action) {
    case 'login':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'] ?? '';
            $password = $data['password'] ?? '';
            
            if(empty($username) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Please enter both fields']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                echo json_encode(['success' => true, 'message' => 'Login successful', 'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'firstname' => $user['firstname'],
                    'lastname' => $user['lastname'],
                    'is_admin' => $user['is_admin']
                ]]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Wrong username or password']);
            }
        }
        break;
        
    case 'register':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'] ?? '';
            $firstname = $data['firstname'] ?? '';
            $lastname = $data['lastname'] ?? '';
            $password = $data['password'] ?? '';
            $confirm_password = $data['confirm_password'] ?? '';
            
            if(empty($username) || empty($firstname) || empty($lastname) || empty($password) || empty($confirm_password)) {
                echo json_encode(['success' => false, 'message' => 'All fields required']);
                exit;
            }
            
            if(strlen($password) < 8) {
                echo json_encode(['success' => false, 'message' => 'Password too short']);
                exit;
            }
            
            if($password !== $confirm_password) {
                echo json_encode(['success' => false, 'message' => 'Passwords dont match']);
                exit;
            }
            
            // Check username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Username taken']);
                exit;
            }
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password) VALUES (?, ?, ?, ?)");
            
            if($stmt->execute([$username, $firstname, $lastname, $hashed_password])) {
                echo json_encode(['success' => true, 'message' => 'Registration successful']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration failed']);
            }
        }
        break;
        
    case 'get_user_info':
        if($_SERVER['REQUEST_METHOD'] === 'GET') {
            if(!isset($_SESSION['user_id'])) {
                echo json_encode(['success' => false, 'message' => 'Not authenticated']);
                exit;
            }
            
            $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, date_added FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user) {
                echo json_encode(['success' => true, 'user' => $user]);
            } else {
                echo json_encode(['success' => false, 'message' => 'User not found']);
            }
        }
        break;
        
    case 'get_users':
        if($_SERVER['REQUEST_METHOD'] === 'GET') {
            if(!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $search = $_GET['search'] ?? '';
            $query = "SELECT id, username, firstname, lastname, is_admin, date_added FROM users";
            $params = [];
            
            if(!empty($search)) {
                $query .= " WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ?";
                $searchTerm = "%$search%";
                $params = [$searchTerm, $searchTerm, $searchTerm];
            }
            
            $query .= " ORDER BY date_added DESC";
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'users' => $users]);
        }
        break;
        
    case 'add_user':
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized']);
                exit;
            }
            
            $data = json_decode(file_get_contents('php://input'), true);
            $username = $data['username'] ?? '';
            $firstname = $data['firstname'] ?? '';
            $lastname = $data['lastname'] ?? '';
            $password = $data['password'] ?? '';
            $is_admin = $data['is_admin'] ?? false;
            
            if(empty($username) || empty($firstname) || empty($lastname) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'All fields required']);
                exit;
            }
            
            if(strlen($password) < 8) {
                echo json_encode(['success' => false, 'message' => 'Password too short']);
                exit;
            }
            
            // Check username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Username taken']);
                exit;
            }
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)");
            
            if($stmt->execute([$username, $firstname, $lastname, $hashed_password, $is_admin])) {
                echo json_encode(['success' => true, 'message' => 'User added']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add user']);
            }
        }
        break;
        
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out']);
        break;
        
    case 'check_auth':
        if(isset($_SESSION['user_id'])) {
            echo json_encode(['success' => true, 'user' => [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'is_admin' => $_SESSION['is_admin']
            ]]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
