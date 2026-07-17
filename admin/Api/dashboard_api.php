<?php
/**
 * Dashboard API FMK 224 TV
 * Gestion des catégories, articles et utilisateurs
 */

// Configuration des en-têtes
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Gestion de la requête OPTIONS (pour CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ============================================================
// 1. CONFIGURATION DE LA BASE DE DONNÉES
// ============================================================

// define('DB_HOST', 'localhost');
// define('DB_NAME', 'fmk224tv');
// define('DB_USER', 'root');
// define('DB_PASS', '');

define('DB_HOST', 'localhost');
define('DB_NAME', 'c2827117c_fmk224tv');
define('DB_USER', 'c2827117c');
define('DB_PASS', 'mDaXK2rTpJxq7q2');

// ============================================================
// 2. FONCTIONS DE RÉPONSE API
// ============================================================

function sendResponse($data, $success = true, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

function sendError($message, $statusCode = 400) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => false,
        'error' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

// ============================================================
// 3. CONNEXION À LA BASE DE DONNÉES
// ============================================================

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    sendError('Erreur de connexion à la base de données: ' . $e->getMessage(), 500);
}

// ============================================================
// 4. FONCTIONS CRUD
// ============================================================

// ---- CATÉGORIES ----
function getCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

function createCategory($pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)");
    $stmt->execute([$data['name'], $data['slug'], $data['icon']]);
    return $pdo->lastInsertId();
}

function updateCategory($pdo, $id, $data) {
    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, icon = ? WHERE id = ?");
    $stmt->execute([$data['name'], $data['slug'], $data['icon'], $id]);
    return $stmt->rowCount();
}

function deleteCategory($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}

// ---- ARTICLES ----
function getArticles($pdo) {
    $stmt = $pdo->query("
        SELECT a.*, c.name as category_name 
        FROM articles a 
        LEFT JOIN categories c ON a.category_id = c.id 
        ORDER BY a.created_at DESC
    ");
    return $stmt->fetchAll();
}

function createArticle($pdo, $data) {
    $stmt = $pdo->prepare("
        INSERT INTO articles (title, slug, content, excerpt, category_id, icon, image, date, time_ago, views, location, read_time, is_hero) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['title'],
        $data['slug'],
        $data['content'],
        $data['excerpt'],
        $data['category_id'],
        $data['icon'],
        $data['image'] ?? '',
        $data['date'] ?? date('d F Y'),
        $data['time_ago'] ?? 'Il y a quelques minutes',
        $data['views'] ?? 0,
        $data['location'] ?? 'Guinée',
        $data['read_time'] ?? '3 min de lecture',
        $data['is_hero'] ?? 0
    ]);
    return $pdo->lastInsertId();
}

function updateArticle($pdo, $id, $data) {
    $stmt = $pdo->prepare("
        UPDATE articles SET 
            title = ?, slug = ?, content = ?, excerpt = ?, 
            category_id = ?, icon = ?, image = ?, date = ?, 
            time_ago = ?, views = ?, location = ?, read_time = ?, is_hero = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $data['title'],
        $data['slug'],
        $data['content'],
        $data['excerpt'],
        $data['category_id'],
        $data['icon'],
        $data['image'] ?? '',
        $data['date'] ?? date('d F Y'),
        $data['time_ago'] ?? 'Il y a quelques minutes',
        $data['views'] ?? 0,
        $data['location'] ?? 'Guinée',
        $data['read_time'] ?? '3 min de lecture',
        $data['is_hero'] ?? 0,
        $id
    ]);
    return $stmt->rowCount();
}

function deleteArticle($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}

// ---- UTILISATEURS ----
function getUsers($pdo) {
    $stmt = $pdo->query("SELECT id, username, email, full_name, role, status, created_at FROM users ORDER BY id");
    return $stmt->fetchAll();
}

function createUser($pdo, $data) {
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password, full_name, role, status) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['username'],
        $data['email'],
        $hashedPassword,
        $data['full_name'],
        $data['role'] ?? 'user',
        $data['status'] ?? 'active'
    ]);
    return $pdo->lastInsertId();
}

