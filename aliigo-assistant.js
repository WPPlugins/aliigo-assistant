// Mount one hosted assistant only on pages enabled by WordPress.
(() => {
  function install() {
    const markers = document.querySelectorAll('[data-aliigo-install]');
    if (markers.length !== 1) return;
    const key = markers[0].getAttribute('data-aliigo-install');
    if (!/^[a-f0-9]{32}(?:[a-f0-9]{8})?$/i.test(key)) return;

    // Leave manual and managed deployments in control of their own launch rules.
    const existing = 'aliigo-widget, [data-aliigo-entry], script[src*="/widget/v1/aliigo-widget.js"]';
    if (!window.customElements || window.customElements.get('aliigo-widget') ||
        document.querySelector(existing) ||
        Array.from(document.querySelectorAll('template')).some(t => t.content.querySelector(existing))) return;

    const widget = document.createElement('aliigo-widget');
    widget.setAttribute('embed-key', key);
    widget.setAttribute('api-base', 'https://aliigo.com');
    widget.setAttribute('variant', 'floating');
    const script = document.createElement('script');
    script.src = 'https://aliigo.com/widget/v1/aliigo-widget.js';
    script.async = true;
    document.body.append(widget, script);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', install, { once: true });
  } else {
    install();
  }
})();
