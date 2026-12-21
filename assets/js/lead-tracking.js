/* Intent events are separate from a server-accepted project brief. No form data. */
(() => {
  'use strict';
  if (window.stateartTrackingLoaded) return;
  window.stateartTrackingLoaded = true;
  const measurementId = 'G-WDG86F2KY6';
  const production = /^(www\.)?stateart\.pk$/.test(location.hostname);
  const calculator = /\/(?:urdu\/)?calculator\/$/.test(location.pathname);
  const cleanUrl = value => {
    try { const url = new URL(value); return url.origin + url.pathname; } catch { return ''; }
  };
  // WordPress already provides its Google tag. Only the standalone app needs one.
  if (production && calculator && !window.frameElement && typeof window.gtag !== 'function') {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', measurementId, {
      page_location: cleanUrl(location.href),
      page_referrer: cleanUrl(document.referrer)
    });
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + measurementId;
    document.head.appendChild(script);
  }
  function track(name, method) {
    if (!production) return;
    try {
      const owner = window.frameElement && typeof parent.gtag === 'function' ? parent : window;
      if (typeof owner.gtag !== 'function') return;
      owner.gtag('event', name, {
        send_to: measurementId,
        contact_method: method,
        form_id: 'project_brief',
        page_location: cleanUrl(location.href),
        page_referrer: cleanUrl(document.referrer),
        transport_type: 'beacon'
      });
    } catch {} // Analytics must never interrupt a call, chat or quotation.
  }
  let started = false;
  const start = () => { if (!started) { started = true; track('quotation_start', 'form'); } };
  document.addEventListener('focusin', event => {
    if (event.target.closest?.('#brief-form')) start();
  });
  document.addEventListener('stateart:quotation-start', start);
  document.addEventListener('stateart:whatsapp-open', () => track('whatsapp_click', 'whatsapp'));
  document.addEventListener('stateart:brief-sent', () => {
    track('generate_lead', 'form');
    started = false;
  });
  document.addEventListener('click', event => {
    const link = event.target.closest?.('a[href]');
    if (!link || event.button > 0) return;
    // Calculator validates the brief and email before emitting its own chat event.
    if (calculator && link.id === 'whatsapp') return;
    try {
      const url = new URL(link.href, location.href);
      if (url.protocol === 'tel:') track('call_click', 'phone');
      else if ((url.hostname === 'wa.me' && /^\/923117778601\/?$/.test(url.pathname)) ||
        (['api.whatsapp.com', 'web.whatsapp.com'].includes(url.hostname) &&
         url.pathname === '/send' && url.searchParams.get('phone')?.replace(/\D/g, '') === '923117778601')) {
        track('whatsapp_click', 'whatsapp');
      }
    } catch {}
  }, true);
})();
