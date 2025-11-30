<?php
// Autoload sederhana
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $file = __DIR__ . '/' . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Ambil parameter dari URL
$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Routing
try {
    switch ($controller) {
        case 'kendaraan':
            require_once __DIR__ . '/controllers/KendaraanController.php';
            $ctrl = new KendaraanController();

            switch ($action) {
                case 'index': $ctrl->index(); break;
                case 'create': $ctrl->create(); break;
                case 'store': $ctrl->store(); break;
                case 'edit': $ctrl->edit($id); break;
                case 'update': $ctrl->update(); break;
                case 'delete': $ctrl->delete($id); break;
                default: $ctrl->index();
            }
            break;

        case 'pelanggan':
            require_once __DIR__ . '/controllers/PelangganController.php';
            $ctrl = new PelangganController();

            switch ($action) {
                case 'index': $ctrl->index(); break;
                case 'create': $ctrl->create(); break;
                case 'store': $ctrl->store(); break;
                case 'edit': $ctrl->edit($id); break;
                case 'update': $ctrl->update(); break;
                case 'delete': $ctrl->delete($id); break;
                default: $ctrl->index();
            }
            break;

        case 'order':
            require_once __DIR__ . '/controllers/OrderServiceController.php';
            $ctrl = new OrderServiceController();

            switch ($action) {
                case 'index': $ctrl->index(); break;
                case 'create': $ctrl->create(); break;
                case 'store': $ctrl->store(); break;
                default: $ctrl->index();
            }
            break;

        case 'home':
        default:
            require_once __DIR__ . '/views/home.php';
            break;
    }
} catch (Exception $e) {
    echo "<h1>Error</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<a href='index.php'>Kembali ke Home</a>";
}
