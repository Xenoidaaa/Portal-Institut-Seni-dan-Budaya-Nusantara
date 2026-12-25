/* ==========================================================================
   Portal ISBN — Interaksi Frontend Statis
   - Drawer navigasi mobile
   - Filter & pencarian Galeri Karya
   - Filter & pencarian Agenda Pameran
   - Lightbox karya
   - Pagination Berita
   - Pencarian tabel Panel Admin (pratinjau)
   ========================================================================== */
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  /* ---------- Mobile drawer ---------- */
  var menuToggle = document.querySelector('[data-menu-toggle]');
  var mobileDrawer = document.getElementById('mobile-drawer');

  if (menuToggle && mobileDrawer) {
    var setDrawer = function (open) {
      mobileDrawer.hidden = !open;
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    };

    menuToggle.addEventListener('click', function () {
      setDrawer(mobileDrawer.hidden);
    });

    mobileDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setDrawer(false);
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !mobileDrawer.hidden) {
        setDrawer(false);
        menuToggle.focus();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 1100 && !mobileDrawer.hidden) {
        setDrawer(false);
      }
    });
  }

  /* ---------- Galeri Karya: search + category + year ---------- */
  var galleryRoot = document.querySelector('[data-gallery]');
  if (galleryRoot) {
    var gSearch = document.getElementById('gallery-search');
    var gYear = document.getElementById('year-filter');
    var gPills = Array.prototype.slice.call(document.querySelectorAll('[data-cat]'));
    var gCards = Array.prototype.slice.call(galleryRoot.querySelectorAll('[data-artwork-card]'));
    var gCount = document.getElementById('gallery-count');
    var gEmpty = document.getElementById('gallery-empty');
    var gReset = document.getElementById('gallery-reset');
    var activeCategory = 'Semua';

    var applyGalleryFilters = function () {
      var query = (gSearch && gSearch.value ? gSearch.value : '').trim().toLowerCase();
      var year = gYear ? gYear.value : 'all';
      var shown = 0;

      gCards.forEach(function (card) {
        var category = card.getAttribute('data-category') || '';
        var cardYear = card.getAttribute('data-year') || '';
        var haystack = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
        var matchesCategory = activeCategory === 'Semua' || category === activeCategory;
        var matchesYear = year === 'all' || cardYear === year;
        var matchesQuery = !query || haystack.indexOf(query) !== -1;
        var visible = matchesCategory && matchesYear && matchesQuery;

        card.hidden = !visible;
        if (visible) shown += 1;
      });

      if (gCount) {
        gCount.textContent = 'Menampilkan ' + shown + ' dari ' + gCards.length + ' karya';
      }
      if (gEmpty) {
        gEmpty.hidden = shown !== 0;
      }
    };

    gPills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        activeCategory = pill.getAttribute('data-cat') || 'Semua';
        gPills.forEach(function (item) {
          item.setAttribute('aria-pressed', String(item === pill));
        });
        applyGalleryFilters();
      });
    });

    if (gSearch) {
      gSearch.addEventListener('input', applyGalleryFilters);
    }
    if (gYear) {
      gYear.addEventListener('change', applyGalleryFilters);
    }
    if (gReset) {
      gReset.addEventListener('click', function () {
        activeCategory = 'Semua';
        if (gSearch) gSearch.value = '';
        if (gYear) gYear.value = 'all';
        gPills.forEach(function (item) {
          item.setAttribute('aria-pressed', String(item.getAttribute('data-cat') === 'Semua'));
        });
        applyGalleryFilters();
        if (gSearch) gSearch.focus();
      });
    }

    applyGalleryFilters();
  }

  /* ---------- Agenda Pameran: status tabs + search ---------- */
  var expoRoot = document.querySelector('[data-exhibitions]');
  if (expoRoot) {
    var eSearch = document.getElementById('expo-search');
    var eTabs = Array.prototype.slice.call(document.querySelectorAll('[data-status-filter]'));
    var eCards = Array.prototype.slice.call(expoRoot.querySelectorAll('[data-expo-card]'));
    var eCount = document.getElementById('expo-count');
    var eEmpty = document.getElementById('expo-empty');
    var eReset = document.getElementById('expo-reset');
    var activeStatus = 'Semua';

    var applyExpoFilters = function () {
      var query = (eSearch && eSearch.value ? eSearch.value : '').trim().toLowerCase();
      var shown = 0;

      eCards.forEach(function (card) {
        var status = card.getAttribute('data-status') || '';
        var haystack = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
        var matchesStatus = activeStatus === 'Semua' || status === activeStatus;
        var matchesQuery = !query || haystack.indexOf(query) !== -1;
        var visible = matchesStatus && matchesQuery;

        card.hidden = !visible;
        if (visible) shown += 1;
      });

      if (eCount) {
        eCount.textContent = 'Menampilkan ' + shown + ' dari ' + eCards.length + ' pameran';
      }
      if (eEmpty) {
        eEmpty.hidden = shown !== 0;
      }
    };

    eTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activeStatus = tab.getAttribute('data-status-filter') || 'Semua';
        eTabs.forEach(function (item) {
          item.setAttribute('aria-pressed', String(item === tab));
        });
        applyExpoFilters();
      });
    });

    if (eSearch) {
      eSearch.addEventListener('input', applyExpoFilters);
    }
    if (eReset) {
      eReset.addEventListener('click', function () {
        activeStatus = 'Semua';
        if (eSearch) eSearch.value = '';
        eTabs.forEach(function (item) {
          item.setAttribute('aria-pressed', String(item.getAttribute('data-status-filter') === 'Semua'));
        });
        applyExpoFilters();
        if (eSearch) eSearch.focus();
      });
    }

    applyExpoFilters();
  }

  /* ---------- Lightbox karya ---------- */
  var lightbox = document.getElementById('lightbox');
  var lightboxOpeners = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox-open]'));
  if (lightbox && lightboxOpeners.length) {
    var lightboxClose = lightbox.querySelector('[data-lightbox-close]');
    var lastFocused = null;

    var openLightbox = function (opener) {
      lastFocused = opener;
      lightbox.hidden = false;
      document.body.style.overflow = 'hidden';
      if (lightboxClose) lightboxClose.focus();
    };

    var closeLightbox = function () {
      lightbox.hidden = true;
      document.body.style.overflow = '';
      if (lastFocused) lastFocused.focus();
    };

    lightboxOpeners.forEach(function (opener) {
      opener.addEventListener('click', function () {
        openLightbox(opener);
      });
    });

    if (lightboxClose) {
      lightboxClose.addEventListener('click', closeLightbox);
    }

    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !lightbox.hidden) closeLightbox();
    });
  }

  /* ---------- Pagination Berita ---------- */
  var newsPagination = document.querySelector('[data-news-pagination]');
  if (newsPagination) {
    var perPage = parseInt(newsPagination.getAttribute('data-per-page') || '4', 10);
    var newsList = document.querySelector('[data-news-list]');
    var newsCards = newsList ? Array.prototype.slice.call(newsList.querySelectorAll('[data-news-item]')) : [];
    var pageContainer = document.getElementById('news-pagination');
    var currentPage = 1;
    var totalPages = Math.max(1, Math.ceil(newsCards.length / perPage));

    var renderNewsPage = function (page) {
      currentPage = Math.min(Math.max(1, page), totalPages);
      newsCards.forEach(function (card, index) {
        var cardPage = Math.floor(index / perPage) + 1;
        card.hidden = cardPage !== currentPage;
      });

      if (!pageContainer) return;
      pageContainer.innerHTML = '';
      if (totalPages <= 1) {
        pageContainer.hidden = true;
        return;
      }
      pageContainer.hidden = false;

      var addButton = function (label, targetPage, opts, ariaLabel) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'page-btn' + (opts && opts.active ? ' is-active' : '');
        btn.textContent = label;
        if (ariaLabel) btn.setAttribute('aria-label', ariaLabel);
        if (opts && opts.active) btn.setAttribute('aria-current', 'page');
        if (opts && opts.disabled) btn.disabled = true;
        btn.addEventListener('click', function () {
          renderNewsPage(targetPage);
          if (newsList) {
            var top = newsList.getBoundingClientRect().top + window.pageYOffset - 110;
            window.scrollTo({ top: top, behavior: 'smooth' });
          }
        });
        pageContainer.appendChild(btn);
      };

      addButton('Sebelumnya', currentPage - 1, { disabled: currentPage === 1 }, 'Halaman sebelumnya');
      for (var i = 1; i <= totalPages; i += 1) {
        addButton(String(i), i, { active: i === currentPage }, 'Halaman ' + i);
      }
      addButton('Berikutnya', currentPage + 1, { disabled: currentPage === totalPages }, 'Halaman berikutnya');
    };

    renderNewsPage(1);
  }

  /* ---------- Panel Admin: pencarian & filter kategori tabel karya ---------- */
  var adminTableRoot = document.querySelector('[data-admin-table]');
  if (adminTableRoot) {
    var aSearch = document.getElementById('admin-search');
    var aCategory = document.getElementById('admin-category');
    var aRows = Array.prototype.slice.call(adminTableRoot.querySelectorAll('[data-admin-row]'));
    var aEmpty = document.getElementById('admin-empty');
    var aCount = document.getElementById('admin-count');

    var applyAdminFilters = function () {
      var query = (aSearch && aSearch.value ? aSearch.value : '').trim().toLowerCase();
      var category = aCategory ? aCategory.value : 'all';
      var shown = 0;

      aRows.forEach(function (row) {
        var rowCategory = row.getAttribute('data-category') || '';
        var haystack = (row.textContent || '').toLowerCase();
        var visible = (category === 'all' || rowCategory === category) && (!query || haystack.indexOf(query) !== -1);
        row.hidden = !visible;
        if (visible) shown += 1;
      });

      if (aEmpty) aEmpty.hidden = shown !== 0;
      if (aCount) aCount.textContent = 'Menampilkan ' + shown + ' dari ' + aRows.length + ' karya';
    };

    if (aSearch) aSearch.addEventListener('input', applyAdminFilters);
    if (aCategory) aCategory.addEventListener('change', applyAdminFilters);
    applyAdminFilters();
  }
})();
