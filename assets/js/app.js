/**
 * Quick Commerce Interactive Front-end Interface Core Engine
 * Handcrafted Premium Functions
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // UI Engine Component Bindings
    const searchInput = document.getElementById('dynamic-search');
    const categoryViewport = document.getElementById('category-viewport');
    const triggerLeft = document.getElementById('slide-left-trigger');
    const triggerRight = document.getElementById('slide-right-trigger');
    const structuralCards = document.querySelectorAll('.category-card-item');

    /* =========================================================================
       MODULE A: SMART TYPED AUTOMATED PLACEHOLDER MACHINE
       ========================================================================= */
    const textPool = [
        'Search for "Banana 🍌"',
        'Search for "Apple 🍎"',
        'Search for "Milk 🥛"',
        'Search for "Bread 🍞"',
        'Search for "Rice 🌾"',
        'Search for "Eggs 🥚"',
        'Search for "Chocolate 🍫"',
        'Search for "Ice Cream 🍨"',
        'Search for "Coffee ☕"',
        'Search for "Cold Drink 🥤"',
        'Search for "Shampoo"',
        'Search for "Soap"',
        'Search for "Vegetables 🥦"'
    ];

    let loopIndex = 0;
    let characterPosition = 0;
    let textStateBuffer = '';
    let isDeletingMode = false;
    let schedulerTimeoutHandle = null;
    let isUserInputActive = false;

    function executeTypewriterCore() {
        // Break and halt operation sequence if user typed data in input box
        if (isUserInputActive) return;

        const currentFullString = textPool[loopIndex];

        if (isDeletingMode) {
            textStateBuffer = currentFullString.substring(0, characterPosition - 1);
            characterPosition--;
        } else {
            textStateBuffer = currentFullString.substring(0, characterPosition + 1);
            characterPosition++;
        }

        // Output modified context string directly into DOM placeholder property
        searchInput.placeholder = textStateBuffer;

        let dynamicPacingSpeed = isDeletingMode ? 35 : 75;

        // Condition Check: String printing completes perfectly
        if (!isDeletingMode && characterPosition === currentFullString.length) {
            dynamicPacingSpeed = 1800; // Delay state pause at string completion
            isDeletingMode = true;
        } 
        // Condition Check: String erased entirely
        else if (isDeletingMode && characterPosition === 0) {
            isDeletingMode = false;
            loopIndex = (loopIndex + 1) % textPool.length; // Iterative ring indexing
            dynamicPacingSpeed = 300; // Small delay gap frame before switching strings
        }

        schedulerTimeoutHandle = setTimeout(executeTypewriterCore, dynamicPacingSpeed);
    }

    // Interactive event listeners logic setup
    searchInput.addEventListener('input', (e) => {
        if (e.target.value.length > 0) {
            isUserInputActive = true;
            clearTimeout(schedulerTimeoutHandle);
            searchInput.placeholder = ''; // Flush placeholder space
        } else {
            isUserInputActive = false;
            characterPosition = 0;
            isDeletingMode = false;
            executeTypewriterCore();
        }
    });

    // Fire off Typewriter engine sequence on context launch
    executeTypewriterCore();


    /* =========================================================================
       MODULE B: ADVANCED CATEGORY HORIZONTAL SLIDER ENGINE (Desktop & Touch)
       ========================================================================= */
    
    // 1. Mouse Wheel Horizontal Scroll Integration Interface
    categoryViewport.addEventListener('wheel', (event) => {
        if (event.deltaY !== 0) {
            event.preventDefault();
            // Map vertical momentum directly onto horizontal axis with 60fps tracking
            categoryViewport.scrollLeft += event.deltaY * 1.2;
        }
    }, { passive: false });

    // 2. Control Clicking Arrow Micro-Movement System Matrix
    const computeStepStride = () => categoryViewport.offsetWidth * 0.65;

    triggerLeft.addEventListener('click', () => {
        categoryViewport.scrollBy({ left: -computeStepStride(), behavior: 'smooth' });
    });

    triggerRight.addEventListener('click', () => {
        categoryViewport.scrollBy({ left: computeStepStride(), behavior: 'smooth' });
    });


    /* =========================================================================
       MODULE C: CATEGORY ITEM SELECTION CONTROLLER
       ========================================================================= */
    structuralCards.forEach(cardNode => {
        cardNode.addEventListener('click', function() {
            // Un-assign active tags everywhere
            structuralCards.forEach(node => node.classList.remove('active'));
            
            // Allocate active styling identifier rules to chosen target context
            this.classList.add('active');
            
            // Auto-center current item to active view space
            this.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        });
    });

});






    
        document.addEventListener("DOMContentLoaded", function () {
            // Initiate AOS Library Interactivity
            AOS.init({
                duration: 900,
                once: true,
                easing: 'ease-out-quad'
            });

            // Initialize Swiper Hero Banner System Fluid Slide Execution
            const heroSwiper = new Swiper('.heroSwiper', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
            });

            // Initialize Flash Deals Product Swiper 
            const productSwiper = new Swiper('.productSwiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    576: { slidesPerView: 2 },
                    768: { slidesPerView: 3 },
                    1200: { slidesPerView: 4 }
                }
            });

            // Brand Sliders Fluid Animation Init Loop
            const brandSwiper = new Swiper('.brandSwiper', {
                slidesPerView: 2,
                spaceBetween: 40,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    576: { slidesPerView: 3 },
                    768: { slidesPerView: 4 },
                    1024: { slidesPerView: 6 }
                }
            });

            // Testimonials Review Slide Init System
            const testimonialSwiper = new Swiper('.testimonialSwiper', {
                slidesPerView: 1,
                spaceBetween: 30,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    768: { slidesPerView: 2 }
                }
            });

            // Interactive Dynamic Favorite Click Intercept State Logic
            document.querySelectorAll('.fav-icon').forEach(icon => {
                icon.addEventListener('click', function(e) {
                    e.preventDefault();
                    this.classList.toggle('active');
                    const innerHeart = this.querySelector('i');
                    if (this.classList.contains('active')) {
                        innerHeart.className = "fa-solid fa-heart";
                    } else {
                        innerHeart.className = "fa-regular fa-heart";
                    }
                });
            });

            // Handle Interactive Dynamic Location Modifications 
            document.querySelectorAll('.location-select-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const selectedTargetLocation = this.getAttribute('data-loc');
                    document.getElementById('current-location-txt').innerText = selectedTargetLocation + '...';
                    const locationModalInstanceElement = document.getElementById('locationModal');
                    const instance = bootstrap.Modal.getInstance(locationModalInstanceElement);
                    if(instance) instance.hide();
                });
            });

            // Interactive Quantity Selector Click Mechanics
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const inputFieldElement = this.parentElement.querySelector('.qty-input');
                    let currentNumericalQuantityVal = parseInt(inputFieldElement.value);
                    if (this.classList.contains('plus')) {
                        inputFieldElement.value = currentNumericalQuantityVal + 1;
                    } else if (this.classList.contains('minus') && currentNumericalQuantityVal > 1) {
                        inputFieldElement.value = currentNumericalQuantityVal - 1;
                    }
                });
            });
        });
    