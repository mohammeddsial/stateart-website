/* Stateart dashboard: draws the Desk and Google figures and keeps them up to date. */
(() => {
  const config = window.STATEART_DASH;
  const body = document.getElementById('sad-body');
  if (!config || !body) return;
  const status = document.getElementById('sad-status');
  const refresh = document.getElementById('sad-refresh');
  const zone = 'Asia/Karachi';
  const EVERY = 60000;
  let days = 28, site = null, google = null, turn = 0, timer = 0, drawn = '';

  const number = value => Number(value || 0).toLocaleString('en-US');
  const day = iso => new Date(iso + 'T12:00:00Z').toLocaleDateString('en-GB', { day: 'numeric', month: 'short', timeZone: 'UTC' });
  const clock = at => new Date(at * 1000).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: zone });
  const moment = at => new Date(at * 1000).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', timeZone: zone }) + ', ' + clock(at);

  // Names come from customers and search queries, so everything goes in as text.
  function el(tag, props, ...kids) {
    const node = document.createElement(tag);
    for (const [key, value] of Object.entries(props || {})) {
      if (value === false || value == null) continue;
      if (key === 'style') node.style.cssText = value; else node.setAttribute(key, value);
    }
    node.append(...kids.flat(Infinity).filter(kid => kid != null && kid !== false));
    return node;
  }
  function svg(tag, props, text) {
    const node = document.createElementNS('http://www.w3.org/2000/svg', tag);
    for (const [key, value] of Object.entries(props)) node.setAttribute(key, value);
    if (text != null) node.textContent = text;
    return node;
  }
  const link = (text, href) => el('a', { class: 'sad-link', href }, text);
  const empty = text => el('p', { class: 'sad-empty' }, text);
  const card = (title, hint, content, wide) => el('div', { class: 'sad-card' + (wide ? ' sad-wide' : '') }, el('h3', {}, title, hint && el('small', {}, hint)), content);

  function section(title, action, intro, ...content) {
    return el('section', { class: 'sad-section' }, el('div', { class: 'sad-title' }, el('h2', {}, title), action, intro && el('p', {}, intro)), content);
  }
  function tiles(items) {
    return el('div', { class: 'sad-tiles' + (items.length === 4 ? ' four' : ''), style: '--n:' + items.length }, items.map(item =>
      el(item.url ? 'a' : 'div', { class: 'sad-tile' + (item.hot ? ' hot' : ''), href: item.url }, el('b', {}, item.value), el('span', {}, item.label), item.note && el('small', {}, item.note))));
  }
  function change(now, past) {
    if (!past) return 'No earlier figures yet';
    const part = Math.round((now - past) / past * 100);
    return (part > 0 ? '▲ ' + number(part) + '%' : part < 0 ? '▼ ' + number(-part) + '%' : 'No change') + ' vs previous ' + days + ' days';
  }
  function bars(rows, none) {
    if (!rows || !rows.length) return empty(none || 'Nothing in this period yet.');
    const top = Math.max(...rows.map(row => row.value), 1);
    return el('ul', { class: 'sad-bars' }, rows.map(row => el('li', { title: row.label },
      el('div', {}, el('span', {}, row.label), el('b', {}, number(row.value))), el('i', { style: 'width:' + row.value / top * 100 + '%', 'aria-hidden': 'true' }))));
  }
  function table(heads, rows) {
    return el('div', { class: 'sad-scroll' }, el('table', {}, el('thead', {}, el('tr', {}, heads.map(head => el('th', { scope: 'col' }, head)))),
      el('tbody', {}, rows.map(cells => el('tr', {}, cells.map(cell => el('td', {}, cell)))))));
  }

  // One measure per chart, on its own scale.
  function chart(name, points) {
    const holder = el('div', { class: 'sad-chart' });
    const data = el('details', { class: 'sad-data' }, el('summary', {}, 'Show as table'), el('div', {}, table(['Day', name], points.slice().reverse().map(point => [day(point[0]), number(point[1])]))));
    const draw = () => {
      const width = holder.clientWidth, height = 200, left = 38, right = 10, bottom = 24, top = 10;
      if (!width) return;
      const peak = Math.max(...points.map(point => point[1]), 1);
      const power = Math.pow(10, Math.floor(Math.log10(peak / 2 || 1)));
      const step = Math.max(1, [1, 2, 2.5, 5, 10].map(n => n * power).find(n => Number.isInteger(n) && n * 2 >= peak) || Math.ceil(peak / 2));
      const x = i => left + i * (width - left - right) / Math.max(points.length - 1, 1);
      const y = value => top + (height - top - bottom) * (1 - value / (step * 2));
      const root = svg('svg', { viewBox: `0 0 ${width} ${height}`, role: 'img', tabindex: 0, 'aria-label': `${name} per day. Highest ${number(peak)}. Use the arrow keys to read each day.` });
      for (const value of [0, step, step * 2]) root.append(svg('line', { class: 'grid', x1: left, x2: width - right, y1: y(value), y2: y(value) }), svg('text', { x: left - 9, y: y(value) + 4, 'text-anchor': 'end' }, number(value)));
      const ticks = Math.min(points.length, width < 420 ? 3 : 5);
      for (let i = 0; i < ticks; i++) {
        const at = Math.round(i * (points.length - 1) / Math.max(ticks - 1, 1));
        root.append(svg('text', { x: x(at), y: height - 4, 'text-anchor': i === 0 ? 'start' : i === ticks - 1 ? 'end' : 'middle' }, day(points[at][0])));
      }
      const path = points.map((point, i) => (i ? 'L' : 'M') + x(i).toFixed(1) + ' ' + y(point[1]).toFixed(1)).join('');
      const last = points.length - 1;
      const hair = svg('line', { class: 'hair', y1: top, y2: y(0), visibility: 'hidden' });
      const dot = svg('circle', { class: 'dot', r: 5, cx: x(last), cy: y(points[last][1]) });
      root.append(svg('path', { class: 'area', d: `${path}L${x(last)} ${y(0)}L${x(0)} ${y(0)}Z` }), hair, svg('path', { class: 'line', d: path }), dot);
      const tip = el('div', { class: 'sad-tip', hidden: '' });
      let at = last;
      const show = i => {
        at = Math.min(last, Math.max(0, i));
        const px = x(at);
        hair.setAttribute('x1', px); hair.setAttribute('x2', px); hair.setAttribute('visibility', 'visible');
        dot.setAttribute('cx', px); dot.setAttribute('cy', y(points[at][1]));
        tip.replaceChildren(el('b', {}, number(points[at][1])), day(points[at][0]));
        tip.hidden = false;
        tip.style.left = Math.min(width - 50, Math.max(50, px)) + 'px';
      };
      const hide = () => {
        tip.hidden = true; hair.setAttribute('visibility', 'hidden'); at = last;
        dot.setAttribute('cx', x(last)); dot.setAttribute('cy', y(points[last][1]));
      };
      root.addEventListener('pointermove', event => show(Math.round((event.clientX - root.getBoundingClientRect().left - left) / (width - left - right) * last)));
      root.addEventListener('pointerleave', hide);
      root.addEventListener('focus', () => { if (root.matches(':focus-visible')) show(at); });
      root.addEventListener('blur', hide);
      root.addEventListener('keydown', event => {
        const move = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
        if (move) { event.preventDefault(); show(at + move); }
      });
      holder.replaceChildren(root, tip);
    };
    new ResizeObserver(draw).observe(holder);
    return el('div', {}, holder, data);
  }

  function top() {
    const desk = site.desk, analytics = google && google.analytics, search = google && google.search;
    const now = google && google.now;
    return el('section', { class: 'sad-first', 'aria-label': 'Main figures' }, tiles([
      { hot: true, value: now == null ? '—' : number(now), label: 'On the website now', note: 'Last 30 minutes' },
      { value: desk ? number(desk.queues[0].value) : '—', label: 'Enquiries waiting', url: desk && desk.queues[0].url, note: 'Not yet sent to estimating' },
      { value: desk ? number(desk.orders) : '—', label: 'Orders confirmed', note: desk ? 'PKR ' + number(desk.value) : null },
      { value: analytics ? number(analytics.totals.now[0]) : '—', label: 'Website visitors', note: analytics && change(analytics.totals.now[0], analytics.totals.past[0]) },
      { value: search ? number(search.totals.now[0]) : '—', label: 'Clicks from Google', note: search && change(search.totals.now[0], search.totals.past[0]) },
    ]));
  }
  function desk() {
    const data = site.desk;
    if (!data) return section('Desk', null, null, el('p', { class: 'sad-note' }, 'The Stateart Desk plugin is not active on this site.'));
    const states = { open: 'Waiting', sent: 'With estimating', closed: 'Closed' };
    return section('Desk', link('Open Desk', site.links.desk), 'Work in hand right now, from enquiry to delivery.',
      tiles(data.queues.map(queue => ({ value: number(queue.value), label: queue.label, url: queue.url }))),
      el('div', { class: 'sad-grid' },
        card('Latest enquiries', null, data.recent.length ? el('div', { class: 'sad-recent' }, data.recent.map(row => el('a', { href: row.url },
          el('span', { class: 'sad-tag' }, row.source), el('span', {}, el('b', {}, row.title), el('small', {}, [row.client, moment(row.at)].filter(Boolean).join(' · '))), el('small', {}, states[row.state] || row.state)))) : empty('No enquiries yet.')),
        card('Where enquiries came from', `Active in the last ${days} days`, bars(data.sources, 'No enquiries in this period.'))));
  }
  function marketing() {
    const data = site.marketing, analytics = google && google.analytics, content = [];
    if (analytics) {
      const events = analytics.events;
      content.push(tiles([
        { value: number(events.whatsapp_click), label: 'WhatsApp button clicks' }, { value: number(events.call_click), label: 'Call button clicks' },
        { value: number(events.quotation_start), label: 'Quotations started' }, { value: number(events.generate_lead), label: 'Forms sent' }]),
      el('div', { class: 'sad-grid' }, card('Channels', 'Visits', bars(analytics.channels)), card('Sites and apps that sent visits', 'Visits', bars(analytics.sources))));
    }
    if (data) {
      content.push(el('div', { class: 'sad-grid' }, card('Tracked posts', 'Since 23 December', data.rows.length
        ? table(['Post', 'Visits', 'WhatsApp clicks', 'Enquiries', 'Quoted', 'Orders', 'Order value (PKR)'], data.rows.map(row => [
          el('span', {}, row.name, el('small', {}, row.source)), number(row.sessions), number(row.clicks), number(row.enquiries), number(row.quotes), number(row.orders), number(row.value_pkr)]))
        : empty(`${number(data.posts)} posts are tracked. None has brought a visit or enquiry yet.`), true)));
    }
    return section('Marketing', data && link('Open marketing report', site.links.marketing), 'What brings people to Stateart, and what they do next.', content.length ? content : waiting('analytics'));
  }
  function waiting(part) {
    if (!google) return empty('Loading Google figures…');
    if (!google.connected) return el('p', { class: 'sad-note' }, 'Google figures appear on the live website, where Site Kit is connected.');
    return el('p', { class: 'sad-note' }, google.failed[part] ? 'Google did not send these figures. ' : 'These figures are not ready yet. ', link('Check the connection in Site Kit', site.links.sitekit));
  }
  const stale = part => google && google[part] && google.failed[part] && el('p', { class: 'sad-note' }, 'Google did not answer the last update. These are the last figures received.');

  function analytics() {
    const data = google && google.analytics, open = link('Open in Site Kit', site.links.sitekit);
    if (!data) return section('Google Analytics', open, null, waiting('analytics'));
    const { now, past } = data.totals;
    return section('Google Analytics', open, `Visits to the website in the last ${days} days, including today.`, stale('analytics'),
      tiles([
        { value: number(now[0]), label: 'Visitors', note: change(now[0], past[0]) }, { value: number(now[1]), label: 'Visits', note: change(now[1], past[1]) },
        { value: number(now[2]), label: 'Pages viewed', note: change(now[2], past[2]) }, { value: Math.round(now[3] * 100) + '%', label: 'Engaged visits', note: past[1] ? Math.round(past[3] * 100) + '% before' : 'No earlier figures yet' }]),
      el('div', { class: 'sad-grid' }, card('Visitors per day', null, chart('Visitors', data.daily), true),
        card('Most viewed pages', 'Views', bars(data.pages.map(row => ({ ...row, label: row.label === '/' ? 'Home page' : row.label })))), card('Cities', 'Visitors', bars(data.cities.map(row => ({ ...row, label: row.label === '(not set)' ? 'Unknown' : row.label }))))));
  }
  function search() {
    const data = google && google.search, open = link('Open Search Console', 'https://search.google.com/search-console');
    if (!data) return section('Search Console', open, null, waiting('search'));
    const { now, past } = data.totals, rate = part => part[1] ? (part[0] / part[1] * 100).toFixed(1) + '%' : '0%';
    const path = url => { try { return decodeURIComponent(new URL(url).pathname); } catch (error) { return url; } };
    const page = value => value === '/' ? 'Home page' : value;
    const rows = (items, label) => table([label, 'Clicks', 'Shown', 'Position'], items.map(row => [label === 'Page' ? page(path(row[0])) : row[0], number(row[1]), number(row[2]), row[3].toFixed(1)]));
    return section('Search Console', open, `How Stateart appears in Google Search. Google reports a few days late: ${days} days to ${day(data.end)}.`, stale('search'),
      tiles([
        { value: number(now[0]), label: 'Clicks', note: change(now[0], past[0]) }, { value: number(now[1]), label: 'Times shown', note: change(now[1], past[1]) },
        { value: rate(now), label: 'Click rate', note: past[1] ? rate(past) + ' before' : 'No earlier figures yet' },
        { value: now[1] ? now[2].toFixed(1) : '—', label: 'Average position', note: past[1] ? past[2].toFixed(1) + ' before. Lower is better' : 'Lower is better' }]),
      el('div', { class: 'sad-grid' }, card('Clicks per day', null, chart('Clicks', data.daily.map(row => [row[0], row[1]]))), card('Times shown per day', null, chart('Times shown', data.daily.map(row => [row[0], row[2]]))),
        card('What people searched', null, data.queries.length ? rows(data.queries, 'Search') : empty('No searches reported yet.')), card('Pages found on Google', null, data.pages.length ? rows(data.pages, 'Page') : empty('No pages reported yet.'))));
  }

  // Rank: a smaller number is better, so moving up is a drop in the number.
  function place(row) {
    if (row[3] == null) return el('span', { class: 'sad-dim' }, 'Not seen yet');
    const moved = row[4] == null ? 0 : Math.round((row[4] - row[3]) * 10) / 10;
    return el('span', {}, el('b', { class: row[3] <= 10 ? 'sad-page1' : null }, row[3].toFixed(1)), moved ? el('small', {}, `${moved > 0 ? '▲ up' : '▼ down'} ${Math.abs(moved).toFixed(1)}`) : null);
  }
  function editor(targets) {
    const box = el('textarea', { rows: 8, maxlength: 4000, dir: 'auto', 'aria-label': 'Target searches, one on each line' });
    box.value = targets.map(row => row[0]).join('\n');
    const note = el('small', { role: 'status' }, 'One search on each line, up to 30.');
    const save = el('button', { type: 'submit', class: 'sad-refresh' }, 'Save');
    const form = el('form', {}, box, el('div', { class: 'sad-form' }, save, note));
    form.addEventListener('submit', async event => {
      event.preventDefault();
      save.disabled = true;
      try {
        const response = await fetch(config.words, { method: 'POST', credentials: 'same-origin', headers: { 'X-WP-Nonce': config.nonce, 'Content-Type': 'application/json' }, body: JSON.stringify({ keywords: box.value }) });
        if (!response.ok) throw new Error('failed');
        note.textContent = 'Saved.';
        editing.open = false;
        editing.dataset.done = 1;
        update();
      } catch (error) {
        note.textContent = 'Could not save. Please try again.';
        save.disabled = false;
      }
    });
    const editing = el('details', { class: 'sad-data', 'data-edit': 1 }, el('summary', {}, 'Change these searches'), form);
    return editing;
  }
  function seo() {
    const data = google && google.seo, ranks = data && data.ranks, health = data && data.health || {}, open = link('Open Site Kit', site.links.sitekit);
    if (!ranks) return section('SEO & rankings', open, null, waiting('search'));
    const speed = health.speed && health.speed.data, index = health.index && health.index.data, maps = health.sitemap && health.sitemap.data;
    const front = ranks.groups['Top 3'] + ranks.groups['Positions 4 to 10'];
    const score = value => value == null ? '—' : value + '/100';
    const grade = value => value == null ? 'Checked once a day' : value >= 90 ? 'Good' : value >= 50 ? 'Needs work' : 'Poor';
    const checked = part => health[part] ? 'Checked ' + moment(health[part].at) : 'First check runs within a day';
    const good = index && index.filter(row => row.indexed).length;
    return section('SEO & rankings', open, `Average place in Google Search over ${days} days to ${day(google.search.end)}. Google hides rare searches, so totals can be higher.`,
      tiles([
        { value: number(ranks.total), label: 'Searches that show Stateart' }, { value: number(front), label: 'On Google page 1', note: 'Average position 10 or better' },
        { value: score(speed && speed.speed), label: 'Phone speed', note: grade(speed && speed.speed) }, { value: score(speed && speed.seo), label: 'Google SEO check', note: grade(speed && speed.seo) }]),
      el('div', { class: 'sad-grid' },
        el('div', { class: 'sad-card' }, el('h3', {}, 'Target searches', el('small', {}, 'Google position')), ranks.targets.length ? table(['Search', 'Position', 'Shown', 'Clicks'], ranks.targets.map(row => [el('bdi', {}, row[0]), place(row), number(row[2]), number(row[1])])) : empty('No target searches yet.'), editor(ranks.targets)),
        card('Close to the top', 'Just outside the top 3, up to position 20, most shown first', ranks.close.length ? table(['Search', 'Position', 'Shown', 'Clicks'], ranks.close.map(row => [el('bdi', {}, row[0]), place(row), number(row[2]), number(row[1])])) : empty('Nothing here yet.')),
        card('Where Stateart ranks', 'Number of searches', bars(Object.entries(ranks.groups).map(([label, value]) => ({ label, value })))),
        el('div', { class: 'sad-card' }, el('h3', {}, 'Site health', el('small', {}, checked('index'))), el('ul', { class: 'sad-checks' },
          line(index ? good === index.length : null, 'Main pages on Google', index ? `${good} of ${index.length}` : 'Waiting', index && index.filter(row => !row.indexed).map(row => (row.path === '/' ? 'Home page' : row.path) + ': ' + (row.state || 'Unknown')).join(' · ')),
          line(maps ? maps.length > 0 && !maps.some(map => map.errors) : null, 'Sitemap', maps ? (maps.length ? (maps.some(map => map.errors) ? 'Has errors' : maps.every(map => map.pending) ? 'Being read' : 'Read by Google') : 'Not submitted') : 'Waiting', maps && maps.length && maps[0].read ? 'Last read ' + moment(Date.parse(maps[0].read) / 1000) : null),
          line(speed ? speed.accessibility >= 90 : null, 'Accessibility', score(speed && speed.accessibility)),
          line(speed ? speed.practices >= 90 : null, 'Good web practice', score(speed && speed.practices))))));
  }
  function line(good, label, value, note) {
    return el('li', {}, el('i', { class: good == null ? '' : good ? 'good' : 'bad', 'aria-hidden': 'true' }, good == null ? '…' : good ? '✓' : '!'), el('span', {}, label, note && el('small', {}, note)), el('b', {}, value));
  }

  function draw() {
    if (!site) return;
    // Redraw only when a figure changed, so open tables and scrolling are left alone.
    const next = JSON.stringify([days, site.desk, site.marketing, google && { ...google, at: 0 }]);
    // Never redraw over a list the owner is typing in.
    if (next !== drawn && !body.querySelector('[data-edit][open]')) {
      const open = [...body.querySelectorAll('details')].map(node => node.open), place = window.scrollY;
      body.replaceChildren(top(), desk(), marketing(), analytics(), search(), seo());
      body.querySelectorAll('details').forEach((node, i) => { node.open = !!open[i]; });
      window.scrollTo(0, place);
      drawn = next;
    }
    status.textContent = `Updated ${clock(site.at)} PKT` + (google && google.at ? ` · Google figures ${clock(google.at)}, renewed hourly` : '');
    status.parentNode.classList.remove('off');
  }
  async function get(url, force) {
    const target = new URL(url);
    target.searchParams.set('days', days);
    if (force) target.searchParams.set('force', 1);
    const response = await fetch(target, { headers: { 'X-WP-Nonce': config.nonce }, credentials: 'same-origin', cache: 'no-store' });
    if (response.status === 401 || response.status === 403) throw new Error('signed-out');
    if (!response.ok) throw new Error('failed');
    return response.json();
  }
  async function update(force) {
    clearTimeout(timer);
    const mine = ++turn;
    const failed = error => {
      if (mine !== turn) return;
      status.textContent = error.message === 'signed-out' ? 'Your session ended. Reload the page to sign in.' : 'Could not update. Trying again in a minute.';
      status.parentNode.classList.add('off');
    };
    // The Desk is quick, so show it without waiting for Google.
    await Promise.all([
      get(config.site, force).then(data => { if (mine === turn) { site = data; draw(); } }),
      get(config.google, force).then(data => { if (mine === turn) { google = data; draw(); } }),
    ].map(job => job.catch(failed)));
    if (mine !== turn) return;
    body.setAttribute('aria-busy', 'false');
    refresh.disabled = false;
    timer = setTimeout(() => { if (!document.hidden) update(); }, EVERY);
  }

  document.querySelector('.sad-ranges').addEventListener('click', event => {
    const button = event.target.closest('button');
    if (!button || Number(button.dataset.days) === days) return;
    days = Number(button.dataset.days);
    document.querySelectorAll('.sad-ranges button').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    body.setAttribute('aria-busy', 'true');
    google = null;
    update();
  });
  refresh.addEventListener('click', () => { refresh.disabled = true; update(true); });
  document.addEventListener('visibilitychange', () => { if (!document.hidden) update(); });
  update();
})();
