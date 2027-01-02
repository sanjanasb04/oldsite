(function () {
  'use strict';

  var RATES = {
    IN: { sym: '₹', rate: 1, label: 'IN' },
    US: { sym: '$', rate: 0.012, label: 'US' },
    GB: { sym: '£', rate: 0.0095, label: 'GB' },
    AE: { sym: 'AED ', rate: 0.044, label: 'AE' },
    CA: { sym: 'CA$', rate: 0.0165, label: 'CA' },
    AU: { sym: 'A$', rate: 0.0185, label: 'AU' }
  };

  function formatPrice(inr, code) {
    var cfg = RATES[code] || RATES.IN;
    if (code === 'IN') {
      return cfg.sym + Math.round(inr).toLocaleString('en-IN');
    }
    var val = Math.max(9, Math.round((inr * cfg.rate) / 5) * 5);
    return cfg.sym + val.toLocaleString('en-US');
  }

  function applyCurrency(code) {
    try { localStorage.setItem('cp_currency', code); } catch (e) {}
    document.querySelectorAll('[data-inr]').forEach(function (el) {
      var inr = parseFloat(el.getAttribute('data-inr') || '0');
      el.textContent = formatPrice(inr, code);
    });
    document.querySelectorAll('#cpCurrencySelect, #cpCurrencyMobile').forEach(function (s) {
      if (s.value !== code) s.value = code;
    });
  }

  // Promo bar dismiss
  var topbar = document.getElementById('cpTopbar');
  if (topbar) {
    try {
      if (localStorage.getItem('cp_topbar_closed') === '1') topbar.style.display = 'none';
    } catch (e) {}
    var closeBar = document.getElementById('cpTopbarClose');
    if (closeBar) {
      closeBar.addEventListener('click', function () {
        topbar.style.display = 'none';
        try { localStorage.setItem('cp_topbar_closed', '1'); } catch (e) {}
      });
    }
  }

  // Currency init
  var savedCur = 'IN';
  try { savedCur = localStorage.getItem('cp_currency') || 'IN'; } catch (e) {}
  applyCurrency(savedCur);
  document.querySelectorAll('#cpCurrencySelect, #cpCurrencyMobile').forEach(function (sel) {
    sel.addEventListener('change', function () { applyCurrency(this.value); });
  });

  // Dropdown toggle (touch/click friendly)
  document.querySelectorAll('.cp-dropdown > button').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      btn.parentElement.classList.toggle('open');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.cp-dropdown.open').forEach(function (d) { d.classList.remove('open'); });
  });

  // Mobile drawer
  var drawer = document.getElementById('cpDrawer');
  var drawerBg = document.getElementById('cpDrawerBg');
  function toggleDrawer(open) {
    if (!drawer || !drawerBg) return;
    drawer.classList.toggle('open', open);
    drawerBg.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  }
  var burger = document.getElementById('cpBurger');
  if (burger) burger.addEventListener('click', function () { toggleDrawer(true); });
  var dClose = document.getElementById('cpDrawerClose');
  if (dClose) dClose.addEventListener('click', function () { toggleDrawer(false); });
  if (drawerBg) drawerBg.addEventListener('click', function () { toggleDrawer(false); });

  // Modals (Login & Search)
  function openModal(id) {
    var m = document.getElementById(id);
    if (!m) return;
    m.classList.add('open');
    document.body.style.overflow = 'hidden';
    var inp = m.querySelector('input');
    if (inp) setTimeout(function () { inp.focus(); }, 60);
  }
  function closeModals() {
    document.querySelectorAll('.cp-modal-bg.open').forEach(function (m) { m.classList.remove('open'); });
    document.body.style.overflow = '';
  }
  document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      toggleDrawer(false);
      openModal(this.getAttribute('data-open-modal'));
    });
  });
  document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', closeModals);
  });
  document.querySelectorAll('.cp-modal-bg').forEach(function (bg) {
    bg.addEventListener('click', function (e) { if (e.target === bg) closeModals(); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeModals(); toggleDrawer(false); } });

  // Local Cart Badge (syncs with clicks on Add to Cart)
  var cartCountEl = document.getElementById('cpCartCount');
  function getCart() {
    try { return JSON.parse(localStorage.getItem('cp_cart') || '[]'); } catch (e) { return []; }
  }
  function updateCartUI() {
    var cart = getCart();
    if (cartCountEl) cartCountEl.textContent = cart.length;
  }
  updateCartUI();
  document.querySelectorAll('[data-add-cart]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var slug = this.getAttribute('data-add-cart');
      var cart = getCart();
      if (cart.indexOf(slug) === -1) {
        cart.push(slug);
        try { localStorage.setItem('cp_cart', JSON.stringify(cart)); } catch (e) {}
      }
      updateCartUI();
      this.setAttribute('title', 'Added to Cart');
      this.style.background = 'linear-gradient(135deg, #020617 8%, #1d4ed8 50%, #22d3ee 92%)';
      this.style.color = '#fff';
      this.style.borderColor = 'transparent';
    });
  });

  // Home Courses Showcase Filter Tabs
  var homeTabs = document.querySelectorAll('[data-home-cat]');
  var homeCards = document.querySelectorAll('#cpHomeCoursesGrid .cp-course-card');
  if (homeTabs.length && homeCards.length) {
    function filterHome(cat) {
      var shown = 0;
      homeCards.forEach(function (card) {
        var match = (cat === 'All' || card.getAttribute('data-cat') === cat);
        if (match && shown < 4) {
          card.style.display = '';
          shown++;
        } else {
          card.style.display = 'none';
        }
      });
    }
    homeTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        homeTabs.forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
        filterHome(tab.getAttribute('data-home-cat'));
      });
    });
    filterHome('All');
  }

  // Generic Tab Groups (Training Formats, Tracks, FAQs)
  document.querySelectorAll('[data-tab-group]').forEach(function (group) {
    var name = group.getAttribute('data-tab-group');
    var btns = group.querySelectorAll('[data-tab-target]');
    var panels = document.querySelectorAll('[data-tab-panel="' + name + '"]');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-tab-target');
        btns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        panels.forEach(function (p) {
          p.style.display = (p.getAttribute('data-tab-id') === target) ? '' : 'none';
        });
      });
    });
  });

  // Testimonials Carousel
  var track = document.getElementById('cpTestiTrack');
  var dotsWrap = document.getElementById('cpTestiDots');
  if (track && dotsWrap) {
    var cards = track.querySelectorAll('.cp-testi-card');
    var idx = 0;
    function perView() { return window.innerWidth <= 900 ? 1 : 3; }
    function maxIdx() { return Math.max(0, cards.length - perView()); }
    function renderDots() {
      dotsWrap.innerHTML = '';
      var count = maxIdx() + 1;
      for (var i = 0; i < count; i++) {
        (function (n) {
          var d = document.createElement('button');
          d.className = 'cp-dot' + (n === idx ? ' active' : '');
          d.setAttribute('aria-label', 'Slide ' + (n + 1));
          d.addEventListener('click', function () { idx = n; move(); });
          dotsWrap.appendChild(d);
        })(i);
      }
    }
    function move() {
      if (idx > maxIdx()) idx = 0;
      if (idx < 0) idx = maxIdx();
      var gap = 22;
      var cardW = cards[0].getBoundingClientRect().width + gap;
      track.style.transform = 'translateX(-' + (idx * cardW) + 'px)';
      renderDots();
    }
    var prev = document.getElementById('cpTestiPrev');
    var next = document.getElementById('cpTestiNext');
    if (prev) prev.addEventListener('click', function () { idx--; move(); });
    if (next) next.addEventListener('click', function () { idx++; move(); });
    window.addEventListener('resize', move);
    move();
  }

  // Courses Catalog Live Filtering & Sorting
  var catGrid = document.getElementById('cpCatalogGrid');
  if (catGrid) {
    var allCards = Array.prototype.slice.call(catGrid.querySelectorAll('.cp-course-card'));
    var searchInp = document.getElementById('cpCatSearch');
    var sortSel = document.getElementById('cpCatSort');
    var countEl = document.getElementById('cpCatCount');
    var clearBtn = document.getElementById('cpCatClear');
    var checks = document.querySelectorAll('.cp-cat-check');

    // Pre-fill from query param ?category=... or ?c_search=... or ?q=...
    var qs = new URLSearchParams(window.location.search);
    var qInit = qs.get('c_search') || qs.get('q') || qs.get('s') || '';
    if (qInit && searchInp) searchInp.value = qInit;
    var catInit = qs.get('category') || '';
    if (catInit) {
      checks.forEach(function (c) {
        if (c.value.toLowerCase() === catInit.toLowerCase()) c.checked = true;
      });
    }

    function updateCatalog() {
      var q = (searchInp ? searchInp.value : '').trim().toLowerCase();
      var activeCats = [];
      checks.forEach(function (c) { if (c.checked) activeCats.push(c.value); });
      var sort = sortSel ? sortSel.value : 'default';

      var sorted = allCards.slice().sort(function (a, b) {
        if (sort === 'az') return a.getAttribute('data-title').localeCompare(b.getAttribute('data-title'));
        if (sort === 'za') return b.getAttribute('data-title').localeCompare(a.getAttribute('data-title'));
        if (sort === 'low') return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
        if (sort === 'high') return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
        if (sort === 'pop') return parseInt(b.getAttribute('data-students'), 10) - parseInt(a.getAttribute('data-students'), 10);
        if (sort === 'rating') return parseFloat(b.getAttribute('data-rating')) - parseFloat(a.getAttribute('data-rating'));
        return parseInt(a.getAttribute('data-idx'), 10) - parseInt(b.getAttribute('data-idx'), 10);
      });

      var shown = 0;
      sorted.forEach(function (card) {
        catGrid.appendChild(card);
        var hay = (card.getAttribute('data-title') + ' ' + card.getAttribute('data-desc') + ' ' + card.getAttribute('data-cat')).toLowerCase();
        var okQ = !q || hay.indexOf(q) !== -1;
        var okC = !activeCats.length || activeCats.indexOf(card.getAttribute('data-cat')) !== -1;
        if (okQ && okC) { card.style.display = ''; shown++; } else { card.style.display = 'none'; }
      });
      if (countEl) countEl.textContent = 'Showing ' + shown + ' course' + (shown === 1 ? '' : 's');
    }
    if (searchInp) searchInp.addEventListener('input', updateCatalog);
    if (sortSel) sortSel.addEventListener('change', updateCatalog);
    checks.forEach(function (c) { c.addEventListener('change', updateCatalog); });
    if (clearBtn) clearBtn.addEventListener('click', function () {
      if (searchInp) searchInp.value = '';
      checks.forEach(function (c) { c.checked = false; });
      if (sortSel) sortSel.value = 'default';
      updateCatalog();
    });

    // Grid/List toggle
    var vGrid = document.getElementById('cpViewGrid');
    var vList = document.getElementById('cpViewList');
    if (vGrid && vList) {
      vGrid.addEventListener('click', function () { catGrid.classList.remove('is-list'); vGrid.classList.add('active'); vList.classList.remove('active'); });
      vList.addEventListener('click', function () { catGrid.classList.add('is-list'); vList.classList.add('active'); vGrid.classList.remove('active'); });
    }
    updateCatalog();
  }

  // Blog Live Search & Category Filter
  var blogList = document.getElementById('cpBlogList');
  if (blogList) {
    var bCards = blogList.querySelectorAll('.cp-blog-card');
    var bSearch = document.getElementById('cpBlogSearch');
    var bCats = document.querySelectorAll('.cp-cat-btn');
    var activeBCat = 'All';
    function filterBlogs() {
      var q = (bSearch ? bSearch.value : '').trim().toLowerCase();
      bCards.forEach(function (c) {
        var okQ = !q || c.textContent.toLowerCase().indexOf(q) !== -1;
        var okC = activeBCat === 'All' || c.getAttribute('data-cat') === activeBCat;
        c.style.display = (okQ && okC) ? '' : 'none';
      });
    }
    if (bSearch) bSearch.addEventListener('input', filterBlogs);
    bCats.forEach(function (b) {
      b.addEventListener('click', function () {
        bCats.forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active');
        activeBCat = b.getAttribute('data-cat');
        filterBlogs();
      });
    });
  }

  // FAQ Accordion
  document.querySelectorAll('.cp-faq-q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.parentElement.classList.toggle('open');
    });
  });

  // Contact Inquiry Toggle & Map Switcher
  document.querySelectorAll('[data-inquiry-for]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('[data-inquiry-for]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var inp = document.getElementById('cpInquiryType');
      if (inp) inp.value = btn.getAttribute('data-inquiry-for');
    });
  });
  var mapFrame = document.getElementById('cpOfficeMap');
  document.querySelectorAll('[data-map-office]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('[data-map-office]').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      if (mapFrame) mapFrame.src = btn.getAttribute('data-map-src');
    });
  });

  // Contact Form AJAX Submit
  var cForm = document.getElementById('cpContactForm');
  if (cForm) {
    cForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var msgEl = document.getElementById('cpContactMsg');
      var btn = cForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      var fd = new FormData(cForm);
      fd.append('action', 'cp_contact_submit');
      fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (msgEl) { msgEl.style.display = 'block'; msgEl.textContent = d.message || 'Thank you! Our team will respond within 12 hours.'; }
          cForm.reset();
        })
        .catch(function () {
          if (msgEl) { msgEl.style.display = 'block'; msgEl.textContent = 'Thank you! Please also email info@certificationpilot.com for urgent queries.'; }
        })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  }

  // Newsletter AJAX Submit
  var nForm = document.getElementById('cpNewsletterForm');
  if (nForm) {
    nForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = document.getElementById('cpNewsMsg');
      var fd = new FormData(nForm);
      fd.append('action', 'cp_newsletter_submit');
      fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
        .then(function () { if (msg) msg.textContent = 'Subscribed! Check your inbox for updates.'; nForm.reset(); })
        .catch(function () { if (msg) msg.textContent = 'Thank you for subscribing!'; });
    });
  }
})();

