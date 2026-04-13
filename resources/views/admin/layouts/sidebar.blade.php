<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
   <link rel="icon" sizes="256x256" href="/image/market.png" />
  <title>
    Market Admin
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset("admin/css/soft-ui-dashboard.css?v=1.1.0") }}" rel="stylesheet" />
  <link id="pagestyle" href="{{ asset("admin/css/soft-ui-dashboard.min.css?v=1.1.0") }}" rel="stylesheet" />

  <!-- Nepcha Analytics (nepcha.com) -->
  <!-- Nepcha is a easy-to-use web analytics. No cookies and fully compliant with GDPR, CCPA and PECR. -->
  <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
</head>

<body class="g-sidenav-show  bg-gray-100">
<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="#" target="_blank">
            <img src="{{ asset('image/market.png') }}" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">ADMIN</span>
        </a>
    </div>

    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                         <i class="fa-solid fa-house text-dark fa-lg"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- Kategoriyalar -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-layer-group text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Kategoriyalar</span>
                </a>
            </li>

            <!-- Mahsulotlar -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.product.*') ? 'active' : '' }}" href="{{ route('admin.product.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-boxes-stacked text-dark opacity-8"></i>
                    </div>
                    <span class="nav-link-text ms-1">Mahsulotlar</span>
                </a>
            </li>

            <!-- Slider / Carousel -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.carousel.*') ? 'active' : '' }}" href="{{ route('admin.carousel.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-photo-video text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Slider</span>
                </a>
            </li>

            <!-- Video -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.video.*') ? 'active' : '' }}" href="{{ route('admin.video.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-play text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Video</span>
                </a>
            </li>
            <!-- Buyurtmalar -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                    <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-cart-shopping text-dark opacity-8"></i>
                    </div>
                    <span class="nav-link-text ms-1">Buyurtmalar</span>
                </a>
            </li>

        </ul>
        <br> <br> 
        <div class="sidenav-footer mx-3 ">
          <div class="card card-background shadow-none card-background-mask-secondary" id="sidenavCard">
              <div class="full-background"
                  style="background-image: url('../assets/img/curved-images/white-curved.jpg')"></div>
              <div class="card-body text-start p-3 w-100">
                  <div
                      class="icon icon-shape icon-sm bg-white shadow text-center mb-3 d-flex align-items-center justify-content-center border-radius-md">
                        

                  </div>
                  <div class="docs-info">
                    <link rel="icon" sizes="256x256" href="/image/market.png" />
                      <h6 class="text-white up mb-0">yordam beruvchi admin</h6>
                      <p class="text-xs font-weight-bold">foydalanish  uchun  qollanma</p>
                      <a href="https://t.me/murodqodirovv" target="_blank"
                          class="btn btn-white btn-sm w-100 mb-0">Admin hujjatlari</a>
                  </div>
              </div>
          </div>
          <a class="btn btn-primary mt-3 w-100"
              href="https://www.creative-tim.com/product/soft-ui-dashboard-pro?ref=sidebarfree">Yangilanish markazi</a>
      </div>
    </div>
</aside>
