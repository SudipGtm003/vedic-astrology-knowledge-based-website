const VAL = (() => {
  'use strict';

  async function request(url) {
    const response = await fetch(url, {
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin'
    });

    if (!response.ok) {
      throw new Error(`Request failed (${response.status})`);
    }

    return response.json();
  }

  function initComboTool() {
    const form = document.getElementById('combo-form');
    if (!form) return;

    const endpoint = form.dataset.endpoint;
    if (!endpoint) return;

    const result = document.getElementById('combo-result');
    const bhava = document.getElementById('bhava_id');
    const graha = document.getElementById('graha_id');

    function render(data) {
      if (!data || !data.found) {
        const message = data && data.pending
          ? 'यो संयोजनको विवरण उपलब्ध छैन।'
          : 'यो संयोजनको विवरण भेटिएन।';
        result.innerHTML = `<p class="combo-empty">${message}</p>`;
        return;
      }

      const bold = (text) => String(text ?? '').replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
      const paras = (text) => String(text || '')
        .split(/\n\s*\n/)
        .filter((part) => part.trim() !== '')
        .map((part) => `<p>${bold(escapeHtml(part))}</p>`)
        .join('');

      const title = data.title_np || `${data.graha_np} + ${data.target_np}`;
      const shloka = (data.reading && data.reading.shloka) || data.sanskrit_reference || '';
      const bhavartha = (data.reading && data.reading.shloka_translation) || data.interpretation_np || '';
      const relation = (data.reading && data.reading.relationship) || '';
      const strength = (data.reading && data.reading.strength) || '';

      let html = `
        <h2>${escapeHtml(title)}</h2>
        <p class="card-sanskrit">${escapeHtml(data.sanskrit_line || '')}</p>
      `;

      if (shloka) {
        const isVerse = /[॥।]/.test(shloka) || shloka.includes('\n');
        html += `
          <div class="combo-section">
            <h3>${isVerse ? 'शास्त्रीय संस्कृत श्लोक' : 'स्रोत'}</h3>
            <p class="combo-shloka">${escapeHtml(shloka)}</p>
          </div>`;
      }

      if (bhavartha) {
        html += `
          <div class="combo-section">
            <h3>नेपाली भावार्थ</h3>
            ${paras(bhavartha)}
          </div>`;
      }

      if (relation || strength) {
        html += `
          <div class="combo-section">
            <h3>सम्बन्ध र फल बल</h3>
            ${relation ? `<p><strong>सम्बन्ध:</strong> ${escapeHtml(relation)}</p>` : ''}
            ${strength ? `<p><strong>फल बल:</strong> ${escapeHtml(strength)}</p>` : ''}
          </div>`;
      }

      result.innerHTML = html;
    }

    async function fetchReading() {
      if (!graha.value || !bhava.value) {
        result.innerHTML = '<p class="combo-empty">ग्रह र भाव छान्नुहोस्।</p>';
        return;
      }

      const params = new URLSearchParams({
        action: 'combination',
        target_type: 'bhava',
        bhava_id: bhava.value,
        graha_id: graha.value
      });

      result.classList.add('loading');
      try {
        render(await request(`${endpoint}?${params.toString()}`));
      } catch (error) {
        result.innerHTML = '<p class="combo-empty">डेटा लोड हुन सकेन।</p>';
        console.error(error);
      } finally {
        result.classList.remove('loading');
      }
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      fetchReading();
    });

    fetchReading();
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;'
    })[char]);
  }

  function initNavbar() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const toggle = header.querySelector('.nav-toggle');

    const closeDrops = (except) => {
      header.querySelectorAll('.nav-item.open').forEach((item) => {
        if (item === except) return;
        item.classList.remove('open');
        const btn = item.querySelector('.drop-btn, .drop-trigger');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    };

    if (toggle) {
      toggle.addEventListener('click', () => {
        const open = header.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (!open) closeDrops();
      });
    }

    header.querySelectorAll('.drop-btn, .drop-trigger').forEach((btn) => {
      btn.addEventListener('click', (event) => {
        event.preventDefault();
        const item = btn.closest('.nav-item');
        const willOpen = !item.classList.contains('open');
        closeDrops(item);
        item.classList.toggle('open', willOpen);
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      });
    });

    document.addEventListener('click', (event) => {
      if (!header.contains(event.target)) {
        closeDrops();
        header.classList.remove('nav-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      closeDrops();
      header.classList.remove('nav-open');
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 1120) {
        header.classList.remove('nav-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  function initBackToTop() {
    const button = document.querySelector('.back-to-top');
    if (!button) return;

    const sync = () => {
      button.classList.toggle('is-visible', window.scrollY > 480);
    };

    window.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    sync();

    button.addEventListener('click', () => {
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });

      const brand = document.querySelector('.site-header .brand');
      if (brand) brand.focus({ preventScroll: true });
    });
  }

  function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
          event.preventDefault();
        }
      });
    });
  }

  function initRailTop() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    const sync = () => {
      document.documentElement.style.setProperty(
        '--rail-top',
        Math.round(header.getBoundingClientRect().height) + 'px'
      );
    };

    sync();
    window.addEventListener('resize', sync);
  }

  function initSideGroups() {
    const wrap = document.querySelector('.sidebar-scroll');
    if (!wrap) return;

    wrap.querySelectorAll('.side-group-head').forEach((head) => {
      head.addEventListener('click', () => {
        const group = head.closest('.side-group');
        if (!group) return;
        const open = group.classList.toggle('open');
        head.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });

    const active = wrap.querySelector('li a.active');
    if (active) {
      const a = active.getBoundingClientRect();
      const s = wrap.getBoundingClientRect();
      if (a.top < s.top || a.bottom > s.bottom) {
        wrap.scrollTop += a.top - s.top - (s.height / 2 - a.height / 2);
      }
    }
  }

  function initSidebarFilter() {
    const input = document.getElementById('sidebar-filter');
    if (!input) return;

    // Enter थिच्दा फिल्टर फॉर्म पेज रिलोड नहोस्
    const form = input.closest('form');
    if (form) form.addEventListener('submit', (event) => event.preventDefault());

    input.addEventListener('input', () => {
      const term = input.value.trim().toLowerCase();

      document.querySelectorAll('.sidebar [data-filter-item]').forEach((item) => {
        item.hidden = term !== '' && !item.textContent.toLowerCase().includes(term);
      });

      document.querySelectorAll('.sidebar .side-group').forEach((group) => {
        const head = group.querySelector('.side-group-head');
        if (!head) return;

        if (term === '') {
          group.hidden = false;
          const open = head.classList.contains('is-active');
          group.classList.toggle('open', open);
          head.setAttribute('aria-expanded', open ? 'true' : 'false');
          return;
        }

        const shown = [...group.querySelectorAll('[data-filter-item]')]
          .filter((li) => !li.hidden).length;
        group.hidden = shown === 0;
        group.classList.toggle('open', shown > 0);
        head.setAttribute('aria-expanded', shown > 0 ? 'true' : 'false');
      });
    });
  }

  function initMantraFilter() {
    const input = document.getElementById('mantra-filter');
    if (!input) return;

    const apply = () => {
      const term = input.value.trim().toLowerCase();

      document.querySelectorAll('[data-mantra-item]').forEach((item) => {
        item.hidden = term !== '' && !item.textContent.toLowerCase().includes(term);
      });

      document.querySelectorAll('[data-mantra-group]').forEach((group) => {
        const cards = group.querySelectorAll('[data-mantra-item]');
        let visible = 0;
        cards.forEach((card) => { if (!card.hidden) visible += 1; });
        group.hidden = term !== '' && visible === 0;
      });

      const empty = document.getElementById('mantra-empty');
      if (empty) {
        const any = document.querySelector('[data-mantra-item]:not([hidden])');
        empty.hidden = any !== null;
      }
    };

    input.addEventListener('input', apply);
    apply();
  }

  function initPage() {
    initSideGroups();
    initComboTool();
    initConfirmForms();
    initSidebarFilter();
    initMantraFilter();
  }

  function isInternalLink(a) {
    if (!a) return false;
    const href = a.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return false;
    if (a.target === '_blank' || a.hasAttribute('download')) return false;
    try {
      const url = new URL(href, window.location.href);
      if (url.origin !== window.location.origin) return false;
      if (url.pathname.indexOf('/logout.php') !== -1) return false;
      return true;
    } catch (e) {
      return false;
    }
  }

  async function loadPage(url, options) {
    const opts = options || {};
    const res = await fetch(url, Object.assign({
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'fetch' }
    }, opts));
    const html = await res.text();
    const doc = new DOMParser().parseFromString(html, 'text/html');

    const newMain = doc.querySelector('main.page-body');
    const oldMain = document.querySelector('main.page-body');
    const newHeader = doc.querySelector('.site-header');
    const oldHeader = document.querySelector('.site-header');
    const newFooter = doc.querySelector('.site-footer');
    const oldFooter = document.querySelector('.site-footer');

    if (!newMain || !oldMain) {
      window.location.href = url;
      return;
    }

    if (newHeader && oldHeader) oldHeader.outerHTML = newHeader.outerHTML;
    oldMain.innerHTML = newMain.innerHTML;
    oldMain.className = newMain.className;

    if (newFooter && oldFooter) oldFooter.outerHTML = newFooter.outerHTML;
    else if (newFooter && !oldFooter) oldMain.insertAdjacentElement('afterend', newFooter);
    else if (!newFooter && oldFooter) oldFooter.remove();

    // update flash message (alert block before main)
    document.querySelectorAll('.container > .alert').forEach((el) => el.parentElement.remove());
    const newAlert = doc.querySelector('.container > .alert');
    if (newAlert) {
      const wrap = document.createElement('div');
      wrap.className = 'container';
      wrap.appendChild(newAlert.cloneNode(true));
      oldMain.parentNode.insertBefore(wrap, oldMain);
    }

    document.body.className = doc.body.className;
    document.body.dataset.lang = doc.body.dataset.lang || '';
    document.title = doc.title || document.title;
    window.scrollTo(0, 0);
    currentUrl = url;
    initNavbar();
    initRailTop();
    initBackToTop();
    initPage();
  }

  let currentUrl = window.location.href;
  history.replaceState({ spa: true, url: currentUrl }, '', window.location.href);

  function resolveUrl(href) {
    return new URL(href, currentUrl).toString();
  }

  function initSpa() {
    document.addEventListener('click', (e) => {
      const a = e.target.closest('a');
      if (!isInternalLink(a)) return;
      const href = a.getAttribute('href');
      if (!href) return;
      e.preventDefault();
      const target = resolveUrl(href);
      loadPage(target).then(() => {
        history.pushState({ spa: true, url: target }, '', window.location.href);
      }).catch(() => { window.location.href = target; });
    });

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || form.id === 'combo-form') return;
      if (form.dataset.confirm) return;
      const method = (form.getAttribute('method') || 'get').toLowerCase();
      const action = form.getAttribute('action') || currentUrl;
      let url;
      try { url = new URL(action, currentUrl); } catch (err) { return; }
      if (url.origin !== window.location.origin) return;

      e.preventDefault();
      if (method === 'get') {
        const params = new URLSearchParams(new FormData(form));
        url.search = params.toString();
        const target = url.toString();
        loadPage(target).then(() => {
          history.pushState({ spa: true, url: target }, '', window.location.href);
        }).catch(() => { window.location.href = target; });
      } else {
        const target = url.toString();
        loadPage(target, { method: 'POST', body: new FormData(form) })
          .then(() => {
            history.pushState({ spa: true, url: target }, '', window.location.href);
          })
          .catch(() => form.submit());
      }
    });

    window.addEventListener('popstate', (e) => {
      const state = e.state;
      if (state && state.spa && state.url) {
        loadPage(state.url).catch(() => { window.location.href = state.url; });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initRailTop();
    initBackToTop();
    initPage();
    initSpa();
  });

  return { request, escapeHtml };
})();

