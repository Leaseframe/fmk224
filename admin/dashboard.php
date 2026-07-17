<?php
/**
 * Dashboard FMK 224 TV
 * Gestion des droits par rôle : Admin, Editor, User
 */

session_start();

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
// 2. GESTION DE L'AUTHENTIFICATION
// ============================================================

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Vérifier le rôle de l'utilisateur
function hasRole($role) {
    if (!isLoggedIn()) return false;
    return $_SESSION['role'] === $role;
}

// Vérifier si l'utilisateur a au moins le rôle requis
function hasMinRole($minRole) {
    if (!isLoggedIn()) return false;
    $roles = ['user' => 0, 'editor' => 1, 'admin' => 2];
    return $roles[$_SESSION['role']] >= $roles[$minRole];
}

// Rediriger vers la page de connexion si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

// Rediriger si le rôle n'est pas suffisant
function requireRole($minRole) {
    requireLogin();
    if (!hasMinRole($minRole)) {
        header('Location: dashboard.php?error=permission_denied');
        exit();
    }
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
    die('Erreur de connexion à la base de données: ' . $e->getMessage());
}

// ============================================================
// 4. RÉCUPÉRATION DES DONNÉES UTILISATEUR
// ============================================================

$currentUser = null;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT id, username, email, full_name, role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $currentUser = $stmt->fetch();
}

// ============================================================
// 5. DÉTERMINATION DES PERMISSIONS
// ============================================================

$isAdmin = hasRole('admin');
$isEditor = hasRole('editor');
$isUser = hasRole('user');

// Permissions
$canManageUsers = $isAdmin;
$canManageCategories = $isAdmin;
$canManageArticles = $isAdmin || $isEditor;
$canCreateArticle = $isAdmin || $isEditor;
$canEditArticle = $isAdmin || $isEditor;
$canDeleteArticle = $isAdmin || $isEditor;
$canViewArticles = true; // Tout le monde peut voir

// Permissions pour Galerie et Vidéos
$canManageMedia = true; // Tout le monde peut ajouter et modifier
$canDeleteMedia = $isAdmin; // Seul l'admin peut supprimer

// ============================================================
// 6. TRAITEMENT DES ACTIONS
// ============================================================

// Récupérer l'action
$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];

// Rediriger vers la page de déconnexion
if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Récupérer les données JSON pour les requêtes AJAX
$input = json_decode(file_get_contents('php://input'), true);
if (!$input && $method === 'POST') {
    $input = $_POST;
}

