/* Upcoming events: ended rows removed, strips follow the scroll, rows arrive one by one. */
(function () {
  var section = document.getElementById('events');
  if (!section) return;

  // A cached page can outlive an event, so ended ones are removed here too (Lahore date).
  var today = new Date(Date.now() + 18e6).toISOString().slice(0, 10);
  section.querySelectorAll('.ev-item').forEach(function (item) {
    if (item.dataset.end < today) item.remove();
  });

  // Shared links end in #events, but content above loads late and moves it, so jump again after load.
  if (location.hash === '#events') {
    addEventListener('load', function () {
      setTimeout(function () { section.scrollIntoView({ behavior: 'instant' }); }, 600);
    });
  }

  if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion:reduce)').matches) return;

  var queued = false;
  function paint() {
    queued = false;
    var past = innerHeight * 0.6 - section.getBoundingClientRect().top;
    section.style.setProperty('--show', Math.max(0, Math.min(1, past / (innerHeight * 0.9))).toFixed(3));
  }
  addEventListener('scroll', function () {
    if (!queued) { queued = true; requestAnimationFrame(paint); }
  }, { passive: true });
  paint();

  var panel = section.querySelector('.ev-panel');
  panel.querySelectorAll(':scope > .ev-list .ev-item').forEach(function (item, n) {
    item.style.setProperty('--n', n);
  });
  section.classList.add('ev-anim');
  new IntersectionObserver(function (entries, observer) {
    if (entries[0].isIntersecting) {
      section.classList.add('ev-in');
      observer.disconnect();
    }
  }, { rootMargin: '0px 0px -20% 0px' }).observe(panel.querySelector('.ev-list'));
})();
