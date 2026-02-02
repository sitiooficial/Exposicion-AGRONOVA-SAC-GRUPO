<?php

// Autoload manual para la prueba simple
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

use Models\Product;

echo "--- Iniciando Pruebas de Inventario ---\n";

// Mock de la conexión DB (nulo para esta prueba lógica)
$db = null;
$product = new Product($db);

// Prueba 1: Validación de stock (Éxito)
$product->stock_quantity = 50;
$requested = 20;
if ($product->hasStock($requested)) {
    echo "[PASS] Prueba 1: Stock suficiente (50 >= 20)\n";
} else {
    echo "[FAIL] Prueba 1: Stock suficiente\n";
    exit(1);
}

// Prueba 2: Validación de stock (Fallo)
$product->stock_quantity = 10;
$requested = 20;
if (!$product->hasStock($requested)) {
    echo "[PASS] Prueba 2: Stock insuficiente detectado (10 < 20)\n";
} else {
    echo "[FAIL] Prueba 2: Stock insuficiente no detectado\n";
    exit(1);
}

echo "--- Todas las pruebas pasaron exitosamente ---\n";
?>
