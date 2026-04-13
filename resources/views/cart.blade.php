@include('layouts.navbar')

<main class="cart-page">
    <div class="container">
        <h1 class="cart-page-title">Savatcha</h1>

        <!-- Empty Cart Message -->
        <div id="emptyCart" class="empty-cart" style="display: none;">
            <div class="empty-cart-icon">🛒</div>
            <h2>Savatchangiz bo'sh</h2>
            <p>Mahsulotlar qo'shish uchun <a href="{{ route('index') }}">bosh sahifaga</a> qayting</p>
        </div>

        <!-- Cart Content -->
        <div id="cartContent" class="cart-content">
            <div class="cart-items-wrapper">
                <div class="cart-items" id="cartList"></div>
            </div>

            <!-- Order Summary -->
            <aside class="cart-summary">
                <div class="summary-header">
                    <h2>Buyurtma xulosa</h2>
                </div>

                <div class="summary-body">
                    <div class="summary-row">
                        <span>Mahsulotlar soni:</span>
                        <span id="itemsCount">0</span>
                    </div>

                    <div class="summary-row">
                        <span>Mahsulotlar:</span>
                        <span id="sumProducts">0 so'm</span>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-row summary-total-row">
                        <span>Jami:</span>
                        <span class="summary-total" id="sumTotal">0 so'm</span>
                    </div>
                </div>

                <div class="summary-footer">
                  <button class="btn-checkout" onclick="window.location.href='{{ route('orders') }}'">
    <i class='bx bx-credit-card'></i>
    Rasmiylashtirishga o'tish
</button>

                    <a href="{{ route('index') }}" class="btn-continue">
                        <i class='bx bx-arrow-back'></i>
                        Xaridni davom ettirish
                    </a>
                </div>
            </aside>
        </div>
    </div>
</main>

@include('layouts.footer')

<style>
/* Cart Page Styles */
.cart-page {
    min-height: calc(100vh - 200px);
    padding: 40px 0;
    background-color: var(--bg-color);
}

.cart-page-title {
    font-family: var(--body-layout-font);
    font-size: 32px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 30px;
    text-align: center;
}

.cart-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 30px;
    align-items: start;
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 80px 20px;
    background-color: var(--card-light);
    border-radius: 12px;
    box-shadow: var(--card-shadow-light);
}

.empty-cart-icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-family: var(--body-layout-font);
    font-size: 24px;
    color: var(--text-dark);
    margin-bottom: 10px;
}

.empty-cart p {
    font-family: var(--body-layout-font);
    font-size: 16px;
    color: #666;
}

.empty-cart a {
    color: var(--primary-red);
    text-decoration: none;
    font-weight: 600;
}

.empty-cart a:hover {
    text-decoration: underline;
}

/* Cart Items Wrapper */
.cart-items-wrapper {
    background-color: var(--card-light);
    border-radius: 12px;
    box-shadow: var(--card-shadow-light);
    padding: 20px;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Cart Item */
.cart-item {
    display: flex;
    gap: 20px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e9ecef;
}

.cart-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--card-shadow-hover-light);
}

.cart-item-image {
    width: 120px;
    height: 120px;
    object-fit: contain;
    background-color: #fff;
    border-radius: 8px;
    padding: 10px;
    flex-shrink: 0;
}

.cart-item-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.cart-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.cart-item-title {
    font-family: var(--body-layout-font);
    font-size: 18px;
    font-weight: 600;
    color: var(--text-dark);
    margin: 0;
    flex: 1;
}

.cart-item-remove {
    background: none;
    border: none;
    color: #dc3545;
    font-size: 24px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background-color 0.2s;
}

.cart-item-remove:hover {
    background-color: #ffe0e0;
}

.cart-item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

/* Count Box */
.count-box {
    display: flex;
    align-items: center;
    gap: 15px;
    background-color: #fff;
    border-radius: 8px;
    padding: 5px;
    border: 1px solid #dee2e6;
}

.count-box button {
    background-color: var(--primary-red);
    color: var(--text-light);
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 6px;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s;
}

.count-box button:hover {
    background-color: var(--primary-red-dark);
}

.count-box button:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}

.count-box span {
    font-family: var(--body-layout-font);
    font-size: 18px;
    font-weight: 600;
    min-width: 30px;
    text-align: center;
    color: var(--text-dark);
}

/* Price */
.cart-item-price {
    font-family: var(--body-layout-font);
    font-size: 20px;
    font-weight: 700;
    color: var(--primary-red);
}

.cart-item-price-unit {
    font-size: 14px;
    color: #666;
    font-weight: 400;
}

/* Cart Summary */
.cart-summary {
    background-color: var(--card-light);
    border-radius: 12px;
    box-shadow: var(--card-shadow-light);
    padding: 25px;
    position: sticky;
    top: 100px;
}

.summary-header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e9ecef;
}

.summary-header h2 {
    font-family: var(--body-layout-font);
    font-size: 22px;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
}

.summary-body {
    margin-bottom: 25px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    font-family: var(--body-layout-font);
    font-size: 16px;
    color: var(--text-dark);
}

.summary-row span:first-child {
    color: #666;
}

.summary-row span:last-child {
    font-weight: 600;
    color: var(--text-dark);
}

.summary-divider {
    height: 1px;
    background-color: #e9ecef;
    margin: 15px 0;
}

.summary-total-row {
    font-size: 20px;
    font-weight: 700;
    padding-top: 15px;
}

.summary-total {
    font-size: 24px;
    color: var(--primary-red) !important;
}

