/**
 * TNS-101: the production order pill must clear the bottom nav, form fields,
 * and the chat launcher. Plugin CSS is the live #mz-tz-campaign-contact-priority
 * block plus the inline pill rules from https://teznevise.ir/ (2026-12-17).
 *
 * Run:
 *   NODE_PATH=/tmp/tns101-node/node_modules node tests/tns-101-order-pill.mjs
 * Requires playwright-core and Chrome (CHROME_PATH or /usr/local/bin/google-chrome).
 */
import { createRequire } from 'node:module';
import { pathToFileURL, fileURLToPath } from 'node:url';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright-core');

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const shotDir = process.env.TNS101_SHOT_DIR || '/opt/cursor/artifacts/tns-101';

const campaignCss = `
#tzLiveChat,.tz-livechat{left:18px!important;right:auto!important}
.tz-fab-wrap,.tz-fab-wrap.tz-fab-wrap--start{right:18px!important;left:auto!important}
@media(max-width:720px){
#tzLiveChat,.tz-livechat{left:12px!important;right:auto!important}
.tz-fab-wrap,.tz-fab-wrap.tz-fab-wrap--start{right:12px!important;left:auto!important;bottom:calc(var(--tz-bottom-nav-height,64px) + 14px + env(safe-area-inset-bottom,0px))!important;align-items:flex-end!important;z-index:1300!important}
#tzFabMenu.tz-fab-menu{right:0!important;left:auto!important;bottom:66px!important;width:min(272px,calc(100vw - 24px))!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px!important;padding:10px!important;background:rgba(255,255,255,.98)!important;border:1px solid rgba(15,93,73,.14)!important;border-radius:18px!important;box-shadow:0 16px 42px rgba(16,55,45,.18)!important;backdrop-filter:blur(10px)}
#tzFabMenu.tz-fab-menu[hidden]{display:none!important}
#tzFabMenu .tz-fab-item{min-width:0!important;width:100%!important;min-height:48px!important;padding:9px 10px!important;display:flex!important;align-items:center!important;justify-content:flex-start!important;gap:8px!important;border-radius:12px!important;box-shadow:none!important;font-size:13px!important;white-space:nowrap!important}
#tzFabMenu .tz-fab-item i{width:24px!important;height:24px!important;display:grid!important;place-items:center!important;font-size:15px!important;flex:0 0 24px!important}
#tzFabToggle.tz-fab-toggle{width:56px!important;height:56px!important;border-radius:18px!important;display:grid!important;place-items:center!important}
}
`;

const pillCss = `
#mz-float-order-btn{position:fixed;left:18px;bottom:18px;z-index:99999;background:#28722c;color:#fff;border:0;border-radius:999px;padding:13px 22px;font-size:15px;font-weight:700;cursor:pointer;box-shadow:0 6px 22px rgba(0,0,0,.28);font-family:inherit}
#mz-float-order-btn:hover{background:#1f6426}
#mz-float-order-panel{position:fixed;left:18px;bottom:78px;z-index:99999;width:320px;max-width:calc(100vw - 36px);background:#fff;border:1px solid #dde2dd;border-radius:16px;box-shadow:0 12px 34px rgba(0,0,0,.28);padding:20px;direction:rtl;text-align:right;display:none;font-family:inherit}
#mz-float-order-panel.open{display:block}
#mz-float-order-panel h3{margin:0 0 14px;font-size:17px}
#mz-float-order-panel label{display:block;font-size:13px;font-weight:700;margin-bottom:10px}
#mz-float-order-panel input{width:100%;box-sizing:border-box;margin-top:6px;padding:11px 12px;border:1px solid #ccd6df;border-radius:10px;font-size:14px;font-family:inherit}
#mz-float-order-panel button[type=submit]{width:100%;background:#28722c;color:#fff;border:0;border-radius:10px;padding:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit}
#mz-float-order-close{position:absolute;top:8px;left:10px;background:none;border:0;font-size:20px;cursor:pointer;color:#666}
`;

function runtimeFiles(withOverride) {
  const php = fs.readFileSync(path.join(root, 'inc/perf.php'), 'utf8');
  const start = php.indexOf('function teznevise_runtime_css_files');
  const end = php.indexOf('function teznevise_runtime_stylesheet');
  const files = [...php.slice(start, end).matchAll(/'(assets\/css\/[^']+\.css)'/g)].map((m) => m[1]);
  if (!files.includes('assets/css/hotfix-211.css')) {
    throw new Error('hotfix-211.css is missing from teznevise_runtime_css_files()');
  }
  return withOverride ? files : files.filter((rel) => rel !== 'assets/css/hotfix-211.css');
}

