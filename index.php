<?php
// Set error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Define base path
$base_path = __DIR__;

// Include required files
require_once $base_path . '/config/database.php';
require_once $base_path . '/models/Mahasiswa.php';
require_once $base_path . '/models/Jurusan.php';
require_once $base_path . '/controllers/MahasiswaController.php';
require_once $base_path . '/controllers/JurusanController.php';

// Get page and action
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Route the request
switch ($page) {
    case 'dashboard':
        // Get counts for dashboard
        $database = new Database();
        $db = $database->getConnection();
        
        $mahasiswa = new Mahasiswa($db);
        $total_mahasiswa = $mahasiswa->read()->rowCount();
        
        $jurusan = new Jurusan($db);
        $total_jurusan = $jurusan->read()->rowCount();
        
        include $base_path . '/views/dashboard.php';
        break;
        
    case 'mahasiswa':
        $controller = new MahasiswaController();
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'update':
                $controller->update($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    case 'jurusan':
        $controller = new JurusanController();
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        
        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'update':
                $controller->update($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
        
    default:
        include $base_path . '/views/404.php';
}
?>
