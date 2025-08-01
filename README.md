# Inventory API (Laravel 11) - Interview Task

## 🔧 Tech Stack

* Laravel 11 (latest)
* PHP 8.2+
* Laravel Sanctum for API Authentication
* Laravel Eloquent + Service & Repository Pattern
* Laravel Cache (supports Redis, file, etc.)
* Laravel API Resources
* Queue & Events
* PHPUnit (testing)

---

## ⚡ Project Objective

بناء RESTful API بسيط لإدارة المخزون بين عدة مخازن (Warehouses) مع خاصية نقل المخزون (Stock Transfers)، والتحقق من الكمية، والتنبيه عند الانخفاض.

---

## 🔀 Architecture

### Clean Code Structure with:

* `Repositories` (تتعامل مع البيانات)
* `Services` (تحوي اللوجيك)
* `Interfaces` (لفصل التنفيذ)
* `Controllers` (API layer فقط)
* `Resources` (لإخراج JSON نظيف)

---

## 💡 Features Implemented

### ✅ Warehouses:

* Create warehouse
* List warehouses

### ✅ Inventory Items:

* Create item (name, sku, price)
* List + Search with filters (name, price range)

### ✅ Stock Management:

* Add or update quantity in specific warehouse
* Get inventory of a specific warehouse (with Laravel Cache)
* `warehouse_id` يتم حفظه فعليًا وربطه بالمنتج، ويظهر في الـ API response

### ✅ Stock Transfer:

* Transfer quantity between warehouses
* Validate quantity available
* Save log in `stock_transfers`
* Trigger event if quantity becomes low

### ✅ Event: `LowStockDetected`

* Fired when stock drops below threshold (10)
* Listener logs the alert (can be extended to mail/SMS)

### ✅ Caching:

* Uses `Cache::remember()` to cache inventory per warehouse
* Invalidates cache on update/transfer
* Works with any driver (Redis, file, etc.)

### ✅ Authentication:

* Laravel Sanctum with token-based auth
* Protected endpoints via `auth:sanctum`

### ✅ Testing:

* Unit Test: prevent over-transfer
* Feature Test: successful stock transfer
* Event Test: `LowStockDetected` gets dispatched

---

## 👁‍🗨 API Endpoints Summary

### Auth

* `POST /api/v1/login`
* `POST /api/v1/logout`

### Warehouses

* `GET /api/v1/warehouses`
* `POST /api/v1/warehouses`

### Inventory Items

* `GET /api/v1/inventory-items?name=usb&price_min=10&price_max=100`
* `POST /api/v1/inventory-items`

### Stock

* `GET /api/v1/warehouses/{id}/inventory`
* `POST /api/v1/warehouses/{id}/inventory`
* ✔️ Returns: `warehouse_id`, `item_id`, `item_name`, `quantity`

### Stock Transfers

* `POST /api/v1/stock-transfers`

---

## 🔧 How It Works

### 1. Add Warehouses & Inventory Items

* كل منتج (InventoryItem) بيكون ليه SKU وسعر
* كل مخزن (Warehouse) ليه location

### 2. Add Stock to Warehouse

* بتربط المنتج بالمخزن + الكمية (Stock)
* `warehouse_id` بيتسجل تلقائيًا بناءً على المسار

### 3. نقل المخزون

* لما تنقل منتج من مخزن لآخر:

    * بيتم خصم الكمية من المصدر
    * وإضافتها للمستقبل
    * لو الكمية فاضلة أقل من 10 => بيتم إطلاق الحدث

### 4. الكاش

* API `GET /warehouses/{id}/inventory` بترجع النتيجة من الكاش لمدة 5 دقايق
* وأي تعديل في الكمية بيمسح الكاش تلقائيًا

---

## 📖 Setup Instructions

```bash
# Clone and Install
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate

# Create test user (email: admin@example.com, pass: password)
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password')]);

# Optional: run queue
php artisan queue:work

# Run tests
php artisan test
```

---

## 📋 Postman Collection

* ملف JSON مرفق: `InventoryAPI.postman_collection.json`
* فيه كل الـ APIs مع login و token جاهز

---

## 🚀 Ready for Production

* الكود نظيف وقابل للتوسيع
* يدعم Redis / Mail / Notifications بسهولة
* مبني على مبادئ SOLID

---

بالتوفيق في الانترويو ✨ ولو اتسألت "اشرحلي انت عملت إيه؟" → استخدم الكلام هنا بثقة 🚀
# inventory-system
