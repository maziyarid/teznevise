/**
 * TNS-100 regression: launchers stay visible when the only thing in the
 * mobile band is a fixed plugin button (#mz-float-order-btn).
 *
 * Run: NODE_PATH=/path/to/node_modules node tests/tns-100-fab-occlusion.mjs
 * Requires puppeteer-core and Chrome (CHROME_PATH or google-chrome-stable).
 */
import { createRequire } from 'node:module';
import { pathToFileURL } from 'node:url';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const css = pathToFileURL(path.join(root, 'assets/css/hotfix-210.css')).href;
const js = pathToFileURL(path.join(root, 'assets/js/chrome-extras.js')).href;
const chrome = process.env.CHROME_PATH || '/usr/bin/google-chrome-stable';
const shot = process.env.TNS100_SHOT || '';

function pageHtml(plugin) {
  const pill = plugin
    ? '<button id="mz-float-order-btn" type="button" style="position:fixed;bottom:18px;left:50%;transform:translateX(-50%);width:140px;height:56px;z-index:99999">سفارش</button>'
    : '';
  return `<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="${css}">
<style>
  #tzFab, #tzLiveChat { position: fixed; bottom: 94px; z-index: 1000; }
  #tzFab { left: 12px; }
  #tzLiveChat { right: 12px; }
  .tz-fab-toggle, .tz-livechat__fab { width: 48px; height: 48px; }
  #in-flow { position: absolute; top: 2000px; }
</style>
</head>
<body class="tz-react-shell">
<form>
  <label>نام <input name="name"></label>
  <textarea name="message"></textarea>
  <button type="submit" id="send-btn">ارسال</button>
  <button type="button" id="in-flow">پایین</button>
</form>
<div id="mobile-navigation" class="mobile-nav" hidden>
  <a class="mobile-nav-link" href="#home">خانه</a>
</div>
<div id="tzFab" class="tz-fab-wrap tz-fab-wrap--start">
  <button type="button" class="tz-fab-toggle" id="tzFabToggle">پیام</button>
</div>
<div id="tzLiveChat" class="tz-livechat">
  <button type="button" class="tz-livechat__fab" id="tzLiveChatToggle">گفتگو</button>
  <section class="tz-livechat__panel" id="tzLiveChatPanel" hidden>پنل</section>
</div>
${pill}
<script src="${js}"></script>
</body>
</html>`;
}

function vis(page) {
  return page.evaluate(() => {
    const cssOf = (sel) => getComputedStyle(document.querySelector(sel)).visibility;
    return {
      fab: cssOf('#tzFab .tz-fab-toggle'),
      chat: cssOf('#tzLiveChat .tz-livechat__fab'),
      panel: cssOf('#tzLiveChatPanel'),
      chatBox: cssOf('#tzLiveChat'),
      occluded: document.body.classList.contains('tz-fab-occluded'),
    };
  });
}

const expectVisible = { fab: 'visible', chat: 'visible' };
const expectHidden = { fab: 'hidden', chat: 'hidden' };

function check(label, got, want) {
  const fails = [];
  for (const key of Object.keys(want)) {
    if (got[key] !== want[key]) fails.push(`${label} ${key}: got ${got[key]} want ${want[key]}`);
  }
  return fails;
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: 'new',
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const page = await browser.newPage();
await page.setCacheEnabled(false);
const failures = [];
const log = [];

for (const width of [360, 1280]) {
  const mobile = width <= 768;
  for (const plugin of [false, true]) {
    const tag = `${width}${plugin ? '+pill' : ''}`;
    await page.setViewport({ width, height: width === 360 ? 780 : 800, deviceScaleFactor: 1 });
    const htmlPath = path.join('/tmp', `tns100-fab-${width}-${plugin ? 'pill' : 'plain'}.html`);
    fs.writeFileSync(htmlPath, pageHtml(plugin));
    await page.goto(pathToFileURL(htmlPath).href, { waitUntil: 'load' });
    await page.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));

    let state = await vis(page);
    log.push({ tag, state: 'load', ...state });
    failures.push(...check(`${tag} load`, state, expectVisible));
    if (plugin && state.occluded) failures.push(`${tag} load: order pill marked the band occluded`);

    if (shot && width === 360 && plugin) {
      await page.screenshot({ path: shot });
    }

    await page.focus('input[name="name"]');
    await page.evaluate(() => new Promise((r) => requestAnimationFrame(r)));
    state = await vis(page);
    log.push({ tag, state: 'focus', ...state });
    failures.push(...check(`${tag} focus`, state, mobile ? expectHidden : expectVisible));

    await page.evaluate(() => {
      document.getElementById('tzLiveChatPanel').removeAttribute('hidden');
      document.querySelector('textarea').focus();
    });
    await page.evaluate(() => new Promise((r) => requestAnimationFrame(r)));
    state = await vis(page);
    log.push({ tag, state: 'panel-open', ...state });
    failures.push(...check(`${tag} panel`, state, {
      fab: mobile ? 'hidden' : 'visible',
      panel: 'visible',
      chatBox: 'visible',
    }));

    await page.evaluate(() => {
      document.activeElement && document.activeElement.blur();
      document.body.classList.remove('tz-field-focus');
      document.getElementById('tzLiveChatPanel').setAttribute('hidden', '');
      document.body.classList.add('nav-open');
      const menu = document.getElementById('mobile-navigation');
      menu.removeAttribute('hidden');
      menu.classList.add('open');
    });
    await page.evaluate(() => new Promise((r) => requestAnimationFrame(r)));
    state = await vis(page);
    log.push({ tag, state: 'drawer', ...state });
    failures.push(...check(`${tag} drawer`, state, mobile
      ? { fab: 'hidden', chatBox: 'hidden' }
      : { fab: 'visible', chatBox: 'visible' }));
  }
}

await page.setViewport({ width: 360, height: 780 });
const inflowPath = '/tmp/tns100-fab-inflow.html';
fs.writeFileSync(inflowPath, pageHtml(true));
await page.goto(pathToFileURL(inflowPath).href, { waitUntil: 'load' });
await page.evaluate(() => {
  document.getElementById('in-flow').style.top = '640px';
  if (typeof tzSyncFabOcclusion !== 'function') throw new Error('occlusion scan did not load');
  tzSyncFabOcclusion();
});
const inflow = await vis(page);
log.push({ tag: '360+pill', state: 'in-flow-band', ...inflow });
failures.push(...check('360 in-flow band', inflow, expectHidden));
if (!inflow.occluded) failures.push('360 in-flow band: occluded class missing');

await browser.close();
console.log(JSON.stringify({ failures, log }, null, 2));
if (failures.length) process.exit(1);
