/**
 * TNS-107: floating order form guard — phone normalization, error text,
 * double-submit lock, and success POST contract.
 *
 * Run: node tests/tns-107-floating-order-guard.mjs
 */
import { createRequire } from 'node:module';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const guardPath = path.join(root, 'assets/js/floating-order-guard.js');

let failures = 0;
function assert(condition, message) {
  if (condition) {
    console.log(`PASS  ${message}`);
    return;
  }
  failures += 1;
  console.log(`FAIL  ${message}`);
}

let guard;
try {
  guard = require(guardPath);
} catch (err) {
  console.log(`FAIL  could not load ${guardPath}: ${err.message}`);
  process.exit(1);
}

assert(typeof guard.normalizeIranianMobile === 'function', 'exports normalizeIranianMobile');
assert(typeof guard.isValidIranianMobile === 'function', 'exports isValidIranianMobile');
assert(typeof guard.extractAjaxMessage === 'function', 'exports extractAjaxMessage');
assert(typeof guard.extractNonce === 'function', 'exports extractNonce');
assert(typeof guard.bindFloatingOrderForm === 'function', 'exports bindFloatingOrderForm');

assert(
  guard.normalizeIranianMobile('۰۹۱۲۳۴۵۶۷۸۹') === '09123456789',
  'Persian digits ۰۹۱۲۳۴۵۶۷۸۹ normalize to 09123456789'
);
assert(
  guard.normalizeIranianMobile('+98 912-345-6789') === '09123456789',
  '+98 912-345-6789 normalizes to 09123456789'
);
assert(
  guard.normalizeIranianMobile('٠٠٩٨٩١٢٣٤٥٦٧٨٩') === '09123456789',
  'Arabic-Indic 0098 prefix normalizes to 09123456789'
);
assert(
  guard.normalizeIranianMobile('989123456789') === '09123456789',
  '989... prefix normalizes to 09123456789'
);
assert(
  guard.normalizeIranianMobile('9123456789') === '09123456789',
  '10-digit mobile without leading 0 normalizes to 09123456789'
);
assert(
  guard.normalizeIranianMobile('+98 (0) 912-345-6789') === '09123456789',
  '+98 (0) mobile normalizes to 09123456789'
);
assert(guard.isValidIranianMobile('09123456789') === true, 'ASCII 09 mobile is valid');
assert(guard.isValidIranianMobile('۰۹۱۲۳۴۵۶۷۸۹') === true, 'Persian 09 mobile is valid after normalize');
assert(guard.isValidIranianMobile('9123456789') === true, 'mobile without leading 0 is valid after normalize');
assert(guard.isValidIranianMobile('12345') === false, 'short number is rejected');
assert(guard.isValidIranianMobile('08123456789') === false, 'non-09 prefix is rejected');
assert(guard.isValidIranianMobile('') === false, 'empty phone is rejected');

assert(
  guard.extractAjaxMessage({ success: false, data: { message: 'شماره نامعتبر است' } }) === 'شماره نامعتبر است',
  'object error uses data.message and never [object Object]'
);
assert(
  guard.extractAjaxMessage({ success: false, data: 'نام الزامی است' }) === 'نام الزامی است',
  'string error uses data string'
);
assert(
  guard.extractAjaxMessage({ success: false, data: { error: 'nonce failed' } }) === 'nonce failed',
  'object error falls back to data.error'
);
assert(
  guard.extractAjaxMessage({ success: false, data: { foo: 1 } }) === 'خطایی رخ داد. لطفا دوباره تلاش کنید.',
  'unknown object error uses Persian fallback'
);
assert(
  String(guard.extractAjaxMessage({ success: false, data: { message: 'x' } })).includes('[object Object]') === false,
  'extracted message is never [object Object]'
);

assert(
  guard.extractNonce({
    scriptText: "data.append('nonce','d338079b22');",
  }) === 'd338079b22',
  'nonce is extracted from inline MU-plugin script'
);

