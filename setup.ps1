# Create Folders
$folders = @(
"admin",
"admin/category",
"admin/product",
"admin/order",
"admin/users",
"admin/includes",
"api",
"assets",
"assets/css",
"assets/js",
"assets/images",
"assets/uploads",
"database",
"includes",
"vendor"
)

foreach ($folder in $folders) {
    New-Item -ItemType Directory -Force -Path $folder | Out-Null
}

# Create Files
$files = @(
"index.php",
"login.php",
"register.php",
"logout.php",
"cart.php",
"checkout.php",
"profile.php",
"orders.php",

"admin/index.php",
"admin/dashboard.php",
"admin/login.php",
"admin/logout.php",

"admin/category/add.php",
"admin/category/edit.php",
"admin/category/delete.php",
"admin/category/list.php",

"admin/product/add.php",
"admin/product/edit.php",
"admin/product/delete.php",
"admin/product/list.php",

"admin/order/pending.php",
"admin/order/delivered.php",
"admin/order/details.php",

"admin/users/list.php",

"admin/includes/header.php",
"admin/includes/sidebar.php",
"admin/includes/footer.php",

"api/login.php",
"api/register.php",
"api/add-cart.php",
"api/remove-cart.php",
"api/place-order.php",
"api/search.php",
"api/products.php",

"assets/css/style.css",
"assets/css/responsive.css",
"assets/css/admin.css",

"assets/js/app.js",
"assets/js/cart.js",
"assets/js/checkout.js",
"assets/js/admin.js",

"database/db.php",
"database/zepto.sql",

"includes/header.php",
"includes/navbar.php",
"includes/footer.php",
"includes/config.php",
"includes/session.php",
"includes/functions.php"
)

foreach ($file in $files) {
    New-Item -ItemType File -Force -Path $file | Out-Null
}

Write-Host "✅ Zepto project structure created successfully!"