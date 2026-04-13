// ==============================
// Global variables
// ==============================
let selectedProduct = {};
let modal, modalImage, modalName, modalShort, modalStatus, modalPrice, modalAddToCart, closeModal;

// ==============================
// Function: Open Product Modal
// ==============================
function openProductModal(product) {
    if (!modal || !modalImage || !modalName) {
        console.error("Modal elements not found");
        return;
    }

    const searchModalElement = document.getElementById('searchModal');
    if (searchModalElement) {
        const searchModalInstance = bootstrap.Modal.getInstance(searchModalElement);
        if (searchModalInstance) searchModalInstance.hide();
    }

    selectedProduct = {
        id: product.id,
        name: product.name,
        image: product.image,
        short: product.short,
        price: Number(product.price),
        discount: Number(product.discount),
        instock: Number(product.instock)
    };

    modalImage.src = selectedProduct.image;
    modalName.textContent = selectedProduct.name;
    modalShort.textContent = selectedProduct.short ?? "-";
    modalStatus.textContent = selectedProduct.instock ? "Mavjud" : "Mavjud emas";
    modalStatus.style.color = selectedProduct.instock ? "green" : "red";
    modalPrice.innerHTML = `<b>${selectedProduct.price.toLocaleString('uz-UZ')} so‘m</b>`;

    modal.style.display = "flex";
}

// ==============================
// Function: Handle Card Click
// ==============================
function handleCardClick(e) {
    const card = e.target.closest('.card');
    if (!card) return;
    if (e.target.tagName === 'BUTTON' || e.target.closest('button') || e.target.tagName === 'A' || e.target.closest('a')) return;
    e.stopPropagation();

    openProductModal({
        id: card.dataset.id,
        name: card.dataset.name,
        image: card.dataset.image,
        short: card.dataset.short,
        price: card.dataset.price,
        discount: card.dataset.discount,
        instock: card.dataset.instock
    });
}

// ==============================
// DOMContentLoaded
// ==============================
document.addEventListener("DOMContentLoaded", () => {
    modal = document.getElementById("productModal");
    closeModal = document.getElementById("closeModal");
    modalImage = document.getElementById("modalImage");
    modalName = document.getElementById("modalName");
    modalShort = document.getElementById("modalShort");
    modalStatus = document.getElementById("modalStatus");
    modalPrice = document.getElementById("modalPrice");
    modalAddToCart = document.getElementById("modalAddToCart");

    if (!modal || !closeModal || !modalImage || !modalName || !modalAddToCart) {
        console.error("Required modal elements not found");
        return;
    }

    // Card click (modal ochish)
    document.addEventListener("click", (e) => {
        if (e.target.closest('.card')) handleCardClick(e);
    });

    // Modal yopish
    closeModal.addEventListener("click", () => modal.style.display = "none");
    window.addEventListener("click", (e) => { if (e.target === modal) modal.style.display = "none"; });

    // ==============================
    // Modal Add to Cart - to'g'ridan-to'g'ri savatga + yo'naltirish
    // ==============================
    modalAddToCart.addEventListener("click", () => {
        if (!selectedProduct.id) return;

        let cart = JSON.parse(localStorage.getItem("cart") ?? "[]");
        let exist = cart.find(item => item.id == selectedProduct.id);

        if (exist) {
            exist.count += 1;
        } else {
            cart.push({
                id: selectedProduct.id,
                name: selectedProduct.name,
                price: selectedProduct.price,
                discount: selectedProduct.discount,
                image: selectedProduct.image,
                count: 1
            });
        }

        localStorage.setItem("cart", JSON.stringify(cart));
        modal.style.display = "none";

        // Foydalanuvchini alertdan keyin savatga yo'naltirish
        alert(`${selectedProduct.name} savatchaga qo‘shildi 🛒`);
        window.location.href = '/cart'; // savat sahifangiz URL
    });

    // ==============================
    // Carddagi Add to Cart (to‘g‘ridan-to‘g‘ri + yo'naltirish)
    // ==============================
    document.addEventListener("click", (e) => {
        const btn = e.target.closest(".add-to-cart");
        if (!btn) return;

        e.stopPropagation();
        const card = btn.closest(".card");
        if (!card) return;

        let product = {
            id: card.dataset.id,
            name: card.dataset.name,
            price: Number(card.dataset.price),
            discount: Number(card.dataset.discount),
            image: card.dataset.image,
            count: 1
        };

        let cart = JSON.parse(localStorage.getItem("cart") || "[]");
        let exist = cart.find(item => item.id == product.id);

        if (exist) {
            exist.count += 1;
        } else {
            cart.push(product);
        }

        localStorage.setItem("cart", JSON.stringify(cart));

        // Alert va foydalanuvchini savatga yo'naltirish
        alert(`${product.name} savatchaga qo‘shildi 🛒`);
        window.location.href = '/cart'; // savat sahifangiz URL
    });
});