.summary-footer {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.btn-checkout {
    width: 100%;
    padding: 15px 20px;
    background-color: var(--primary-red);
    color: var(--text-light);
    border: none;
    border-radius: 8px;
    font-family: var(--body-layout-font);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-checkout:hover {
    background-color: var(--primary-red-dark);
    transform: translateY(-2px);
}

.btn-checkout:active {
    transform: translateY(0);
}

.btn-continue {
    width: 100%;
    padding: 12px 20px;
    background-color: transparent;
    color: var(--primary-red);
    border: 2px solid var(--primary-red);
    border-radius: 8px;
    font-family: var(--body-layout-font);
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: background-color 0.3s, color 0.3s;
}

.btn-continue:hover {
    background-color: var(--primary-red);
    color: var(--text-light);
}

/* Responsive */
@media (max-width: 992px) {
    .cart-content {
        grid-template-columns: 1fr;
    }

    .cart-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .cart-item-image {
        width: 150px;
        height: 150px;
    }

    .cart-item-footer {
        flex-direction: column;
        width: 100%;
    }

    .count-box {
        width: 100%;
        justify-content: center;
    }

    .cart-item-price {
        width: 100%;
        text-align: center;
    }
}

/* Dark Mode Support */
body.dark-mode .cart-items-wrapper,
body.dark-mode .cart-summary,
body.dark-mode .empty-cart {
    background-color: var(--card-dark);
    color: var(--text-light);
}

body.dark-mode .cart-item {
    background-color: #2a2a2a;
    border-color: #3a3a3a;
}

body.dark-mode .count-box {
    background-color: #1a1a1a;
    border-color: #3a3a3a;
}

body.dark-mode .cart-item-title,
body.dark-mode .summary-header h2,
body.dark-mode .summary-row span {
    color: var(--text-light);
}

body.dark-mode .summary-row span:first-child {
    color: #aaa;
}
</style>

<script>
      let cart = [];

// =================================
// LocalStorage’dan cartni yuklash
// =================================
function loadCart() {
    cart = JSON.parse(localStorage.getItem("cart") ?? "[]");

    // Navbar & Mobile badge update
    updateCartCount();

    const cartList = document.getElementById("cartList");
    const cartContent = document.getElementById("cartContent");
    const emptyCart = document.getElementById("emptyCart");

    if (!cartList || !cartContent || !emptyCart) return;

    if (cart.length === 0) {
        cartContent.style.display = "none";
        emptyCart.style.display = "block";
        return;
    }

    cartContent.style.display = "grid";
    emptyCart.style.display = "none";

    let html = "";
    let totalPrice = 0;
    let itemsCount = 0;

    cart.forEach(item => {
        let price = item.discount > 0
            ? item.price - (item.price * item.discount / 100)
            : item.price;

        totalPrice += price * item.count;
        itemsCount += item.count;

        html += `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.name}" class="cart-item-image">
            <div class="cart-item-info">
                <div class="cart-item-header">
                    <h3 class="cart-item-title">${item.name}</h3>
                    <button class="cart-item-remove" onclick="removeItem(${item.id})" title="O'chirish">
                        <i class='bx bx-trash'></i>
                    </button>
                </div>
                <div class="cart-item-footer">
                    <div class="count-box">
                        <button onclick="changeCount(${item.id}, -1)" ${item.count <= 1 ? 'disabled' : ''}>−</button>
                        <span>${item.count}</span>
                        <button onclick="changeCount(${item.id}, 1)">+</button>
                    </div>
                    <div class="cart-item-price">
                        ${(price * item.count).toLocaleString()} <span class="cart-item-price-unit">so‘m</span>
                    </div>
                </div>
            </div>
        </div>
        `;
    });

    cartList.innerHTML = html;
    document.getElementById("sumProducts").textContent = totalPrice.toLocaleString() + " so‘m";
    document.getElementById("sumTotal").textContent = totalPrice.toLocaleString() + " so‘m";
    document.getElementById("itemsCount").textContent = itemsCount;
}

// =================================
// Add to Cart
// =================================
function addToCart(product) {
    let existing = cart.find(i => i.id == product.id);

    if (existing) {
        existing.count += 1;
    } else {
        cart.push({...product, count: 1});
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
}

// =================================
// Cart item count change
// =================================
function changeCount(id, step) {
    let item = cart.find(i => i.id == id);
    if (!item) return;

    item.count += step;

    if (item.count <= 0) {
        cart = cart.filter(i => i.id != id);
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
}

// =================================
// Remove item
// =================================
function removeItem(id) {
    if (confirm("Bu mahsulotni savatchadan o'chirishni xohlaysizmi?")) {
        cart = cart.filter(i => i.id != id);
        localStorage.setItem("cart", JSON.stringify(cart));
        loadCart();
    }
}

// =================================
// Navbar + Mobile badge update
// =================================
function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.count, 0);

    // Desktop
    const desktopCount = document.getElementById('navbarCartCount');
    if (desktopCount) desktopCount.textContent = count;

    // Mobile
    const mobileCount = document.getElementById('mobile-cart-count');
    if (mobileCount) mobileCount.textContent = count;
}

// =================================
// Add to cart button listener
// =================================
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const card = this.closest('.card');
        const product = {
            id: card.dataset.id,
            name: card.dataset.name,
            image: card.dataset.image,
            price: parseFloat(card.dataset.price),
            discount: parseInt(card.dataset.discount ?? 0)
        };
        addToCart(product);
        alert(`${product.name} savatchaga qo'shildi!`);
    });
});

// =================================
// Initialize cart on page load
// =================================
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});

</script>