function formMarkup(id) {
  return `<form class="tz-form lead-card" data-test="${id}-form">
    <div class="form-grid">
      <div class="field"><label for="${id}-name">نام و نام خانوادگی</label><input id="${id}-name" name="name" type="text" required></div>
      <div class="field"><label for="${id}-phone">شماره موبایل</label><input id="${id}-phone" name="phone" type="tel" required dir="ltr"></div>
      <div class="field full"><label for="${id}-service">نوع خدمت</label>
        <select id="${id}-service" name="service"><option>مشاوره انجام پایان‌نامه</option></select></div>
      <div class="field full"><label for="${id}-msg">شرح کوتاه پروژه</label><textarea id="${id}-msg" name="message" rows="5"></textarea></div>
    </div>
    <button class="btn-tz btn-primary-tz btn-lg-tz" type="submit" id="${id}-submit">ارسال درخواست</button>
  </form>`;
}

function pageMain(page) {
  if (page === 'home') {
    return `<main id="main-content"><section class="hero-new"><div class="container"><h1>انجام پایان نامه و پروپوزال</h1><p>تحلیل آماری و ابزارهای پژوهشی تزنویسه.</p></div></section></main>`;
  }
  if (page === 'inquiry') {
    return `<main id="main-content">
      <section class="section tz-inquiry-top"><div class="container"><div class="section-head"><span class="eyebrow">درخواست</span><h1>ثبت درخواست مشاوره پژوهشی</h1><p>موضوع، پروپوزال یا تحلیل داده را بنویسید.</p></div></div></section>
      <section class="section tz-inquiry-form-band"><div class="container"><div id="inquiry-form">${formMarkup('inquiry')}</div></div></section>
    </main>`;
  }
  return `<main id="main-content">
    <section class="section tz-inquiry-top"><div class="container"><div class="section-head"><span class="eyebrow">ارتباط با ما</span><h1>تماس با ما</h1><p>مشاوره اولیه رایگان — پاسخ‌گویی سریع</p></div></div></section>
    <section class="section tz-inquiry-form-band"><div class="container"><div id="inquiry-form">${formMarkup('contact')}</div></div></section>
  </main>`;
}

function pageHtml(page, withOverride) {
  const links = runtimeFiles(withOverride).map((rel) => {
    const href = pathToFileURL(path.join(root, rel)).href;
    return `<link rel="stylesheet" href="${href}">`;
  }).join('\n');
  const fa = pathToFileURL(path.join(root, 'assets/vendor/fontawesome/css/all.min.css')).href;
  return `<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="${fa}">
${links}
<style id="mz-tz-campaign-contact-priority">${campaignCss}</style>
</head>
<body class="rtl home wp-theme-teznevise-2-preview tz-react-shell tez-lang-fa tez-rtl">
<div class="tz-react-shell-inner">
<header class="site-header site-header-new"><div class="container"><strong>تزنویسه</strong></div></header>
${pageMain(page)}
</div>
<nav class="bottom-nav" aria-label="ناوبری سریع" data-nav-count="5">
  <a class="bottom-nav-item" href="#"><i class="fa-solid fa-house"></i><span>خانه</span></a>
  <a class="bottom-nav-item" href="#"><i class="fa-solid fa-layer-group"></i><span>خدمات</span></a>
  <a class="bottom-nav-item" href="#"><i class="fa-solid fa-calculator"></i><span>ابزارها</span></a>
  <a class="bottom-nav-item" href="#"><i class="fa-solid fa-book-open"></i><span>بلاگ</span></a>
  <a class="bottom-nav-item" href="#"><i class="fa-solid fa-phone"></i><span>تماس</span></a>
</nav>
<div id="mobile-navigation" class="mobile-nav" hidden><div class="mobile-nav-panel"><a class="mobile-nav-link" href="#home">خانه</a></div></div>
<div class="tz-fab-wrap tz-fab-wrap--start" id="tzFab">
  <div class="tz-fab-menu" id="tzFabMenu" hidden></div>
  <button type="button" class="tz-fab-toggle" id="tzFabToggle" aria-label="راه های ارتباطی"><i class="fa-regular fa-comments"></i></button>
</div>
<div id="tzLiveChat" class="tz-livechat">
  <button type="button" class="tz-livechat__fab" id="tzLiveChatToggle" aria-label="گفتگو"><i class="fa-solid fa-comment-dots"></i><span>گفتگو</span></button>
  <section class="tz-livechat__panel" id="tzLiveChatPanel" hidden></section>
</div>
<button id="mz-float-order-btn" type="button">ثبت سفارش</button>
<div id="mz-float-order-panel" role="dialog" aria-label="ثبت سفارش">
  <button type="button" id="mz-float-order-close" aria-label="بستن">×</button>
  <h3>ثبت سفارش</h3>
  <form id="mz-float-order-form">
    <label>نام و نام خانوادگی *<input name="mz_name" type="text" required></label>
    <label>شماره تماس *<input name="mz_phone" type="tel" required></label>
    <label>رشته *<input name="mz_field" type="text" required></label>
    <button type="submit">ارسال</button>
  </form>
</div>
<style>${pillCss}</style>
${withOverride ? `<script src="${pathToFileURL(path.join(root, 'assets/js/order-pill.js')).href}"></script>` : ''}
</body>
</html>`;
}

