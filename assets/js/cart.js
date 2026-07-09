document.addEventListener("DOMContentLoaded", function () {
    
    // Quantity logic inside drawer
    document.querySelectorAll('.drawer-qty-plus').forEach(button => {
        button.onclick = function() {
            let qtyEl = this.parentElement.querySelector('.current-drawer-qty');
            let currentQty = parseInt(qtyEl.innerText);
            qtyEl.innerText = currentQty + 1;
            updateDrawerRowTotal(this.closest('.drawer-item-card'), currentQty + 1);
        }
    });

    document.querySelectorAll('.drawer-qty-minus').forEach(button => {
        button.onclick = function() {
            let qtyEl = this.parentElement.querySelector('.current-drawer-qty');
            let currentQty = parseInt(qtyEl.innerText);
            if (currentQty > 1) {
                qtyEl.innerText = currentQty - 1;
                updateDrawerRowTotal(this.closest('.drawer-item-card'), currentQty - 1);
            } else {
                removeDrawerItem(this.closest('.drawer-item-card'));
            }
        }
    });

    function updateDrawerRowTotal(card, qty) {
        let priceEl = card.querySelector('.drawer-item-price');
        let unitPrice = parseFloat(priceEl.getAttribute('data-unit-price'));
        priceEl.innerText = '₹' + (unitPrice * qty);
        // Add real time dynamic calculation here if required
    }

    function removeDrawerItem(card) {
        Swal.fire({
            title: 'Remove item?',
            text: "Do you want to discard this item from basket?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0c831f',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Remove'
        }).then((result) => {
            if (result.isConfirmed) {
                card.remove();
                Swal.fire({ title:'Removed!', icon:'success', timer:1000, showConfirmButton:false });
            }
        });
    }

    document.getElementById('drawerCheckoutBtn').onclick = function() {
        Swal.fire('Order Placed Successfully!', 'Your groceries are on the way.', 'success');
    };
});