/* Intent events are separate from a server-accepted project brief. No form data. */
(() => {
  'use strict';
  if (window.stateartTrackingLoaded) return;
  window.stateartTrackingLoaded = true;
  const measurementId = 'G-WDG86F2KY6';
  if (!/^(www\.)?stateart\.pk$/.test(location.hostname)) return;
  const calculatorPath = /^\/(?:urdu\/)?calculator\/(?:index\.html)?$/;
  const calculator = calculatorPath.test(location.pathname);
  const embedded = calculator && !!window.frameElement;
  const surface = embedded ? 'embedded_calculator' : calculator ? 'calculator' : 'website';
  const cleanUrl = value => {
    try {
      const url = new URL(value);
      if (!['https:', 'http:'].includes(url.protocol)) return '';
      // External referral paths may contain personal identifiers or invitation tokens.
      return url.origin === location.origin ? url.origin + url.pathname : url.origin;
    } catch { return ''; }
  };
  // WordPress already provides its Google tag. Only the standalone app needs one.
  if (calculator && !embedded && typeof window.gtag !== 'function') {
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
  // LiteSpeed can wait for the first tap before starting Site Kit. Retain
  // only sanitized events in this document, without loading another tag.
  const owner = embedded ? parent : window;
  const tagDocument = embedded ? parent.document : document;
  const pending = [];
  let delayed = !!tagDocument?.querySelector?.('script#google_gtagjs-js-after[type="litespeed/javascript"]');
  function flush() {
    for (const args of pending.splice(0)) {
      try { owner.gtag(...args); } catch {} // An unavailable tag must not affect the page.
    }
  }
  if (delayed) tagDocument.addEventListener('DOMContentLiteSpeedLoaded', () => {
    delayed = false;
    flush();
  }, {once:true});
  function track(name, method, source = surface, destination) {
    try {
      const args = ['event', name, {
        send_to: measurementId,
        contact_method: method,
        contact_source: source,
        site_language: /^\/urdu(?:\/|$)/.test(location.pathname) ? 'ur' : 'en',
        ...(method === 'form' ? { form_id: 'project_brief' } : {}),
        ...(destination ? { contact_destination: destination } : {}),
        page_location: cleanUrl(location.href),
        page_referrer: cleanUrl(document.referrer),
        transport_type: 'beacon'
      }];
      if (typeof owner.gtag !== 'function') {
        if (delayed && pending.length < 10) pending.push(args);
        return;
      }
      if (pending.length) flush();
      owner.gtag(...args);
    } catch {} // Analytics must never interrupt a call, chat or quotation.
  }
  // A direct calculator redirect already counted the start. Keep only the
  // channel, never the quote summary, identifiers or email from the handoff.
  const handoff = /^\/(?:urdu\/)?contact\/$/.test(location.pathname) &&
    location.hash?.startsWith('#calc-quote=');
  let quoteSource = handoff ? 'calculator' : surface;
  const referrer = cleanUrl(document.referrer);
  let started = handoff && referrer.startsWith(location.origin + '/') &&
    calculatorPath.test(referrer.slice(location.origin.length));
  function start() {
    if (started) return;
    started = true;
    track('quotation_start', 'form', quoteSource);
  }
  document.addEventListener('focusin', event => {
    if (event.target.closest?.('#brief-form')) start();
  });
  document.addEventListener('stateart:quotation-start', () => {
    // The embedded calculator opens its parent's brief. Let a single document
    // own both the start and the accepted submission, including repeat quotes.
    if (embedded && parent.stateartTrackingLoaded && typeof parent.stateartQuote === 'function') {
      parent.document.dispatchEvent(new parent.Event('stateart:quotation-start'));
      return;
    }
    if (!calculator) quoteSource = 'embedded_calculator';
    start();
  });
  document.addEventListener('stateart:whatsapp-open', () => track('whatsapp_click', 'whatsapp', surface, 'office'));
  document.addEventListener('stateart:brief-sent', () => {
    track('generate_lead', 'form', quoteSource);
    started = false;
    quoteSource = surface;
  });
  document.addEventListener('click', event => {
    const link = event.target.closest?.('a[href]');
    if (!link || event.button > 0) return;
    // Calculator validates the brief and email before emitting its own chat event.
    if (calculator && link.id === 'whatsapp') return;
    try {
      const url = new URL(link.href, location.href);
      if (url.protocol === 'tel:') {
        const digits = url.pathname.split(';')[0].replace(/\D/g, '').replace(/^(?:0092|0)/, '92');
        if (!digits) return;
        const destination = digits === '923314214942' ? 'printing_press' : digits === '923117778601' ? 'office' : 'other';
        track('call_click', 'phone', surface, destination);
      } else if (['http:', 'https:'].includes(url.protocol) && (
        (url.hostname === 'wa.me' && /^\/923117778601\/?$/.test(url.pathname)) ||
        (['api.whatsapp.com', 'web.whatsapp.com'].includes(url.hostname) &&
         /^\/send\/?$/.test(url.pathname) && url.searchParams.get('phone')?.replace(/\D/g, '') === '923117778601'))) {
        track('whatsapp_click', 'whatsapp', surface, 'office');
      }
    } catch {}
  }, true);
})();
