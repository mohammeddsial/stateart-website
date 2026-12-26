/* Intent events are separate from a server-accepted project brief. No form data. */
(() => {
  'use strict';
  if (window.stateartTrackingLoaded) return;
  window.stateartTrackingLoaded = true;
  const measurementId = 'G-WDG86F2KY6';
  const live = /^(www\.)?stateart\.pk$/.test(location.hostname);
  const calculatorPath = /^\/(?:urdu\/)?(?:estimator|calculator)\/(?:index\.html)?$/;
  const calculator = calculatorPath.test(location.pathname);
  const embedded = calculator && !!window.frameElement;
  const sources = ['facebook','instagram','youtube','x','linkedin','tiktok','pinterest','threads','behance','google','bing','website','google_ads','bing_ads','facebook_ads','instagram_ads','meta_ads','google_business'];
  const code = location.pathname.match(/^\/wa\/([a-z_]+)\/?$/)?.[1];
  const bridge = sources.includes(code) && document.getElementById?.('sa-chat');
  const surface = bridge ? 'social_link' : embedded ? 'embedded_calculator' : calculator ? 'calculator' : 'website';
  function sourceForVisit() {
    if (bridge) return code;
    const params = new URL(location.href).searchParams;
    const aliases = {fb:'facebook',ig:'instagram',twitter:'x',yt:'youtube',li:'linkedin',gmb:'google_business',gbp:'google_business'};
    const raw = (params.get('utm_source') || '').toLowerCase();
    let source = Object.hasOwn(aliases, raw) ? aliases[raw] : raw;
    if (!sources.includes(source)) source = '';
    if (params.has('gclid')) source = 'google_ads';
    else if (params.has('msclkid')) source = 'bing_ads';
    else if (['google','bing','facebook','instagram'].includes(source) &&
      /^(cpc|paid|paid_social|ppc)$/i.test(params.get('utm_medium') || '')) source += '_ads';
    let external = false;
    try {
      const ref = new URL(document.referrer);
      external = !/^(www\.)?stateart\.pk$/.test(ref.hostname);
      const host = ref.hostname;
      if (!source && external) {
        const domains = {facebook:'facebook.com',instagram:'instagram.com',youtube:'youtube.com',x:'x.com',linkedin:'linkedin.com',tiktok:'tiktok.com',pinterest:'pinterest.com',threads:'threads.net',behance:'behance.net',bing:'bing.com'};
        source = Object.keys(domains).find(k=>host===domains[k]||host.endsWith('.'+domains[k])) || '';
        if (['t.co','twitter.com','mobile.twitter.com'].includes(host)) source='x';
        if (host==='youtu.be') source='youtube';
        if (host==='lnkd.in') source='linkedin';
        if (host==='pin.it') source='pinterest';
        if (/^(www\.|m\.)?google\.(com|com\.pk|co\.uk|co\.in|ae|com\.sa|[a-z]{2})$/.test(host)) source='google';
      }
    } catch {}
    // A Meta click identifier on its own cannot identify Facebook versus Instagram.
    // Maintain the last known referral through internal navigation in this tab only.
    // No click IDs, URLs, search terms, phone numbers or identity are retained.
    try {
      const key='sa-visit-source';
      const saved=JSON.parse(window.sessionStorage.getItem(key)||'null');
      if (!source && !external && saved?.until>Date.now() && sources.includes(saved.source)) source=saved.source;
      window.sessionStorage.setItem(key,JSON.stringify({source:source||'website',until:Date.now()+1800000}));
    } catch {}
    return source || 'website';
  }
  const attribution = sourceForVisit();
  if (live && !bridge && !embedded) {
    try { document.cookie='sa_visit='+attribution+'; Path=/; Max-Age=1800; SameSite=Lax; Secure'; } catch {}
  }
  function tagChat(link) {
    if (!link || bridge) return;
    try {
      const url = new URL(link.href,location.href);
      if (url.protocol!=='https:' || !((url.hostname==='wa.me' && /^\/(?:923286132802|923117778601)\/?$/.test(url.pathname)) ||
          (['api.whatsapp.com','web.whatsapp.com'].includes(url.hostname) && /^\/send\/?$/.test(url.pathname) &&
           /^(?:923286132802|923117778601)$/.test(url.searchParams.get('phone')?.replace(/\D/g,''))))) return;
      const text=(url.searchParams.get('text') || 'Hi').replace(/\s*\[SA:[a-z_]+\]$/i,'').trim();
      url.searchParams.set('text',(text || 'Hi')+' [SA:'+attribution+']');
      link.href=url.href;
    } catch {}
  }
  function tagAll() {
    document.querySelectorAll?.('a[href*="wa.me/"],a[href*="whatsapp.com/send"]').forEach(tagChat);
  }
  tagAll();
  if (document.readyState==='loading') document.addEventListener('DOMContentLoaded',tagAll,{once:true});
  window.addEventListener?.('pageshow',tagAll);
  if (!live) {
    if (bridge) location.replace(bridge.href);
    return;
  }
  const cleanUrl = value => {
    try {
      const url = new URL(value);
      if (!['https:', 'http:'].includes(url.protocol)) return '';
      // External referral paths may contain personal identifiers or invitation tokens.
      return url.origin === location.origin ? url.origin + url.pathname : url.origin;
    } catch { return ''; }
  };
  // WordPress already provides its Google tag. Only the standalone app needs one.
  if ((calculator || bridge) && !embedded && typeof window.gtag !== 'function') {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', measurementId, {
      page_location: cleanUrl(location.href),
      ...(bridge ? {campaign_source:attribution,campaign_medium:attribution.endsWith('_ads')?'cpc':
        ['google','bing','google_business'].includes(attribution)?'organic':attribution==='website'?'referral':'social',campaign_name:'whatsapp'} : {}),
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
        sa_enquiry_source: attribution,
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
  if (bridge) {
    let started = false, sent = false;
    function forward() {
      if (sent) return;
      sent = true;
      location.replace(bridge.href);
    }
    function open() {
      if (started || document.visibilityState === 'hidden') return;
      started=true;
      track('whatsapp_click','whatsapp',surface,'office');
      window.setTimeout(forward,1000);
    }
    bridge.addEventListener('click',()=>{sent=true});
    document.addEventListener('visibilitychange',open);
    open();
    return;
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
    tagChat(link);
    // Calculator validates the brief and email before emitting its own chat event.
    if (calculator && link.id === 'whatsapp') return;
    try {
      const url = new URL(link.href, location.href);
      if (url.protocol === 'tel:') {
        const digits = url.pathname.split(';')[0].replace(/\D/g, '').replace(/^(?:0092|0)/, '92');
        if (!digits) return;
        const destination = digits === '923314214942' ? 'printing_press' : ['923286132802', '923117778601'].includes(digits) ? 'office' : 'other';
        track('call_click', 'phone', surface, destination);
      } else if (['http:', 'https:'].includes(url.protocol) && (
        (url.hostname === 'wa.me' && /^\/(?:923286132802|923117778601)\/?$/.test(url.pathname)) ||
        (['api.whatsapp.com', 'web.whatsapp.com'].includes(url.hostname) &&
         /^\/send\/?$/.test(url.pathname) && /^(?:923286132802|923117778601)$/.test(url.searchParams.get('phone')?.replace(/\D/g, ''))))) {
        track('whatsapp_click', 'whatsapp', surface, 'office');
      }
    } catch {}
  }, true);
})();
