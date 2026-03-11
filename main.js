// PrimeEstates - Main JS

document.addEventListener('DOMContentLoaded', function () {

  // Navbar scroll effect
  const nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 50) {
        nav.style.background = 'rgba(15,39,68,0.98)';
      } else {
        nav.style.background = '';
      }
    });
  }

  // Auto-dismiss alerts after 5 seconds
  const alerts = document.querySelectorAll('.alert-toast');
  alerts.forEach(function (a) {
    setTimeout(function () {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
      if (bsAlert) bsAlert.close();
    }, 5000);
  });

  // Image preview on file select
  const imgInput = document.getElementById('property_image');
  const imgPreview = document.getElementById('image_preview');
  if (imgInput && imgPreview) {
    imgInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          imgPreview.src = e.target.result;
          imgPreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Confirm delete
  document.querySelectorAll('.btn-delete-confirm').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // Range input live display
  const priceRange = document.getElementById('price_range');
  const priceDisplay = document.getElementById('price_display');
  if (priceRange && priceDisplay) {
    priceRange.addEventListener('input', function () {
      priceDisplay.textContent = '₱' + Number(this.value).toLocaleString();
    });
  }

  // Mobile admin sidebar toggle
  const sidebarToggle = document.getElementById('sidebarToggle');
  const adminSidebar = document.querySelector('.admin-sidebar');
  if (sidebarToggle && adminSidebar) {
    sidebarToggle.addEventListener('click', function () {
      adminSidebar.classList.toggle('show');
    });
  }

  // Favorite button AJAX
  document.querySelectorAll('.fav-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const pid = this.dataset.id;
      const icon = this.querySelector('i');
      fetch('<?php echo SITE_URL; ?>/toggle_favorite.php?id=' + pid)
        .then(r => r.json())
        .then(data => {
          if (data.status === 'added') {
            icon.className = 'bi bi-heart-fill';
            this.classList.add('active');
          } else if (data.status === 'removed') {
            icon.className = 'bi bi-heart';
            this.classList.remove('active');
          } else if (data.status === 'login') {
            window.location.href = 'login.php';
          }
        });
    });
  });

});
