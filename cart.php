
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAURIM | QuickKart</title>
    <meta name="description" content="Review your premium grocery selections and checkout instantly on QuickKart.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

  <!-- SIDE CART DRAWER (OFFCANVAS POPUP) -->
<div class="offcanvas offcanvas-end border-0 shadow-lg premium-cart-drawer" tabindex="-1" id="quickKartCartDrawer" aria-labelledby="quickKartCartDrawerLabel" style="width: 420px;">
    
    <!-- DRAWER HEADER -->
    <div class="offcanvas-header border-bottom py-3 px-4 bg-white sticky-top">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-bag-shopping text-success fs-4"></i>
            <h5 class="offcanvas-title fw-bold text-dark" id="quickKartCartDrawerLabel">My Basket</h5>
            <span class="badge bg-soft-success text-success rounded-pill px-2 py-1 text-xs" id="drawerCartCount">2 Items</span>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <!-- DRAWER BODY (SCROLLABLE) -->
    <div class="offcanvas-body p-0 bg-light d-flex flex-column justify-content-between">
        
        <div class="drawer-scrollable-content p-3">
            
            <!-- FREE DELIVERY PROGRESS BAR -->
            <div class="card border-0 shadow-xs rounded-3 p-3 mb-3 bg-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-truck-fast text-warning animated-truck"></i>
                    <span class="text-xs fw-semibold text-dark" id="drawerProgressText">
                        Add <strong>₹150</strong> more for <strong>FREE Delivery</strong>
                    </span>
                </div>
                <div class="progress rounded-pill" style="height: 6px;">
                    <div class="progress-bar bg-success rounded-pill" id="drawerProgressBar" role="progressbar" style="width: 75%"></div>
                </div>
            </div>

            <!-- DYNAMIC CART ITEMS CONTAINER -->
            <div class="d-flex flex-column gap-2" id="drawerCartItems">
                
                <!-- Item Card 1 -->
                <div class="card border-0 shadow-xs rounded-3 p-3 bg-white drawer-item-card" data-product-id="101">
                    <div class="d-flex align-items-start gap-3">
                        <img src="https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&auto=format&fit=crop&q=60" alt="Mustard Oil" class="img-fluid rounded border p-1" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold text-dark text-sm mb-0 text-truncate-2">Fortune Premium Kachi Ghani Pure Mustard Oil</h6>
                            <span class="text-muted text-xs d-block mb-1">1 L</span>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div>
                                    <span class="fw-extrabold text-dark text-sm drawer-item-price" data-unit-price="175">₹350</span>
                                    <span class="text-muted text-decoration-line-through text-xs ms-1">₹390</span>
                                </div>
                                
                                <!-- Compact Quantity Controller -->
                                <div class="quantity-selector-drawer d-flex align-items-center bg-light rounded-pill p-1 border">
                                    <button class="btn btn-sm rounded-circle bg-white shadow-xs p-0 d-flex align-items-center justify-content-center drawer-qty-minus" style="width:24px; height:24px;"><i class="fa-solid fa-minus fs-xs text-muted"></i></button>
                                    <span class="fw-bold px-2 text-dark text-xs current-drawer-qty">2</span>
                                    <button class="btn btn-sm rounded-circle bg-white shadow-xs p-0 d-flex align-items-center justify-content-center drawer-qty-plus" style="width:24px; height:24px;"><i class="fa-solid fa-plus fs-xs text-success"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item Card 2 -->
                <div class="card border-0 shadow-xs rounded-3 p-3 bg-white drawer-item-card" data-product-id="102">
                    <div class="d-flex align-items-start gap-3">
                        <img src="https://images.unsplash.com/photo-1553279768-865429fa0078?w=100&auto=format&fit=crop&q=60" alt="Mangoes" class="img-fluid rounded border p-1" style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold text-dark text-sm mb-0 text-truncate-2">Fresh Alphonso Mangoes (Devgad)</h6>
                            <span class="text-muted text-xs d-block mb-1">1 kg</span>
                            <div class="d-flex align-items-center justify-content-between mt-2">
                                <div>
                                    <span class="fw-extrabold text-dark text-sm drawer-item-price" data-unit-price="350">₹350</span>
                                    <span class="text-muted text-decoration-line-through text-xs ms-1">₹450</span>
                                </div>
                                <div class="quantity-selector-drawer d-flex align-items-center bg-light rounded-pill p-1 border">
                                    <button class="btn btn-sm rounded-circle bg-white shadow-xs p-0 d-flex align-items-center justify-content-center drawer-qty-minus" style="width:24px; height:24px;"><i class="fa-solid fa-minus fs-xs text-muted"></i></button>
                                    <span class="fw-bold px-2 text-dark text-xs current-drawer-qty">1</span>
                                    <button class="btn btn-sm rounded-circle bg-white shadow-xs p-0 d-flex align-items-center justify-content-center drawer-qty-plus" style="width:24px; height:24px;"><i class="fa-solid fa-plus fs-xs text-success"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- BILL DETAILS CARD -->
            <div class="card border-0 shadow-xs rounded-3 p-3 mt-3 bg-white">
                <h6 class="fw-bold text-dark text-sm mb-3">Bill Details</h6>
                <div class="d-flex flex-column gap-2 border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between text-xs text-muted">
                        <span>Item Total</span>
                        <span id="drawerSubtotal">₹700</span>
                    </div>
                    <div class="d-flex justify-content-between text-xs text-success">
                        <span>Product Discount</span>
                        <span id="drawerDiscount">-₹140</span>
                    </div>
                    <div class="d-flex justify-content-between text-xs text-muted">
                        <span>Delivery Partner Fee</span>
                        <span>₹35</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center text-dark fw-bold text-sm">
                    <span>Grand Total</span>
                    <span id="drawerGrandTotal">₹595</span>
                </div>
            </div>

        </div>

        <!-- STICKY FOOTER IN DRAWER -->
        <div class="p-3 bg-white border-top shadow-sm sticky-bottom">
            <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                <div>
                   <span class="text-muted d-block" style="font-size:10px; text-transform:uppercase;">
    Total To Pay
</span>
                    <span class="fw-extrabold text-dark fs-5" id="drawerFooterTotal">₹595</span>
                </div>
                <div class="text-end">
                    <span class="badge bg-soft-success text-success text-xs font-bold px-2 py-1">Saved ₹140!</span>
                </div>
            </div>
            <button class="btn btn-success w-100 py-2-5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" id="drawerCheckoutBtn">
                Proceed to Checkout <i class="fa-solid fa-chevron-right fs-xs"></i>
            </button>
        </div>

    </div>
    
</div>   
 
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/cart.js"></script>



    <script>
document.addEventListener("DOMContentLoaded", function () {
    const offcanvas = new bootstrap.Offcanvas(document.getElementById('quickKartCartDrawer'));
    offcanvas.show();
});
</script>
</body>
</html> 