<!-- Footer -->
<footer class="footer">
  <div class="container">

    <div class="footer-columns">

      <!-- 1. Logo + About -->
      <div class="footer-column">
        <a href="#" class="footer-logo">
          <img src="{{ asset('image/market.png') }}" alt="Logo">
        </a>
        <p class="footer-about">
          Bizning saytimizda eng sifatli kompyuter va aksessuarlarni topishingiz mumkin.
          Tez va ishonchli xizmat ko‘rsatamiz.
        </p>
      </div>

      <!-- 2. Categories -->
      <div class="footer-column">
        <h4 class="footer-title">Kategoriyalar</h4>
        <ul class="footer-links">
          <li><a href="">Laptops</a></li>
          <li><a href="">Desktops</a></li>
          <li><a href="">Accessories</a></li>
          <li><a href="">Gaming</a></li>
        </ul>
      </div>

      <!-- 3. Contact + Social Media -->
      <div class="footer-column">
        <h4 class="footer-title">Aloqa</h4>
        <p><i class='bx bx-map'></i> Toshkent, Uzbekistan</p>
        <p><i class='bx bx-phone'></i> +998 95 511 31 31</p>
        <p><i class='bx bx-envelope'></i> info@kompyuterchi.uz</p>

         <div class="footer-social">
          <a href="https://www.instagram.com/kompyuterch1/"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://t.me/kompyuterch1"><i class="fa-brands fa-telegram"></i></a>
          <a href="https://www.youtube.com/@kompyuterch1"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

    </div>

    <hr class="footer-divider">

    <div class="footer-bottom">
      &copy; 2025 Kompyuterchi. Barcha huquqlar himoyalangan.
    </div>

  </div>
</footer>

<!-- Product Modal -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <span id="closeModal" class="close-modal">&times;</span>
    <div class="modal-body">
      <img id="modalImage" src="" alt="Product Image" class="modal-product-image">
      <div class="modal-product-info">
        <h2 id="modalName"></h2>
        <p id="modalShort"></p>
        <div id="modalStatus" class="modal-status"></div>
        <div id="modalPrice" class="modal-price"></div>
        <button id="modalAddToCart" class="modal-add-to-cart">🛒 Savatga qo'shish</button>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/sidebar.js') }}"></script>
<script src="{{ asset('js/modal.js') }}"></script>
<script src="{{ asset('js/video.js') }}"></script>


<!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>