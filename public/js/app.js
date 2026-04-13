document.addEventListener('DOMContentLoaded', () => {

  // Barcha theme toggle elementlarini olamiz (desktop + mobile)
  const toggles = document.querySelectorAll('.theme-toggle');
  const body = document.body;

  if (!toggles.length) return; // Agar elementlar yo'q bo'lsa, tugatamiz

  // Oldingi tanlovni localStorage'dan tekshirish
  const savedTheme = localStorage.getItem('theme') || 'light';
  if (savedTheme === 'dark') {
    body.classList.add('dark-mode');
    toggles.forEach(btn => {
      const icon = btn.querySelector('i');
      const text = btn.querySelector('span');
      if (icon) icon.classList.replace('bx-sun', 'bx-moon');
      if (text) text.textContent = 'Light';
    });
  } else {
    body.classList.remove('dark-mode');
    toggles.forEach(btn => {
      const icon = btn.querySelector('i');
      const text = btn.querySelector('span');
      if (icon) icon.classList.replace('bx-moon', 'bx-sun');
      if (text) text.textContent = 'Dark';
    });
  }

  // Toggle tugmasi bosilganda
  toggles.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      body.classList.toggle('dark-mode');

      if (body.classList.contains('dark-mode')) {
        // Dark Mode holati
        toggles.forEach(b => {
          const icon = b.querySelector('i');
          const text = b.querySelector('span');
          if (icon) icon.classList.replace('bx-sun', 'bx-moon');
          if (text) text.textContent = 'Light';
        });
        localStorage.setItem('theme', 'dark');
      } else {
        // Light Mode holati
        toggles.forEach(b => {
          const icon = b.querySelector('i');
          const text = b.querySelector('span');
          if (icon) icon.classList.replace('bx-moon', 'bx-sun');
          if (text) text.textContent = 'Dark';
        });
        localStorage.setItem('theme', 'light');
      }
    });
  });

});
