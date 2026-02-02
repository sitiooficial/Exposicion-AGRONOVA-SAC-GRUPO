<?php

namespace Models;

class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $stock_quantity;
    public $category_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Leer todos los productos
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear un producto
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET name=:name, description=:description, price=:price,
                      stock_quantity=:stock_quantity, category_id=:category_id";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos (opcional: solo strip_tags si es necesario,
        // pero mejor dejar el filtrado para la salida o validaciones específicas)
        $this->name = strip_tags($this->name);
        $this->description = strip_tags($this->description);

        // Vincular valores
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":stock_quantity", $this->stock_quantity);
        $stmt->bindParam(":category_id", $this->category_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Validar stock disponible
    public function hasStock($requested_quantity) {
        return $this->stock_quantity >= $requested_quantity;
    }
}
