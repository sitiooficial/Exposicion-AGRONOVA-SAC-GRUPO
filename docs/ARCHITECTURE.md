# Documentación de la Arquitectura - AgroNova S.A.C.

## 1. Patrón de Diseño: MVC
El sistema está construido bajo el patrón **Modelo-Vista-Controlador**, permitiendo una separación modular de las preocupaciones.

### 1.1. Modelo (Model)
- **Ubicación**: `src/Models/`
- **Responsabilidad**: Representa los datos y la lógica de negocio. Se encarga de las consultas a la base de datos MySQL y la validación de reglas de negocio (ej. validación de stock disponible).
- **Ejemplos**: `Product.php`, `User.php`, `Sale.php`.

### 1.2. Vista (View)
- **Ubicación**: `src/Views/` y `src/Public/`
- **Responsabilidad**: Interfaz que ve el usuario final. Recibe datos del controlador y los presenta. Utiliza HTML para la estructura, CSS para el diseño y JavaScript para la interactividad del lado del cliente.
- **Ejemplos**: `dashboard.php`, `inventory_list.php`.

### 1.3. Controlador (Controller)
- **Ubicación**: `src/Controllers/`
- **Responsabilidad**: El cerebro del sistema. Recibe las peticiones del usuario, interactúa con el Modelo para obtener o modificar datos, y decide qué Vista mostrar.
- **Ejemplos**: `AuthController.php`, `InventoryController.php`.

## 2. Base de Datos
El sistema utiliza **MySQL** como motor de base de datos relacional.

### Esquema Sugerido (Tablas Principales)
1. **users**: id, username, password, role_id, email.
2. **roles**: id, name (Admin, Cliente, Operador).
3. **products**: id, name, description, sku, stock_quantity, price, category_id.
4. **categories**: id, name.
5. **sales**: id, user_id, total_amount, sale_date.
6. **sale_details**: id, sale_id, product_id, quantity, unit_price.

## 3. Stack Tecnológico Detallado
- **Servidor**: Apache/Nginx.
- **Backend**: PHP 8.x (utilizando PDO para conexiones seguras).
- **Frontend**:
  - HTML5.
  - CSS3 (Flexbox/Grid para diseño responsivo).
  - JavaScript (Fetch API para peticiones asíncronas).
- **Base de Datos**: MySQL 8.0.

## 4. Seguridad
- **Contraseñas**: Encriptación mediante `password_hash()` en PHP.
- **Acceso**: Control de sesiones para proteger rutas administrativas.
- **Inyección SQL**: Uso de sentencias preparadas (Prepared Statements).