function overlapArea(a, b) {
  if (!a || !b || a.width < 1 || a.height < 1 || b.width < 1 || b.height < 1) return 0;
  const x = Math.max(0, Math.min(a.right, b.right) - Math.max(a.left, b.left));
  const y = Math.max(0, Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top));
  return Math.round(x * y);
}

async function measure(page) {
  return page.evaluate(() => {
    const box = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return null;
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return {
        sel,
        x: Math.round(r.x),
        y: Math.round(r.y),
        width: Math.round(r.width),
        height: Math.round(r.height),
        top: Math.round(r.top),
        right: Math.round(r.right),
        bottom: Math.round(r.bottom),
        left: Math.round(r.left),
        z: s.zIndex,
        display: s.display,
        visibility: s.visibility,
        pointerEvents: s.pointerEvents,
        background: s.backgroundColor,
        bottomCss: s.bottom,
      };
    };
    const visibleControls = () => {
      const nodes = document.querySelectorAll('main input, main select, main textarea, main button');
      const out = [];
      nodes.forEach((el) => {
        const s = getComputedStyle(el);
        const r = el.getBoundingClientRect();
        if (s.display === 'none' || s.visibility === 'hidden' || r.width < 8 || r.height < 8) return;
        if (r.bottom < 0 || r.top > window.innerHeight) return;
        out.push({
          id: el.id || el.name || el.tagName,
          top: Math.round(r.top),
          right: Math.round(r.right),
          bottom: Math.round(r.bottom),
          left: Math.round(r.left),
          width: Math.round(r.width),
          height: Math.round(r.height),
        });
      });
      return out;
    };
    const hits = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return false;
      const r = el.getBoundingClientRect();
      if (r.width < 2 || r.height < 2) return false;
      const top = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2);
      return !!top && (top === el || el.contains(top));
    };
    return {
      pill: box('#mz-float-order-btn'),
      panel: box('#mz-float-order-panel'),
      nav: box('.bottom-nav'),
      chat: box('#tzLiveChatToggle'),
      chatWrap: box('#tzLiveChat'),
      fab: box('#tzFabToggle'),
      fabWrap: box('#tzFab'),
      header: box('.site-header-new'),
      drawer: box('#mobile-navigation'),
      controls: visibleControls(),
      hits: {
        pill: hits('#mz-float-order-btn'),
        chat: hits('#tzLiveChatToggle'),
        fab: hits('#tzFabToggle'),
        nav: hits('.bottom-nav'),
      },
    };
  });
}

const pages = ['home', 'inquiry', 'contact'];
const widths = [360, 1280];

fs.mkdirSync(shotDir, { recursive: true });
fs.mkdirSync('/tmp/tns101', { recursive: true });

const browser = await chromium.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

const failures = [];
const log = [];

function fail(msg) {
  failures.push(msg);
}

function overlaps(m) {
  return {
    nav: overlapArea(m.pill, m.nav),
    chat: overlapArea(m.pill, m.chat),
    chatWrap: overlapArea(m.pill, m.chatWrap),
    fab: overlapArea(m.pill, m.fab),
    controls: m.controls.map((c) => ({ id: c.id, area: overlapArea(m.pill, c) })),
  };
}

const context = await browser.newContext();
const tab = await context.newPage();

