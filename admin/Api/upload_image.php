<?php
/**
 * Upload d'images pour les articles FMK 224 TV
 * Gère l'upload, le redimensionnement et la suppression d'images
 */

// Configuration des en-têtes
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Gestion de la requête OPTIONS (pour CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ============================================================
// 1. CONFIGURATION
// ============================================================

define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp'
]);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Taille des miniatures
define('THUMB_WIDTH', 300);
define('THUMB_HEIGHT', 200);

// ============================================================
// 2. FONCTIONS
// ============================================================

function sendResponse($data, $success = true, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

function sendError($message, $statusCode = 400) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => false,
        'error' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Crée le dossier d'upload s'il n'existe pas
 */
function ensureUploadDir() {
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    if (!is_dir(UPLOAD_DIR . 'thumbs/')) {
        mkdir(UPLOAD_DIR . 'thumbs/', 0755, true);
    }
}

/**
 * Génère un nom de fichier unique
 */
function generateFilename($originalName) {
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $date = date('Ymd');
    $time = date('His');
    $random = uniqid();
    return $date . '_' . $time . '_' . $random . '.' . $extension;
}

/**
 * Vérifie si le type de fichier est autorisé
 */
function isAllowedType($mimeType, $extension) {
    $extension = strtolower($extension);
    return isset(ALLOWED_TYPES[$mimeType]) && in_array($extension, ALLOWED_EXTENSIONS);
}

/**
 * Crée une miniature de l'image
 */
function createThumbnail($sourcePath, $destPath, $width, $height) {
    list($sourceWidth, $sourceHeight, $sourceType) = getimagesize($sourcePath);
    
    // Calculer le ratio pour garder les proportions
    $ratio = min($width / $sourceWidth, $height / $sourceHeight);
    $newWidth = intval($sourceWidth * $ratio);
    $newHeight = intval($sourceHeight * $ratio);
    
    // Créer l'image source selon le type
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($sourcePath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($sourcePath);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($sourcePath);
            break;
        case IMAGETYPE_WEBP:
            $source = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false;
    }
    
    // Créer l'image miniature
    $thumb = imagecreatetruecolor($newWidth, $newHeight);
    
    // Gérer la transparence pour PNG et GIF
    if ($sourceType == IMAGETYPE_PNG || $sourceType == IMAGETYPE_GIF) {
        imagecolortransparent($thumb, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
    }
    
    // Redimensionner
    imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);
    
    // Sauvegarder la miniature
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumb, $destPath, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($thumb, $destPath, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($thumb, $destPath);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($thumb, $destPath, 85);
            break;
    }
    
    imagedestroy($source);
    imagedestroy($thumb);
    
    return true;
}

/**
 * Supprime une image et sa miniature
 */
function deleteImage($imagePath) {
    // Supprimer l'image principale
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
    
    // Supprimer la miniature
    $thumbPath = UPLOAD_DIR . 'thumbs/' . basename($imagePath);
    if (file_exists($thumbPath)) {
        unlink($thumbPath);
    }
    
    return true;
}

/**
 * Sécurise le nom de fichier
 */
function sanitizeFilename($filename) {
    // Supprimer les caractères spéciaux
    $filename = preg_replace('/[^a-zA-Z0-9\-_\.]/', '', $filename);
    // Remplacer les espaces par des underscores
    $filename = str_replace(' ', '_', $filename);
    return $filename;
}

// ============================================================
// 3. TRAITEMENT DES REQUÊTES
// ============================================================

// Assurer que le dossier d'upload existe
ensureUploadDir();

// Récupérer l'action
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'upload':
        // ===== UPLOAD D'IMAGE =====
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendError('Méthode non autorisée', 405);
        }

        // Vérifier si un fichier a été envoyé
        if (!isset($_FILES['image'])) {
            sendError('Aucune image envoyée');
        }

        $file = $_FILES['image'];

        // Vérifier les erreurs
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée par le serveur',
                UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale autorisée',
                UPLOAD_ERR_PARTIAL => 'Le fichier a été partiellement téléchargé',
                UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléchargé',
                UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
                UPLOAD_ERR_CANT_WRITE => 'Échec de l\'écriture du fichier',
                UPLOAD_ERR_EXTENSION => 'Extension PHP bloquant le téléchargement'
            ];
            sendError($errors[$file['error']] ?? 'Erreur inconnue');
        }

        // Vérifier la taille
        if ($file['size'] > MAX_FILE_SIZE) {
            sendError('Le fichier dépasse la taille maximale de 5MB');
        }

        // Vérifier le type MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!isAllowedType($mimeType, $extension)) {
            sendError('Type de fichier non autorisé. Formats acceptés: JPG, PNG, GIF, WEBP');
        }

        // Générer un nom de fichier unique
        $filename = generateFilename($file['name']);
        $filepath = UPLOAD_DIR . $filename;
        $thumbpath = UPLOAD_DIR . 'thumbs/' . $filename;

        // Déplacer le fichier
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            sendError('Erreur lors du déplacement du fichier');
        }

        // Créer la miniature
        $thumbCreated = createThumbnail($filepath, $thumbpath, THUMB_WIDTH, THUMB_HEIGHT);

        // Retourner les informations
        sendResponse([
            'filename' => $filename,
            'path' => $filepath,
            'url' => '/' . $filepath,
            'thumb_url' => '/' . $thumbpath,
            'size' => $file['size'],
            'mime_type' => $mimeType,
            'thumb_created' => $thumbCreated
        ]);
        break;

    case 'delete':
        // ===== SUPPRESSION D'IMAGE =====
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendError('Méthode non autorisée', 405);
        }

        // Récupérer le chemin de l'image
        $imagePath = isset($_GET['path']) ? $_GET['path'] : '';
        if (empty($imagePath)) {
            // Essayer de récupérer depuis le body JSON
            $input = json_decode(file_get_contents('php://input'), true);
            $imagePath = $input['path'] ?? '';
        }

        if (empty($imagePath)) {
            sendError('Chemin de l\'image manquant');
        }

        // Nettoyer le chemin
        $imagePath = ltrim($imagePath, '/');
        
        // Vérifier que le fichier existe
        if (!file_exists($imagePath)) {
            sendError('Le fichier n\'existe pas');
        }

        // Vérifier que le fichier est dans le dossier d'upload
        if (strpos($imagePath, UPLOAD_DIR) !== 0) {
            sendError('Accès non autorisé');
        }

        // Supprimer l'image
        if (deleteImage($imagePath)) {
            sendResponse([
                'message' => 'Image supprimée avec succès',
                'path' => $imagePath
            ]);
        } else {
            sendError('Erreur lors de la suppression de l\'image');
        }
        break;

    case 'list':
        // ===== LISTE DES IMAGES =====
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            sendError('Méthode non autorisée', 405);
        }

        $images = [];
        $files = glob(UPLOAD_DIR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
        
        foreach ($files as $file) {
            $filename = basename($file);
            $images[] = [
                'filename' => $filename,
                'path' => $file,
                'url' => '/' . $file,
                'thumb_url' => '/' . UPLOAD_DIR . 'thumbs/' . $filename,
                'size' => filesize($file),
                'modified' => date('Y-m-d H:i:s', filemtime($file))
            ];
        }

        sendResponse([
            'total' => count($images),
            'images' => $images
        ]);
        break;

    case 'info':
        // ===== INFORMATIONS SUR UNE IMAGE =====
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            sendError('Méthode non autorisée', 405);
        }

        $imagePath = isset($_GET['path']) ? $_GET['path'] : '';
        if (empty($imagePath)) {
            sendError('Chemin de l\'image manquant');
        }

        $imagePath = ltrim($imagePath, '/');
        
        if (!file_exists($imagePath)) {
            sendError('Le fichier n\'existe pas');
        }

        $filename = basename($imagePath);
        $thumbPath = UPLOAD_DIR . 'thumbs/' . $filename;
        
        $info = [
            'filename' => $filename,
            'path' => $imagePath,
            'url' => '/' . $imagePath,
            'thumb_url' => file_exists($thumbPath) ? '/' . $thumbPath : null,
            'size' => filesize($imagePath),
            'modified' => date('Y-m-d H:i:s', filemtime($imagePath))
        ];

        // Ajouter les dimensions de l'image
        $dimensions = getimagesize($imagePath);
        if ($dimensions) {
            $info['width'] = $dimensions[0];
            $info['height'] = $dimensions[1];
        }

        sendResponse($info);
        break;

    default:
        // Action par défaut
        sendResponse([
            'message' => 'API d\'upload d\'images FMK 224 TV',
            'version' => '1.0.0',
            'actions' => [
                'upload' => 'POST ?action=upload (envoyer un fichier)',
                'delete' => 'DELETE ?action=delete&path=/uploads/image.jpg',
                'list' => 'GET ?action=list',
                'info' => 'GET ?action=info&path=/uploads/image.jpg'
            ],
            'configuration' => [
                'upload_dir' => UPLOAD_DIR,
                'max_file_size' => MAX_FILE_SIZE . ' bytes (' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB)',
                'allowed_types' => array_keys(ALLOWED_TYPES),
                'thumb_size' => THUMB_WIDTH . 'x' . THUMB_HEIGHT
            ]
        ]);
        break;
}

?>