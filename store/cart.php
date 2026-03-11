<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../includes/header.php';


?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-shopping-cart"></i> Your Cart</h3>
    </div>

    <div class="table-responsive">
        <table class="table" id="cartTable">
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cartBody">

            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align: right;">Subtotal:</th>
                    <th id="cartTotal">$0.00</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div style="margin-top: 1.5rem; display: flex; justify-content: space-between;">
        <button class="btn btn-danger" onclick="clearCart()">Clear Cart</button>

        <form action="order.php" method="POST" id="checkoutForm">
            <input type="hidden" name="cart_data" id="cartData">
            <button type="submit" class="btn btn-success" onclick="prepareCheckout()">Proceed to Checkout</button>
        </form>
    </div>
</div>

<script>
    let cartItems = JSON.parse(localStorage.getItem('pharma_cart')) || [];
    const cartBody = document.getElementById('cartBody');
    const cartTotal = document.getElementById('cartTotal');
    const cartDataInput = document.getElementById('cartData');

    function renderCart() {
        cartBody.innerHTML = '';
        let total = 0;

        if (cartItems.length === 0) {
            cartBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Cart is empty.</td></tr>';
            cartTotal.innerText = '$0.00';
            return;
        }

        cartItems.forEach((item, index) => {
            let itemTotal = item.price * item.qty;
            total += itemTotal;
            cartBody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>$${parseFloat(item.price).toFixed(2)}</td>
                <td>
                    <input type="number" min="1" value="${item.qty}" style="width: 60px; padding: 0.25rem;" onchange="updateQty(${index}, this.value)">
                </td>
                <td>$${itemTotal.toFixed(2)}</td>
                <td><button class="btn btn-sm btn-danger" onclick="removeItem(${index})"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        });

        cartTotal.innerText = '$' + total.toFixed(2);
    }

    function updateQty(index, qty) {
        if (qty < 1) return;
        cartItems[index].qty = parseInt(qty);
        saveCart();
        renderCart();
    }

    function removeItem(index) {
        cartItems.splice(index, 1);
        saveCart();
        renderCart();
    }

    function clearCart() {
        cartItems = [];
        saveCart();
        renderCart();
    }

    function saveCart() {
        localStorage.setItem('pharma_cart', JSON.stringify(cartItems));
    }

    function prepareCheckout() {
        cartDataInput.value = JSON.stringify(cartItems);
    }

    document.addEventListener('DOMContentLoaded', renderCart);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>