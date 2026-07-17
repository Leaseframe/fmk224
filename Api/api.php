<?php
/**
 * API FMK 224 TV
 * Fournit les données pour le site d'information guinéen
 * 
 * Endpoints :
 * - ?action=getArticles    → Récupère tous les articles
 * - ?action=getCategories  → Récupère toutes les catégories
 * - ?action=getArticle&id=X → Récupère un article spécifique
 * - ?action=search&q=XX    → Recherche des articles
 * - ?action=getHeroArticles → Récupère les articles à la une
 * - ?action=getArticlesByCategory&slug=X → Articles par catégorie
 * - ?action=getLatestArticles&limit=10&offset=0 → Articles paginés
 * - ?action=getGallery&article_id=X → Récupère les images de la galerie d'un article
 * - ?action=getVideos&article_id=X → Récupère les vidéos d'un article
 * - ?action=getAllGallery → Récupère toutes les images de la galerie
 * - ?action=getAllVideos → Récupère toutes les vidéos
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

// Configuration de la base de données - À MODIFIER SELON VOTRE ENVIRONNEMENT
define('DB_HOST', 'localhost');
define('DB_NAME', 'c2827117c_fmk224tv');
define('DB_USER', 'c2827117c');
define('DB_PASS', 'mDaXK2rTpJxq7q2');

// ============================================================
// 2. CLASSE DE CONNEXION À LA BASE DE DONNÉES
// ============================================================

class Database {
    private static $instance = null;
    private $pdo;
    private $connected = false;

    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
            $this->connected = true;
        } catch (PDOException $e) {
            error_log('Erreur de connexion à la base de données: ' . $e->getMessage());
            $this->connected = false;
            throw new Exception('Impossible de se connecter à la base de données: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function isConnected() {
        return $this->connected;
    }
}

// ============================================================
// 3. FONCTIONS DE RÉPONSE API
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
// 4. FONCTIONS MÉTIER
// ============================================================

/**
 * Récupère tous les articles avec leurs catégories
 */