function createFakeForm(phoneValue) {
  const listeners = [];
  const fields = {
    mz_name: { name: 'mz_name', value: 'آزمایش' },
    mz_phone: {
      name: 'mz_phone',
      value: phoneValue,
      focused: false,
      attrs: {},
      setAttribute(name, value) {
        this.attrs[name] = String(value);
      },
      removeAttribute(name) {
        delete this.attrs[name];
      },
      getAttribute(name) {
        return Object.prototype.hasOwnProperty.call(this.attrs, name) ? this.attrs[name] : null;
      },
      focus() {
        this.focused = true;
      },
    },
    mz_field: { name: 'mz_field', value: 'برق' },
    mz_website: { name: 'mz_website', value: '' },
  };
  const button = {
    type: 'submit',
    disabled: false,
    attrs: {},
    setAttribute(name, value) {
      this.attrs[name] = String(value);
    },
    removeAttribute(name) {
      delete this.attrs[name];
    },
    getAttribute(name) {
      return Object.prototype.hasOwnProperty.call(this.attrs, name) ? this.attrs[name] : null;
    },
  };
  const msg = {
    textContent: '',
    attrs: {},
    setAttribute(name, value) {
      this.attrs[name] = String(value);
    },
    getAttribute(name) {
      return Object.prototype.hasOwnProperty.call(this.attrs, name) ? this.attrs[name] : null;
    },
  };
  const form = {
    id: 'mz-float-order-form',
    fields,
    resetCount: 0,
    addEventListener(type, handler, capture) {
      listeners.push({ type, handler, capture: Boolean(capture) });
    },
    querySelector(sel) {
      if (sel === 'button[type="submit"]') return button;
      if (sel === '[name="mz_phone"]') return fields.mz_phone;
      return null;
    },
    reset() {
      this.resetCount += 1;
    },
    dispatchSubmit() {
      const event = {
        defaultPrevented: false,
        immediateStopped: false,
        preventDefault() {
          this.defaultPrevented = true;
        },
        stopImmediatePropagation() {
          this.immediateStopped = true;
        },
      };
      const capture = listeners.filter((l) => l.type === 'submit' && l.capture);
      for (const l of capture) {
        l.handler(event);
        if (event.immediateStopped) break;
      }
      if (!event.immediateStopped) {
        for (const l of listeners.filter((x) => x.type === 'submit' && !x.capture)) {
          l.handler(event);
        }
      }
      return event;
    },
  };

  // Simulate the buggy MU-plugin bubble listener.
  form.addEventListener('submit', function muPluginSubmit() {
    form.muPluginRan = (form.muPluginRan || 0) + 1;
  });

  return { form, button, msg, fields, listeners };
}

function createEnv(formBundle, fetchImpl) {
  const posted = [];
  const dataLayer = [];
  const scripts = [
    {
      textContent: "data.append('nonce','d338079b22');",
    },
  ];
  const document = {
    readyState: 'complete',
    getElementById(id) {
      if (id === 'mz-float-order-form') return formBundle.form;
      if (id === 'mz-float-order-msg') return formBundle.msg;
      return null;
    },
    querySelectorAll(sel) {
      if (sel === 'script') return scripts;
      return [];
    },
    querySelector() {
      return null;
    },
  };
  const windowObj = {
    location: { href: 'https://teznevise.ir/thesis/' },
    dataLayer,
    FormData: class FakeFormData {
      constructor(form) {
        this.map = new Map();
        if (form && form.fields) {
          for (const field of Object.values(form.fields)) {
            this.map.set(field.name, field.value);
          }
        }
      }
      append(key, value) {
        this.map.set(key, value);
      }
      set(key, value) {
        this.map.set(key, value);
      }
      get(key) {
        return this.map.get(key);
      }
    },
    fetch: async (url, opts) => {
      posted.push({ url, opts, body: opts && opts.body });
      return fetchImpl(url, opts, posted.length);
    },
  };
  return { document, window: windowObj, posted, dataLayer };
}

// Missing form is a no-op.
{
  const env = {
    document: {
      readyState: 'complete',
      getElementById() {
        return null;
      },
      querySelectorAll() {
        return [];
      },
    },
    window: { location: { href: 'https://teznevise.ir/' } },
  };
  let threw = false;
  try {
    guard.bindFloatingOrderForm(env);
  } catch (err) {
    threw = true;
  }
  assert(threw === false, 'bind is a no-op when #mz-float-order-form is absent');
}

// Invalid phone is rejected without fetch.
{
  const bundle = createFakeForm('12345');
  const env = createEnv(bundle, async () => {
    throw new Error('fetch should not run for invalid phone');
  });
  guard.bindFloatingOrderForm(env);
  const event = bundle.form.dispatchSubmit();
  assert(event.defaultPrevented === true, 'invalid submit calls preventDefault');
  assert(event.immediateStopped === true, 'invalid submit calls stopImmediatePropagation');
  assert(bundle.form.muPluginRan === undefined, 'buggy MU-plugin submit listener never runs');
  assert(env.posted.length === 0, 'invalid phone does not POST');
  assert(
    bundle.msg.textContent === 'شماره موبایل معتبر وارد کنید (مثلاً 09123456789).',
    'invalid phone shows the Persian inline error'
  );
  assert(bundle.fields.mz_phone.focused === true, 'invalid phone focuses mz_phone');
  assert(bundle.fields.mz_phone.getAttribute('aria-invalid') === 'true', 'invalid phone sets aria-invalid');
  assert(bundle.msg.getAttribute('role') === 'status', 'message container gets role=status');
  assert(bundle.msg.getAttribute('aria-live') === 'polite', 'message container gets aria-live=polite');
}

// Capture listener is registered.
{
  const bundle = createFakeForm('09123456789');
  const env = createEnv(bundle, async () => ({
    ok: true,
    json: async () => ({ success: true, data: { message: 'ثبت شد' } }),
    text: async () => JSON.stringify({ success: true, data: { message: 'ثبت شد' } }),
  }));
  guard.bindFloatingOrderForm(env);
  const capture = bundle.listeners.find((l) => l.type === 'submit' && l.capture === true);
  assert(Boolean(capture), 'submit listener is registered in the capture phase');
}

