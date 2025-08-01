# Inventory API (Laravel 11) - Interview Task

## 🔧 Tech Stack
- Laravel 11 (latest)
- PHP 8.2+
- Laravel Sanctum for API Authentication
- Laravel Eloquent + Service & Repository Pattern
- Laravel Cache (supports Redis, file, etc.)
- Laravel API Resources
- Queue & Events
- PHPUnit (testing)

---

## ⚡ Project Objective
Build a RESTful API for managing inventory across multiple warehouses, including stock transfers, quantity tracking, and low stock alerts.

---

## 🔀 Architecture

### Clean Code Structure with:
- `Repositories`: Handle database operations
- `Services`: Contain business logic
- `Interfaces`: Abstraction for implementation separation
- `Controllers`: Handle API requests only
- `Resources`: Format consistent JSON responses

---

## 💡 Features Implemented

### ✅ Warehouses:
- Create warehouse
- List all warehouses

### ✅ Inventory Items:
- Create item with name, SKU, price
- List & search items (filter by name and price range)

### ✅ Stock Management:
- Add or update quantity in a specific warehouse
- Get inventory of a specific warehouse (cached)
- `warehouse_id` is stored and returned in all relevant API responses

### ✅ Stock Transfer:
- Transfer inventory between warehouses
- Validate available quantity
- Save stock movement logs
- Dispatch event if remaining quantity is low

### ✅ Event: `LowStockDetected`
- Fired when stock drops below threshold (10 units)
- Currently logs the alert (can be extended to mail/SMS)

### ✅ Caching:
- Uses `Cache::remember()` to cache warehouse inventory (5 minutes)
- Automatically invalidates cache on stock changes
- Compatible with Redis, file, etc.

### ✅ Authentication:
- Token-based auth with Laravel Sanctum
- All routes protected via `auth:sanctum` middleware

### ✅ Testing:
- Unit Test: Prevent transferring more than available quantity
- Feature Test: Valid stock transfer
- Event Test: Dispatches `LowStockDetected` correctly

---

## 👁‍🗨 API Endpoints Summary

### Auth
- `POST /api/v1/login`
- `POST /api/v1/logout`

### Warehouses
- `GET /api/v1/warehouses`
- `POST /api/v1/warehouses`

### Inventory Items
- `GET /api/v1/inventory-items?name=usb&price_min=10&price_max=100`
- `POST /api/v1/inventory-items`

### Stock
- `GET /api/v1/warehouses/{id}/inventory`
- `POST /api/v1/warehouses/{id}/inventory`
- ✔️ Returns: `warehouse_id`, `item_id`, `item_name`, `quantity`

### Stock Transfers
- `POST /api/v1/stock-transfers`

---

## 🔧 How It Works

### 1. Create Warehouses & Items
- Each `InventoryItem` has a name, SKU, and price
- Each `Warehouse` is created with a name

### 2. Add Stock
- Assign quantity of an item to a warehouse
- `warehouse_id` is taken from the route (not request body)

### 3. Transfer Stock
- Deducts quantity from source warehouse
- Adds quantity to destination warehouse
- If remaining stock is < 10 → fires an event

### 4. Inventory Caching
- `GET /warehouses/{id}/inventory` is cached for 5 minutes
- Cache is auto-cleared on any stock update or transfer

---

## 📖 Setup Instructions

```bash
# Clone and Install
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

# Create test user
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')]);

# Optional: run queue worker
php artisan queue:work

# Run tests
php artisan test
