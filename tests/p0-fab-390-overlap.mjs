/**
 * P0: at 390px, visible FABs must not overlap #tz-service-* across scroll.
 * Also asserts PR #461 hotfix-204/205/208/210 markers remain present.
 *
 * Run: NODE_PATH=/tmp/p0-npm/node_modules node tests/p0-fab-390-overlap.mjs
 */
import { createRequire } from 'node:module';
import { pathToFileURL } from 'node:url';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const chromePath = process.env.CHROME_PATH || '/usr/bin/google-chrome-stable';

let failures = 0;
function assert(condition, message) {
  if (condition) {
    console.log(`PASS  ${message}`);
    return;
  }
  failures += 1;
  console.log(`FAIL  ${message}`);
}

const hotfix204 = fs.readFileSync(path.join(root, 'assets/css/hotfix-204.css'), 'utf8');
const hotfix205 = fs.readFileSync(path.join(root, 'assets/css/hotfix-205.css'), 'utf8');
const hotfix208 = fs.readFileSync(path.join(root, 'assets/css/hotfix-208.css'), 'utf8');
const hotfix210 = fs.readFileSync(path.join(root, 'assets/css/hotfix-210.css'), 'utf8');
const chromeJs = fs.readFileSync(path.join(root, 'assets/js/chrome.js'), 'utf8');
const extrasJs = fs.readFileSync(path.join(root, 'assets/js/chrome-extras.js'), 'utf8');

assert(hotfix204.includes('Offset and stacking: hotfix-210.css (TNS-100).'), 'hotfix-204.css keeps TNS-100 ownership comment');
assert(!/bottom:\s*86px/.test(hotfix204), 'hotfix-204.css no longer pins FABs at bottom 86px');
assert(!/bottom:\s*84px\s*!important/.test(hotfix205), 'hotfix-205.css no longer pins FABs at bottom 84px');
assert(hotfix208.includes('@media (min-width: 769px)'), 'hotfix-208.css keeps desktop chat offset query');
assert(!/#tzLiveChat[\s\S]{0,80}bottom:\s*86px\s*!important/.test(hotfix208), 'hotfix-208.css no longer pins chat at bottom 86px');
assert(hotfix210.includes('TNS-100'), 'hotfix-210.css contains TNS-100 block');
assert(hotfix210.includes('bottom: calc(94px + env(safe-area-inset-bottom, 0px))'), 'hotfix-210.css lifts FABs above the bottom nav');
assert(chromeJs.includes('function tzSyncFabOcclusion'), 'chrome.js includes FAB occlusion scan');
assert(extrasJs.includes('function tzSyncFabOcclusion'), 'chrome-extras.js includes FAB occlusion scan');
assert(fs.existsSync(path.join(root, 'tests/tns-100-fab-occlusion.mjs')), 'PR #461 occlusion test is present');

const cssFiles = [
  'assets/css/tokens.css',
  'assets/css/components.css',
  'assets/css/pages.css',
  'assets/css/chrome.css',
  'assets/css/modernization.css',
  'assets/css/hotfix-196.css',
  'assets/css/hotfix-197.css',
  'assets/css/hotfix-198.css',
  'assets/css/hotfix-199.css',
  'assets/css/hotfix-200.css',
  'assets/css/hotfix-201.css',
  'assets/css/hotfix-202.css',
  'assets/css/hotfix-203.css',
  'assets/css/hotfix-204.css',
  'assets/css/hotfix-205.css',
  'assets/css/hotfix-206.css',
  'assets/css/hotfix-207.css',
  'assets/css/hotfix-208.css',
  'assets/css/hotfix-209.css',
  'assets/css/hotfix-210.css',
].filter((rel) => fs.existsSync(path.join(root, rel)));

const cssLinks = cssFiles
  .map((rel) => `<link rel="stylesheet" href="${pathToFileURL(path.join(root, rel)).href}">`)
  .join('\n');
const extrasHref = pathToFileURL(path.join(root, 'assets/js/chrome-extras.js')).href;

const html = `<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
${cssLinks}
<style>
  body { margin: 0; }
  .spacer { height: 920px; }
  form { padding: 16px; }
  #tz-service-inquiry { width: 100%; height: 48px; }
</style>
</head>
<body class="tz-react-shell">
<div class="spacer">top</div>
<form class="tz-form lead-card" data-test="inquiry-form">
  <label for="tz-service-inquiry">service</label>
  <select id="tz-service-inquiry" name="service">
    <option>thesis</option>
  </select>
  <button type="submit">send</button>
</form>
<div class="spacer">mid</div>
<div class="spacer">end</div>
<nav class="bottom-nav" aria-label="bottom">
  <a class="bottom-nav-item" href="#a">a</a>
  <a class="bottom-nav-item" href="#b">b</a>
  <a class="bottom-nav-item" href="#c">c</a>
  <a class="bottom-nav-item" href="#d">d</a>
</nav>
<div id="tzFab" class="tz-fab-wrap tz-fab-wrap--start">
  <button type="button" class="tz-fab-toggle" id="tzFabToggle">msg</button>
</div>
<div id="tzLiveChat" class="tz-livechat">
  <button type="button" class="tz-livechat__fab" id="tzLiveChatToggle">chat</button>
  <section class="tz-livechat__panel" id="tzLiveChatPanel" hidden>panel</section>
</div>
<script src="${extrasHref}"></script>
</body>
</html>`;

function overlaps(a, b) {
  return !(a.right <= b.left || a.left >= b.right || a.bottom <= b.top || a.top >= b.bottom);
}

const browser = await puppeteer.launch({
  executablePath: chromePath,
  headless: 'new',
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const page = await browser.newPage();
await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 1 });
const htmlPath = '/tmp/p0-fab-390.html';
fs.writeFileSync(htmlPath, html);
await page.goto(pathToFileURL(htmlPath).href, { waitUntil: 'load' });
await page.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));