// Traitement des actions API
if ($action === 'api') {
    // Vérifier l'authentification pour toutes les actions API
    requireLogin();
    
    $apiAction = isset($_GET['api_action']) ? $_GET['api_action'] : '';
    $response = ['success' => false, 'error' => 'Action non autorisée'];
    
    try {
        switch ($apiAction) {
            // ===== CATÉGORIES =====
            case 'getCategories':
                if ($canManageCategories || $canManageArticles) {
                    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
                    $response = ['success' => true, 'data' => $stmt->fetchAll()];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'createCategory':
                if ($canManageCategories) {
                    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)");
                    $stmt->execute([$input['name'], $input['slug'], $input['icon']]);
                    $response = ['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'message' => 'Catégorie créée']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'updateCategory':
                if ($canManageCategories) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, icon = ? WHERE id = ?");
                    $stmt->execute([$input['name'], $input['slug'], $input['icon'], $id]);
                    $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Catégorie mise à jour']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'deleteCategory':
                if ($canManageCategories) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $response = ['success' => true, 'data' => ['deleted' => $stmt->rowCount(), 'message' => 'Catégorie supprimée']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            // ===== ARTICLES =====
            case 'getArticles':
                if ($canViewArticles || $canManageArticles) {
                    $stmt = $pdo->query("
                        SELECT a.*, c.name as category_name 
                        FROM articles a 
                        LEFT JOIN categories c ON a.category_id = c.id 
                        ORDER BY a.created_at DESC
                    ");
                    $response = ['success' => true, 'data' => $stmt->fetchAll()];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'createArticle':
                if ($canCreateArticle) {
                    $stmt = $pdo->prepare("
                        INSERT INTO articles (title, slug, content, excerpt, category_id, icon, image, date, time_ago, views, location, read_time, is_hero) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $input['title'],
                        $input['slug'],
                        $input['content'],
                        $input['excerpt'] ?? '',
                        $input['category_id'] ?? null,
                        $input['icon'] ?? '📰',
                        $input['image'] ?? '',
                        $input['date'] ?? date('d F Y'),
                        $input['time_ago'] ?? 'Il y a quelques minutes',
                        $input['views'] ?? 0,
                        $input['location'] ?? 'Guinée',
                        $input['read_time'] ?? '3 min de lecture',
                        $input['is_hero'] ?? 0
                    ]);
                    $response = ['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'message' => 'Article créé avec succès']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'updateArticle':
                if ($canEditArticle) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("
                        UPDATE articles SET 
                            title = ?, slug = ?, content = ?, excerpt = ?, 
                            category_id = ?, icon = ?, image = ?, date = ?, 
                            time_ago = ?, views = ?, location = ?, read_time = ?, is_hero = ? 
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $input['title'],
                        $input['slug'],
                        $input['content'],
                        $input['excerpt'] ?? '',
                        $input['category_id'] ?? null,
                        $input['icon'] ?? '📰',
                        $input['image'] ?? '',
                        $input['date'] ?? date('d F Y'),
                        $input['time_ago'] ?? 'Il y a quelques minutes',
                        $input['views'] ?? 0,
                        $input['location'] ?? 'Guinée',
                        $input['read_time'] ?? '3 min de lecture',
                        $input['is_hero'] ?? 0,
                        $id
                    ]);
                    $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Article mis à jour avec succès']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'deleteArticle':
                if ($canDeleteArticle) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
                    $stmt->execute([$id]);
                    $response = ['success' => true, 'data' => ['deleted' => $stmt->rowCount(), 'message' => 'Article supprimé']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            // ===== UTILISATEURS =====
            case 'getUsers':
                if ($canManageUsers) {
                    $stmt = $pdo->query("SELECT id, username, email, full_name, role, status, created_at FROM users ORDER BY id");
                    $response = ['success' => true, 'data' => $stmt->fetchAll()];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'createUser':
                if ($canManageUsers) {
                    $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password, full_name, role, status) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $input['username'],
                        $input['email'],
                        $hashedPassword,
                        $input['full_name'] ?? '',
                        $input['role'] ?? 'user',
                        $input['status'] ?? 'active'
                    ]);
                    $response = ['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'message' => 'Utilisateur créé']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'updateUser':
                if ($canManageUsers) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $sql = "UPDATE users SET username = ?, email = ?, full_name = ?, role = ?, status = ?";
                    $params = [$input['username'], $input['email'], $input['full_name'], $input['role'], $input['status']];
                    
                    if (!empty($input['password'])) {
                        $sql .= ", password = ?";
                        $params[] = password_hash($input['password'], PASSWORD_DEFAULT);
                    }
                    
                    $sql .= " WHERE id = ?";
                    $params[] = $id;
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Utilisateur mis à jour']];
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            case 'deleteUser':
                if ($canManageUsers) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    // Empêcher l'auto-suppression
                    if ($id == $_SESSION['user_id']) {
                        $response = ['success' => false, 'error' => 'Vous ne pouvez pas supprimer votre propre compte'];
                    } else {
                        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                        $stmt->execute([$id]);
                        $response = ['success' => true, 'data' => ['deleted' => $stmt->rowCount(), 'message' => 'Utilisateur supprimé']];
                    }
                } else {
                    $response = ['success' => false, 'error' => 'Permission refusée'];
                }
                break;
                
            // ===== PROFIL UTILISATEUR =====
            case 'updateProfile':
                $id = $_SESSION['user_id'];
                $sql = "UPDATE users SET full_name = ?, email = ?";
                $params = [$input['full_name'], $input['email']];
                
                if (!empty($input['password'])) {
                    $sql .= ", password = ?";
                    $params[] = password_hash($input['password'], PASSWORD_DEFAULT);
                }
                
                $sql .= " WHERE id = ?";
                $params[] = $id;
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Profil mis à jour']];
                break;
                
            case 'getProfile':
                $stmt = $pdo->prepare("SELECT id, username, email, full_name, role FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $response = ['success' => true, 'data' => $stmt->fetch()];
                break;

            // ============================================================
            // NOUVELLES ACTIONS : GALERIE ET VIDÉOS
            // ============================================================
            
            // ---- GALERIE ----
            case 'getGallery':
                $articleId = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;
                if ($articleId > 0) {
                    $stmt = $pdo->prepare("SELECT * FROM article_gallery WHERE article_id = ? ORDER BY order_index ASC, id ASC");
                    $stmt->execute([$articleId]);
                } else {
                    $stmt = $pdo->query("SELECT g.*, a.title as article_title FROM article_gallery g LEFT JOIN articles a ON g.article_id = a.id ORDER BY g.article_id, g.order_index ASC");
                }
                $response = ['success' => true, 'data' => $stmt->fetchAll()];
                break;
                
            case 'createGallery':
                // Tout le monde peut ajouter
                $stmt = $pdo->prepare("INSERT INTO article_gallery (article_id, image_url, title, order_index) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $input['article_id'],
                    $input['image_url'],
                    $input['title'] ?? '',
                    $input['order_index'] ?? 0
                ]);
                $response = ['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'message' => 'Image ajoutée à la galerie']];
                break;
                
            case 'updateGallery':
                // Tout le monde peut modifier
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $stmt = $pdo->prepare("UPDATE article_gallery SET image_url = ?, title = ?, order_index = ? WHERE id = ?");
                $stmt->execute([
                    $input['image_url'],
                    $input['title'] ?? '',
                    $input['order_index'] ?? 0,
                    $id
                ]);
                $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Image mise à jour']];
                break;
                
            case 'deleteGallery':
                // Seul l'admin peut supprimer
                if ($canDeleteMedia) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("DELETE FROM article_gallery WHERE id = ?");
                    $stmt->execute([$id]);
                    $response = ['success' => true, 'data' => ['deleted' => $stmt->rowCount(), 'message' => 'Image supprimée de la galerie']];
                } else {
                    $response = ['success' => false, 'error' => 'Seul l\'administrateur peut supprimer des images de la galerie'];
                }
                break;
                
            // ---- VIDÉOS ----
            case 'getVideos':
                $articleId = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;
                if ($articleId > 0) {
                    $stmt = $pdo->prepare("SELECT * FROM article_videos WHERE article_id = ? ORDER BY order_index ASC, id ASC");
                    $stmt->execute([$articleId]);
                } else {
                    $stmt = $pdo->query("SELECT v.*, a.title as article_title FROM article_videos v LEFT JOIN articles a ON v.article_id = a.id ORDER BY v.article_id, v.order_index ASC");
                }
                $response = ['success' => true, 'data' => $stmt->fetchAll()];
                break;
                
            case 'createVideo':
                // Tout le monde peut ajouter
                $stmt = $pdo->prepare("INSERT INTO article_videos (article_id, video_url, thumbnail_url, title, duration, order_index) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $input['article_id'],
                    $input['video_url'],
                    $input['thumbnail_url'] ?? '',
                    $input['title'] ?? '',
                    $input['duration'] ?? '',
                    $input['order_index'] ?? 0
                ]);
                $response = ['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'message' => 'Vidéo ajoutée']];
                break;
                
            case 'updateVideo':
                // Tout le monde peut modifier
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $stmt = $pdo->prepare("UPDATE article_videos SET video_url = ?, thumbnail_url = ?, title = ?, duration = ?, order_index = ? WHERE id = ?");
                $stmt->execute([
                    $input['video_url'],
                    $input['thumbnail_url'] ?? '',
                    $input['title'] ?? '',
                    $input['duration'] ?? '',
                    $input['order_index'] ?? 0,
                    $id
                ]);
                $response = ['success' => true, 'data' => ['updated' => $stmt->rowCount(), 'message' => 'Vidéo mise à jour']];
                break;
                
            case 'deleteVideo':
                // Seul l'admin peut supprimer
                if ($canDeleteMedia) {
                    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                    $stmt = $pdo->prepare("DELETE FROM article_videos WHERE id = ?");
                    $stmt->execute([$id]);
                    $response = ['success' => true, 'data' => ['deleted' => $stmt->rowCount(), 'message' => 'Vidéo supprimée']];
                } else {
                    $response = ['success' => false, 'error' => 'Seul l\'administrateur peut supprimer des vidéos'];
                }
                break;
                
            // ---- RÉCUPÉRATION DES ARTICLES POUR LE SELECT ----
            case 'getArticlesForSelect':
                $stmt = $pdo->query("SELECT id, title FROM articles ORDER BY title ASC");
                $response = ['success' => true, 'data' => $stmt->fetchAll()];
                break;
                
            default:
                $response = ['success' => false, 'error' => 'Action API inconnue'];
        }
    } catch (PDOException $e) {
        $response = ['success' => false, 'error' => 'Erreur SQL: ' . $e->getMessage()];
    } catch (Exception $e) {
        $response = ['success' => false, 'error' => 'Erreur: ' . $e->getMessage()];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// ============================================================
// 7. VÉRIFICATION DE L'AUTHENTIFICATION POUR L'AFFICHAGE
// ============================================================

// Rediriger vers login si non connecté (sauf pour login.php)
$currentPage = basename($_SERVER['PHP_SELF']);
if ($currentPage !== 'index.php' && !isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// ============================================================
// 8. RÉCUPÉRATION DES STATISTIQUES
// ============================================================

$stats = [
    'categories' => $pdo->query("SELECT COUNT(*) as count FROM categories")->fetch()['count'],
    'articles' => $pdo->query("SELECT COUNT(*) as count FROM articles")->fetch()['count'],
    'users' => $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'],
    'views' => $pdo->query("SELECT SUM(views) as total FROM articles")->fetch()['total'] ?? 0,
    'gallery' => $pdo->query("SELECT COUNT(*) as count FROM article_gallery")->fetch()['count'] ?? 0,
    'videos' => $pdo->query("SELECT COUNT(*) as count FROM article_videos")->fetch()['count'] ?? 0
];

// ============================================================
// 9. AFFICHAGE DU DASHBOARD
// ============================================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard FMK 224 TV</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            color: #e0e0e0;
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 280px;
            background: #141414;
            border-right: 2px solid #cc0000;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 0 20px 20px;
            border-bottom: 1px solid #222;
            margin-bottom: 20px;
        }

        .sidebar-brand h1 {
            font-size: 24px;
            color: #fff;
        }
        .sidebar-brand h1 span {
            color: #cc0000;
        }
        .sidebar-brand small {
            color: #888;
            font-size: 12px;
        }
        .sidebar-brand .user-role {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-top: 5px;
        }
        .role-admin { background: #cc0000; color: #fff; }
        .role-editor { background: #ffc107; color: #000; }
        .role-user { background: #6c757d; color: #fff; }

        .sidebar-menu {
            list-style: none;
            padding: 0 10px;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #aaa;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: #cc0000;
            color: #fff;
        }

        .sidebar-menu li a i {
            width: 20px;
            text-align: center;
        }

        .sidebar-menu .badge {
            background: #cc0000;
            color: #fff;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            margin-left: auto;
        }

        .sidebar-menu .disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 20px 30px;
        }

        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #222;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .main-header h2 {
            font-size: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #cc0000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #fff;
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background: #1a1a1a;
            min-width: 200px;
            border: 1px solid #333;
            border-radius: 6px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.5);
            z-index: 1;
        }

        .user-dropdown-content a {
            color: #e0e0e0;
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s;
            border-bottom: 1px solid #222;
        }

        .user-dropdown-content a:hover {
            background: #cc0000;
        }

        .user-dropdown-content a:last-child {
            border-bottom: none;
        }

        .user-dropdown:hover .user-dropdown-content {
            display: block;
        }

        /* ===== SECTIONS ===== */
        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .section-header h3 {
            font-size: 20px;
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #cc0000;
            color: #fff;
        }
        .btn-primary:hover {
            background: #ff0000;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: #fff;
        }
        .btn-success:hover {
            background: #34ce57;
        }

        .btn-warning {
            background: #ffc107;
            color: #000;
        }
        .btn-warning:hover {
            background: #ffcd39;
        }

        .btn-danger {
            background: #dc3545;
            color: #fff;
        }
        .btn-danger:hover {
            background: #ff4757;
        }

        .btn-info {
            background: #17a2b8;
            color: #fff;
        }
        .btn-info:hover {
            background: #1fc8e0;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ===== TABLE ===== */
        .table-container {
            background: #141414;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #1a1a1a;
        }

        table th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #aaa;
            border-bottom: 2px solid #cc0000;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 12px 16px;
            border-bottom: 1px solid #222;
            font-size: 14px;
            vertical-align: middle;
        }

        table tbody tr:hover {
            background: #1a1a1a;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #28a745;
            color: #fff;
        }
        .status-inactive {
            background: #dc3545;
            color: #fff;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            background: #6c757d;
            color: #fff;
        }

        .role-admin {
            background: #cc0000;
        }
        .role-editor {
            background: #ffc107;
            color: #000;
        }
        .role-user {
            background: #6c757d;
        }

        .empty-message {
            padding: 40px;
            text-align: center;
            color: #666;
        }

        /* ===== IMAGE THUMBNAIL ===== */
        .article-thumb,
        .gallery-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            background: #222;
            border: 1px solid #333;
        }

        .article-thumb-placeholder {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1a1a1a;
            border-radius: 4px;
            border: 1px solid #333;
            color: #666;
            font-size: 24px;
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: #1a1a1a;
            border-radius: 8px;
            max-width: 800px;
            width: 100%;
            max-height: 95vh;
            overflow-y: auto;
            padding: 30px;
            border: 1px solid #333;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #222;
        }

        .modal-header h3 {
            font-size: 20px;
        }

        .modal-close {
            background: none;
            border: none;
            color: #aaa;
            font-size: 24px;
            cursor: pointer;
        }
        .modal-close:hover {
            color: #fff;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #aaa;
            font-size: 13px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #333;
            border-radius: 6px;
            background: #0a0a0a;
            color: #e0e0e0;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #cc0000;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input[type="file"] {
            padding: 8px;
            background: #0a0a0a;
            border: 1px dashed #444;
            cursor: pointer;
        }

        .form-group input[type="file"]:hover {
            border-color: #cc0000;
        }

        .image-preview-container {
            margin-top: 10px;
            padding: 10px;
            background: #0a0a0a;
            border-radius: 6px;
            border: 1px solid #222;
            display: none;
        }

        .image-preview-container.active {
            display: block;
        }

        .image-preview-container img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 4px;
            border: 1px solid #333;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #222;
        }

        /* ===== STATS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #141414;
            border: 1px solid #222;
            border-radius: 8px;
            padding: 18px;
            text-align: center;
        }

        .stat-card .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #cc0000;
        }

        .stat-card .stat-label {
            color: #888;
            font-size: 13px;
            margin-top: 5px;
        }

        /* ===== PERMISSION WARNING ===== */
        .permission-warning {
            background: #1a0000;
            border: 1px solid #cc0000;
            border-radius: 6px;
            padding: 12px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ff6b6b;
        }

        .permission-warning i {
            font-size: 20px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
                padding: 15px;
            }
            table {
                font-size: 12px;
            }
            table th,
            table td {
                padding: 8px 10px;
            }
            .actions .btn {
                font-size: 11px;
                padding: 4px 8px;
            }
            .article-thumb,
            .gallery-thumb {
                width: 40px;
                height: 40px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 60px;
                padding: 10px 0;
            }
            .sidebar-brand h1,
            .sidebar-brand small,
            .sidebar-brand .user-role,
            .sidebar-menu li a span {
                display: none;
            }
            .sidebar-menu li a {
                justify-content: center;
                padding: 12px;
            }
            .sidebar-menu li a i {
                font-size: 20px;
                margin: 0;
            }
            .main-content {
                margin-left: 60px;
                padding: 10px;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>FMK<span>224</span></h1>
            <small>Dashboard</small>
            <div class="user-role role-<?php echo $_SESSION['role'] ?? 'user'; ?>">
                <?php echo $_SESSION['role'] ?? 'Utilisateur'; ?>
            </div>
        </div>
        <ul class="sidebar-menu">
            <li><a class="active" data-section="dashboard" onclick="showSection('dashboard')">
                <i class="fas fa-chart-pie"></i> <span>Dashboard</span>
            </a></li>
            <li><a data-section="profile" onclick="showSection('profile')">
                <i class="fas fa-user"></i> <span>Mon Profil</span>
            </a></li>
            <li><a data-section="categories" onclick="showSection('categories')" class="<?php echo !$canManageCategories ? 'disabled' : ''; ?>">
                <i class="fas fa-tags"></i> <span>Catégories</span>
                <span class="badge" id="catCount"><?php echo $stats['categories']; ?></span>
            </a></li>
            <li><a data-section="articles" onclick="showSection('articles')" class="<?php echo !$canViewArticles ? 'disabled' : ''; ?>">
                <i class="fas fa-newspaper"></i> <span>Articles</span>
                <span class="badge" id="articleCount"><?php echo $stats['articles']; ?></span>
            </a></li>
            <li><a data-section="gallery" onclick="showSection('gallery')">
                <i class="fas fa-images"></i> <span>Galerie</span>
                <span class="badge" id="galleryCount"><?php echo $stats['gallery']; ?></span>
            </a></li>
            <li><a data-section="videos" onclick="showSection('videos')">
                <i class="fas fa-video"></i> <span>Vidéos</span>
                <span class="badge" id="videoCount"><?php echo $stats['videos']; ?></span>
            </a></li>
            <li><a data-section="users" onclick="showSection('users')" class="<?php echo !$canManageUsers ? 'disabled' : ''; ?>">
                <i class="fas fa-users"></i> <span>Utilisateurs</span>
                <span class="badge" id="userCount"><?php echo $stats['users']; ?></span>
            </a></li>
            <li><a onclick="logout()">
                <i class="fas fa-sign-out-alt"></i> <span>Déconnexion</span>
            </a></li>
        </ul>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">

        <!-- Header -->
        <div class="main-header">
            <h2 id="pageTitle">📊 Dashboard</h2>
            <div class="user-info">
                <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Utilisateur'); ?></span>
                <div class="user-dropdown">
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)); ?></div>
                    <div class="user-dropdown-content">
                        <a onclick="showSection('profile')"><i class="fas fa-user"></i> Mon Profil</a>
                        <a onclick="logout()"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== SECTION DASHBOARD ===== -->
        <div id="section-dashboard" class="page-section active">
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['categories']; ?></div>
                    <div class="stat-label">Catégories</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['articles']; ?></div>
                    <div class="stat-label">Articles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['gallery']; ?></div>
                    <div class="stat-label">Images Galerie</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['videos']; ?></div>
                    <div class="stat-label">Vidéos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['users']; ?></div>
                    <div class="stat-label">Utilisateurs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['views']); ?></div>
                    <div class="stat-label">Vues totales</div>
                </div>
            </div>
            <div style="background:#141414;padding:20px;border-radius:8px;border:1px solid #222;text-align:center;color:#666;">
                <i class="fas fa-robot" style="font-size:48px;margin-bottom:10px;"></i>
                <p>Bienvenue sur le dashboard FMK 224 TV</p>
                <small>Rôle: <strong style="color:var(--red-bright);"><?php echo $_SESSION['role'] ?? 'Utilisateur'; ?></strong></small>
            </div>
        </div>

        <!-- ===== SECTION PROFIL ===== -->
        <div id="section-profile" class="page-section">
            <div class="section-header">
                <h3>👤 Mon Profil</h3>
            </div>
            <div class="table-container" style="padding:20px;">
                <form id="profileForm" onsubmit="updateProfile(event)">
                    <div class="form-group">
                        <label>Nom d'utilisateur</label>
                        <input type="text" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" disabled style="opacity:0.6;">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" id="profileEmail" required placeholder="email@exemple.com" value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="full_name" id="profileFullName" placeholder="Nom prénom" value="<?php echo htmlspecialchars($currentUser['full_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Nouveau mot de passe <small style="color:#666;">(laisser vide pour ne pas modifier)</small></label>
                        <input type="password" name="password" id="profilePassword" placeholder="Nouveau mot de passe">
                    </div>
                    <div class="form-group">
                        <label>Rôle</label>
                        <input type="text" value="<?php echo $_SESSION['role'] ?? 'user'; ?>" disabled style="opacity:0.6;">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ===== SECTION CATÉGORIES ===== -->
        <div id="section-categories" class="page-section">
            <?php if (!$canManageCategories): ?>
            <div class="permission-warning">
                <i class="fas fa-lock"></i>
                <span>Vous n'avez pas les droits pour gérer les catégories. Contactez un administrateur.</span>
            </div>
            <?php endif; ?>
            <div class="section-header">
                <h3>📂 Gestion des Catégories</h3>
                <button class="btn btn-primary" onclick="openModal('category')" <?php echo !$canManageCategories ? 'disabled' : ''; ?>>
                    <i class="fas fa-plus"></i> Ajouter une catégorie
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Icône</th>
                            <th>Nom</th>
                            <th>Slug</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categoriesTable">
                        <tr><td colspan="5" class="empty-message">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== SECTION ARTICLES ===== -->
        <div id="section-articles" class="page-section">
            <?php if (!$canManageArticles): ?>
            <div class="permission-warning">
                <i class="fas fa-lock"></i>
                <span>Vous n'avez pas les droits pour gérer les articles. Vous pouvez uniquement les consulter.</span>
            </div>
            <?php endif; ?>
            <div class="section-header">
                <h3>📰 Gestion des Articles</h3>
                <button class="btn btn-primary" onclick="openModal('article')" <?php echo !$canCreateArticle ? 'disabled' : ''; ?>>
                    <i class="fas fa-plus"></i> Ajouter un article
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Vues</th>
                            <th>À la une</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="articlesTable">
                        <tr><td colspan="7" class="empty-message">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== SECTION GALERIE ===== -->
        <div id="section-gallery" class="page-section">
            <div class="permission-warning" style="border-color:#ffc107;color:#ffc107;background:#1a1a00;">
                <i class="fas fa-info-circle"></i>
                <span>Tout le monde peut <strong>ajouter</strong> et <strong>modifier</strong> des images. Seul l'<strong>administrateur</strong> peut <strong>supprimer</strong>.</span>
            </div>
            <div class="section-header">
                <h3>🖼️ Gestion de la Galerie</h3>
                <button class="btn btn-primary" onclick="openModal('gallery')">
                    <i class="fas fa-plus"></i> Ajouter une image
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Article</th>
                            <th>Titre</th>
                            <th>Ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="galleryTable">
                        <tr><td colspan="6" class="empty-message">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== SECTION VIDÉOS ===== -->
        <div id="section-videos" class="page-section">
            <div class="permission-warning" style="border-color:#ffc107;color:#ffc107;background:#1a1a00;">
                <i class="fas fa-info-circle"></i>
                <span>Tout le monde peut <strong>ajouter</strong> et <strong>modifier</strong> des vidéos. Seul l'<strong>administrateur</strong> peut <strong>supprimer</strong>.</span>
            </div>
            <div class="section-header">
                <h3>🎬 Gestion des Vidéos</h3>
                <button class="btn btn-primary" onclick="openModal('video')">
                    <i class="fas fa-plus"></i> Ajouter une vidéo
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vidéo</th>
                            <th>Article</th>
                            <th>Titre</th>
                            <th>Durée</th>
                            <th>Ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="videosTable">
                        <tr><td colspan="7" class="empty-message">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== SECTION UTILISATEURS ===== -->
        <div id="section-users" class="page-section">
            <?php if (!$canManageUsers): ?>
            <div class="permission-warning">
                <i class="fas fa-lock"></i>
                <span>Vous n'avez pas les droits pour gérer les utilisateurs. Contactez un administrateur.</span>
            </div>
            <?php endif; ?>
            <div class="section-header">
                <h3>👥 Gestion des Utilisateurs</h3>
                <button class="btn btn-primary" onclick="openModal('user')" <?php echo !$canManageUsers ? 'disabled' : ''; ?>>
                    <i class="fas fa-plus"></i> Ajouter un utilisateur
                </button>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTable">
                        <tr><td colspan="6" class="empty-message">Chargement...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- ===== MODAL ===== -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle">Ajouter</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form id="modalForm" onsubmit="saveItem(event)" enctype="multipart/form-data">
                <div id="modalBody"></div>
                <div class="form-actions">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">Annuler</button>
                    <button type="submit" class="btn btn-success" id="modalSubmitBtn">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ============================================================
        // CONFIGURATION
        // ============================================================
        const API_URL = 'dashboard.php?action=api';
        let currentSection = 'dashboard';
        let editingId = null;
        let editingType = null;
        let categoriesCache = [];
        let articlesCache = [];
        let currentImageFile = null;
        let currentImagePreview = null;

        // Permissions récupérées depuis PHP
        const PERMISSIONS = {
            canManageUsers: <?php echo $canManageUsers ? 'true' : 'false'; ?>,
            canManageCategories: <?php echo $canManageCategories ? 'true' : 'false'; ?>,
            canManageArticles: <?php echo $canManageArticles ? 'true' : 'false'; ?>,
            canCreateArticle: <?php echo $canCreateArticle ? 'true' : 'false'; ?>,
            canEditArticle: <?php echo $canEditArticle ? 'true' : 'false'; ?>,
            canDeleteArticle: <?php echo $canDeleteArticle ? 'true' : 'false'; ?>,
            canViewArticles: <?php echo $canViewArticles ? 'true' : 'false'; ?>,
            canDeleteMedia: <?php echo $canDeleteMedia ? 'true' : 'false'; ?>
        };

        // ============================================================
        // NAVIGATION
        // ============================================================
        function showSection(section) {
            currentSection = section;

            document.querySelectorAll('.sidebar-menu a').forEach(el => {
                el.classList.toggle('active', el.dataset.section === section);
            });

            document.querySelectorAll('.page-section').forEach(el => {
                el.classList.remove('active');
            });
            const sectionEl = document.getElementById('section-' + section);
            if (sectionEl) sectionEl.classList.add('active');

            const titles = {
                dashboard: '📊 Dashboard',
                profile: '👤 Mon Profil',
                categories: '📂 Gestion des Catégories',
                articles: '📰 Gestion des Articles',
                gallery: '🖼️ Gestion de la Galerie',
                videos: '🎬 Gestion des Vidéos',
                users: '👥 Gestion des Utilisateurs'
            };
            document.getElementById('pageTitle').textContent = titles[section] || 'Dashboard';

            if (section === 'dashboard') loadStats();
            else if (section === 'profile') loadProfile();
            else if (section === 'categories') loadCategories();
            else if (section === 'articles') {
                loadCategoriesForSelect();
                loadArticles();
            } else if (section === 'gallery') {
                loadArticlesForSelect();
                loadGallery();
            } else if (section === 'videos') {
                loadArticlesForSelect();
                loadVideos();
            } else if (section === 'users') loadUsers();
        }

        // ============================================================
        // DÉCONNEXION
        // ============================================================
        function logout() {
            if (confirm('Voulez-vous vraiment vous déconnecter ?')) {
                window.location.href = 'dashboard.php?action=logout';
            }
        }

        // ============================================================
        // CHARGEMENT DES STATISTIQUES
        // ============================================================
        async function loadStats() {
            try {
                const catRes = await fetch(`${API_URL}&api_action=getCategories`);
                const catData = await catRes.json();
                if (catData.success) {
                    document.getElementById('catCount').textContent = catData.data.length;
                    document.querySelector('.stat-card:nth-child(1) .stat-number').textContent = catData.data.length;
                }

                const artRes = await fetch(`${API_URL}&api_action=getArticles`);
                const artData = await artRes.json();
                if (artData.success) {
                    document.getElementById('articleCount').textContent = artData.data.length;
                    document.querySelector('.stat-card:nth-child(2) .stat-number').textContent = artData.data.length;
                    
                    let totalViews = 0;
                    artData.data.forEach(a => totalViews += parseInt(a.views) || 0);
                    document.querySelector('.stat-card:nth-child(6) .stat-number').textContent = totalViews.toLocaleString();
                }

                const galleryRes = await fetch(`${API_URL}&api_action=getGallery`);
                const galleryData = await galleryRes.json();
                if (galleryData.success) {
                    document.getElementById('galleryCount').textContent = galleryData.data.length;
                    document.querySelector('.stat-card:nth-child(3) .stat-number').textContent = galleryData.data.length;
                }

                const videoRes = await fetch(`${API_URL}&api_action=getVideos`);
                const videoData = await videoRes.json();
                if (videoData.success) {
                    document.getElementById('videoCount').textContent = videoData.data.length;
                    document.querySelector('.stat-card:nth-child(4) .stat-number').textContent = videoData.data.length;
                }

                const userRes = await fetch(`${API_URL}&api_action=getUsers`);
                const userData = await userRes.json();
                if (userData.success) {
                    document.getElementById('userCount').textContent = userData.data.length;
                    document.querySelector('.stat-card:nth-child(5) .stat-number').textContent = userData.data.length;
                }
            } catch (error) {
                console.error('Erreur chargement stats:', error);
            }
        }

        // ============================================================
        // PROFIL
        // ============================================================
        async function loadProfile() {
            try {
                const response = await fetch(`${API_URL}&api_action=getProfile`);
                const data = await response.json();
                if (data.success) {
                    document.getElementById('profileEmail').value = data.data.email || '';
                    document.getElementById('profileFullName').value = data.data.full_name || '';
                }
            } catch (error) {
                console.error('Erreur chargement profil:', error);
            }
        }

        async function updateProfile(e) {
            e.preventDefault();
            const formData = {
                email: document.getElementById('profileEmail').value,
                full_name: document.getElementById('profileFullName').value,
                password: document.getElementById('profilePassword').value
            };

            try {
                const response = await fetch(`${API_URL}&api_action=updateProfile`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                const result = await response.json();
                if (result.success) {
                    alert('Profil mis à jour avec succès');
                    document.getElementById('profilePassword').value = '';
                } else {
                    alert('Erreur: ' + result.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // CATÉGORIES
        // ============================================================
        async function loadCategories() {
            if (!PERMISSIONS.canManageCategories) {
                document.getElementById('categoriesTable').innerHTML = 
                    `<tr><td colspan="5" class="empty-message">⚠️ Accès non autorisé</td></tr>`;
                return;
            }
            try {
                const response = await fetch(`${API_URL}&api_action=getCategories`);
                const data = await response.json();
                const tbody = document.getElementById('categoriesTable');

                if (!data.success || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="5" class="empty-message">Aucune catégorie trouvée</td></tr>`;
                    return;
                }

                tbody.innerHTML = data.data.map(cat => `
                    <tr>
                        <td>${cat.id}</td>
                        <td style="font-size:24px;">${cat.icon || '📰'}</td>
                        <td><strong>${cat.name}</strong></td>
                        <td><code style="background:#222;padding:2px 8px;border-radius:4px;">${cat.slug}</code></td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning btn-sm" onclick="editCategory(${cat.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteCategory(${cat.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');

                categoriesCache = data.data;

            } catch (error) {
                console.error('Erreur chargement catégories:', error);
            }
        }

        function editCategory(id) {
            if (!PERMISSIONS.canManageCategories) return;
            editingId = id;
            editingType = 'category';
            fetch(`${API_URL}&api_action=getCategories`)
                .then(r => r.json())
                .then(data => {
                    const cat = data.data.find(c => c.id === id);
                    if (cat) openModal('category', cat);
                });
        }

        async function deleteCategory(id) {
            if (!PERMISSIONS.canManageCategories) {
                alert('Vous n\'avez pas les droits pour supprimer une catégorie.');
                return;
            }
            if (!confirm('Voulez-vous vraiment supprimer cette catégorie ?')) return;

            try {
                const response = await fetch(`${API_URL}&api_action=deleteCategory&id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Catégorie supprimée avec succès');
                    loadCategories();
                    loadStats();
                    loadCategoriesForSelect();
                } else {
                    alert('Erreur: ' + data.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // ARTICLES
        // ============================================================
        async function loadArticles() {
            if (!PERMISSIONS.canViewArticles) {
                document.getElementById('articlesTable').innerHTML = 
                    `<tr><td colspan="7" class="empty-message">⚠️ Accès non autorisé</td></tr>`;
                return;
            }
            try {
                const response = await fetch(`${API_URL}&api_action=getArticles`);
                const data = await response.json();
                const tbody = document.getElementById('articlesTable');

                if (!data.success || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="empty-message">Aucun article trouvé</td></tr>`;
                    return;
                }

                articlesCache = data.data;

                const canEdit = PERMISSIONS.canEditArticle;
                const canDelete = PERMISSIONS.canDeleteArticle;

                tbody.innerHTML = data.data.map(art => {
                    const imageHtml = art.image && art.image.trim() !== '' ? 
                        `<img src="Api/${art.image}" class="article-thumb" alt="${art.title}" onerror="this.style.display='none';">` :
                        `<div class="article-thumb-placeholder"><i class="fas fa-image"></i></div>`;
                    
                    return `
                    <tr>
                        <td>${art.id}</td>
                        <td>${imageHtml}</td>
                        <td><strong>${art.title}</strong></td>
                        <td>${art.category_name || 'Non catégorisé'}</td>
                        <td>${art.views || 0}</td>
                        <td>${art.is_hero ? '⭐ Oui' : '❌ Non'}</td>
                        <td>
                            <div class="actions">
                                ${canEdit ? `<button class="btn btn-warning btn-sm" onclick="editArticle(${art.id})"><i class="fas fa-edit"></i></button>` : ''}
                                ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deleteArticle(${art.id})"><i class="fas fa-trash"></i></button>` : ''}
                                ${!canEdit && !canDelete ? '<span style="color:#666;font-size:12px;">Lecture seule</span>' : ''}
                            </div>
                        </td>
                    </tr>
                `}).join('');

            } catch (error) {
                console.error('Erreur chargement articles:', error);
            }
        }

        function editArticle(id) {
            if (!PERMISSIONS.canEditArticle) {
                alert('Vous n\'avez pas les droits pour modifier un article.');
                return;
            }
            editingId = id;
            editingType = 'article';
            
            currentImageFile = null;
            currentImagePreview = null;
            
            fetch(`${API_URL}&api_action=getCategories`)
                .then(r => r.json())
                .then(catData => {
                    categoriesCache = catData.success ? catData.data : [];
                    return fetch(`${API_URL}&api_action=getArticles`);
                })
                .then(r => r.json())
                .then(data => {
                    const art = data.data.find(a => a.id === id);
                    if (art) {
                        if (art.image && art.image.trim() !== '') {
                            currentImagePreview = art.image;
                        }
                        openModal('article', art);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du chargement des données');
                });
        }

        async function deleteArticle(id) {
            if (!PERMISSIONS.canDeleteArticle) {
                alert('Vous n\'avez pas les droits pour supprimer un article.');
                return;
            }
            if (!confirm('Voulez-vous vraiment supprimer cet article ?')) return;

            try {
                const response = await fetch(`${API_URL}&api_action=deleteArticle&id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Article supprimé avec succès');
                    loadArticles();
                    loadStats();
                } else {
                    alert('Erreur: ' + data.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // GALERIE
        // ============================================================
        async function loadGallery() {
            try {
                const response = await fetch(`${API_URL}&api_action=getGallery`);
                const data = await response.json();
                const tbody = document.getElementById('galleryTable');

                if (!data.success || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" class="empty-message">Aucune image dans la galerie</td></tr>`;
                    return;
                }

                const canDelete = PERMISSIONS.canDeleteMedia;

                tbody.innerHTML = data.data.map(item => `
                    <tr>
                        <td>${item.id}</td>
                        <td><img src="Api/${item.image_url}" class="gallery-thumb" alt="${item.title || 'Image'}" onerror="this.style.display='none';"></td>
                        <td>${item.article_title || 'N/A'}</td>
                        <td>${item.title || '-'}</td>
                        <td>${item.order_index || 0}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning btn-sm" onclick="editGallery(${item.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deleteGallery(${item.id})"><i class="fas fa-trash"></i></button>` : 
                                `<span style="color:#666;font-size:11px;"><i class="fas fa-lock"></i> Admin uniquement</span>`}
                            </div>
                        </td>
                    </tr>
                `).join('');

            } catch (error) {
                console.error('Erreur chargement galerie:', error);
            }
        }

        function editGallery(id) {
            editingId = id;
            editingType = 'gallery';
            fetch(`${API_URL}&api_action=getGallery`)
                .then(r => r.json())
                .then(data => {
                    const item = data.data.find(i => i.id === id);
                    if (item) {
                        currentImagePreview = item.image_url;
                        openModal('gallery', item);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du chargement des données');
                });
        }

        async function deleteGallery(id) {
            if (!PERMISSIONS.canDeleteMedia) {
                alert('Seul l\'administrateur peut supprimer des images de la galerie.');
                return;
            }
            if (!confirm('Voulez-vous vraiment supprimer cette image ?')) return;

            try {
                const response = await fetch(`${API_URL}&api_action=deleteGallery&id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Image supprimée avec succès');
                    loadGallery();
                    loadStats();
                } else {
                    alert('Erreur: ' + data.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // VIDÉOS
        // ============================================================
        async function loadVideos() {
            try {
                const response = await fetch(`${API_URL}&api_action=getVideos`);
                const data = await response.json();
                const tbody = document.getElementById('videosTable');

                if (!data.success || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="empty-message">Aucune vidéo disponible</td></tr>`;
                    return;
                }

                const canDelete = PERMISSIONS.canDeleteMedia;

                tbody.innerHTML = data.data.map(item => `
                    <tr>
                        <td>${item.id}</td>
                        <td>
                            ${item.thumbnail_url ? 
                                `<img src="Api/${item.thumbnail_url}" class="gallery-thumb" alt="${item.title || 'Vidéo'}" onerror="this.style.display='none';">` :
                                `<div class="article-thumb-placeholder"><i class="fas fa-video"></i></div>`
                            }
                        </td>
                        <td>${item.article_title || 'N/A'}</td>
                        <td>${item.title || '-'}</td>
                        <td>${item.duration || '-'}</td>
                        <td>${item.order_index || 0}</td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning btn-sm" onclick="editVideo(${item.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deleteVideo(${item.id})"><i class="fas fa-trash"></i></button>` : 
                                `<span style="color:#666;font-size:11px;"><i class="fas fa-lock"></i> Admin uniquement</span>`}
                            </div>
                        </td>
                    </tr>
                `).join('');

            } catch (error) {
                console.error('Erreur chargement vidéos:', error);
            }
        }

        function editVideo(id) {
            editingId = id;
            editingType = 'video';
            fetch(`${API_URL}&api_action=getVideos`)
                .then(r => r.json())
                .then(data => {
                    const item = data.data.find(i => i.id === id);
                    if (item) {
                        currentImagePreview = item.thumbnail_url;
                        openModal('video', item);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors du chargement des données');
                });
        }

        async function deleteVideo(id) {
            if (!PERMISSIONS.canDeleteMedia) {
                alert('Seul l\'administrateur peut supprimer des vidéos.');
                return;
            }
            if (!confirm('Voulez-vous vraiment supprimer cette vidéo ?')) return;

            try {
                const response = await fetch(`${API_URL}&api_action=deleteVideo&id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Vidéo supprimée avec succès');
                    loadVideos();
                    loadStats();
                } else {
                    alert('Erreur: ' + data.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // UTILISATEURS
        // ============================================================
        async function loadUsers() {
            if (!PERMISSIONS.canManageUsers) {
                document.getElementById('usersTable').innerHTML = 
                    `<tr><td colspan="6" class="empty-message">⚠️ Accès non autorisé</td></tr>`;
                return;
            }
            try {
                const response = await fetch(`${API_URL}&api_action=getUsers`);
                const data = await response.json();
                const tbody = document.getElementById('usersTable');

                if (!data.success || data.data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" class="empty-message">Aucun utilisateur trouvé</td></tr>`;
                    return;
                }

                tbody.innerHTML = data.data.map(user => `
                    <tr>
                        <td>${user.id}</td>
                        <td><strong>${user.full_name || user.username}</strong></td>
                        <td>${user.email}</td>
                        <td><span class="role-badge role-${user.role}">${user.role}</span></td>
                        <td><span class="status-badge status-${user.status}">${user.status}</span></td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning btn-sm" onclick="editUser(${user.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');

            } catch (error) {
                console.error('Erreur chargement utilisateurs:', error);
            }
        }

        function editUser(id) {
            if (!PERMISSIONS.canManageUsers) {
                alert('Vous n\'avez pas les droits pour modifier un utilisateur.');
                return;
            }
            editingId = id;
            editingType = 'user';
            fetch(`${API_URL}&api_action=getUsers`)
                .then(r => r.json())
                .then(data => {
                    const user = data.data.find(u => u.id === id);
                    if (user) openModal('user', user);
                });
        }

        async function deleteUser(id) {
            if (!PERMISSIONS.canManageUsers) {
                alert('Vous n\'avez pas les droits pour supprimer un utilisateur.');
                return;
            }
            if (!confirm('Voulez-vous vraiment supprimer cet utilisateur ?')) return;

            try {
                const response = await fetch(`${API_URL}&api_action=deleteUser&id=${id}`, {
                    method: 'DELETE'
                });
                const data = await response.json();
                if (data.success) {
                    alert('Utilisateur supprimé avec succès');
                    loadUsers();
                    loadStats();
                } else {
                    alert('Erreur: ' + data.error);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // CHARGEMENT DES CATÉGORIES POUR LE SELECT
        // ============================================================
        async function loadCategoriesForSelect() {
            try {
                const response = await fetch(`${API_URL}&api_action=getCategories`);
                const data = await response.json();
                if (data.success) categoriesCache = data.data;
                return categoriesCache;
            } catch (error) {
                console.error('Erreur chargement catégories:', error);
                return [];
            }
        }

        // ============================================================
        // CHARGEMENT DES ARTICLES POUR LE SELECT
        // ============================================================
        async function loadArticlesForSelect() {
            try {
                const response = await fetch(`${API_URL}&api_action=getArticlesForSelect`);
                const data = await response.json();
                if (data.success) articlesCache = data.data;
                return articlesCache;
            } catch (error) {
                console.error('Erreur chargement articles:', error);
                return [];
            }
        }

        // ============================================================
        // GESTION DE L'IMAGE
        // ============================================================
        async function handleImageSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Veuillez sélectionner une image valide (JPG, PNG, GIF, WEBP)');
                event.target.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('L\'image ne doit pas dépasser 5MB');
                event.target.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('image', file);

            try {
                const previewContainer = document.getElementById('imagePreviewContainer');
                const previewWrapper = document.getElementById('imagePreviewWrapper');
                if (previewWrapper) {
                    previewWrapper.innerHTML = '<p style="color:#ffc107;font-size:14px;">⏳ Upload en cours...</p>';
                }
                if (previewContainer) previewContainer.classList.add('active');

                const response = await fetch('Api/upload_image.php?action=upload', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    currentImageFile = result.data.url;
                    currentImagePreview = result.data.url;
                    
                    if (previewWrapper) {
                        previewWrapper.innerHTML = `
                            <img src="Api/${result.data.url}" style="max-width:200px;max-height:150px;border-radius:4px;border:1px solid #333;" alt="Aperçu de l'image">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeImage()" style="margin-top:8px;">
                                <i class="fas fa-times"></i> Supprimer l'image
                            </button>
                        `;
                    }
                    if (previewContainer) previewContainer.classList.add('active');
                    
                    const removeField = document.getElementById('removeImageField');
                    if (removeField) removeField.remove();
                    
                } else {
                    alert('Erreur lors de l\'upload: ' + (result.error || 'Erreur inconnue'));
                    if (previewWrapper) {
                        previewWrapper.innerHTML = '<p style="color:#dc3545;font-size:14px;">❌ Erreur lors de l\'upload</p>';
                    }
                    event.target.value = '';
                }
            } catch (error) {
                console.error('Erreur upload:', error);
                alert('Erreur de connexion lors de l\'upload: ' + error.message);
                const previewWrapper = document.getElementById('imagePreviewWrapper');
                if (previewWrapper) {
                    previewWrapper.innerHTML = '<p style="color:#dc3545;font-size:14px;">❌ Erreur de connexion</p>';
                }
                event.target.value = '';
            }
        }

        function removeImage() {
            currentImageFile = null;
            currentImagePreview = null;
            
            const input = document.getElementById('imageInput');
            if (input) input.value = '';
            
            const container = document.getElementById('imagePreviewContainer');
            if (container) container.classList.remove('active');
            
            let removeField = document.getElementById('removeImageField');
            if (!removeField) {
                removeField = document.createElement('input');
                removeField.type = 'hidden';
                removeField.name = 'remove_image';
                removeField.id = 'removeImageField';
                removeField.value = '1';
                document.getElementById('modalForm').appendChild(removeField);
            } else {
                removeField.value = '1';
            }
        }

        // ============================================================
        // MODAL
        // ============================================================
        function openModal(type, data = null) {
            if (type === 'category' && !PERMISSIONS.canManageCategories) {
                alert('Vous n\'avez pas les droits pour gérer les catégories.');
                return;
            }
            if (type === 'user' && !PERMISSIONS.canManageUsers) {
                alert('Vous n\'avez pas les droits pour gérer les utilisateurs.');
                return;
            }
            if (type === 'article') {
                if (data && !PERMISSIONS.canEditArticle) {
                    alert('Vous n\'avez pas les droits pour modifier un article.');
                    return;
                }
                if (!data && !PERMISSIONS.canCreateArticle) {
                    alert('Vous n\'avez pas les droits pour créer un article.');
                    return;
                }
                if (data && data.image && data.image.trim() !== '') {
                    currentImagePreview = data.image;
                } else {
                    currentImagePreview = null;
                    currentImageFile = null;
                }
            }

            editingType = type;
            const modal = document.getElementById('modalOverlay');
            const title = document.getElementById('modalTitle');
            const body = document.getElementById('modalBody');
            const submitBtn = document.getElementById('modalSubmitBtn');

            const isEdit = data !== null;
            editingId = isEdit ? data.id : null;

            const oldRemoveField = document.getElementById('removeImageField');
            if (oldRemoveField) oldRemoveField.remove();

            const typeNames = {
                category: 'catégorie',
                article: 'article',
                gallery: 'image de la galerie',
                video: 'vidéo',
                user: 'utilisateur'
            };
            title.textContent = isEdit ? `✏️ Modifier ${typeNames[type]}` : `➕ Ajouter ${typeNames[type]}`;
            submitBtn.innerHTML = `<i class="fas fa-save"></i> ${isEdit ? 'Mettre à jour' : 'Enregistrer'}`;

            let html = '';

            switch (type) {
                case 'category':
                    html = `
                        <input type="hidden" name="id" value="${isEdit ? data.id : ''}">
                        <div class="form-group">
                            <label>Nom de la catégorie *</label>
                            <input type="text" name="name" required value="${isEdit ? data.name : ''}" placeholder="Ex: Politique">
                        </div>
                        <div class="form-group">
                            <label>Slug *</label>
                            <input type="text" name="slug" required value="${isEdit ? data.slug : ''}" placeholder="Ex: politique">
                            <small style="color:#666;">Identifiant unique pour l'URL</small>
                        </div>
                        <div class="form-group">
                            <label>Icône (emoji)</label>
                            <input type="text" name="icon" value="${isEdit ? data.icon : '📰'}" placeholder="Ex: 🏛️" maxlength="2">
                        </div>
                    `;
                    break;

                case 'article':
                    const catOptions = categoriesCache.length > 0 ? 
                        categoriesCache.map(c =>
                            `<option value="${c.id}" ${isEdit && data.category_id == c.id ? 'selected' : ''}>${c.icon || '📰'} ${c.name}</option>`
                        ).join('') :
                        '<option value="">Chargement des catégories...</option>';

                    const imagePreviewHtml = currentImagePreview && currentImagePreview.trim() !== '' ? 
                        `<img src="Api/${currentImagePreview}" style="max-width:200px;max-height:150px;border-radius:4px;border:1px solid #333;" id="imagePreview" alt="Aperçu de l'image">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeImage()" style="margin-top:8px;">
                            <i class="fas fa-times"></i> Supprimer l'image
                        </button>` :
                        '<p style="color:#666;font-size:13px;">Aucune image sélectionnée</p>';

                    html = `
                        <input type="hidden" name="id" value="${isEdit ? data.id : ''}">
                        <div class="form-group">
                            <label>Titre *</label>
                            <input type="text" name="title" required value="${isEdit ? data.title : ''}" placeholder="Titre de l'article">
                        </div>
                        <div class="form-group">
                            <label>Slug *</label>
                            <input type="text" name="slug" required value="${isEdit ? data.slug : ''}" placeholder="slug-de-l-article">
                            <small style="color:#666;">Identifiant unique pour l'URL</small>
                        </div>
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="category_id">
                                <option value="">Sans catégorie</option>
                                ${catOptions}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Image de l'article</label>
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="handleImageSelect(event)">
                            <small style="color:#666;display:block;margin-top:4px;">Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB)</small>
                        </div>
                        <div class="image-preview-container ${currentImagePreview && currentImagePreview.trim() !== '' ? 'active' : ''}" id="imagePreviewContainer">
                            <div id="imagePreviewWrapper">
                                ${imagePreviewHtml}
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Icône (emoji)</label>
                            <input type="text" name="icon" value="${isEdit ? data.icon : '📰'}" placeholder="Ex: 📰" maxlength="2">
                        </div>
                        <div class="form-group">
                            <label>Extrait</label>
                            <textarea name="excerpt" rows="2" placeholder="Extrait de l'article">${isEdit ? data.excerpt : ''}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Contenu *</label>
                            <textarea name="content" rows="6" required placeholder="Contenu HTML de l'article">${isEdit ? data.content : ''}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Lieu</label>
                            <input type="text" name="location" value="${isEdit ? data.location : 'Guinée'}">
                        </div>
                        <div class="form-group">
                            <label>Date</label>
                            <input type="text" name="date" value="${isEdit ? data.date : new Date().toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' })}">
                        </div>
                        <div class="form-group">
                            <label>À la une</label>
                            <select name="is_hero">
                                <option value="0" ${isEdit && data.is_hero == 0 ? 'selected' : ''}>Non</option>
                                <option value="1" ${isEdit && data.is_hero == 1 ? 'selected' : ''}>Oui</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Temps de lecture</label>
                            <input type="text" name="read_time" value="${isEdit ? data.read_time : '3 min de lecture'}">
                        </div>
                    `;
                    break;

                case 'gallery':
                    const articleOptionsGallery = articlesCache.length > 0 ?
                        articlesCache.map(a =>
                            `<option value="${a.id}" ${isEdit && data.article_id == a.id ? 'selected' : ''}>${a.title}</option>`
                        ).join('') :
                        '<option value="">Chargement des articles...</option>';

                    const galleryPreviewHtml = currentImagePreview && currentImagePreview.trim() !== '' ?
                        `<img src="${currentImagePreview}" style="max-width:200px;max-height:150px;border-radius:4px;border:1px solid #333;" id="imagePreview" alt="Aperçu de l'image">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeImage()" style="margin-top:8px;">
                            <i class="fas fa-times"></i> Supprimer l'image
                        </button>` :
                        '<p style="color:#666;font-size:13px;">Aucune image sélectionnée</p>';

                    html = `
                        <input type="hidden" name="id" value="${isEdit ? data.id : ''}">
                        <div class="form-group">
                            <label>Article *</label>
                            <select name="article_id" required>
                                <option value="">Sélectionner un article</option>
                                ${articleOptionsGallery}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>URL de l'image *</label>
                            <input type="text" name="image_url" id="imageUrlInput" required value="${isEdit ? data.image_url : ''}" placeholder="http://exemple.com/image.jpg">
                            <small style="color:#666;display:block;margin-top:4px;">Ou uploader une image ci-dessous</small>
                        </div>
                        <div class="form-group">
                            <label>Uploader une image</label>
                            <input type="file" id="imageInput" accept="image/*" onchange="handleImageSelect(event)">
                            <small style="color:#666;display:block;margin-top:4px;">Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB)</small>
                        </div>
                        <div class="image-preview-container ${currentImagePreview && currentImagePreview.trim() !== '' ? 'active' : ''}" id="imagePreviewContainer">
                            <div id="imagePreviewWrapper">
                                ${galleryPreviewHtml}
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Titre (optionnel)</label>
                            <input type="text" name="title" value="${isEdit ? data.title : ''}" placeholder="Titre de l'image">
                        </div>
                        <div class="form-group">
                            <label>Ordre d'affichage</label>
                            <input type="number" name="order_index" value="${isEdit ? data.order_index : 0}" min="0">
                        </div>
                    `;
                    break;

                case 'video':
                    const articleOptionsVideo = articlesCache.length > 0 ?
                        articlesCache.map(a =>
                            `<option value="${a.id}" ${isEdit && data.article_id == a.id ? 'selected' : ''}>${a.title}</option>`
                        ).join('') :
                        '<option value="">Chargement des articles...</option>';

                    const videoThumbHtml = currentImagePreview && currentImagePreview.trim() !== '' ?
                        `<img src="${currentImagePreview}" style="max-width:200px;max-height:150px;border-radius:4px;border:1px solid #333;" id="imagePreview" alt="Aperçu de la vignette">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeImage()" style="margin-top:8px;">
                            <i class="fas fa-times"></i> Supprimer la vignette
                        </button>` :
                        '<p style="color:#666;font-size:13px;">Aucune vignette sélectionnée</p>';

                    html = `
                        <input type="hidden" name="id" value="${isEdit ? data.id : ''}">
                        <div class="form-group">
                            <label>Article *</label>
                            <select name="article_id" required>
                                <option value="">Sélectionner un article</option>
                                ${articleOptionsVideo}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>URL de la vidéo *</label>
                            <input type="text" name="video_url" required value="${isEdit ? data.video_url : ''}" placeholder="https://www.youtube.com/watch?v=... ou URL directe">
                            <small style="color:#666;display:block;margin-top:4px;">YouTube, Dailymotion, Vimeo, ou URL directe</small>
                        </div>
                        <div class="form-group">
                            <label>URL de la vignette</label>
                            <input type="text" name="thumbnail_url" id="thumbnailUrlInput" value="${isEdit ? data.thumbnail_url : ''}" placeholder="http://exemple.com/vignette.jpg">
                            <small style="color:#666;display:block;margin-top:4px;">Ou uploader une image ci-dessous</small>
                        </div>
                        <div class="form-group">
                            <label>Uploader une vignette</label>
                            <input type="file" id="imageInput" accept="image/*" onchange="handleImageSelect(event)">
                            <small style="color:#666;display:block;margin-top:4px;">Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB)</small>
                        </div>
                        <div class="image-preview-container ${currentImagePreview && currentImagePreview.trim() !== '' ? 'active' : ''}" id="imagePreviewContainer">
                            <div id="imagePreviewWrapper">
                                ${videoThumbHtml}
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Titre (optionnel)</label>
                            <input type="text" name="title" value="${isEdit ? data.title : ''}" placeholder="Titre de la vidéo">
                        </div>
                        <div class="form-group">
                            <label>Durée</label>
                            <input type="text" name="duration" value="${isEdit ? data.duration : ''}" placeholder="MM:SS ou HH:MM:SS">
                        </div>
                        <div class="form-group">
                            <label>Ordre d'affichage</label>
                            <input type="number" name="order_index" value="${isEdit ? data.order_index : 0}" min="0">
                        </div>
                    `;
                    break;

                case 'user':
                    html = `
                        <input type="hidden" name="id" value="${isEdit ? data.id : ''}">
                        <div class="form-group">
                            <label>Nom d'utilisateur *</label>
                            <input type="text" name="username" required value="${isEdit ? data.username : ''}" placeholder="username">
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required value="${isEdit ? data.email : ''}" placeholder="email@exemple.com">
                        </div>
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" name="full_name" value="${isEdit ? data.full_name : ''}" placeholder="Nom prénom">
                        </div>
                        <div class="form-group">
                            <label>Mot de passe ${isEdit ? '(laisser vide pour ne pas modifier)' : '*'}</label>
                            <input type="password" name="password" ${isEdit ? '' : 'required'} placeholder="Mot de passe">
                        </div>
                        <div class="form-group">
                            <label>Rôle</label>
                            <select name="role">
                                <option value="user" ${isEdit && data.role == 'user' ? 'selected' : ''}>Utilisateur</option>
                                <option value="editor" ${isEdit && data.role == 'editor' ? 'selected' : ''}>Éditeur</option>
                                <option value="admin" ${isEdit && data.role == 'admin' ? 'selected' : ''}>Administrateur</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Statut</label>
                            <select name="status">
                                <option value="active" ${isEdit && data.status == 'active' ? 'selected' : ''}>Actif</option>
                                <option value="inactive" ${isEdit && data.status == 'inactive' ? 'selected' : ''}>Inactif</option>
                            </select>
                        </div>
                    `;
                    break;
            }

            body.innerHTML = html;

            // Pour la galerie, mettre à jour le champ image_url quand une image est uploadée
            if (type === 'gallery' || type === 'video') {
                // Observer les changements du champ image_url pour mettre à jour l'aperçu
                const urlInput = document.getElementById(type === 'gallery' ? 'imageUrlInput' : 'thumbnailUrlInput');
                if (urlInput) {
                    urlInput.addEventListener('input', function() {
                        const previewWrapper = document.getElementById('imagePreviewWrapper');
                        if (this.value && this.value.trim() !== '') {
                            previewWrapper.innerHTML = `
                                <img src="${this.value}" style="max-width:200px;max-height:150px;border-radius:4px;border:1px solid #333;" alt="Aperçu">
                                <button type="button" class="btn btn-danger btn-sm" onclick="document.getElementById('imagePreviewWrapper').innerHTML='<p style=\\'color:#666;font-size:13px;\\'>Aucune image sélectionnée</p>';document.getElementById('imagePreviewContainer').classList.remove('active');" style="margin-top:8px;">
                                    <i class="fas fa-times"></i> Supprimer
                                </button>
                            `;
                            document.getElementById('imagePreviewContainer').classList.add('active');
                            currentImagePreview = this.value;
                        }
                    });
                }
            }

            // Charger les articles pour les selects si besoin
            if (type === 'gallery' || type === 'video') {
                loadArticlesForSelect().then(() => {
                    // Mettre à jour les options du select
                    const select = document.querySelector('select[name="article_id"]');
                    if (select) {
                        const currentValue = select.value;
                        select.innerHTML = `
                            <option value="">Sélectionner un article</option>
                            ${articlesCache.map(a => 
                                `<option value="${a.id}" ${currentValue == a.id ? 'selected' : ''}>${a.title}</option>`
                            ).join('')}
                        `;
                    }
                });
            }

            modal.classList.add('active');
        }

        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('active');
            editingId = null;
            editingType = null;
            currentImageFile = null;
            currentImagePreview = null;
        }

        // ============================================================
        // SAUVEGARDE
        // ============================================================
        async function saveItem(e) {
            e.preventDefault();
            const form = document.getElementById('modalForm');
            const formData = new FormData(form);
            const data = {};

            formData.forEach((value, key) => {
                if (key !== 'image' && key !== 'file') {
                    data[key] = value;
                }
            });

            const isEdit = editingId !== null;
            const type = editingType;

            // Gestion de l'image
            if (currentImageFile && typeof currentImageFile === 'string') {
                if (type === 'gallery') {
                    data.image_url = currentImageFile;
                } else if (type === 'video') {
                    data.thumbnail_url = currentImageFile;
                } else {
                    data.image = currentImageFile;
                }
            } else if (currentImagePreview && typeof currentImagePreview === 'string') {
                if (type === 'gallery' && !data.image_url) {
                    data.image_url = currentImagePreview;
                } else if (type === 'video' && !data.thumbnail_url) {
                    data.thumbnail_url = currentImagePreview;
                } else if (type === 'article' && !data.image) {
                    data.image = currentImagePreview;
                }
            }

            if (data.remove_image === '1') {
                if (type === 'gallery') {
                    data.image_url = '';
                } else if (type === 'video') {
                    data.thumbnail_url = '';
                } else {
                    data.image = '';
                }
            }
            delete data.remove_image;

            let apiAction = '';
            let method = 'POST';

            switch (type) {
                case 'category':
                    apiAction = isEdit ? 'updateCategory' : 'createCategory';
                    method = isEdit ? 'PUT' : 'POST';
                    break;
                case 'article':
                    apiAction = isEdit ? 'updateArticle' : 'createArticle';
                    method = isEdit ? 'PUT' : 'POST';
                    break;
                case 'gallery':
                    apiAction = isEdit ? 'updateGallery' : 'createGallery';
                    method = isEdit ? 'PUT' : 'POST';
                    break;
                case 'video':
                    apiAction = isEdit ? 'updateVideo' : 'createVideo';
                    method = isEdit ? 'PUT' : 'POST';
                    break;
                case 'user':
                    apiAction = isEdit ? 'updateUser' : 'createUser';
                    method = isEdit ? 'PUT' : 'POST';
                    break;
                default:
                    return;
            }

            let url = `${API_URL}&api_action=${apiAction}`;
            if (isEdit) url += `&id=${editingId}`;

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alert(result.data.message || 'Opération réussie');
                    closeModal();
                    
                    if (type === 'category') {
                        loadCategories();
                        loadStats();
                        loadCategoriesForSelect();
                    } else if (type === 'article') {
                        loadArticles();
                        loadStats();
                    } else if (type === 'gallery') {
                        loadGallery();
                        loadStats();
                    } else if (type === 'video') {
                        loadVideos();
                        loadStats();
                    } else if (type === 'user') {
                        loadUsers();
                        loadStats();
                    }
                } else {
                    alert('Erreur: ' + (result.error || 'Erreur inconnue'));
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        }

        // ============================================================
        // INITIALISATION
        // ============================================================
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            if (PERMISSIONS.canManageCategories) loadCategories();
            if (PERMISSIONS.canViewArticles) {
                loadArticles();
                loadArticlesForSelect();
            }
            loadGallery();
            loadVideos();
            if (PERMISSIONS.canManageUsers) loadUsers();
            loadCategoriesForSelect();
        });

        document.getElementById('modalOverlay').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

</body>
</html>