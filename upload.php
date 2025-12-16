<?php
header('Content-Type: application/json');

$upload_root = 'uploads/';
$db_file = 'database.json';

// Création du dossier racine si absent
if (!is_dir($upload_root)) {
    mkdir($upload_root, 0755, true);
}

// Création du JSON si absent
if (!file_exists($db_file)) {
    file_put_contents($db_file, json_encode([]));
}

$action = $_GET['action'] ?? '';

// LISTER
if ($action === 'list') {
    echo file_get_contents($db_file);
    exit;
}

// SUPPRIMER
if ($action === 'delete' && isset($_GET['id'])) {
    $db = json_decode(file_get_contents($db_file), true);
    $id = $_GET['id'];
    if (isset($db[$id])) {
        if (file_exists($db[$id]['path'])) unlink($db[$id]['path']);
        unset($db[$id]);
        file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'success']);
    }
    exit;
}

// UPLOADER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'])) {
    $subject = preg_replace("/[^a-zA-Z0-9_]/", "", $_POST['subject']);
    $target_dir = $upload_root . $subject . '/';
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $db = json_decode(file_get_contents($db_file), true);
    $uploadedCount = 0;

    if (isset($_FILES['fileInput'])) {
        $files = $_FILES['fileInput'];
        $count = is_array($files['name']) ? count($files['name']) : 1;

        for ($i = 0; $i < $count; $i++) {
            $name = is_array($files['name']) ? $files['name'][$i] : $files['name'];
            $tmp_name = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
            
            // On génère un nom unique pour éviter les conflits
            $clean_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($name));
            $dest = $target_dir . $clean_name;

            if (move_uploaded_file($tmp_name, $dest)) {
                $db[uniqid()] = [
                    'name' => $name,
                    'subject' => $subject,
                    'path' => $dest,
                    'date' => date('d/m/Y H:i')
                ];
                $uploadedCount++;
            }
        }
    }

    file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success', 'message' => "$uploadedCount fichiers reçus"]);
    exit;
}
