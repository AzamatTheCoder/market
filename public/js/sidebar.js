document.addEventListener('DOMContentLoaded', () => {

  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");

  const desktopBtn = document.getElementById('toggleSidebar');
  const mobileBtn = document.getElementById('mobileToggleSidebar');

  const burgerIcon = document.getElementById("burgerIcon");

  // Function: open/close sidebar
  function openSidebar() {
    sidebar.classList.add("active");
    overlay.classList.add("active");
    if (burgerIcon) {
      burgerIcon.classList.remove("bx-menu");
      burgerIcon.classList.add("bx-x");
    }
    document.body.classList.add('sidebar-open');
  }

  function closeSidebar() {
    sidebar.classList.remove("active");
    overlay.classList.remove("active");
    if (burgerIcon) {
      burgerIcon.classList.remove("bx-x");
      burgerIcon.classList.add("bx-menu");
    }
    document.body.classList.remove('sidebar-open');
  }

  function toggleSidebar() {
    if (sidebar.classList.contains("active")) {
      closeSidebar();
    } else {
      openSidebar();
    }
  }

  // Desktop button
  if (desktopBtn) desktopBtn.addEventListener('click', toggleSidebar);

  // Mobile button
  if (mobileBtn) mobileBtn.addEventListener('click', toggleSidebar);

  // Overlay click → close
  if (overlay) overlay.addEventListener('click', closeSidebar);

  // Sidebar link click → close sidebar
  document.querySelectorAll("#sidebar a").forEach(link => {
    link.addEventListener('click', closeSidebar);
  });

});
