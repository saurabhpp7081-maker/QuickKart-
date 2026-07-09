<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAURIM | Premium Quick-Commerce Grocery</title>
    <meta name="description" content="Experience premium grocery delivery in 10 minutes. Fresh produce, organic essentials, and gourmet treats delivered right to your doorstep.">

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS Frameworks & Plugins -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- Header / Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    </nav>

    <!-- Main Content Container -->
    <main class="container">




        <header class="main-header sticky-top">
            <div class="container-fluid px-lg-5 px-3 h-100">
                <div class="row align-items-center h-100 g-2">

                    <div class="col-auto d-flex align-items-center gap-3">
                        <a href="#" class="brand-logo text-decoration-none">
                            <span>SAU</span><span class="accent-text">RIM</span>
                        </a>

                        <div class="location-widget d-flex align-items-center" role="button" aria-label="Select Delivery Location">
                            <div class="location-icon-box">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="location-text ms-2 d-none d-sm-block">
                                <div class="loc-title">Deliver to</div>
                                <div class="loc-current text-truncate">Select Location <i class="fa-solid fa-chevron-down ms-1 style-arrow"></i></div>
                            </div>
                        </div>
                    </div>

                    <div class="col col-lg-6 mx-lg-auto order-3 order-lg-2 mt-2 mt-lg-0">
                        <div class="search-bar-container">
                            <i class="fa-solid fa-magnifying-glass search-bar-icon"></i>
                            <input
                                type="text"
                                id="dynamic-search"
                                class="search-bar-input"
                                aria-label="Search items or departments"
                                autocomplete="off">
                        </div>
                    </div>

                    <div class="col-auto ms-auto order-2 order-lg-3 d-flex align-items-center gap-2 gap-sm-3">
                        <button class="header-action-btn" aria-label="User Account Profile">
                            <i class="fa-regular fa-user"></i>
                            <span class="btn-label d-none d-md-inline">Profile</span>
                        </button>

<a href="#"
   class="position-relative text-success"
   data-bs-toggle="offcanvas"
   data-bs-target="#quickKartCartDrawer">

    <i class="fa-solid fa-bag-shopping fs-4"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
