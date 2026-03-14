<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'login':
            handleLogin();
            break;
        case 'logout':
            handleLogout();
            break;
        case 'check_session':
            handleCheckSession();
            break;
        case 'get_users':
            Security::validateSession();
            getUsers();
            break;
        case 'save_user':
            Security::validateSession();
            saveUser();
            break;
        case 'delete_user':
            Security::validateSession();
            deleteUser();
            break;
        case 'get_orders':
            Security::validateSession();
            getOrders();
            break;
        case 'save_order':
            Security::validateSession();
            saveOrder();
            break;
        case 'delete_order':
            Security::validateSession();
            deleteOrder();
            break;
        case 'get_responses':
            Security::validateSession();
            getResponses();
            break;
        case 'save_response':
            Security::validateSession();
            saveResponse();
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Action not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function handleLogin() {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = Security::sanitize($data['username'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Username and password required']);
        return;
    }
    
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && Security::verifyPassword($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid credentials']);
    }
}

function handleLogout() {
    session_destroy();
    echo json_encode(['success' => true]);
}

function handleCheckSession() {
    if (isset($_SESSION['user_id'])) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, name, username, role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo json_encode([
                'success' => true,
                'user' => $user
            ]);
        } else {
            session_destroy();
            http_response_code(401);
            echo json_encode(['error' => 'Session invalid']);
        }
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Not logged in']);
    }
}

function getUsers() {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT id, name, username, role FROM users ORDER BY name");
    echo json_encode($stmt->fetchAll());
}

function saveUser() {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    $name = Security::sanitize($data['name'] ?? '');
    $username = Security::sanitize($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $role = Security::sanitize($data['role'] ?? 'user');
    
    if (empty($name) || empty($username)) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and username required']);
        return;
    }
    
    $pdo = Database::getConnection();
    
    // Check unique username
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'Username already exists']);
        return;
    }
    
    if ($id) {
        // Update existing user
        $sql = "UPDATE users SET name = ?, username = ?, role = ?";
        $params = [$name, $username, $role];
        
        if (!empty($password)) {
            $sql .= ", password = ?";
            $params[] = Security::hashPassword($password);
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // Create new user
        if (empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Password required for new users']);
            return;
        }
        
        $id = Security::generateId();
        $stmt = $pdo->prepare("INSERT INTO users (id, name, username, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $username, Security::hashPassword($password), $role]);
    }
    
    echo json_encode(['success' => true, 'id' => $id]);
}

function deleteUser() {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'User ID required']);
        return;
    }
    
    if ($id === $_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot delete yourself']);
        return;
    }
    
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true]);
}

function getOrders() {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
}

function saveOrder() {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    $title = Security::sanitize($data['title'] ?? '');
    $description = Security::sanitize($data['desc'] ?? '');
    $startDate = $data['startDate'] ?? '';
    $endDate = $data['endDate'] ?? '';
    $hourly = $data['hourly'] ?? null;
    $travel = $data['travel'] ?? null;
    $meal = $data['meal'] ?? null;
    $free1Label = Security::sanitize($data['free1Label'] ?? '');
    $free1Val = Security::sanitize($data['free1Val'] ?? '');
    $free2Label = Security::sanitize($data['free2Label'] ?? '');
    $free2Val = Security::sanitize($data['free2Val'] ?? '');
    
    if (empty($description) || empty($startDate) || empty($endDate)) {
        http_response_code(400);
        echo json_encode(['error' => 'Description, start date, and end date required']);
        return;
    }
    
    $pdo = Database::getConnection();
    
    if ($id) {
        // Update existing order
        $stmt = $pdo->prepare("UPDATE orders SET title = ?, description = ?, start_date = ?, end_date = ?, hourly = ?, travel = ?, meal = ?, free1_label = ?, free1_val = ?, free2_label = ?, free2_val = ? WHERE id = ?");
        $stmt->execute([$title, $description, $startDate, $endDate, $hourly, $travel, $meal, $free1Label, $free1Val, $free2Label, $free2Val, $id]);
    } else {
        // Create new order
        $id = Security::generateId();
        $stmt = $pdo->prepare("INSERT INTO orders (id, title, description, start_date, end_date, hourly, travel, meal, free1_label, free1_val, free2_label, free2_val) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $title, $description, $startDate, $endDate, $hourly, $travel, $meal, $free1Label, $free1Val, $free2Label, $free2Val]);
    }
    
    echo json_encode(['success' => true, 'id' => $id]);
}

function deleteOrder() {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['error' => 'Order ID required']);
        return;
    }
    
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true]);
}

function getResponses() {
    $pdo = Database::getConnection();
    $stmt = $pdo->query("
        SELECT r.*, u.name as user_name, o.title as order_title 
        FROM responses r 
        JOIN users u ON r.user_id = u.id 
        JOIN orders o ON r.order_id = o.id 
        ORDER BY r.created_at DESC
    ");
    echo json_encode($stmt->fetchAll());
}

function saveResponse() {
    $data = json_decode(file_get_contents('php://input'), true);
    $orderId = $data['order_id'] ?? '';
    $response = Security::sanitize($data['response'] ?? '');
    $date = date('Y-m-d');
    
    if (empty($orderId) || empty($response)) {
        http_response_code(400);
        echo json_encode(['error' => 'Order ID and response required']);
        return;
    }
    
    if (!in_array($response, ['yes', 'maybe', 'no'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid response']);
        return;
    }
    
    $pdo = Database::getConnection();
    
    // Check if response already exists
    $stmt = $pdo->prepare("SELECT id FROM responses WHERE user_id = ? AND order_id = ?");
    $stmt->execute([$_SESSION['user_id'], $orderId]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update existing response
        $stmt = $pdo->prepare("UPDATE responses SET response = ?, date = ? WHERE user_id = ? AND order_id = ?");
        $stmt->execute([$response, $date, $_SESSION['user_id'], $orderId]);
    } else {
        // Create new response
        $id = Security::generateId();
        $stmt = $pdo->prepare("INSERT INTO responses (id, user_id, order_id, response, date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $_SESSION['user_id'], $orderId, $response, $date]);
    }
    
    echo json_encode(['success' => true]);
}
?>
