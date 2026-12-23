/**
 * P0: /inquiry/ and hero lead-form client phone normalization.
 *
 * Extracts the inline scripts from inc/frontend-compat.php and runs them
 * in headless Chrome against the same pattern= constraint as production.
 *
 * Run: NODE_PATH=/tmp/p0-npm/node_modules node tests/p0-inquiry-phone-normalize.mjs
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const php = fs.readFileSync(path.join(root, 'inc/frontend-compat.php'), 'utf8');
const chrome = process.env.CHROME_PATH || '/usr/bin/google-chrome-stable';

let failures = 0;
function assert(condition, message) {
  if (condition) {
    console.log(`PASS  ${message}`);
    return;
  }
  failures += 1;
  console.log(`FAIL  ${message}`);
}

function extractScripts(source) {
  const blocks = [];
  const re = /<script>\s*\(function\(\)\{[\s\S]*?\}\)\(\);\s*<\/script>/g;
  let match;
  while ((match = re.exec(source))) {
    if (match[0].includes('tzNormalizeIranMobile')) blocks.push(match[0]);
  }
  return blocks;
}

const scripts = extractScripts(php);
assert(scripts.length === 2, 'native lead form and hero form each ship a phone normalize script');
assert(php.includes('pattern="^(?:\\+98|0)?9\\d{9}$"'), 'HTML pattern attribute is unchanged');
assert(!php.includes('function teznevise_handle_lead') || php.includes("teznevise_iran_mobile( wp_unslash( $_POST['phone'] ) )"), 'server-side lead handler still uses teznevise_iran_mobile');

const nativeScript = scripts[0]
  .replace("<?php echo esc_js( $uid ); ?>", 'inquiry')
  .replace(/<\/?script>/g, '');
const heroScript = scripts[1]
  .replace("<?php echo esc_js( $uid ); ?>", 'service-1')
  .replace(/<\/?script>/g, '');

function pageHtml(kind) {
  const isHero = kind === 'hero';
  const uid = isHero ? 'hero-service-1' : 'inquiry';
  const formAttrs = isHero
    ? `data-tz-lead data-test="${uid}"`
    : `data-test="${uid}-form" data-tz-lead`;
  const phoneId = isHero ? 'tz-h-phone' : 'tz-phone';
  const script = isHero ? heroScript : nativeScript;
  return `<!doctype html>
<html lang="fa" dir="rtl">
<head><meta charset="utf-8"><title>phone</title></head>
<body>
<form id="lead" ${formAttrs} action="#" method="post">
  <input name="name" required value="Test User">
  <input id="${phoneId}" name="phone" type="tel" required autocomplete="tel" inputmode="tel" dir="ltr" placeholder="0912xxxxxxx" pattern="^(?:\\+98|0)?9\\d{9}$">
  <button type="submit" id="send">send</button>
</form>
<script>
${script}
</script>
</body>
</html>`;
}

const browser = await puppeteer.launch({
  executablePath: chrome,
  headless: 'new',
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});
const page = await browser.newPage();

async function load(kind) {
  await page.setContent(pageHtml(kind), { waitUntil: 'load' });
}

async function phoneValue() {
  return page.$eval('[name="phone"]', (el) => el.value);
}

async function typeIntoPhone(text) {
  await page.$eval('[name="phone"]', (el) => {
    el.value = '';
    el.dispatchEvent(new Event('input', { bubbles: true }));
  });
  await page.focus('[name="phone"]');
  await page.type('[name="phone"]', text, { delay: 0 });
}

async function validNow() {
  return page.$eval('[name="phone"]', (el) => el.checkValidity());
}

const typedCases = [
  ['Persian digits', '۰۹۱۲۳۴۵۶۷۸۹'],
  ['Arabic digits', '٠٩١٢٣٤٥٦٧٨٩'],
  ['Persian spaced', '۰۹۱۲ ۳۴۵ ۶۷۸۹'],
  ['Persian dashed', '۰۹۱۲-۳۴۵-۶۷۸۹'],
  ['bracketed ASCII', '(0912) 345-6789'],
  ['plus98 Persian', '+۹۸۹۱۲۳۴۵۶۷۸۹'],
  ['0098 ASCII', '00989123456789'],
  ['98 ASCII', '989123456789'],
  ['bare Persian 9', '۹۱۲۳۴۵۶۷۸۹'],
];

for (const kind of ['inquiry', 'hero']) {
  await load(kind);
  for (const [label, raw] of typedCases) {
    await typeIntoPhone(raw);
    const got = await phoneValue();
    const ok = await validNow();
    assert(got === '09123456789', `${kind} typed ${label} -> 09123456789 (got ${got})`);
    assert(ok === true, `${kind} typed ${label} passes pattern`);
  }

  await load(kind);
  await page.$eval('[name="phone"]', (el) => {
    el.value = '';
    el.dispatchEvent(new Event('input', { bubbles: true }));
  });
  await page.focus('[name="phone"]');
  await page.$eval('[name="phone"]', (el) => {
    const dt = new DataTransfer();
    dt.setData('text', '۰۹۱۲ ۳۴۵ ۶۷۸۹');
    el.dispatchEvent(new ClipboardEvent('paste', { bubbles: true, clipboardData: dt }));
    el.value = '۰۹۱۲ ۳۴۵ ۶۷۸۹';
  });
  await new Promise((r) => setTimeout(r, 20));
  assert((await phoneValue()) === '09123456789', `${kind} paste Persian spaced number normalizes`);

  await load(kind);
  await page.$eval('[name="phone"]', (el) => {
    el.value = '٠٩١٢٣٤٥٦٧٨٩';
  });
  await page.focus('[name="phone"]');
  await page.$eval('[name="phone"]', (el) => el.blur());
  assert((await phoneValue()) === '09123456789', `${kind} blur normalizes Arabic digits`);

  await load(kind);
  await page.$eval('[name="phone"]', (el) => {
    el.value = '+۹۸۹۱۲۳۴۵۶۷۸۹';
  });
  await page.evaluate(() => window.dispatchEvent(new Event('pageshow')));
  assert((await phoneValue()) === '09123456789', `${kind} pageshow restores and normalizes autofill-style value`);

  await load(kind);
  const submitted = await page.evaluate(async () => {
    const form = document.getElementById('lead');
    const phone = form.querySelector('[name="phone"]');
    phone.value = '۰۹۱۲۳۴۵۶۷۸۹';
    let submittedOk = false;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      submittedOk = phone.value === '09123456789' && phone.checkValidity();
    });
    form.querySelector('#send').dispatchEvent(new PointerEvent('pointerdown', { bubbles: true }));
    form.querySelector('#send').click();
    await new Promise((r) => setTimeout(r, 30));
    return { submittedOk, value: phone.value, valid: phone.checkValidity() };
  });
  assert(submitted.submittedOk === true, `${kind} programmatic .value then submit passes constraint validation`);
  assert(submitted.value === '09123456789', `${kind} programmatic submit writes 09123456789`);

  await load(kind);
  const invalidPath = await page.evaluate(async () => {
    const form = document.getElementById('lead');
    const phone = form.querySelector('[name="phone"]');
    phone.value = '(0912) 345-6789';
    let sawSubmit = false;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      sawSubmit = phone.value === '09123456789';
    });
    const before = phone.checkValidity();
    form.requestSubmit();
    await new Promise((r) => setTimeout(r, 40));
    return { before, sawSubmit, value: phone.value, after: phone.checkValidity() };
  });
  assert(invalidPath.before === false, `${kind} un-normalized bracketed value fails pattern before submit`);
  assert(invalidPath.after === true, `${kind} invalid handler rechecks after normalize`);
  assert(invalidPath.value === '09123456789', `${kind} invalid/submit path normalizes bracketed phone`);
}

await browser.close();

if (failures) {
  console.log(`\n${failures} failure(s)`);
  process.exit(1);
}
console.log('\ninquiry phone normalize checks passed');