</a>
            </div>

                </div>
            </div>
        </header>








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
 
    

























        <nav class="category-navigation-bar">
            <div class="container-fluid px-lg-5 px-2 position-relative">

                <button class="slider-arrow-btn arrow-left" id="slide-left-trigger" aria-label="Scroll Categories Left">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="category-slider-viewport" id="category-viewport">

                    <div class="category-card-item active">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=80&q=80" alt="All Categories">
                        </div>
                        <span class="category-title-text">All</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=80&q=80" alt="Cafe Essentials">
                        </div>
                        <span class="category-title-text">Cafe</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=80&q=80" alt="Home Decor">
                        </div>
                        <span class="category-title-text">Home</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1531525645387-7f14be1bdbbd?auto=format&fit=crop&w=80&q=80" alt="Kids Toys">
                        </div>
                        <span class="category-title-text">Toys</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1610348725531-843dff14692a?auto=format&fit=crop&w=80&q=80" alt="Fresh Farm Greens">
                        </div>
                        <span class="category-title-text">Fresh</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=80&q=80" alt="Electronics Gear">
                        </div>
                        <span class="category-title-text">Electronics</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=80&q=80" alt="Smartphones">
                        </div>
                        <span class="category-title-text">Mobiles</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=80&q=80" alt="Cosmetics Beauty">
                        </div>
                        <span class="category-title-text">Beauty</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=80&q=80" alt="Fashion Apparels">
                        </div>
                        <span class="category-title-text">Fashion</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1574316071802-0d684efa7bf5?auto=format&fit=crop&w=80&q=80" alt="Fruits & Veggies">
                        </div>
                        <span class="category-title-text">Fruits & Vegetables</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=80&q=80" alt="Dairy Essentials">
                        </div>
                        <span class="category-title-text">Dairy, Bread & Eggs</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=80&q=80" alt="Flour and Grains">
                        </div>
                        <span class="category-title-text">Atta, Rice & Dals</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=80&q=80" alt="Meat Slices">
                        </div>
                        <span class="category-title-text">Meat, Fish & Eggs</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1599940824399-b87987ceb72a?auto=format&fit=crop&w=80&q=80" alt="Spices">
                        </div>
                        <span class="category-title-text">Masala & Dry Fruits</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=80&q=80" alt="Sauces Bottles">
                        </div>
                        <span class="category-title-text">Breakfast & Sauces</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1621972750749-0fbb1abb7736?auto=format&fit=crop&w=80&q=80" alt="Packaged Munchies">
                        </div>
                        <span class="category-title-text">Packaged Food</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=80&q=80" alt="Warm Coffee Brew">
                        </div>
                        <span class="category-title-text">Tea, Coffee & More</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=80&q=80" alt="Frozen Confections">
                        </div>
                        <span class="category-title-text">Ice Cream</span>
                    </div>

                    <div class="category-card-item">
                        <div class="category-image-box">
                            <img src="https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?auto=format&fit=crop&w=80&q=80" alt="Frozen Oven Pizza">
                        </div>
                        <span class="category-title-text">Frozen Food</span>
                    </div>

                </div>

                <button class="slider-arrow-btn arrow-right" id="slide-right-trigger" aria-label="Scroll Categories Right">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>
        </nav>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script src="/assets/js/app.js"></script>








        <!-- Hero Promotional Section -->
        <section class="hero-slider-container">
            <div class="swiper heroSwiper">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="hero-slide d-flex align-items-center">
                            <div class="row align-items-center w-100">
                                <div class="col-md-7" data-aos="fade-right">
                                    <span class="premium-badge mb-3"><i class="fa-solid fa-sparkles me-2"></i>Hyper-Fast Delivery</span>
                                    <h1 class="display-4 fw-800 text-dark mb-3" style="font-weight:800;">Fresh Organics <br>Delivered in <span style="color: var(--primary-purple);">10 Mins</span></h1>
                                    <p class="text-muted fs-5 mb-4">Get up to 30% off your introductory premium grocery basket with guaranteed freshness.</p>
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-premium px-4 py-3">Shop Essentials Now</button>
                                        <div class="d-flex align-items-center bg-white px-3 py-2 rounded-4 shadow-sm">
                                            <span class="fw-bold text-dark me-2">USE CODE:</span>
                                            <span class="fw-bold" style="color: var(--accent-orange);">FIRST30</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 d-none d-md-block text-end" data-aos="fade-left">
                                    <img src="https://images.unsplash.com/photo-1608686207856-001b95cf60ca?auto=format&fit=crop&w=500&q=80" alt="Fresh Produce Assortment" class="img-fluid rounded-4 shadow-lg" style="max-height: 350px; object-fit: cover; width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="hero-slide d-flex align-items-center" style="background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);">
                            <div class="row align-items-center w-100">
                                <div class="col-md-7">
                                    <span class="premium-badge mb-3" style="background:#D1FAE5; color:#059669;"><i class="fa-solid fa-leaf me-2"></i>Artisan & Farm Fresh</span>
                                    <h1 class="display-4 fw-800 text-dark mb-3" style="font-weight:800;">Morning Dairy & <br>Gourmet Bakery</h1>
                                    <p class="text-muted fs-5 mb-4">Sourced directly from certified organic local pastures and micro-bakeries daily.</p>
                                    <button class="btn btn-premium px-4 py-3" style="background:#059669;">Explore Patisserie</button>
                                </div>
                                <div class="col-md-5 d-none d-md-block text-end">
                                    <img src="https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=500&q=80" alt="Fresh Dairy and Bread" class="img-fluid rounded-4 shadow-lg" style="max-height: 350px; object-fit: cover; width: 100%;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="section-padding">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="premium-badge mb-2">Curated Selection</span>
                    <h2 class="section-title">Explore by Department</h2>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-4">
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="50">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/415/415733.png" alt="Fruits">
                        </div>
                        <span class="fw-semibold text-dark">Fresh Fruits</span>
                    </div>
                </div>
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="100">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/2329/2329865.png" alt="Vegetables">
                        </div>
                        <span class="fw-semibold text-dark">Vegetables</span>
                    </div>
                </div>
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="150">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/869/869661.png" alt="Dairy">
                        </div>
                        <span class="fw-semibold text-dark">Milks & Dairy</span>
                    </div>
                </div>
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="200">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/992/992714.png" alt="Bakery">
                        </div>
                        <span class="fw-semibold text-dark">Artisan Bakery</span>
                    </div>
                </div>
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="250">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/2553/2553691.png" alt="Snacks">
                        </div>
                        <span class="fw-semibold text-dark">Munchies & Snacks</span>
                    </div>
                </div>
                <!-- Cat item -->
                <div class="col" data-aos="fade-up" data-aos-delay="300">
                    <div class="category-circle-wrapper">
                        <div class="category-circle">
                            <img src="https://cdn-icons-png.flaticon.com/512/2405/2405479.png" alt="Beverages">
                        </div>
                        <span class="fw-semibold text-dark">Cold Beverages</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Flash Deals Countdown Section -->
        <section class="pb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <span class="premium-badge mb-2" style="background:#FEE2E2; color:#EF4444;"><i class="fa-solid fa-fire me-2"></i>Limited Supply Offers</span>
                    <h2 class="section-title">Flash Discount Rush</h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted fw-semibold me-1">Ending in:</span>
                    <div class="countdown-glass text-dark">
                        <span id="hours">02</span>:<span id="mins">44</span>:<span id="secs">59</span>
                    </div>
                </div>
            </div>

            <div class="swiper productSwiper">
                <div class="swiper-wrapper">
                    <!-- Product Card -->
                    <div class="swiper-slide">
                        <div class="premium-card">
                            <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                            <span class="badge-discount">SAVE 25%</span>
                            <div class="product-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=300&q=80" alt="Apples">
                            </div>
                            <span class="text-muted d-block mb-1" style="font-size:0.85rem;"><i class="fa-solid fa-clock text-warning me-1"></i>9 mins delivery</span>
                            <h5 class="fw-bold mb-1 text-truncate">Premium Royal Gala Apples</h5>
                            <span class="text-muted d-block mb-2">4 units (approx. 500g)</span>
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <div>
                                    <span class="fw-bold fs-5 text-dark">₹149</span>
                                    <span class="text-decoration-line-through text-muted ms-1" style="font-size:0.85rem;">₹199</span>
                                </div>
                                <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                            </div>
                        </div>
                    </div>
                    <!-- Product Card -->
                    <div class="swiper-slide">
                        <div class="premium-card">
                            <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                            <span class="badge-discount">SAVE 15%</span>
                            <div class="product-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1628088062854-d1870b4553da?auto=format&fit=crop&w=300&q=80" alt="Avocado">
                            </div>
                            <span class="text-muted d-block mb-1" style="font-size:0.85rem;"><i class="fa-solid fa-clock text-warning me-1"></i>12 mins delivery</span>
                            <h5 class="fw-bold mb-1 text-truncate">Organic Hass Avocado</h5>
                            <span class="text-muted d-block mb-2">2 units (Imported)</span>
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <div>
                                    <span class="fw-bold fs-5 text-dark">₹280</span>
                                    <span class="text-decoration-line-through text-muted ms-1" style="font-size:0.85rem;">₹330</span>
                                </div>
                                <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                            </div>
                        </div>
                    </div>
                    <!-- Product Card -->
                    <div class="swiper-slide">
                        <div class="premium-card">
                            <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                            <span class="badge-discount">SAVE 10%</span>
                            <div class="product-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1528498033373-3c6c08e93d79?auto=format&fit=crop&w=300&q=80" alt="Blueberries">
                            </div>
                            <span class="text-muted d-block mb-1" style="font-size:0.85rem;"><i class="fa-solid fa-clock text-warning me-1"></i>8 mins delivery</span>
                            <h5 class="fw-bold mb-1 text-truncate">Fresh Blueberries Premium</h5>
                            <span class="text-muted d-block mb-2">125g pack</span>
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <div>
                                    <span class="fw-bold fs-5 text-dark">₹189</span>
                                    <span class="text-decoration-line-through text-muted ms-1" style="font-size:0.85rem;">₹210</span>
                                </div>
                                <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                            </div>
                        </div>
                    </div>
                    <!-- Product Card -->
                    <div class="swiper-slide">
                        <div class="premium-card">
                            <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                            <span class="badge-discount">SAVE 20%</span>
                            <div class="product-img-wrapper">
                                <img src="https://images.unsplash.com/photo-1553456558-aff63285bdd1?auto=format&fit=crop&w=300&q=80" alt="Milk">
                            </div>
                            <span class="text-muted d-block mb-1" style="font-size:0.85rem;"><i class="fa-solid fa-clock text-warning me-1"></i>10 mins delivery</span>
                            <h5 class="fw-bold mb-1 text-truncate">Farm Pure Whole Milk</h5>
                            <span class="text-muted d-block mb-2">1 Litre Tetra</span>
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <div>
                                    <span class="fw-bold fs-5 text-dark">₹72</span>
                                    <span class="text-decoration-line-through text-muted ms-1" style="font-size:0.85rem;">₹90</span>
                                </div>
                                <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next text-purple" style="color: var(--primary-purple);"></div>
                <div class="swiper-button-prev text-purple" style="color: var(--primary-purple);"></div>
            </div>
        </section>

        <!-- 2 Column Promotional Banners Section -->
        <section class="pb-5">
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="promo-banner-card promo-bg-1">
                        <span class="badge bg-white text-dark align-self-start mb-2 fw-bold px-3 py-2 rounded-3">WEEKEND BUNDLE</span>
                        <h3 class="fw-bold mb-2">The Artisan Cheese Board Selection</h3>
                        <p class="opacity-75 mb-3">Order a fine cheese set and claim a free premium sourdough loaf instantly.</p>
                        <a href="#" class="text-white fw-bold text-decoration-none">Claim Package Offer <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="promo-banner-card promo-bg-2">
                        <span class="badge bg-white text-dark align-self-start mb-2 fw-bold px-3 py-2 rounded-3">ORGANIC CRUNCH</span>
                        <h3 class="fw-bold mb-2">Farm to Kitchen Veggie Assortment</h3>
                        <p class="opacity-75 mb-3">Cleaned and ozone-washed hydroponics assortments with zero chemical residue.</p>
                        <a href="#" class="text-white fw-bold text-decoration-none">Browse Collection <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Popular Products Section with Active State Interactivity -->
        <section class="pb-5">
            <div class="mb-4">
                <span class="premium-badge mb-2">Trending Choices</span>
                <h2 class="section-title">Popular Items This Hour</h2>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <!-- Grid Card 1 -->
                <div class="col" data-aos="fade-up">
                    <div class="premium-card">
                        <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                        <div class="product-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=300&q=80" alt="Cashews">
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="text-warning" style="font-size:0.8rem;"><i class="fa-solid fa-star"></i> 4.8</span>
                            <span class="text-muted" style="font-size:0.8rem;">(120)</span>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate">Premium Roasted Cashews</h5>
                        <span class="text-muted d-block mb-3">200g reusable zip pouch</span>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">₹245</span>
                            <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                        </div>
                    </div>
                </div>
                <!-- Grid Card 2 -->
                <div class="col" data-aos="fade-up" data-aos-delay="100">
                    <div class="premium-card">
                        <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                        <div class="product-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1588833946439-df4d22cbfe1f?auto=format&fit=crop&w=300&q=80" alt="Coffee">
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="text-warning" style="font-size:0.8rem;"><i class="fa-solid fa-star"></i> 4.9</span>
                            <span class="text-muted" style="font-size:0.8rem;">(94)</span>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate">Artisan Dark Roast Arabica</h5>
                        <span class="text-muted d-block mb-3">250g grounded pack</span>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">₹420</span>
                            <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                        </div>
                    </div>
                </div>
                <!-- Grid Card 3 -->
                <div class="col" data-aos="fade-up" data-aos-delay="200">
                    <div class="premium-card">
                        <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                        <div class="product-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1600271886742-f049cd451bba?auto=format&fit=crop&w=300&q=80" alt="Orange Juice">
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="text-warning" style="font-size:0.8rem;"><i class="fa-solid fa-star"></i> 4.6</span>
                            <span class="text-muted" style="font-size:0.8rem;">(210)</span>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate">Cold-Pressed Valencian Orange</h5>
                        <span class="text-muted d-block mb-3">350ml glass bottle</span>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">₹120</span>
                            <!-- Showcasing standard quantity state context natively -->
                            <div class="qty-selector">
                                <button class="qty-btn minus">-</button>
                                <input type="text" class="qty-input" value="1" readonly>
                                <button class="qty-btn plus">+</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Grid Card 4 -->
                <div class="col" data-aos="fade-up" data-aos-delay="300">
                    <div class="premium-card">
                        <div class="fav-icon"><i class="fa-regular fa-heart"></i></div>
                        <div class="product-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1546421845-6471bdcf3dad?auto=format&fit=crop&w=300&q=80" alt="Dark Chocolate">
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="text-warning" style="font-size:0.8rem;"><i class="fa-solid fa-star"></i> 5.0</span>
                            <span class="text-muted" style="font-size:0.8rem;">(340)</span>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark text-truncate">85% Single-Origin Madagascar Chocolate</h5>
                        <span class="text-muted d-block mb-3">80g fine bar</span>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold fs-5">₹295</span>
                            <button class="btn btn-premium px-3 py-2 btn-sm-add"><i class="fa-solid fa-plus me-1"></i>Add</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Brands Slider Section -->
        <section class="pb-5">
            <div class="mb-4 text-center">
                <span class="premium-badge mb-2">Verified Sourcing Partners</span>
                <h3 class="fw-bold text-dark">Elite Household Brands Available</h3>
            </div>
            <div class="swiper brandSwiper py-3">
                <div class="swiper-wrapper align-items-center">
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">ORGANIC INDIA</h4>
                    </div>
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">EPIGAMIA</h4>
                    </div>
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">BLUE TOKAI</h4>
                    </div>
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">AMUL PREMIUM</h4>
                    </div>
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">WINGREENS</h4>
                    </div>
                    <div class="swiper-slide text-center">
                        <h4 class="fw-bold text-muted opacity-50">NESPRESSO</h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- Value Proposition / Why Choose Us Grid -->
        <section class="section-padding">
            <div class="row g-4 text-center">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="50">
                    <div class="p-4 bg-white rounded-4 shadow-sm h-100 border">
                        <i class="fa-solid fa-bolt mb-3 fs-2 text-purple" style="color:var(--primary-purple);"></i>
                        <h5 class="fw-bold text-dark">10-Min Delivery Tracker</h5>
                        <p class="text-muted sm-text mb-0">Dispatched from your immediate neighborhood micro-fulfillment dark store hubs instantly.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4 bg-white rounded-4 shadow-sm h-100 border">
                        <i class="fa-solid fa-shield-halved mb-3 fs-2 text-success"></i>
                        <h5 class="fw-bold text-dark">Cold Chain Verified</h5>
                        <p class="text-muted sm-text mb-0">Maintained meticulously under stringently controlled thermal states for maximum freshness.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="150">
                    <div class="p-4 bg-white rounded-4 shadow-sm h-100 border">
                        <i class="fa-solid fa-arrow-rotate-left mb-3 fs-2 text-info"></i>
                        <h5 class="fw-bold text-dark">No-Questions Return</h5>
                        <p class="text-muted sm-text mb-0">Unsatisfied with item quality? Hand it right back to our courier partner for an instantaneous refund.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4 bg-white rounded-4 shadow-sm h-100 border">
                        <i class="fa-solid fa-credit-card mb-3 fs-2 text-warning"></i>
                        <h5 class="fw-bold text-dark">Encrypted Secure Pay</h5>
                        <p class="text-muted sm-text mb-0">Fully credential protected checkout ecosystem support across all cards, UPI networks, and wallets.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Testimonials Section -->
        <section class="pb-5">
            <div class="mb-4 text-center">
                <span class="premium-badge mb-2">Ecosystem Reviews</span>
                <h2 class="section-title">What Premium Buyers State</h2>
            </div>

            <div class="swiper testimonialSwiper py-3">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="User profile" class="rounded-circle me-3" style="width:50px; height:50px; object-fit:cover;">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">Malini Sharma</h6>
                                    <span class="text-muted" style="font-size:0.8rem;">Verified Premium Elite Member</span>
                                </div>
                                <div class="ms-auto text-warning"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            </div>
                            <p class="text-muted mb-0">"The quality of hydroponic greens delivered by SAURIM is consistently outstanding. Completely matches high-end gourmet specialized boutiques."</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="User profile" class="rounded-circle me-3" style="width:50px; height:50px; object-fit:cover;">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">Rohan Malhotra</h6>
                                    <span class="text-muted" style="font-size:0.8rem;">Daily Household Subscriber</span>
                                </div>
                                <div class="ms-auto text-warning"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star text-muted"></i></div>
                            </div>
                            <p class="text-muted mb-0">"Amazing fast delivery! Their ten-minute guarantee holds true even during heavy downpours. Sourdough loaves are absolutely spectacular."</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4 position-relative"></div>
            </div>
        </section>

        <!-- Native Application Distribution Ecosystem Wrapper -->
        <section class="pb-5" data-aos="zoom-in">
            <div class="app-section">
                <div class="row align-items-center">
                    <div class="col-lg-6 pb-4">
                        <h2 class="display-5 fw-bold text-dark mb-3">Unlock the Ultimate Ultra-Fast Buying Engine</h2>
                        <p class="text-muted mb-4">Download our lightning-fast native companion app for customized live ordering updates, priority stock reserve allocations, and tailored single-tap reorder options.</p>
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <button class="btn btn-dark btn-premium d-flex align-items-center gap-2 px-4 py-3 bg-dark text-white"><i class="fa-brands fa-apple fs-4"></i>App Store</button>
                            <button class="btn btn-dark btn-premium d-flex align-items-center gap-2 px-4 py-3 bg-dark text-white"><i class="fa-brands fa-google-play fs-4"></i>Google Play</button>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex justify-content-center align-items-end">
                        <div class="p-4 bg-white rounded-top-5 shadow-lg border border-bottom-0 d-flex align-items-center gap-4" style="max-width: 420px; width:100%;">
                            <div class="text-center">
                                <h6 class="fw-bold text-dark mb-2">Scan to Instant Install</h6>
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https://example.com" alt="QR Code Mock" class="img-fluid rounded border p-2">
                            </div>
                            <div class="text-muted" style="font-size: 0.85rem;">
                                <p class="mb-1"><i class="fa-solid fa-check text-success me-1"></i> Fast iOS & Android builds</p>
                                <p class="mb-1"><i class="fa-solid fa-check text-success me-1"></i> Biometric single click pay</p>
                                <p class="mb-0"><i class="fa-solid fa-check text-success me-1"></i> Live transit map pinpoint</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Interactive Component Form -->
        <section class="section-padding my-5 bg-white rounded-4 border text-center position-relative overflow-hidden" data-aos="fade-up">
            <div class="row justify-content-center position-relative z-1">
                <div class="col-lg-7">
                    <span class="premium-badge mb-3">Priority Notification Dispatch</span>
                    <h2 class="fw-bold text-dark mb-3">Receive Weekly Curated Micro-Lot Stock Alerts</h2>
                    <p class="text-muted mb-4">Zero spam distribution policies. Unsubscribe easily with a single tap at your discretion.</p>
                    <div class="d-flex gap-2 max-width-md mx-auto" style="max-width: 500px;">
                        <input type="email" class="form-control rounded-3 px-3 border" style="height: 52px;" placeholder="Provide primary operational email identity address...">
                        <button class="btn btn-premium px-4 text-nowrap">Join Guild</button>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Complete Premium Structural Footer Ecosystem -->
    <footer>
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-bolt me-2 text-purple" style="color:var(--primary-purple);"></i>SAURIM</h4>
                    <p class="text-muted mb-4">Setting fresh benchmarks across corporate direct quick-commerce micro-fulfillment ecosystems via hyper-secure dark storage logistics frameworks.</p>
                    <div class="d-flex">
                        <a href="#" class="footer-social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="footer-social-icon"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="footer-social-icon"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="footer-social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Corporate</h5>
                    <a href="#" class="d-block">About Operations</a>
                    <a href="#" class="d-block">Sustainable Initiatives</a>
                    <a href="#" class="d-block">Partner Hub Login</a>
                    <a href="#" class="d-block">Supply Management</a>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>Support Ecosystem</h5>
                    <a href="#" class="d-block">Help desk Center</a>
                    <a href="#" class="d-block">Transit Dispatches</a>
                    <a href="#" class="d-block">Refund Assurances</a>
                    <a href="#" class="d-block">Safety Compliance</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>Corporate Headquarters Direct</h5>
                    <p class="text-muted mb-2"><i class="fa-solid fa-location-dot me-2 text-purple" style="color:var(--primary-purple);"></i> Tech Hub Premises, Sector 4, Gomti Nagar, Lucknow, UP, India</p>
                    <p class="text-muted mb-2"><i class="fa-solid fa-phone me-2"></i> +91 522 4910022 (Operational 24/7)</p>
                    <p class="text-muted"><i class="fa-solid fa-envelope me-2"></i> communications@SAURIM-premium.co.in</p>
                </div>
            </div>
            <hr class="border-secondary opacity-25 my-4">
            <div class="row align-items-center justify-content-between text-center text-md-start">
                <div class="col-md-6">
                    <p class="mb-0 text-muted" style="font-size:0.85rem;">&copy; 2026 SAURIM Logistics Systems Private Limited. All Global Architectural Design Concepts Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-flex gap-3 font-size-lg text-white opacity-50">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-apple-pay"></i>
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Side Canvas Cart Component -->
    <div class="offcanvas offcanvas-end rounded-start-4" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel"><i class="fa-solid fa-bag-shopping me-2 text-purple" style="color:var(--primary-purple);"></i>Your Selection Basket</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="p-3 bg-light rounded-3 d-flex align-items-center mb-3">
                <i class="fa-solid fa-truck-fast text-success me-3 fs-4"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Qualified for Complimentary Delivery!</h6>
                    <span class="text-muted" style="font-size:0.8rem;">Your order ships premium hyper-fast instantly.</span>
                </div>
            </div>
            <!-- Dynamic Cart Items placeholder context style -->
            <div class="d-flex gap-3 align-items-center py-3 border-bottom">
                <img src="https://images.unsplash.com/photo-1600271886742-f049cd451bba?auto=format&fit=crop&w=80&q=80" alt="Juice" class="rounded border p-1" style="width:60px; height:60px; object-fit:contain;">
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-0 text-truncate" style="max-width:150px;">Valencian Orange</h6>
                    <span class="text-muted d-block" style="font-size:0.8rem;">350ml glass</span>
                    <span class="fw-bold text-dark">120</span>
                </div>
                <div class="qty-selector scale-sm">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="1" style="width:25px;" readonly>
                    <button class="qty-btn">+</button>
                </div>
            </div>
        </div>
        <div class="offcanvas-footer p-3 border-top bg-light">
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted fw-semibold">Aggregate Invoice Bill:</span>
                <span class="fw-bold fs-5 text-dark">₹120</span>
            </div>
            <button class="btn btn-premium w-100 py-3">Route to Encrypted Settlement Gateway</button>
        </div>
    </div>

    <!-- Location Selection Modal Ecosystem -->
    <div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-map-location-dot me-2 text-purple" style="color:var(--primary-purple);"></i>Select Delivery Subsystem Address</h5>
                    <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Input Current Address Postal Zip/Location Name</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                            <input type="text" class="search-input" placeholder="Type neighborhood zip code identity number...">
                        </div>
                    </div>
                    <div class="list-group d-flex flex-column gap-2">
                        <button type="button" class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center gap-3 location-select-btn" data-loc="Gomti Nagar, Lucknow">
                            <i class="fa-solid fa-building text-muted"></i>
                            <div>
                                <span class="d-block fw-bold text-dark">Gomti Nagar Corporate Blocks</span>
                                <span class="text-muted d-block" style="font-size:0.8rem;">Sector 4, Lucknow, UP, India</span>
                            </div>
                        </button>
                        <button type="button" class="list-group-item list-group-item-action border rounded-3 p-3 d-flex align-items-center gap-3 location-select-btn" data-loc="Hazratganj, Lucknow">
                            <i class="fa-solid fa-house text-muted"></i>
                            <div>
                                <span class="d-block fw-bold text-dark">Hazratganj Main Hub Residence</span>
                                <span class="text-muted d-block" style="font-size:0.8rem;">Near Central Plaza Metro, Lucknow, India</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Execution Library Imports -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Premium Custom Layout Functional Control Scripting -->

    // java script linked file

    <script src="/assets/js/app.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/cart.js"></script>



</body>

</html>