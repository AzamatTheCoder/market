@include('layouts.navbar')
<main class="cart-page">
    <div class="container">
        <h1 class="cart-page-title">Rasmiylashtirish</h1>

        <div id="emptyCart" class="empty-cart" style="display: none;">
            <div class="empty-cart-icon">🛒</div>
            <h2>Savatcha bo'sh</h2>
            <p>Mahsulot qo'shish uchun <a href="{{ route('index') }}">bosh sahifaga</a> qayting</p>
        </div>

        <div id="cartContent" class="cart-content">
            <div class="cart-items-wrapper">
                <div class="cart-items" id="cartList"></div>
            </div>

            <aside class="cart-summary">
                <div class="summary-header"><h2>Buyurtma xulosa</h2></div>
                <div class="summary-body">
                    <div class="summary-row"><span>Mahsulotlar soni:</span> <span id="itemsCount">0</span></div>
                    <div class="summary-row"><span>Jami:</span> <span id="sumTotal">0 so'm</span></div>
                </div>

                <div class="summary-footer">
                    <input type="text" id="name" placeholder="Ism" required>
                    <input type="text" id="surname" placeholder="Familiya" required>
                    <input type="text" id="phone" placeholder="Telefon" required>
                    <button class="btn-checkout" id="placeOrderBtn">Rasmiylashtirish</button>
                </div>
            </aside>
        </div>
    </div>
</main>

@include('layouts.footer')

<script>
let cart = [];
let totalPrice = 0;

function loadCart() {
    cart = JSON.parse(localStorage.getItem("cart") ?? "[]");
    const cartList = document.getElementById("cartList");
    const cartContent = document.getElementById("cartContent");
    const emptyCart = document.getElementById("emptyCart");

    if(cart.length === 0){
        cartContent.style.display = "none";
        emptyCart.style.display = "block";
        return;
    }

    cartContent.style.display = "grid";
    emptyCart.style.display = "none";

    let html = "", itemsCount = 0;
    totalPrice = 0;

    cart.forEach(item => {
        let quantity = item.count ?? 1; // count mavjud bo'lsa ishlatamiz
        let price = item.discount ? item.price - (item.price * item.discount / 100) : item.price;
        totalPrice += price * quantity;
        itemsCount += quantity;

        html += `
        <div class="cart-item">
            <img src="${item.image.startsWith('http') ? item.image : '/storage/' + item.image}" alt="${item.name}">
            <div class="cart-item-info">
                <h3>${item.name}</h3>
                <p>Soni: ${quantity}</p>
                <p>Narxi: ${(price*quantity).toLocaleString()} so'm</p>
            </div>
        </div>`;
    });

    cartList.innerHTML = html;
    document.getElementById("sumTotal").textContent = totalPrice.toLocaleString() + " so'm";
    document.getElementById("itemsCount").textContent = itemsCount;
}

document.addEventListener("DOMContentLoaded", function(){
    loadCart();

    document.getElementById("placeOrderBtn").addEventListener("click", function(){
        const name = document.getElementById("name").value.trim();
        const surname = document.getElementById("surname").value.trim();
        const phone = document.getElementById("phone").value.trim();

        if(!name || !surname || !phone){
            alert("Iltimos barcha maydonlarni to'ldiring!");
            return;
        }

        if(cart.length === 0){
            alert("Savatcha bo'sh!");
            return;
        }

        const formData = new FormData();
        formData.append('name', name);
        formData.append('surname', surname);
        formData.append('phone', phone);
        formData.append('total_price', totalPrice);
        formData.append('products', JSON.stringify(cart));
        formData.append('_token','{{ csrf_token() }}');

        fetch("{{ route('orders.store') }}", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            localStorage.removeItem("cart");
            alert("Buyurtmangiz qabul qilindi!");
            window.location.href = "{{ route('index') }}"; // foydalanuvchi bosh sahifaga qaytadi
        })
        .catch(err => {
            console.error(err);
            alert("Xatolik yuz berdi!");
        });
    });
});
</script>
