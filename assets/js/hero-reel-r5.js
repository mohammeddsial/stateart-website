(() => {
  const video = document.querySelector('#hero-media .hero-video[data-stateart-reel]');
  if (!video) return;
  const phone = matchMedia('(orientation: portrait)');
  const desktopPoster = video.dataset.poster || video.getAttribute('poster');
  const sources = video.querySelectorAll('source');
  const canvas = document.createElement('canvas');
  canvas.width = 32;
  canvas.height = 32;
  canvas.ariaHidden = 'true';
  canvas.style.cssText = 'position:absolute;inset:-5%;width:110%;height:110%;pointer-events:none;filter:blur(16px) brightness(.65)';
  video.before(canvas);
  const ctx = canvas.getContext('2d', { alpha: false });
  // Only the uncovered margins show the soft colours of the current frame.
  let timer;
  function draw() {
    if (ctx && video.readyState >= 2 && !canvas.hidden && !document.hidden) {
      ctx.drawImage(video, 0, 0, 32, 32);
    }
  }
  function stop() {
    clearInterval(timer);
    timer = null;
  }
  function measure() {
    const width = video.clientWidth, height = video.clientHeight;
    const ratio = video.videoWidth ? video.videoWidth / video.videoHeight : phone.matches ? 9/16 : 16/9;
    canvas.hidden = !ctx || !height || Math.abs(width / height - ratio) < .002;
    stop();
    draw();
    if (!video.paused && !canvas.hidden && !document.hidden) timer = setInterval(draw, 150);
  }
  function orient() {
    const currentTime = video.currentTime, playing = !video.paused;
    video.poster = phone.matches ? video.dataset.mobilePoster : desktopPoster;
    const next = sources[phone.matches ? 0 : 1];
    if (!next || !video.currentSrc || video.currentSrc === next.src) return;
    video.addEventListener('loadedmetadata', () => {
      if (currentTime && currentTime < video.duration) video.currentTime = currentTime;
      if (playing) video.play().catch(() => {});
    }, { once: true });
    video.src = next.src;
  }
  video.addEventListener('playing', measure);
  video.addEventListener('pause', stop);
  video.addEventListener('loadeddata', measure);
  video.addEventListener('seeked', draw);
  document.addEventListener('visibilitychange', measure);
  window.addEventListener('resize', measure, { passive:true });
  phone.addEventListener('change', orient);
  measure();
})();
