/**
 * TNS-101: the order-pill override must be in the runtime list production
 * concatenates, and the geometry must hold on the live pages with that
 * file appended to the live v2 runtime CSS (the way the builder delivers it).
 *
 * Run:
 *   NODE_PATH=/tmp/tns101-node/node_modules node tests/tns-101-order-pill.mjs
 */
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright-core');

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const chrome = process.env.CHROME_PATH || '/usr/local/bin/google-chrome';
const shotDir = process.env.TNS101_SHOT_DIR || '/opt/cursor/artifacts/tns-101';
const overrideCss = fs.readFileSync(path.join(root, 'assets/css/hotfix-211.css'), 'utf8');
const overrideJs = path.join(root, 'assets/js/order-pill.js');

const DEPLOYED = [
  'assets/css/v2-foundation.css',
  'assets/css/blog.css',
  'assets/css/page-extras.css',
  'assets/css/wp-compat.css',
  'assets/css/v2-compat.css',
  'assets/css/v2-responsive.css',
  'assets/css/hotfix-211.css',
];

const pages = [
  ['home', 'https://teznevise.ir/'],
  ['inquiry', 'https://teznevise.ir/inquiry/'],
  ['contact', 'https://teznevise.ir/contact-us/'],
];
const widths = [360, 390, 1280];

function fail(failures, msg) {
  failures.push(msg);
}

function deployedManifest(php) {
  const start = php.indexOf('$deployed = array(');
  const end = php.indexOf('$legacy = array(');
  if (start < 0 || end < start) return '';
  return php.slice(start, end);
}

function overlapArea(a, b) {
  if (!a || !b || a.width < 1 || a.height < 1 || b.width < 1 || b.height < 1) return 0;
  const x = Math.max(0, Math.min(a.right, b.right) - Math.max(a.left, b.left));
  const y = Math.max(0, Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top));
  return Math.round(x * y);
}

const failures = [];
const perf = fs.readFileSync(path.join(root, 'inc/perf.php'), 'utf8');
const manifest = deployedManifest(perf);
let previous = -1;
for (const rel of DEPLOYED) {
  const at = manifest.indexOf(`'${rel}'`);
  if (at < 0) fail(failures, `deployed runtime list is missing ${rel}`);
  if (at >= 0 && at < previous) fail(failures, `${rel} is out of order in the deployed runtime list`);
  if (at >= 0) previous = at;
}
if (!manifest.includes('hotfix-211.css') || manifest.indexOf('hotfix-211.css') < manifest.indexOf('v2-responsive.css')) {
  fail(failures, 'hotfix-211.css must follow v2-responsive.css in the deployed runtime list');
}
const functionsPhp = fs.readFileSync(path.join(root, 'functions.php'), 'utf8');
if (!functionsPhp.includes('assets/js/order-pill.js')) {
  fail(failures, 'functions.php does not enqueue assets/js/order-pill.js');
}

