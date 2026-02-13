<?php
$base_url = "../";
$pageTitle = "Checkout";

// Require dependencies manually to check login BEFORE outputting HTML
require_once '../config/db.php';
require_once '../includes/functions.php';

// Force login for checkout
// Fallback values for guest checkout
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

include '../includes/header.php';
?>

<div class="container" style="padding: 60px 20px;">
    <!-- Breadcrumbs -->
    <nav class="breadcrumbs" style="margin-bottom: 40px;">
        <a href="../index.php">Home</a>
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; align-self: center;"></i>
        <a href="cart.php">Shopping Bag</a>
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; align-self: center;"></i>
        <span>Checkout</span>
    </nav>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 60px; align-items: start;" id="checkout-layout">
        <!-- Main Form Section -->
        <div>
            <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 40px;">Shipping & Payment</h2>

            <form id="checkout-form">
                <!-- Shipping -->
                <section style="margin-bottom: 60px;">
                    <h3
                        style="font-size: 1.2rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                        <span
                            style="background: var(--text-main); color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">1</span>
                        Shipping Information
                    </h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <input type="text" name="first_name" placeholder="First Name"
                            value="<?php echo htmlspecialchars($user_name); ?>"
                            style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;" required>
                        <input type="text" name="last_name" placeholder="Last Name"
                            style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;" required>
                    </div>
                    <input type="email" name="email" placeholder="Email Address for Digital Delivery"
                        value="<?php echo htmlspecialchars($user_email); ?>"
                        style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 20px;"
                        required>
                    <input type="text" name="address" placeholder="Street Address"
                        style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 20px;"
                        required>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                        <input type="text" name="city" placeholder="City"
                            style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;" required>
                        <input type="text" name="state" placeholder="State"
                            style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;" required>
                        <input type="text" name="zip" placeholder="Zip Code"
                            style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;" required>
                    </div>
                </section>

                <!-- Payment -->
                <section>
                    <h3
                        style="font-size: 1.2rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                        <span
                            style="background: var(--text-main); color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">2</span>
                        Payment Method
                    </h3>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                        <label
                            style="border: 2px solid var(--text-main); padding: 20px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 15px;">
                            <input type="radio" name="payment" checked>
                            <i class="fas fa-credit-card"></i>
                            <strong>Credit Card</strong>
                        </label>
                        <label
                            style="border: 1px solid var(--border-color); padding: 20px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 15px; background: #f8f9fa;">
                            <input type="radio" name="payment">
                            <i class="fab fa-paypal"></i>
                            <strong>PayPal</strong>
                        </label>
                    </div>

                    <div id="card-element">
                        <input type="text" placeholder="Card Number (0000 0000 0000 0000)"
                            style="width: 100%; padding: 15px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <input type="text" placeholder="MM / YY"
                                style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;">
                            <input type="text" placeholder="CVV"
                                style="padding: 15px; border: 1px solid var(--border-color); border-radius: 8px;">
                        </div>
                    </div>
                </section>

                <button type="submit" class="btn-main" id="place-order-btn"
                    style="width: 100%; margin-top: 50px; justify-content: center; padding: 20px; font-size: 1.1rem; box-shadow: none;">
                    Place Secure Order <i class="fas fa-lock" style="margin-left: 10px;"></i>
                </button>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <aside style="background: #f8f9fa; padding: 35px; border-radius: 20px; position: sticky; top: 120px;">
            <h3
                style="font-size: 1.2rem; font-weight: 800; margin-bottom: 30px; text-transform: uppercase; letter-spacing: 1px;">
                In Your Bag</h3>

            <div id="checkout-items-list" style="margin-bottom: 30px;">
                <!-- items injected via JS -->
            </div>

            <div style="border-top: 1px solid #dee2e6; padding-top: 25px;">
                <div class="flex justify-between" style="margin-bottom: 15px; color: var(--text-muted);">
                    <span>Subtotal</span>
                    <span id="summary-subtotal" style="font-weight: 700; color: var(--text-main);">$0.00</span>
                </div>
                <div class="flex justify-between" style="margin-bottom: 15px; color: var(--text-muted);">
                    <span>Digital Shipping</span>
                    <span style="font-weight: 700; color: var(--primary-dark);">FREE</span>
                </div>
                <div class="flex justify-between" style="margin-top: 25px; font-size: 1.3rem; font-weight: 800;">
                    <span>Total</span>
                    <span id="summary-total">$0.00</span>
                </div>
            </div>

            <div
                style="margin-top: 40px; background: white; padding: 20px; border-radius: 12px; text-align: center; font-size: 0.85rem; color: var(--text-muted); border: 1px solid #eee;">
                <i class="fas fa-cloud-download-alt"
                    style="font-size: 1.2rem; display: block; margin-bottom: 8px; color: var(--primary-dark);"></i>
                Instant access to PDF files will be sent to your email after payment.
            </div>
        </aside>
    </div>
