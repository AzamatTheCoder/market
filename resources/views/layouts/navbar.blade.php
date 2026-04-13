<!doctype html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#ff0000">

  <title>Market</title>
  <link rel="icon" sizes="256x256" href="/image/market.png" />

  <!-- Lato font -->
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="./css/bootstrap.css">
  <!-- Boxicons -->
  <link href='https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css' rel='stylesheet'>
   <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css' rel='stylesheet'>
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/modal.css') }}">
   
</head>
<body>
<!-- ======= Desktop Navbar ======= -->
<nav class="navbar">
  <div class="container">

    <!-- Logo -->
    <a href="{{ route('index') }}" class="navbar-logo">
      <img src="{{ asset('image/market.png') }}" alt="Logo">
    </a>
    <!-- Search + Category -->
<form class="navbar-search" action="{{ route('search') }}" method="GET">

    <!-- Category button (o�ezgarmaydi) -->
    <button type="button" id="toggleSidebar" class="category-btn">
        <i id="burgerIcon" class="bx bx-menu fs-4"></i>
        <span class="category"></span>
    </button>

    <!-- Search -->
    <div class="search-group">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Qidiruv..."
            required
        >

        <button type="submit">
            <i class="bx bx-search"></i>
        </button>
    </div>

</form>

    <!-- Icons -->
    <ul class="navbar-icons">
      <li>
        <a href="{{ route('cart') }}" class="cart-icon">
          <i class="bx bx-cart"></i>
                  <span class="cart-count" id="navbarCartCount">0</span>
          <span></span>
        </a>
      </li>

      <!-- THEME TOGGLE -->
      <li>
        <a href="#" class="theme-toggle">
          <i class="bx bx-sun"></i>
          <span></span>
        </a>
      </li>

    </ul>

  </div>
</nav>
<!-- ======= Mobile Navbar ======= -->
    <nav class="mobile-nav">

  <!-- Home -->
  <a href="{{ route('index') }}"
     class="mobile-link {{ request()->routeIs('index') ? 'active' : '' }}">
    <i class="fa-solid fa-house"></i>
    <span>Bosh sahifa</span>
  </a>

  <!-- Catalog -->
  <a href="#" id="mobileToggleSidebar" class="mobile-link">
    <i class="fa-solid fa-layer-group"></i>
    <span>Katalog</span>
  </a>

  <!-- Cart -->
  <a href="{{ route('cart') }}" class="mobile-link">
    <i class="fa-solid fa-cart-shopping"></i>
    <span class="badge-count" id="mobile-cart-count">0</span>
    <span>Savat</span>
  </a>

  <!-- THEME TOGGLE -->
  <a href="#" class="mobile-link theme-toggle">
    <i class="bx bx-sun"></i>
    <span>Dark</span>
  </a>

  

</nav>

<!-- Sidebar Overlay -->
<div id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside id="sidebar">
   <ul>
    @foreach ($categories as $cat)
        <li>
            <a href="{{ route('category.products', $cat->id) }}">
                {{ $cat->name }}
            </a>
        </li>
    @endforeach
</ul>
</aside>
<script>
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('cart') ?? '[]');

    let count = 0;
    cart.forEach(item => {
        count += item.count ?? item.quantity ?? 1;
    });

    // Desktop
    const navbarCount = document.getElementById('navbarCartCount');
    if (navbarCount) navbarCount.textContent = count;

    // Mobile
    const mobileCount = document.getElementById('mobile-cart-count');
    if (mobileCount) mobileCount.textContent = count;
}

// Sahifa yuklanganda
document.addEventListener('DOMContentLoaded', updateCartCount);
</script>
