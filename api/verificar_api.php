<?php
/**
 * ============================================================
 * CLEAR SKY® — Verificación de Código (sin base de datos)
 * Archivo: api/verificar.php
 * Método:  POST  →  { "codigo": "CLRSKY-001A" }
 * Retorna: JSON  →  { "valido": true } o { "valido": false }
 * ============================================================
 */

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Cargar la lista de códigos válidos
require_once __DIR__ . '/../config/codigos.php';

// Leer el cuerpo de la petición
$body   = json_decode(file_get_contents('php://input'), true);
$codigo = isset($body['codigo']) ? strtoupper(trim($body['codigo'])) : '';

// Validar formato básico antes de buscar
if ($codigo === '' || strlen($codigo) > 32) {
    echo json_encode(['valido' => false]);
    exit;
}

// Buscar el código en el array (sin distinción de mayúsculas)
$encontrado = in_array($codigo, array_map('strtoupper', $codigos_validos));

echo json_encode(['valido' => $encontrado]);