function updateUser($pdo, $id, $data) {
    $sql = "UPDATE users SET username = ?, email = ?, full_name = ?, role = ?, status = ?";
    $params = [$data['username'], $data['email'], $data['full_name'], $data['role'], $data['status']];
    
    if (!empty($data['password'])) {
        $sql .= ", password = ?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    $sql .= " WHERE id = ?";
    $params[] = $id;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function deleteUser($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}

// ============================================================
// 5. ROUTAGE
// ============================================================

$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    // Récupération des données POST/PUT
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input && $method !== 'GET') {
        $input = $_POST;
    }

    switch ($action) {
        // ---- CATÉGORIES ----
        case 'getCategories':
            sendResponse(getCategories($pdo));
            break;
            
        case 'createCategory':
            if ($method !== 'POST') sendError('Méthode non autorisée', 405);
            if (empty($input['name']) || empty($input['slug'])) {
                sendError('Nom et slug requis', 400);
            }
            $id = createCategory($pdo, $input);
            sendResponse(['id' => $id, 'message' => 'Catégorie créée avec succès']);
            break;
            
        case 'updateCategory':
            if ($method !== 'PUT') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = updateCategory($pdo, $id, $input);
            sendResponse(['updated' => $count, 'message' => 'Catégorie mise à jour']);
            break;
            
        case 'deleteCategory':
            if ($method !== 'DELETE') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = deleteCategory($pdo, $id);
            sendResponse(['deleted' => $count, 'message' => 'Catégorie supprimée']);
            break;

        // ---- ARTICLES ----
        case 'getArticles':
            sendResponse(getArticles($pdo));
            break;
            
        case 'createArticle':
            if ($method !== 'POST') sendError('Méthode non autorisée', 405);
            if (empty($input['title']) || empty($input['content'])) {
                sendError('Titre et contenu requis', 400);
            }
            $id = createArticle($pdo, $input);
            sendResponse(['id' => $id, 'message' => 'Article créé avec succès']);
            break;
            
        case 'updateArticle':
            if ($method !== 'PUT') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = updateArticle($pdo, $id, $input);
            sendResponse(['updated' => $count, 'message' => 'Article mis à jour']);
            break;
            
        case 'deleteArticle':
            if ($method !== 'DELETE') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = deleteArticle($pdo, $id);
            sendResponse(['deleted' => $count, 'message' => 'Article supprimé']);
            break;

        // ---- UTILISATEURS ----
        case 'getUsers':
            sendResponse(getUsers($pdo));
            break;
            
        case 'createUser':
            if ($method !== 'POST') sendError('Méthode non autorisée', 405);
            if (empty($input['username']) || empty($input['email']) || empty($input['password'])) {
                sendError('Username, email et mot de passe requis', 400);
            }
            $id = createUser($pdo, $input);
            sendResponse(['id' => $id, 'message' => 'Utilisateur créé avec succès']);
            break;
            
        case 'updateUser':
            if ($method !== 'PUT') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = updateUser($pdo, $id, $input);
            sendResponse(['updated' => $count, 'message' => 'Utilisateur mis à jour']);
            break;
            
        case 'deleteUser':
            if ($method !== 'DELETE') sendError('Méthode non autorisée', 405);
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) sendError('ID invalide', 400);
            $count = deleteUser($pdo, $id);
            sendResponse(['deleted' => $count, 'message' => 'Utilisateur supprimé']);
            break;

        default:
            sendResponse([
                'message' => 'Dashboard API FMK 224 TV',
                'endpoints' => [
                    'categories' => [
                        'getCategories' => 'GET ?action=getCategories',
                        'createCategory' => 'POST ?action=createCategory',
                        'updateCategory' => 'PUT ?action=updateCategory&id=X',
                        'deleteCategory' => 'DELETE ?action=deleteCategory&id=X'
                    ],
                    'articles' => [
                        'getArticles' => 'GET ?action=getArticles',
                        'createArticle' => 'POST ?action=createArticle',
                        'updateArticle' => 'PUT ?action=updateArticle&id=X',
                        'deleteArticle' => 'DELETE ?action=deleteArticle&id=X'
                    ],
                    'users' => [
                        'getUsers' => 'GET ?action=getUsers',
                        'createUser' => 'POST ?action=createUser',
                        'updateUser' => 'PUT ?action=updateUser&id=X',
                        'deleteUser' => 'DELETE ?action=deleteUser&id=X'
                    ]
                ]
            ]);
            break;
    }

} catch (PDOException $e) {
    sendError('Erreur SQL: ' . $e->getMessage(), 500);
} catch (Exception $e) {
    sendError('Erreur: ' . $e->getMessage(), 500);
}

?>