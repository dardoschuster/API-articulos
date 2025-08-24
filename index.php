<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

// Configuración de paginación
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = isset($_GET['per_page']) ? max(1, intval($_GET['per_page'])) : 5;

// Leer el archivo JSON
$json_file = 'articulos.json';
if (!file_exists($json_file)) {
    echo json_encode(['error' => 'Archivo no encontrado']);
    exit;
}
$data = json_decode(file_get_contents($json_file), true);

$total = count($data);
$start = ($page - 1) * $per_page;
$end = min($start + $per_page, $total);
$paginated = array_slice($data, $start, $per_page);

// Respuesta con paginación
echo json_encode([
    'page' => $page,
    'per_page' => $per_page,
    'total' => $total,
    'total_pages' => ceil($total / $per_page),
    'items' => $paginated
]);
?>