// Extended Interactive Controls (Mega Menu, Eligibility Checker, Job Filters, AJAX Forms)
(function () {
  'use strict';

  // 3-column All Courses Mega Menu category switching
  document.querySelectorAll('.cp-mega-cat').forEach(function (btn) {
    function activate() {
      var key = btn.getAttribute('data-mega-cat');
      document.querySelectorAll('.cp-mega-cat').forEach(function (b) { b.classList.remove('active'); });
      document.querySelectorAll('.cp-mega-panel').forEach(function (p) {
        p.classList.toggle('active', p.getAttribute('data-mega-panel') === key);
      });
      btn.classList.add('active');
    }
    btn.addEventListener('mouseenter', activate);
    btn.addEventListener('click', activate);
  });

  // 3-step PMP® Eligibility Checker
  var checker = document.getElementById('cpEligChecker');
  if (checker) {
    var edu = 'degree';
    var res = document.getElementById('cpEligResult');
    function showStep(n) {
      checker.querySelectorAll('.cp-checker-step').forEach(function (s) {
        s.style.display = (s.getAttribute('data-step') === String(n)) ? '' : 'none';
      });
      if (res) res.style.display = 'none';
    }
    checker.querySelectorAll('[data-edu]').forEach(function (b) {
      b.addEventListener('click', function () { edu = b.getAttribute('data-edu'); showStep(2); });
    });
    checker.querySelectorAll('[data-step-go]').forEach(function (b) {
      b.addEventListener('click', function () { showStep(b.getAttribute('data-step-go')); });
    });
    checker.querySelectorAll('[data-hours]').forEach(function (b) {
      b.addEventListener('click', function () {
        var months = parseInt((document.getElementById('cpEligMonths') || {}).value || '0', 10);
        var need = (edu === 'degree') ? 36 : 60;
        var hasHrs = b.getAttribute('data-hours') === 'yes';
        if (!res) return;
        res.style.display = 'block';
        if (months >= need && hasHrs) {
          res.innerHTML = '<div class="cp-alert-ok"><strong>You are eligible to apply for PMP&reg;!</strong> You meet both the ' + need + '-month experience and 35 contact hour requirements. <a href="/free-resources/application/" style="text-decoration:underline;margin-left:6px;">Start Application Guide &rarr;</a></div>';
        } else if (months >= need && !hasHrs) {
          res.innerHTML = '<div class="cp-alert-ok"><strong>Almost there!</strong> You meet the ' + need + '-month experience requirement. Complete 35 contact hours to unlock your exam application. <a href="/courses/" style="text-decoration:underline;margin-left:6px;">View PMP&reg; Courses &rarr;</a></div>';
        } else {
          res.innerHTML = '<div class="cp-alert-ok"><strong>Consider CAPM&reg; first!</strong> PMP&reg; requires ' + need + ' months of PM experience (you entered ' + months + '). CAPM&reg; needs 0 months experience and counts toward PMP&reg; education. <a href="/capm-certification-training/" style="text-decoration:underline;margin-left:6px;">Explore CAPM&reg; &rarr;</a></div>';
        }
      });
    });
  }

  // Careers Job Filters
  var jGrid = document.getElementById('cpJobGrid');
  if (jGrid) {
    var jCards = jGrid.querySelectorAll('.cp-job-card');
    var jSearch = document.getElementById('cpJobSearch');
    var jMode = document.getElementById('cpJobMode');
    var jLoc = document.getElementById('cpJobLoc');
    function filterJobs() {
      var q = (jSearch ? jSearch.value : '').trim().toLowerCase();
      var m = jMode ? jMode.value : '';
      var l = jLoc ? jLoc.value : '';
      jCards.forEach(function (c) {
        var okQ = !q || c.textContent.toLowerCase().indexOf(q) !== -1;
        var okM = !m || c.getAttribute('data-mode') === m;
        var okL = !l || c.getAttribute('data-loc') === l;
        c.style.display = (okQ && okM && okL) ? '' : 'none';
      });
    }
    if (jSearch) jSearch.addEventListener('input', filterJobs);
    if (jMode) jMode.addEventListener('change', filterJobs);
    if (jLoc) jLoc.addEventListener('change', filterJobs);
  }

  // Generic AJAX Form Handler (Discounts & Placement forms)
  document.querySelectorAll('.cp-ajax-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = form.querySelector('.cp-form-msg');
      var btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      var fd = new FormData(form);
      fd.append('action', 'cp_form_submit');
      fetch('/wp-admin/admin-ajax.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (msg) { msg.style.display = 'block'; msg.textContent = d.message || 'Submitted! We will contact you within 12 hours.'; }
          form.reset();
        })
        .catch(function () {
          if (msg) { msg.style.display = 'block'; msg.textContent = 'Received! Please also email info@certificationpilot.com if urgent.'; }
        })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  });
})();