</div>

<script>
    function getCart() {
        return JSON.parse(localStorage.getItem('cart')) || [];
    }

    function renderSummary() {
        const cart = getCart();
        const container = document.getElementById('checkout-items-list');

        if (cart.length === 0) {
            window.location.href = 'cart.php';
            return;
        }

        container.innerHTML = cart.map(item => `
            <div class="flex align-center" style="gap: 15px; margin-bottom: 20px;">
                <div style="width: 60px; height: 80px; background: white; border-radius: 8px; padding: 5px; display: flex; align-items: center; justify-content: center;">
                    <img src="${item.image.startsWith('http') ? item.image : '../' + item.image}" style="max-width: 100%; max-height: 100%; object-fit: contain; mix-blend-mode: multiply;">
                </div>
                <div style="flex: 1;">
                    <h4 style="font-size: 0.95rem; font-weight: 800; margin-bottom: 4px;">${item.name}</h4>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Quantity: ${item.quantity}</p>
                </div>
                <div style="font-weight: 800; font-size: 0.95rem;">$${(item.price * item.quantity).toFixed(2)}</div>
            </div>
        `).join('');

        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        document.getElementById('summary-subtotal').textContent = `$${total.toFixed(2)}`;
        document.getElementById('summary-total').textContent = `$${total.toFixed(2)}`;
    }

    document.getElementById('checkout-form').onsubmit = async (e) => {
        e.preventDefault();
        const btn = document.getElementById('place-order-btn');
        const cart = getCart();
        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Processing Secure Payment...';
        btn.disabled = true;

        const formData = new FormData(e.target); // Capture all form fields including names/email
        formData.append('cart_data', JSON.stringify(cart));
        formData.append('total_amount', total);

        try {
            const response = await fetch('../actions/place_order.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error('Server responded with status ' + response.status);
            }

            const result = await response.json();

            if (result.status === 'success') {
                localStorage.removeItem('cart');
                if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
                window.location.href = 'order-success.php?order_number=' + result.order_number;
            } else {
                alert('Order Error: ' + result.message);
                btn.innerHTML = 'Place Secure Order <i class="fas fa-lock" style="margin-left: 10px;"></i>';
                btn.disabled = false;
            }
        } catch (error) {
            console.error('Checkout error detail:', error);
            alert('Unable to process order. ' + error.message);
            btn.innerHTML = 'Place Secure Order <i class="fas fa-lock" style="margin-left: 10px;"></i>';
            btn.disabled = false;
        }
    };

    document.addEventListener('DOMContentLoaded', renderSummary);
</script>

<style>
    input:focus {
        border-color: var(--text-main) !important;
        outline: none;
    }

    @media (max-width: 992px) {
        #checkout-layout {
            grid-template-columns: 1fr;
        }

        aside {
            position: static;
            margin-top: 40px;
        }
    }
</style>

<?php include '../includes/footer.php'; ?>