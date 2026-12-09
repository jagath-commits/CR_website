(function () {
  window.dataLayer = window.dataLayer || [];

  var PARAM_KEYS = [
    'gclid',
    'gbraid',
    'wbraid',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_term',
    'utm_content'
  ];
  var STORAGE_KEY = 'cr_ads_attribution';

  function setCookie(name, value, days) {
    try {
      var expires = '';
      if (days) {
        var date = new Date();
        date.setTime(date.getTime() + days * 86400000);
        expires = '; expires=' + date.toUTCString();
      }
      document.cookie =
        name + '=' + encodeURIComponent(value) + expires + '; path=/; SameSite=Lax';
    } catch (e) {}
  }

  function getStoredAttribution() {
    try {
      var raw = window.localStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : {};
    } catch (e) {
      return {};
    }
  }

  function captureAttribution() {
    var params = new URLSearchParams(window.location.search);
    var stored = getStoredAttribution();
    var hasNew = false;

    PARAM_KEYS.forEach(function (key) {
      var val = params.get(key);
      if (val) {
        stored[key] = val;
        setCookie('cr_' + key, val, 30);
        hasNew = true;
      }
    });

    if (hasNew) {
      stored.landing_page = window.location.pathname;
      stored.captured_at = new Date().toISOString();
      try {
        window.localStorage.setItem(STORAGE_KEY, JSON.stringify(stored));
      } catch (e) {}
      window.dataLayer.push(
        Object.assign({ event: 'ads_attribution_ready' }, stored)
      );
    }

    return stored;
  }

  function injectHiddenFields(attribution) {
    var forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
      PARAM_KEYS.forEach(function (key) {
        if (!attribution[key]) return;
        var existing = form.querySelector('input[name="' + key + '"]');
        if (existing) {
          existing.value = attribution[key];
          return;
        }
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = attribution[key];
        form.appendChild(input);
      });
    });
  }

  function bindClickTracking(attribution) {
    document.addEventListener('click', function (e) {
      var link = e.target && e.target.closest ? e.target.closest('a') : null;
      if (!link) return;
      var href = link.getAttribute('href') || '';

      if (href.indexOf('wa.me') !== -1 || href.indexOf('whatsapp') !== -1) {
        window.dataLayer.push({
          event: 'whatsapp_click',
          link_url: href,
          page_path: window.location.pathname,
          gclid: attribution.gclid || '',
          utm_source: attribution.utm_source || '',
          utm_campaign: attribution.utm_campaign || ''
        });
      } else if (href.indexOf('tel:') === 0) {
        window.dataLayer.push({
          event: 'phone_click',
          phone_number: href.replace('tel:', ''),
          page_path: window.location.pathname,
          gclid: attribution.gclid || '',
          utm_source: attribution.utm_source || '',
          utm_campaign: attribution.utm_campaign || ''
        });
      }
    });
  }

  window.trackLeadConversion = function (eventName, extra) {
    var attribution = getStoredAttribution();
    var payload = Object.assign(
      {
        event: eventName || 'lead_submit',
        page_path: window.location.pathname,
        gclid: attribution.gclid || '',
        utm_source: attribution.utm_source || '',
        utm_medium: attribution.utm_medium || '',
        utm_campaign: attribution.utm_campaign || ''
      },
      extra || {}
    );
    window.dataLayer.push(payload);
  };

  function init() {
    var attribution = captureAttribution();
    injectHiddenFields(attribution);
    bindClickTracking(attribution);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
