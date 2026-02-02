# Flujos de Secuencia - AgroNova S.A.C.

Este documento detalla los flujos de interacción entre los componentes del sistema utilizando diagramas de secuencia.

## 1. Flujo de Autenticación de Usuario
Este flujo describe cómo un usuario inicia sesión en el sistema.

```mermaid
sequenceDiagram
    participant U as Usuario
    participant V as Vista (Login)
    participant C as AuthController
    participant M as Model (User)
    participant DB as MySQL

    U->>V: Ingresa credenciales
    V->>C: POST /login (user, pass)
    C->>M: findByUsername(user)
    M->>DB: SELECT * FROM users WHERE...
    DB-->>M: Datos del usuario
    M-->>C: Objeto User o null
    C->>C: verifyPassword(pass)
    alt Credenciales Válidas
        C-->>V: Redirigir al Dashboard
        V-->>U: Muestra Dashboard
    else Credenciales Inválidas
        C-->>V: Mostrar Error
        V-->>U: "Usuario o contraseña incorrectos"
    end
```

## 2. Flujo de Registro de Nuevo Producto (Inventario)
Describe el proceso para agregar un producto al stock por parte de un administrador.

```mermaid
sequenceDiagram
    participant A as Administrador
    participant V as Vista (Add Product)
    participant C as InventoryController
    participant M as Model (Product)
    participant DB as MySQL

    A->>V: Completa formulario de producto
    V->>C: POST /products/add
    C->>M: create(data)
    M->>M: validateData()
    M->>DB: INSERT INTO products (...)
    DB-->>M: Success / ID
    M-->>C: true / success
    C-->>V: Mostrar mensaje éxito
    V-->>A: "Producto agregado correctamente"
```

## 3. Flujo de Procesamiento de Venta
Flujo simplificado de la simulación de una venta/compra en el catálogo.

```mermaid
sequenceDiagram
    participant C as Cliente
    participant V as Vista (Carrito/Checkout)
    participant CO as SalesController
    participant M as Model (Sale/Product)
    participant DB as MySQL

    C->>V: Confirmar Compra
    V->>CO: POST /checkout
    CO->>M: checkStock(product_id, qty)
    M->>DB: SELECT stock FROM products...
    DB-->>M: stock_amount
    M-->>CO: available (true/false)

    alt Hay Stock
        CO->>M: registerSale(data)
        M->>DB: INSERT INTO sales & sale_details
        CO->>M: decreaseStock(product_id, qty)
        M->>DB: UPDATE products SET stock = stock - qty
        CO-->>V: Mostrar Confirmación de Venta
        V-->>C: "¡Gracias por su compra!"
    else No hay Stock
        CO-->>V: Mostrar error de stock
        V-->>C: "Stock insuficiente"
    end
```