const maxScroll = await page.evaluate(() => Math.max(0, document.documentElement.scrollHeight - window.innerHeight));
const steps = 24;
let sawBandHide = false;
for (let i = 0; i <= steps; i++) {
  const y = Math.round((maxScroll * i) / steps);
  await page.evaluate((top) => window.scrollTo(0, top), y);
  await page.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));
  const state = await page.evaluate(() => {
    const box = (el) => {
      const r = el.getBoundingClientRect();
      return { top: r.top, bottom: r.bottom, left: r.left, right: r.right, width: r.width, height: r.height };
    };
    const fab = document.querySelector('#tzFab .tz-fab-toggle');
    const chat = document.querySelector('#tzLiveChat .tz-livechat__fab');
    const vis = (el) => getComputedStyle(el).visibility !== 'hidden' && getComputedStyle(el).opacity !== '0';
    return {
      service: box(document.getElementById('tz-service-inquiry')),
      fabVisible: vis(fab),
      chatVisible: vis(chat),
      fab: box(fab),
      chat: box(chat),
      occluded: document.body.classList.contains('tz-fab-occluded'),
    };
  });
  if (state.occluded && !state.fabVisible && !state.chatVisible) sawBandHide = true;
  if (state.fabVisible && overlaps(state.fab, state.service)) {
    assert(false, `390px scroll ${y}: visible #tzFab overlaps #tz-service-inquiry`);
  } else {
    assert(true, `390px scroll ${y}: #tzFab clear of #tz-service-inquiry (visible=${state.fabVisible})`);
  }
  if (state.chatVisible && overlaps(state.chat, state.service)) {
    assert(false, `390px scroll ${y}: visible #tzLiveChat overlaps #tz-service-inquiry`);
  } else {
    assert(true, `390px scroll ${y}: #tzLiveChat clear of #tz-service-inquiry (visible=${state.chatVisible})`);
  }
}

assert(sawBandHide === true, '390px sweep hid FABs while #tz-service-inquiry crossed the launcher band');

await page.evaluate(() => {
  document.getElementById('tz-service-inquiry').scrollIntoView({ block: 'center' });
});
await page.focus('#tz-service-inquiry');
await page.evaluate(() => new Promise((r) => requestAnimationFrame(r)));
const focused = await page.evaluate(() => ({
  fab: getComputedStyle(document.querySelector('#tzFab .tz-fab-toggle')).visibility,
  chat: getComputedStyle(document.querySelector('#tzLiveChat .tz-livechat__fab')).visibility,
}));
assert(focused.fab === 'hidden', '390px focused #tz-service-inquiry hides messenger FAB');
assert(focused.chat === 'hidden', '390px focused #tz-service-inquiry hides chat FAB');

await browser.close();

if (failures) {
  console.log(`\n${failures} failure(s)`);
  process.exit(1);
}
console.log('\n390px FAB overlap checks passed');