// Success path posts normalized phone, nonce, action, source_url.
{
  const bundle = createFakeForm('۰۹۱۲۳۴۵۶۷۸۹');
  const env = createEnv(bundle, async () => ({
    ok: true,
    status: 200,
    json: async () => ({ success: true, data: { message: 'سفارش ثبت شد' } }),
    text: async () => JSON.stringify({ success: true, data: { message: 'سفارش ثبت شد' } }),
  }));
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 20));
  assert(env.posted.length === 1, 'valid Persian phone submits once');
  const body = env.posted[0] && env.posted[0].body;
  assert(body && body.get('mz_phone') === '09123456789', 'FormData sends normalized ASCII 09 phone');
  assert(body && body.get('action') === 'mz_floating_order', 'POST keeps action=mz_floating_order');
  assert(body && body.get('nonce') === 'd338079b22', 'POST sends extracted nonce');
  assert(body && body.get('source_url') === 'https://teznevise.ir/thesis/', 'POST sends source_url');
  assert(env.posted[0].opts.credentials === 'same-origin', 'POST uses credentials same-origin');
  assert(String(env.posted[0].url).includes('admin-ajax.php'), 'POST targets admin-ajax.php');
  assert(bundle.msg.textContent === 'سفارش ثبت شد', 'success writes the server message');
  assert(
    env.dataLayer.some((row) => row.event === 'floating_order_submit' && row.form === 'floating_order'),
    'success pushes floating_order_submit to dataLayer'
  );
  assert(bundle.button.disabled === false, 'submit button is re-enabled after success');
}

// Object error path never renders [object Object].
{
  const bundle = createFakeForm('09123456789');
  const env = createEnv(bundle, async () => ({
    ok: true,
    status: 200,
    json: async () => ({ success: false, data: { message: 'این شماره قبلا ثبت شده' } }),
    text: async () => JSON.stringify({ success: false, data: { message: 'این شماره قبلا ثبت شده' } }),
  }));
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 20));
  assert(bundle.msg.textContent === 'این شماره قبلا ثبت شده', 'object error message is shown as text');
  assert(bundle.msg.textContent.includes('[object Object]') === false, 'object error is not [object Object]');
}

// String error path.
{
  const bundle = createFakeForm('09123456789');
  const env = createEnv(bundle, async () => ({
    ok: true,
    status: 200,
    json: async () => ({ success: false, data: 'نام را وارد کنید' }),
    text: async () => JSON.stringify({ success: false, data: 'نام را وارد کنید' }),
  }));
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 20));
  assert(bundle.msg.textContent === 'نام را وارد کنید', 'string error message is shown');
}

// Non-JSON / HTTP error is handled.
{
  const bundle = createFakeForm('09123456789');
  const env = createEnv(bundle, async () => ({
    ok: false,
    status: 500,
    json: async () => {
      throw new Error('not json');
    },
    text: async () => '<html>error</html>',
  }));
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 20));
  assert(
    bundle.msg.textContent === 'خطایی رخ داد. لطفا دوباره تلاش کنید.',
    'non-JSON HTTP error uses the Persian fallback'
  );
}

// Double-submit is blocked while in flight.
{
  const bundle = createFakeForm('09123456789');
  let release;
  const pending = new Promise((resolve) => {
    release = resolve;
  });
  const env = createEnv(bundle, async () => {
    await pending;
    return {
      ok: true,
      status: 200,
      json: async () => ({ success: true, data: { message: 'ثبت شد' } }),
      text: async () => JSON.stringify({ success: true, data: { message: 'ثبت شد' } }),
    };
  });
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 10));
  assert(bundle.button.disabled === true, 'submit button is disabled while in flight');
  assert(bundle.button.getAttribute('aria-busy') === 'true', 'submit button sets aria-busy while in flight');
  bundle.form.dispatchSubmit();
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 10));
  assert(env.posted.length === 1, 'extra clicks while in flight do not POST again');
  release();
  await new Promise((r) => setTimeout(r, 20));
  assert(bundle.button.disabled === false, 'submit button is re-enabled in finally');
  assert(bundle.button.getAttribute('aria-busy') !== 'true', 'aria-busy is cleared after the request');
}

// Stalled fetch times out, shows the generic error, and unlocks the button.
{
  const bundle = createFakeForm('09123456789');
  const env = createEnv(bundle, (url, opts) => new Promise((resolve, reject) => {
    if (opts && opts.signal) {
      opts.signal.addEventListener('abort', () => {
        const err = new Error('aborted');
        err.name = 'AbortError';
        reject(err);
      });
    }
  }));
  env.timeoutMs = 30;
  guard.bindFloatingOrderForm(env);
  bundle.form.dispatchSubmit();
  await new Promise((r) => setTimeout(r, 80));
  assert(env.posted.length === 1, 'stalled request still starts one POST');
  assert(
    bundle.msg.textContent === 'خطایی رخ داد. لطفا دوباره تلاش کنید.',
    'stalled request shows the Persian fallback after timeout'
  );
  assert(bundle.button.disabled === false, 'submit button unlocks after timeout');
}

if (failures) {
  console.log(`\n${failures} failure(s)`);
  process.exit(1);
}
console.log('\nfloating-order guard checks passed');
