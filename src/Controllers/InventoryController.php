<?php

namespace Controllers;

use Config\Database;
use Models\Product;

class InventoryController {
    private $db;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    public function listProducts() {
        $stmt = $this->product->read();
        $num = $stmt->rowCount();

        $products_arr = array();
        if($num > 0) {
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                extract($row);
                $product_item = array(
                    "id" => $id,
                    "name" => $name,
                    "description" => $description,
                    "price" => $price,
                    "stock" => $stock_quantity
                );
                array_push($products_arr, $product_item);
            }
        }

        // En una aplicación real, se cargaría una vista aquí
        // include_once '../Views/inventory_list.php';
        return $products_arr;
    }

    public function addProduct($data) {
        $this->product->name = $data['name'];
        $this->product->description = $data['description'];
        $this->product->price = $data['price'];
        $this->product->stock_quantity = $data['stock_quantity'];
        $this->product->category_id = $data['category_id'];

        if($this->product->create()) {
            return ["status" => "success", "message" => "Producto creado."];
        } else {
            return ["status" => "error", "message" => "No se pudo crear el producto."];
        }
    }
}
