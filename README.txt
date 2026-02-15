IMS Laravel Pack (Auth + Inventory + Sales Invoice)

How to run:
1) Create fresh Laravel project (Laravel 12):
   composer create-project laravel/laravel ims
   cd ims

2) Copy/merge from this pack into your project (overwrite when asked):
   - app/
   - routes/
   - resources/
   - database/

3) Configure .env database

4) Run:
   php artisan migrate
   php artisan db:seed --class=InventorySeeder
   php artisan serve

Default login:
Email: admin@example.com
Password: password

Features:
- Auth (Login/Register/Logout)
- Categories CRUD
- Products CRUD (current_stock, reorder_level)
- Stock movements (IN/OUT/ADJUST)
- Customers CRUD
- Sales Invoice: customer name+phone, multi items, discount/tax/paid/due, print view
- Sale reduces product stock and creates StockMovement (OUT) with reference to invoice