fs.mkdirSync(shotDir, { recursive: true });
const browser = await chromium.launch({
  executablePath: chrome,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const context = await browser.newContext();
let runtimeHits = 0;
await context.route('**/*teznevise-cache/runtime-*.css*', async (route) => {
  const response = await route.fetch();
  const css = await response.text();
  if (!css.includes('/* assets/css/v2-foundation.css */') || !css.includes('/* assets/css/v2-responsive.css */')) {
    fail(failures, 'live runtime CSS is not the deployed v2 bundle');
  }
  if (css.includes('/* assets/css/hotfix-211.css */')) {
    fail(failures, 'live runtime already contains hotfix-211; the delivery check would be a false pass');
  }
  runtimeHits += 1;
  await route.fulfill({
    status: 200,
    contentType: 'text/css; charset=UTF-8',
    body: `${css}\n/* assets/css/hotfix-211.css */\n${overrideCss}`,
  });
});

const tab = await context.newPage();
const log = [];

async function measure(page) {
  return page.evaluate(() => {
    const box = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return null;
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      return {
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
    const controls = [];
    document.querySelectorAll('main input, main select, main textarea, main button').forEach((el) => {
      const s = getComputedStyle(el);
      const r = el.getBoundingClientRect();
      if (s.display === 'none' || s.visibility === 'hidden' || r.width < 8 || r.height < 8) return;
      if (r.bottom < 0 || r.top > window.innerHeight) return;
      if (el.closest('#mz-float-order-panel, #tzLiveChat, #tzFab, .bottom-nav')) return;
      controls.push({
        id: el.id || el.name || el.tagName,
        top: Math.round(r.top),
        right: Math.round(r.right),
        bottom: Math.round(r.bottom),
        left: Math.round(r.left),
        width: Math.round(r.width),
        height: Math.round(r.height),
      });
    });
    const links = [];
    document.querySelectorAll('a.reason-item, a.inq-msg, a.hero-order-button, a.btn-tz').forEach((el) => {
      const r = el.getBoundingClientRect();
      const s = getComputedStyle(el);
      if (s.display === 'none' || r.width < 8 || r.height < 8) return;
      if (r.bottom < 0 || r.top > window.innerHeight) return;
      links.push({
        id: el.className.toString().slice(0, 40),
        top: Math.round(r.top),
        right: Math.round(r.right),
        bottom: Math.round(r.bottom),
        left: Math.round(r.left),
        width: Math.round(r.width),
        height: Math.round(r.height),
      });
    });
    const delivered = [...document.styleSheets].some((sheet) => {
      let text = '';
      try {
        text = [...sheet.cssRules].map((rule) => rule.cssText).join('\n');
      } catch (err) {
        return false;
      }
      return text.includes('#145d4a') && text.includes('#mz-float-order-btn');
    });
    return {
      pill: box('#mz-float-order-btn'),
      panel: box('#mz-float-order-panel'),
      nav: box('.bottom-nav'),
      chat: box('#tzLiveChatToggle'),
      chatPanel: box('#tzLiveChatPanel'),
      fab: box('#tzFabToggle'),
      controls,
      links,
      delivered,
      occluded: document.body.classList.contains('tz-order-occluded'),
    };
  });
}

for (const width of widths) {
  const height = width === 1280 ? 800 : width === 390 ? 844 : 780;
  await tab.setViewportSize({ width, height });
  for (const [name, url] of pages) {
    await tab.goto(url, { waitUntil: 'domcontentloaded', timeout: 45000 });
    await tab.addScriptTag({ path: overrideJs });
    await tab.evaluate(() => {
      if (typeof tzSyncOrderPill === 'function') tzSyncOrderPill();
    });
    const m = await measure(tab);
    const navOverlap = overlapArea(m.pill, m.nav);
    const chatOverlap = overlapArea(m.pill, m.chat);
    const fabOverlap = overlapArea(m.pill, m.fab);
    const controlOverlap = m.controls.reduce((sum, c) => sum + overlapArea(m.pill, c), 0);
    const linkOverlap = m.links.map((link) => ({ id: link.id, area: overlapArea(m.pill, link) }));
    log.push({
      width,
      name,
      bottom: m.pill && m.pill.bottomCss,
      z: m.pill && m.pill.z,
      display: m.pill && m.pill.display,
      background: m.pill && m.pill.background,
      delivered: m.delivered,
      occluded: m.occluded,
      navOverlap,
      chatOverlap,
      fabOverlap,
      controlOverlap,
      linkOverlap,
    });
    await tab.screenshot({ path: path.join(shotDir, `live-${width}-${name}.png`) });
    if (!m.pill) fail(failures, `${width} ${name}: live page has no #mz-float-order-btn`);
    if (!m.delivered) fail(failures, `${width} ${name}: hotfix-211 did not arrive inside the runtime stylesheet`);
    if (navOverlap !== 0) fail(failures, `${width} ${name}: pill overlaps .bottom-nav by ${navOverlap}px²`);
    if (chatOverlap !== 0) fail(failures, `${width} ${name}: pill overlaps the chat launcher by ${chatOverlap}px²`);
    if (fabOverlap !== 0) fail(failures, `${width} ${name}: pill overlaps the messenger by ${fabOverlap}px²`);
    if (controlOverlap !== 0) fail(failures, `${width} ${name}: pill overlaps form controls by ${controlOverlap}px²`);
    const mobile = width <= 768;
    if (m.pill && m.pill.display !== 'none') {
      if (m.pill.z !== '1000') fail(failures, `${width} ${name}: pill z-index ${m.pill.z}`);
      if (mobile && !String(m.pill.bottomCss).startsWith('88px')) fail(failures, `${width} ${name}: pill bottom ${m.pill.bottomCss}`);
      if (!mobile && m.pill.bottomCss !== '108px') fail(failures, `${width} ${name}: pill bottom ${m.pill.bottomCss}`);
      if (mobile && m.pill.background !== 'rgb(20, 93, 74)') fail(failures, `${width} ${name}: pill background ${m.pill.background}`);
    } else if (!m.occluded) {
      fail(failures, `${width} ${name}: pill is hidden without tz-order-occluded`);
    }
  }
}

await tab.setViewportSize({ width: 360, height: 780 });
await tab.goto('https://teznevise.ir/inquiry/', { waitUntil: 'domcontentloaded', timeout: 45000 });
await tab.addScriptTag({ path: overrideJs });
await tab.evaluate(() => document.body.classList.add('nav-open'));
let state = await measure(tab);
log.push({ state: 'nav-open', display: state.pill && state.pill.display, panel: state.panel && state.panel.display });
if (!state.pill || state.pill.display !== 'none' || !state.panel || state.panel.display !== 'none') {
  fail(failures, `nav-open did not hide the pill and panel (${state.pill && state.pill.display})`);
}

await tab.goto('https://teznevise.ir/', { waitUntil: 'domcontentloaded', timeout: 45000 });
await tab.addScriptTag({ path: overrideJs });
await tab.evaluate(() => { if (typeof tzSyncOrderPill === 'function') tzSyncOrderPill(); });
const beforeOpen = await measure(tab);
const toggle = tab.locator('#tzLiveChatToggle');
if (await toggle.count()) {
  await toggle.click();
  await tab.waitForTimeout(300);
}
const opened = await measure(tab);
const openOverlap = overlapArea(opened.pill, opened.chatPanel);
log.push({
  state: 'chat-panel-open',
  width: 360,
  panelDisplay: opened.chatPanel && opened.chatPanel.display,
  pillDisplay: opened.pill && opened.pill.display,
  openOverlap,
  launcherBefore: overlapArea(beforeOpen.pill, beforeOpen.chat),
});
if (!opened.chatPanel || opened.chatPanel.display === 'none') {
  fail(failures, 'opening the live chat did not show #tzLiveChatPanel');
}

await tab.setViewportSize({ width: 1280, height: 800 });
await tab.goto('https://teznevise.ir/', { waitUntil: 'domcontentloaded', timeout: 45000 });
await tab.addScriptTag({ path: overrideJs });
await tab.locator('#tzLiveChatToggle').click();
await tab.waitForTimeout(300);
const desktopOpen = await measure(tab);
log.push({
  state: 'chat-panel-open',
  width: 1280,
  panelDisplay: desktopOpen.chatPanel && desktopOpen.chatPanel.display,
  pillDisplay: desktopOpen.pill && desktopOpen.pill.display,
  openOverlap: overlapArea(desktopOpen.pill, desktopOpen.chatPanel),
  launcherOverlap: overlapArea(desktopOpen.pill, desktopOpen.chat),
});

await browser.close();
if (runtimeHits < 1) fail(failures, 'the live runtime stylesheet was never requested');

const summary = { failures, runtimeHits, log };
fs.writeFileSync(path.join(shotDir, 'overlap-report.json'), JSON.stringify(summary, null, 2));
console.log(JSON.stringify(summary, null, 2));
if (failures.length) process.exit(1);
