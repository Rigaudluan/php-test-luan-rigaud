<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/InvoiceService.php';
require_once __DIR__ . '/../src/InvoiceController.php';

$repository  = new InvoiceRepository(__DIR__ . '/../data/invoices.json');
$service     = new InvoiceService($repository);
$controller  = new InvoiceController($service);

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':   $controller->list();   break;
    case 'detail': $controller->detail(); break;
    case 'pay':    $controller->pay();    break;
    default:
        http_response_code(404);
        echo 'Not found. You should try starting with listing invoices: <a href="?action=list">?action=list</a>';
}