function getArticles($pdo) {
    $stmt = $pdo->query("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug,
            c.icon as category_icon
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        ORDER BY a.is_hero DESC, a.created_at DESC
    ");
    return $stmt->fetchAll();
}

/**
 * Récupère un article par son ID
 */
function getArticleById($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug,
            c.icon as category_icon
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE a.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Incrémente le compteur de vues d'un article
 */
function incrementViews($pdo, $id) {
    $stmt = $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?");
    return $stmt->execute([$id]);
}

/**
 * Recherche des articles
 */
function searchArticles($pdo, $query) {
    $searchTerm = '*' . $query . '*';
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug,
            MATCH(s.title, s.content) AGAINST (? IN BOOLEAN MODE) as relevance
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        LEFT JOIN article_search s ON a.id = s.article_id
        WHERE MATCH(s.title, s.content) AGAINST (? IN BOOLEAN MODE)
        ORDER BY relevance DESC, a.created_at DESC
        LIMIT 50
    ");
    $stmt->execute([$searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

/**
 * Récupère les articles d'une catégorie
 */
function getArticlesByCategory($pdo, $slug) {
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE c.slug = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$slug]);
    return $stmt->fetchAll();
}

/**
 * Récupère les articles à la une
 */
function getHeroArticles($pdo) {
    $stmt = $pdo->query("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        WHERE a.is_hero = 1
        ORDER BY a.created_at DESC
        LIMIT 5
    ");
    return $stmt->fetchAll();
}

/**
 * Récupère les derniers articles avec pagination
 */
function getLatestArticles($pdo, $limit = 10, $offset = 0) {
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            c.name as category_name,
            c.slug as category_slug
        FROM articles a
        LEFT JOIN categories c ON a.category_id = c.id
        ORDER BY a.created_at DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$limit, $offset]);
    $articles = $stmt->fetchAll();
    
    // Compter le total
    $countStmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
    $total = $countStmt->fetch()['total'];
    
    return [
        'total' => $total,
        'limit' => $limit,
        'offset' => $offset,
        'articles' => $articles
    ];
}

/**
 * Récupère toutes les catégories
 */
function getCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// ============================================================
// 5. NOUVELLES FONCTIONS POUR GALERIE ET VIDÉOS
// ============================================================

/**
 * Récupère les images de la galerie d'un article
 */
function getGalleryByArticle($pdo, $articleId) {
    $stmt = $pdo->prepare("
        SELECT 
            g.*
        FROM article_gallery g
        WHERE g.article_id = ?
        ORDER BY g.order_index ASC, g.id ASC
    ");
    $stmt->execute([$articleId]);
    return $stmt->fetchAll();
}

/**
 * Récupère toutes les images de la galerie
 */
function getAllGallery($pdo) {
    $stmt = $pdo->query("
        SELECT 
            g.*,
            a.title as article_title
        FROM article_gallery g
        LEFT JOIN articles a ON g.article_id = a.id
        ORDER BY g.article_id, g.order_index ASC
    ");
    return $stmt->fetchAll();
}

/**
 * Récupère les vidéos d'un article
 */
function getVideosByArticle($pdo, $articleId) {
    $stmt = $pdo->prepare("
        SELECT 
            v.*
        FROM article_videos v
        WHERE v.article_id = ?
        ORDER BY v.order_index ASC, v.id ASC
    ");
    $stmt->execute([$articleId]);
    return $stmt->fetchAll();
}

/**
 * Récupère toutes les vidéos
 */
function getAllVideos($pdo) {
    $stmt = $pdo->query("
        SELECT 
            v.*,
            a.title as article_title
        FROM article_videos v
        LEFT JOIN articles a ON v.article_id = a.id
        ORDER BY v.article_id, v.order_index ASC
    ");
    return $stmt->fetchAll();
}

// ============================================================
// 6. ROUTAGE DES REQUÊTES API
// ============================================================

try {
    // Connexion à la base de données
    $db = Database::getInstance();
    if (!$db->isConnected()) {
        sendError('Impossible de se connecter à la base de données', 500);
    }

    $pdo = $db->getConnection();
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    switch ($action) {
        case 'getArticles':
            // Récupère tous les articles
            $articles = getArticles($pdo);
            sendResponse($articles);
            break;

        case 'getCategories':
            // Récupère toutes les catégories
            $categories = getCategories($pdo);
            sendResponse($categories);
            break;

        case 'getArticle':
            // Récupère un article spécifique
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            if ($id <= 0) {
                sendError('ID d\'article invalide', 400);
            }
            
            $article = getArticleById($pdo, $id);
            if (!$article) {
                sendError('Article non trouvé', 404);
            }
            
            // Incrémenter le compteur de vues (en arrière-plan)
            incrementViews($pdo, $id);
            
            sendResponse($article);
            break;

        case 'search':
            // Recherche d'articles
            $query = isset($_GET['q']) ? trim($_GET['q']) : '';
            if (empty($query)) {
                sendError('Terme de recherche manquant', 400);
            }
            
            $results = searchArticles($pdo, $query);
            sendResponse([
                'query' => $query,
                'total' => count($results),
                'articles' => $results
            ]);
            break;

        case 'getArticlesByCategory':
            // Récupère les articles d'une catégorie
            $slug = isset($_GET['slug']) ? $_GET['slug'] : '';
            if (empty($slug)) {
                sendError('Slug de catégorie manquant', 400);
            }
            
            $articles = getArticlesByCategory($pdo, $slug);
            sendResponse([
                'category' => $slug,
                'total' => count($articles),
                'articles' => $articles
            ]);
            break;

        case 'getLatestArticles':
            // Récupère les derniers articles avec pagination
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
            $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
            $limit = min($limit, 50); // Limiter à 50 max
            
            $result = getLatestArticles($pdo, $limit, $offset);
            sendResponse($result);
            break;

        case 'getHeroArticles':
            // Récupère les articles à la une
            $articles = getHeroArticles($pdo);
            sendResponse($articles);
            break;

        case 'getStats':
            // Récupère les statistiques
            $totalArticles = $pdo->query("SELECT COUNT(*) as total FROM articles")->fetch()['total'];
            $totalCategories = $pdo->query("SELECT COUNT(*) as total FROM categories")->fetch()['total'];
            $totalViews = $pdo->query("SELECT SUM(views) as total FROM articles")->fetch()['total'];
            
            sendResponse([
                'total_articles' => $totalArticles,
                'total_categories' => $totalCategories,
                'total_views' => $totalViews,
                'last_update' => date('Y-m-d H:i:s')
            ]);
            break;

        // ============================================================
        // NOUVEAUX ENDPOINTS POUR GALERIE ET VIDÉOS
        // ============================================================

        case 'getGallery':
            // Récupère les images de la galerie d'un article
            $articleId = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;
            if ($articleId <= 0) {
                sendError('ID d\'article invalide', 400);
            }
            
            $gallery = getGalleryByArticle($pdo, $articleId);
            sendResponse($gallery);
            break;

        case 'getVideos':
            // Récupère les vidéos d'un article
            $articleId = isset($_GET['article_id']) ? intval($_GET['article_id']) : 0;
            if ($articleId <= 0) {
                sendError('ID d\'article invalide', 400);
            }
            
            $videos = getVideosByArticle($pdo, $articleId);
            sendResponse($videos);
            break;

        case 'getAllGallery':
            // Récupère toutes les images de la galerie
            $gallery = getAllGallery($pdo);
            sendResponse($gallery);
            break;

        case 'getAllVideos':
            // Récupère toutes les vidéos
            $videos = getAllVideos($pdo);
            sendResponse($videos);
            break;

        default:
            // Action par défaut : informations sur l'API
            sendResponse([
                'message' => 'API FMK 224 TV - Bienvenue',
                'version' => '1.0.0',
                'endpoints' => [
                    'getArticles' => '?action=getArticles',
                    'getCategories' => '?action=getCategories',
                    'getArticle' => '?action=getArticle&id=X',
                    'search' => '?action=search&q=terme',
                    'getArticlesByCategory' => '?action=getArticlesByCategory&slug=nom-categorie',
                    'getLatestArticles' => '?action=getLatestArticles&limit=10&offset=0',
                    'getHeroArticles' => '?action=getHeroArticles',
                    'getStats' => '?action=getStats',
                    'getGallery' => '?action=getGallery&article_id=X',
                    'getVideos' => '?action=getVideos&article_id=X',
                    'getAllGallery' => '?action=getAllGallery',
                    'getAllVideos' => '?action=getAllVideos'
                ],
                'database' => 'MySQL',
                'tables' => [
                    'categories' => 'Catégories d\'articles',
                    'articles' => 'Articles d\'information',
                    'article_search' => 'Table de recherche FULLTEXT',
                    'article_gallery' => 'Images de la galerie des articles',
                    'article_videos' => 'Vidéos associées aux articles'
                ]
            ]);
            break;
    }

} catch (Exception $e) {
    error_log('API Error: ' . $e->getMessage());
    sendError('Une erreur est survenue: ' . $e->getMessage(), 500);
}

?>