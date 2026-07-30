


<?php

//ATTENTION J'AI PAS UTILISÉ LES FICHIERS D'ENVIRONNEMENT PARCE QUE NOUS UTILISONS DES DONNÉES FICTIVES 


session_start();
header('Content-Type: application/json');

// CONFIG BDD local 
//$servername = "localhost";
//$username   = "root";
//$password   = "";
//$dbname     = "eco_users";


$servername = "sql102.infinityfree.com";
$username   = "if0_42434564";
$password   = "GtVuN4wP6naB";
$dbname     = "if0_42434564_eco_users";

// CONNEXION 
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur BDD: ' . $conn->connect_error]);
    exit;
}

$conn->set_charset("utf8mb4");

// ==================== ROUTEUR ====================
$action = $_GET['action'] ?? '';

switch ($action) {

    // ---------- SIGNALER DANGER ----------
    case 'signaler_danger':
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecte']);
            exit;
        }

        $type        = $_POST['type']        ?? '';
        $description = $_POST['description'] ?? '';
        $latitude    = $_POST['latitude']    ?? null;
        $longitude   = $_POST['longitude']   ?? null;
        $accuracy    = $_POST['accuracy']    ?? null;
        $user_id     = $_POST['user_id']     ?? $_SESSION['user_id'];

        if (empty($type) || empty($description)) {
            echo json_encode(['success' => false, 'message' => 'Type et description requis']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO dangers 
            (user_id, type, description, latitude, longitude, accuracy, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())");
        
        $stmt->bind_param("issddi", $user_id, $type, $description, $latitude, $longitude, $accuracy);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Danger signale avec succes',
                'id' => $conn->insert_id
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        break;


    // ---------- SIGNALER DEPOT ----------
    case 'signaler_depot':
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecte']);
            exit;
        }

        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errorMsg = 'Photo requise';
            switch ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE: $errorMsg = 'Fichier trop volumineux'; break;
                case UPLOAD_ERR_PARTIAL:   $errorMsg = 'Upload incomplet'; break;
            }
            echo json_encode(['success' => false, 'message' => $errorMsg]);
            exit;
        }

        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($ext, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Format non autorise (JPG, PNG, GIF, WEBP)']);
            exit;
        }

        $fileName = uniqid('depot_', true) . '.' . $ext;
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $description = $_POST['description'] ?? '';
            $latitude    = $_POST['latitude']  ?? null;
            $longitude   = $_POST['longitude'] ?? null;
            $user_id     = $_POST['user_id']   ?? $_SESSION['user_id'];

            $stmt = $conn->prepare("INSERT INTO depots 
                (user_id, photo_path, description, latitude, longitude, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())");
            
            $stmt->bind_param("issdd", $user_id, $relPath, $description, $latitude, $longitude);
            $relPath = 'uploads/' . $fileName;
            
            if ($stmt->execute()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Depot signale avec succes',
                    'id' => $conn->insert_id
                ]);
            } else {
                @unlink($targetPath);
                echo json_encode(['success' => false, 'message' => 'Erreur BDD: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur deplacement fichier']);
        }
        break;


    // ---------- ACTION INCONNUE ----------
    default:
        echo json_encode(['success' => false, 'message' => 'Action inconnue: ' . $action]);
}

$conn->close();
?>