for (const phase of ['before', 'after']) {
  const override = phase === 'after';
  for (const width of widths) {
    const height = width === 360 ? 780 : 800;
    await tab.setViewportSize({ width, height });
    for (const name of pages) {
      const file = `/tmp/tns101/${phase}-${width}-${name}.html`;
      fs.writeFileSync(file, pageHtml(name, override));
      await tab.goto(pathToFileURL(file).href, { waitUntil: 'load' });
      await tab.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));
      await tab.evaluate(() => { if (typeof tzSyncOrderPill === 'function') tzSyncOrderPill(); });
      const m = await measure(tab);
      const o = overlaps(m);
      const controlOverlap = o.controls.reduce((sum, c) => sum + c.area, 0);
      log.push({
        phase,
        width,
        name,
        pill: m.pill,
        navZ: m.nav && m.nav.z,
        chatZ: m.chatWrap && m.chatWrap.z,
        fab: { w: m.fab && m.fab.width, h: m.fab && m.fab.height, z: m.fabWrap && m.fabWrap.z },
        headerZ: m.header && m.header.z,
        drawerZ: m.drawer && m.drawer.z,
        panelZ: m.panel && m.panel.z,
        overlap: o,
        hits: m.hits,
      });
      const shot = path.join(shotDir, `${phase}-${width}-${name}.png`);
      await tab.screenshot({ path: shot });

      const occluded = await tab.evaluate(() => document.body.classList.contains('tz-order-occluded'));
      log[log.length - 1].occluded = occluded;

      if (!override) {
        if (width === 360 && o.nav <= 0) fail(`${phase} ${width} ${name}: expected the pill to cover .bottom-nav before the fix`);
        if (width === 1280 && o.chat <= 0 && o.chatWrap <= 0) fail(`${phase} ${width} ${name}: expected the pill to cover the chat launcher before the fix`);
        continue;
      }

      if (o.nav !== 0) fail(`after ${width} ${name}: pill overlaps .bottom-nav by ${o.nav}px²`);
      if (o.chat !== 0 || o.chatWrap !== 0) fail(`after ${width} ${name}: pill overlaps chat (${o.chat}/${o.chatWrap})`);
      if (o.fab !== 0) fail(`after ${width} ${name}: pill overlaps messenger (${o.fab})`);
      if (controlOverlap !== 0) fail(`after ${width} ${name}: pill overlaps form controls ${JSON.stringify(o.controls)}`);
      if (Number(m.panel.z) >= Number(m.header.z) || Number(m.panel.z) >= Number(m.drawer.z)) {
        fail(`after ${width} ${name}: panel z-index ${m.panel.z} is not below header ${m.header.z} / drawer ${m.drawer.z}`);
      }

      if (name === 'home') {
        if (m.pill.display === 'none' || occluded) fail(`after ${width} home: pill hid with no form in its slot`);
        if (!m.hits.pill || !m.hits.chat) fail(`after ${width} home: hit test ${JSON.stringify(m.hits)}`);
      } else if (occluded) {
        if (m.pill.display !== 'none') fail(`after ${width} ${name}: occluded but pill display ${m.pill.display}`);
        const blocked = await tab.evaluate(() => {
          const bad = [];
          document.querySelectorAll('main input, main select, main textarea, main button').forEach((el) => {
            const r = el.getBoundingClientRect();
            const s = getComputedStyle(el);
            if (s.display === 'none' || s.visibility === 'hidden' || r.width < 8 || r.height < 8) return;
            if (r.bottom < 0 || r.top > window.innerHeight) return;
            const nav = document.querySelector('.bottom-nav').getBoundingClientRect();
            let y = r.top + r.height / 2;
            if (nav.height > 0 && y >= nav.top) y = nav.top - 4;
            if (y < r.top || y > r.bottom || y < 0 || y > window.innerHeight) return;
            const top = document.elementFromPoint(Math.min(window.innerWidth - 2, Math.max(0, r.left + r.width / 2)), y);
            if (!top || (top !== el && !el.contains(top))) bad.push(el.id || el.name);
          });
          return bad;
        });
        if (blocked.length) fail(`after ${width} ${name}: form controls not clickable ${blocked.join(',')}`);
      } else if (!m.hits.pill || !m.hits.chat) {
        fail(`after ${width} ${name}: hit test ${JSON.stringify(m.hits)}`);
      }

      if (width === 360) {
        if (!m.pill || m.pill.z !== '1000') fail(`after 360 ${name}: pill z-index ${m.pill && m.pill.z}`);
        if (m.pill.background !== 'rgb(20, 93, 74)') fail(`after 360 ${name}: pill background ${m.pill.background}`);
        if (!String(m.pill.bottomCss).startsWith('88px')) fail(`after 360 ${name}: pill bottom ${m.pill.bottomCss}`);
        if (Number(m.nav.z) < 1100) fail(`after 360 ${name}: nav z-index ${m.nav.z}`);
        if (Number(m.header.z) < 3000) fail(`after 360 ${name}: header z-index ${m.header.z}`);
        if (Number(m.drawer.z) < 4000) fail(`after 360 ${name}: drawer z-index ${m.drawer.z}`);
        if (m.fabWrap.z !== '1000') fail(`after 360 ${name}: messenger z-index ${m.fabWrap.z}`);
        if (m.fab.width !== 48 || m.fab.height !== 48) fail(`after 360 ${name}: messenger size ${m.fab.width}x${m.fab.height}`);
        if (!m.hits.chat || !m.hits.fab || !m.hits.nav) fail(`after 360 ${name}: chrome hit test ${JSON.stringify(m.hits)}`);
      }
    }
  }
}

