/* A single plate is separated into subtractive colour channels by CSS. */
window.stateartGlass = (() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const nav = document.getElementById('nav');
  if (nav) {
    const syncNav = () => nav.classList.toggle('sa-scrolled', scrollY > 8);
    syncNav();
    addEventListener('scroll',syncNav,{passive:true});
    addEventListener('pageshow',syncNav);
  }
  const homeTemplate = document.getElementById('loader')?.cloneNode(true);
  const homeTarget = url => ['/', '/urdu/'].includes(url.pathname) && (!url.hash || url.hash === '#home');
  const transitionKey = 'stateart.destination';
  // Separate the cyan, magenta and yellow ink channels, then remove paper white.
  let channels;
  function prepare() {
    if (channels) return;
    const width = Math.min(1440, Math.ceil(innerWidth * devicePixelRatio));
    const height = Math.round(width * art.height / art.width);
    channels = ['cyan','magenta','yellow'].map(colour => {
      const layer = document.createElement('canvas');
      layer.width = width;
      layer.height = height;
      const ctx = layer.getContext('2d');
      ctx.drawImage(art,0,0,width,height);
      ctx.globalCompositeOperation = 'lighten';
      ctx.fillStyle = colour;
      ctx.fillRect(0,0,width,height);
      return layer;
    });
  }
  function plate(short = true, settled = false) {
    const el = document.createElement('canvas');
    el.className = 'sa-plate';
    el.setAttribute('aria-hidden','true');
    art.decode().then(() => {
      if (!el.isConnected) return;
      prepare();
      const w = el.width = channels[0].width;
      const h = el.height = channels[0].height;
      const ctx = el.getContext('2d',{willReadFrequently:true});
      const start = performance.now();
      function draw(now) {
        if (!el.isConnected) return;
        const t = settled ? 1600 : now-start;
        ctx.globalCompositeOperation = 'source-over';
        ctx.fillStyle = '#fff';
        ctx.fillRect(0,0,w,h);
        ctx.globalCompositeOperation = 'multiply';
        channels.forEach((layer,i) => {
          const progress = (t-i*(short?110:320))/(short?260:460);
          if (progress <= 0) return;
          const remaining = Math.max(0,1-progress)**3;
          ctx.drawImage(layer,Math.round((i-1)*remaining*w),i===1?Math.round(remaining*h):0);
        });
        const frame = ctx.getImageData(0,0,w,h);
        const p = frame.data;
        for (let j=0;j<p.length;j+=4) {
          const white = Math.min(p[j],p[j+1],p[j+2]);
          const alpha = 255-white;
          p[j+3] = alpha;
          if (!alpha) continue;
          const scale = 255/alpha;
          p[j] = (p[j]-white)*scale;
          p[j+1] = (p[j+1]-white)*scale;
          p[j+2] = (p[j+2]-white)*scale;
        }
        ctx.putImageData(frame,0,0);
        if (t < (short?480:1100)) requestAnimationFrame(draw);
      }
      draw(start);
    }).catch(() => el.remove());
    return el;
  }

  let overlay, timer, arrived = false;
  try {
    const pending = JSON.parse(sessionStorage.getItem(transitionKey));
    sessionStorage.removeItem(transitionKey);
    arrived = pending?.path === location.pathname && Date.now() - pending.at < 15000;
  } catch {}
  const art = new Image();
  art.src = new URL('../img/sa-glass-v1.webp', document.currentScript.src).href;
  function clear() {
    clearTimeout(timer);
    overlay?.remove();
    overlay = null;
  }
  function show(phase) {
    overlay = document.createElement('div');
    overlay.className = 'sa-cross ' + phase;
    overlay.setAttribute('aria-hidden','true');
    overlay.append(plate(true,phase === 'sa-arrival'));
    document.body.append(overlay);
  }
  function uncover() {
    overlay.className = 'sa-cross sa-uncover';
    timer = setTimeout(clear, 440);
  }
  if (arrived && !reduce.matches && !(homeTemplate && homeTarget(location))) {
    show('sa-arrival');
    timer = setTimeout(uncover, 65);
  }
  addEventListener('pageshow', e => {
    if (!e.persisted) return;
    clear();
    if (!homeTemplate || reduce.matches || document.getElementById('loader')) return;
    const loader = homeTemplate.cloneNode(true);
    document.documentElement.classList.add('sa-first');
    document.body.prepend(loader);
    intro(loader, () => {});
  });
  function intro(loader, ready) {
    const root = document.documentElement;
    const done = () => { loader?.remove(); root.classList.remove('sa-first'); ready(); };
    if (!loader || !root.classList.contains('sa-first') || (arrived && !homeTarget(location)) || reduce.matches) {
      done();
      return;
    }
    document.body.classList.add('locked');
    const abort = new AbortController();
    let started = false;
    function finish() {
      if (abort.signal.aborted) return;
      abort.abort();
      document.body.classList.remove('locked');
      loader.classList.add('out');
      ready();
      setTimeout(() => { loader.remove(); root.classList.remove('sa-first'); },920);
    }
    for (const type of ['wheel','touchmove','keydown','pointerdown']) {
      addEventListener(type,finish,{passive:true,signal:abort.signal});
    }
    function begin() {
      if (started || abort.signal.aborted) return;
      started = true;
      loader.prepend(plate(false,true));
      loader.classList.add('lit');
      setTimeout(finish,4150);
    }
    art.decode().then(begin,begin);
    setTimeout(begin,450);
  }
  function move(action, destination) {
    if (reduce.matches) return action();
    if (overlay?.classList.contains('sa-cover')) return;
    clear();
    show('sa-cover');
    timer = setTimeout(() => {
      if (destination) {
        try { sessionStorage.setItem(transitionKey, JSON.stringify({path:destination.pathname,at:Date.now()})); } catch {}
        timer = setTimeout(clear,3500);
      } else uncover();
      action();
    },530);
  }
  function links(scroll) {
    document.addEventListener('click', e => {
      const a = e.target.closest('a[href]');
      if (!a || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
          a.target || a.hasAttribute('download') || a.hasAttribute('data-brief') || a.classList.contains('skip') ||
          reduce.matches || !a.getAttribute('href')) return;
      const u = new URL(a.href,location.href);
      if (!/^https?:$/.test(u.protocol) || u.origin !== location.origin || !u.pathname.endsWith('/')) return;
      if (u.pathname === location.pathname && u.search === location.search) {
        if (!u.hash) return;
        let el;
        try { el = document.getElementById(decodeURIComponent(u.hash.slice(1))); } catch { return; }
        if (!el) return;
        e.preventDefault();
        move(() => {
          scroll(u.hash === '#home' ? 0 : el.getBoundingClientRect().top + scrollY - (u.hash === '#intro' ? 0 : 80));
          history.replaceState(null,'',u.hash);
          if (!el.hasAttribute('tabindex')) el.tabIndex = -1;
          el.focus({preventScroll:true});
        });
      } else {
        // Home supplies its own full intro. Avoid a second transition on departure.
        if (homeTarget(u)) return;
        e.preventDefault();
        move(() => location.assign(u.href),u);
      }
    });
  }
  return {intro, links, arrived};
})();
