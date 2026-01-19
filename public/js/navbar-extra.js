// Handle language switching
function handleLanguageSwitch(event) {
  event.preventDefault();
  const button = event.target.closest('a');
  if (!button) return;

  const originalText = button.textContent;
  button.textContent = '...';
  button.style.pointerEvents = 'none';

  // Ensure overlays are hidden
  const languageLoading = document.getElementById('language-loading');
  if (languageLoading) {
    languageLoading.classList.add('d-none');
    languageLoading.style.display = 'none';
  }

  setTimeout(() => {
    window.location.href = button.href;
  }, 300);
}

// Update cart count badge
function updateCartCount(count) {
  const cartCountElement = document.getElementById('cart-count');
  if (!cartCountElement) return;
  cartCountElement.textContent = count;
  if (count > 0) {
    cartCountElement.classList.remove('d-none');
  } else {
    cartCountElement.classList.add('d-none');
  }
}

// Initialize navbar behaviors
document.addEventListener('DOMContentLoaded', function initNavbar() {
  // Hover submenus for desktop
  document.querySelectorAll('.dropdown-submenu').forEach(function (submenu) {
    submenu.addEventListener('mouseenter', function () {
      const submenuDropdown = this.querySelector('.submenu');
      if (submenuDropdown && window.innerWidth > 991.98) {
        submenuDropdown.style.display = 'block';
      }
    });

    submenu.addEventListener('mouseleave', function () {
      const submenuDropdown = this.querySelector('.submenu');
      if (submenuDropdown && window.innerWidth > 991.98) {
        submenuDropdown.style.display = 'none';
      }
    });
  });

  // Toggle submenus for mobile
  if (window.innerWidth <= 991.98) {
    document.querySelectorAll('.dropdown-submenu > a').forEach(function (element) {
      element.addEventListener('click', function (e) {
        e.preventDefault();
        const submenu = this.nextElementSibling;
        if (submenu) {
          submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }
      });
    });
  }

  // Aggressively hide any loading overlays
  function hideAllLoadingOverlays() {
    const ids = ['language-loading', 'loading-overlay'];
    ids.forEach((id) => {
      const el = document.getElementById(id);
      if (el) {
        el.classList.add('d-none');
        el.classList.remove('d-flex');
        el.style.display = 'none';
      }
    });
  }

  hideAllLoadingOverlays();
  setTimeout(hideAllLoadingOverlays, 1000);
  setTimeout(hideAllLoadingOverlays, 3000);
  setInterval(hideAllLoadingOverlays, 5000);
});