async function openOverride(name, width) {
  const height = width === 360 ? 780 : 800;
  await tab.setViewportSize({ width, height });
  const file = `/tmp/tns101/state-${width}-${name}.html`;
  fs.writeFileSync(file, pageHtml(name, true));
  await tab.goto(pathToFileURL(file).href, { waitUntil: 'load' });
  await tab.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));
}

await openOverride('inquiry', 360);
await tab.evaluate(() => { document.body.classList.add('nav-open'); });
let state = await measure(tab);
log.push({ state: 'nav-open', display: state.pill.display, panel: state.panel.display, visibility: state.pill.visibility });
if (state.pill.display !== 'none' || state.panel.display !== 'none') {
  fail(`nav-open: pill ${state.pill.display} panel ${state.panel.display}`);
}
await tab.screenshot({ path: path.join(shotDir, 'after-360-inquiry-nav-open.png') });

await openOverride('inquiry', 360);
await tab.locator('#inquiry-name').focus();
state = await measure(tab);
log.push({ state: 'field-focus-has', display: state.pill.display, classOn: await tab.evaluate(() => document.body.classList.contains('tz-field-focus')) });
if (state.pill.display !== 'none') fail(`focused field: pill display ${state.pill.display}`);
await tab.evaluate(() => { document.body.classList.add('tz-field-focus'); });
state = await measure(tab);
if (state.pill.display !== 'none' || state.pill.visibility !== 'hidden' || state.pill.pointerEvents !== 'none') {
  fail(`tz-field-focus: ${state.pill.display}/${state.pill.visibility}/${state.pill.pointerEvents}`);
}

const probe = await tab.evaluate(() => {
  const probeEl = document.createElement('input');
  probeEl.id = 'probe-field';
  probeEl.name = 'probe';
  probeEl.style.cssText = 'position:absolute;left:150px;top:648px;width:70px;height:36px;';
  document.body.appendChild(probeEl);
  if (typeof tzSyncOrderPill === 'function') tzSyncOrderPill();
  const r = probeEl.getBoundingClientRect();
  const top = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2);
  const pill = document.getElementById('mz-float-order-btn');
  const pb = pill.getBoundingClientRect();
  return {
    display: getComputedStyle(pill).display,
    occluded: document.body.classList.contains('tz-order-occluded'),
    hit: top && top.id,
    overlapW: Math.max(0, Math.min(pb.right, r.right) - Math.max(pb.left, r.left)),
  };
});
log.push({ state: 'probe-in-slot', ...probe });
if (probe.display !== 'none' || !probe.occluded || probe.hit !== 'probe-field' || probe.overlapW !== 0) {
  fail(`field in the pill slot stayed blocked: ${JSON.stringify(probe)}`);
}
await tab.screenshot({ path: path.join(shotDir, 'after-360-inquiry-field-focus.png') });

await openOverride('inquiry', 360);
await tab.evaluate(() => { document.getElementById('mz-float-order-panel').classList.add('open'); });
state = await measure(tab);
const panelVsHeader = Number(state.panel.z) >= Number(state.header.z);
const panelVsDrawer = Number(state.panel.z) >= Number(state.drawer.z);
const panelVsChat = overlapArea(state.panel, state.chat);
log.push({ state: 'panel-open', panelZ: state.panel.z, headerZ: state.header.z, drawerZ: state.drawer.z, panelVsChat, panelDisplay: state.panel.display });
if (panelVsHeader || panelVsDrawer) fail(`open panel stacks over chrome (z ${state.panel.z})`);
if (state.panel.display === 'none') fail('open panel is display:none');

await openOverride('home', 1280);
await tab.evaluate(() => { document.body.classList.add('tz-field-focus'); });
state = await measure(tab);
log.push({ state: 'desktop-field-focus', display: state.pill.display });
if (state.pill.display === 'none') fail('desktop pill hid on tz-field-focus; that rule is mobile-only');

await browser.close();

const summary = { failures, shots: shotDir, log };
const out = path.join(shotDir, 'overlap-report.json');
fs.writeFileSync(out, JSON.stringify(summary, null, 2));
console.log(JSON.stringify({ failures, shots: fs.readdirSync(shotDir), log }, null, 2));
if (failures.length) process.exit(1);
