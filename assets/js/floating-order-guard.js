/**
 * Project: Teznevise WordPress Theme
 * Author: MAZ//ID (Maziyar)
 * Brand: MΛZ — https://github.com/maziyarid/M-Z
 * @package Teznevise
 *
 * TNS-107: capture-phase guard for the MU-plugin floating order form.
 * The production MU plugin is not in this repository. This file intercepts
 * #mz-float-order-form so the inline submit handler never runs.
 */
(function (root, factory) {
  var api = factory();
  if (typeof module === 'object' && module.exports) {
    module.exports = api;
  }
  if (root) {
    root.TezneviseFloatingOrderGuard = api;
  }
  if (root && root.document && typeof root.document.getElementById === 'function') {
    api.boot(root);
  }
})(typeof window !== 'undefined' ? window : typeof globalThis !== 'undefined' ? globalThis : this, function () {
  var PHONE_ERROR = 'شماره موبایل معتبر وارد کنید (مثلاً 09123456789).';
  var GENERIC_ERROR = 'خطایی رخ داد. لطفا دوباره تلاش کنید.';
  var NONCE_RE = /nonce\s*['"]\s*,\s*['"]([a-zA-Z0-9_-]+)['"]/;

  function toAsciiDigits(value) {
    return String(value == null ? '' : value)
      .replace(/[۰-۹]/g, function (digit) {
        return String(digit.charCodeAt(0) - 1776);
      })
      .replace(/[٠-٩]/g, function (digit) {
        return String(digit.charCodeAt(0) - 1632);
      });
  }

  function normalizeIranianMobile(value) {
    var digits = toAsciiDigits(value).replace(/[\s\-()]/g, '');
    var rest = digits;
    if (digits.indexOf('+98') === 0) {
      rest = digits.slice(3);
    } else if (digits.indexOf('0098') === 0) {
      rest = digits.slice(4);
    } else if (digits.indexOf('98') === 0 && (digits.length === 12 || digits.length === 13)) {
      rest = digits.slice(2);
    }
    if (rest.charAt(0) === '0') {
      rest = rest.slice(1);
    }
    if (/^9\d{9}$/.test(rest)) {
      return '0' + rest;
    }
    return rest.charAt(0) === '9' ? rest : digits;
  }

  function isValidIranianMobile(value) {
    return /^09\d{9}$/.test(normalizeIranianMobile(value));
  }

  function extractAjaxMessage(payload) {
    if (payload && typeof payload.data === 'string' && payload.data) {
      return payload.data;
    }
    if (payload && payload.data && typeof payload.data.message === 'string' && payload.data.message) {
      return payload.data.message;
    }
    if (payload && payload.data && typeof payload.data.error === 'string' && payload.data.error) {
      return payload.data.error;
    }
    return GENERIC_ERROR;
  }

  function extractNonce(source) {
    var text = '';
    var doc = null;
    var form = null;
    if (typeof source === 'string') {
      text = source;
    } else if (source && typeof source.scriptText === 'string') {
      text = source.scriptText;
    } else if (source && source.document) {
      doc = source.document;
      form = source.form || (doc.getElementById ? doc.getElementById('mz-float-order-form') : null);
    }

    if (form) {
      if (form.getAttribute) {
        var attr = form.getAttribute('data-nonce');
        if (attr) {
          return String(attr);
        }
      }
      if (form.querySelector) {
        var hidden = form.querySelector('input[name="nonce"], input[name="_wpnonce"], input[data-nonce]');
        if (hidden) {
          var hiddenVal = hidden.value || (hidden.getAttribute && hidden.getAttribute('data-nonce'));
          if (hiddenVal) {
            return String(hiddenVal);
          }
        }
      }
    }

    if (!text && doc && doc.querySelectorAll) {
      var scripts = doc.querySelectorAll('script');
      for (var i = 0; i < scripts.length; i++) {
        text += '\n' + String(scripts[i].textContent || scripts[i].innerText || '');
      }
    }

    var match = String(text).match(NONCE_RE);
    return match ? match[1] : '';
  }

  function setBusy(button, busy) {
    if (!button) {
      return;
    }
    button.disabled = Boolean(busy);
    if (busy) {
      if (button.setAttribute) {
        button.setAttribute('aria-busy', 'true');
      }
    } else if (button.removeAttribute) {
      button.removeAttribute('aria-busy');
    } else if (button.setAttribute) {
      button.setAttribute('aria-busy', 'false');
    }
  }

  function ajaxUrl(win) {
    if (win && win.TEZNEVISE_AJAX_URL) {
      return win.TEZNEVISE_AJAX_URL;
    }
    return '/wp-admin/admin-ajax.php';
  }

  function parsePayload(response) {
    var readText = response && typeof response.text === 'function'
      ? response.text()
      : Promise.resolve('');
    return Promise.resolve(readText).then(function (raw) {
      var parsed = null;
      if (raw) {
        try {
          parsed = JSON.parse(raw);
        } catch (err) {
          parsed = null;
        }
      }
      if (!parsed && response && typeof response.json === 'function' && !raw) {
        return response.json().catch(function () {
          return null;
        });
      }
      return parsed;
    }).catch(function () {
      if (response && typeof response.json === 'function') {
        return response.json().catch(function () {
          return null;
        });
      }
      return null;
    });
  }

  function bindFloatingOrderForm(env) {
    env = env || {};
    var doc = env.document;
    var win = env.window || env;
    if (!doc || typeof doc.getElementById !== 'function') {
      return null;
    }
    var form = doc.getElementById('mz-float-order-form');
    if (!form || form.getAttribute && form.getAttribute('data-tz-float-guard') === '1') {
      return form || null;
    }
    if (form.setAttribute) {
      form.setAttribute('data-tz-float-guard', '1');
    }
    var boundMsg = doc.getElementById('mz-float-order-msg');
    if (boundMsg && boundMsg.setAttribute) {
      if (!boundMsg.getAttribute || !boundMsg.getAttribute('role')) {
        boundMsg.setAttribute('role', 'status');
      }
      if (!boundMsg.getAttribute || !boundMsg.getAttribute('aria-live')) {
        boundMsg.setAttribute('aria-live', 'polite');
      }
    }

    var inFlight = false;
    var timeoutMs = env.timeoutMs || 20000;
    form.addEventListener('submit', function (event) {
      if (event && event.preventDefault) {
        event.preventDefault();
      }
      if (event && event.stopImmediatePropagation) {
        event.stopImmediatePropagation();
      }

      var msg = doc.getElementById('mz-float-order-msg');
      var button = form.querySelector ? form.querySelector('button[type="submit"]') : null;
      var phoneField = form.querySelector ? form.querySelector('[name="mz_phone"]') : null;
      var phoneValue = phoneField ? phoneField.value : '';
      var normalized = normalizeIranianMobile(phoneValue);

      if (!isValidIranianMobile(normalized)) {
        if (msg) {
          msg.textContent = PHONE_ERROR;
        }
        if (phoneField && phoneField.setAttribute) {
          phoneField.setAttribute('aria-invalid', 'true');
          phoneField.setAttribute('aria-describedby', 'mz-float-order-msg');
        }
        if (phoneField && typeof phoneField.focus === 'function') {
          phoneField.focus();
        }
        return;
      }
      if (phoneField && phoneField.removeAttribute) {
        phoneField.removeAttribute('aria-invalid');
      }

      if (inFlight) {
        return;
      }
      inFlight = true;
      setBusy(button, true);
      if (msg) {
        msg.textContent = 'در حال ارسال...';
      }

      var FormDataCtor = (win && win.FormData) || (typeof FormData !== 'undefined' ? FormData : null);
      var data = FormDataCtor ? new FormDataCtor(form) : null;
      if (data) {
        if (typeof data.set === 'function') {
          data.set('mz_phone', normalized);
          data.set('action', 'mz_floating_order');
          data.set('source_url', win && win.location ? win.location.href : '');
        } else {
          data.append('mz_phone', normalized);
          data.append('action', 'mz_floating_order');
          data.append('source_url', win && win.location ? win.location.href : '');
        }
        var nonce = extractNonce({ document: doc, form: form });
        if (nonce) {
          if (typeof data.set === 'function') {
            data.set('nonce', nonce);
          } else {
            data.append('nonce', nonce);
          }
        }
      }

      var fetchFn = (win && win.fetch) || (typeof fetch !== 'undefined' ? fetch : null);
      var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
      var timer = setTimeout(function () {
        if (controller) {
          controller.abort();
        }
      }, timeoutMs);
      var request = fetchFn
        ? fetchFn(ajaxUrl(win), {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            signal: controller ? controller.signal : undefined,
          })
        : Promise.reject(new Error('fetch unavailable'));

      Promise.resolve(request)
        .then(function (response) {
          return parsePayload(response).then(function (payload) {
            return { response: response, payload: payload };
          });
        })
        .then(function (result) {
          var payload = result.payload;
          if (payload && payload.success) {
            var okMessage = extractAjaxMessage(payload);
            if (okMessage === GENERIC_ERROR && payload.data && typeof payload.data.message === 'string') {
              okMessage = payload.data.message;
            }
            if (msg) {
              msg.textContent = okMessage === GENERIC_ERROR ? 'ثبت شد' : okMessage;
            }
            try {
              win.dataLayer = win.dataLayer || [];
              win.dataLayer.push({ event: 'floating_order_submit', form: 'floating_order' });
            } catch (err) {}
            if (typeof form.reset === 'function') {
              form.reset();
            }
            return;
          }
          if (msg) {
            msg.textContent = extractAjaxMessage(payload);
          }
        })
        .catch(function () {
          if (msg) {
            msg.textContent = GENERIC_ERROR;
          }
        })
        .then(function () {
          clearTimeout(timer);
          inFlight = false;
          setBusy(button, false);
        });
    }, true);

    return form;
  }

  function boot(win) {
    var runtime = win || (typeof window !== 'undefined' ? window : null);
    if (!runtime || !runtime.document) {
      return;
    }
    var start = function () {
      bindFloatingOrderForm({ document: runtime.document, window: runtime });
    };
    if (runtime.document.readyState === 'loading') {
      runtime.document.addEventListener('DOMContentLoaded', start);
    } else {
      start();
    }
  }

  return {
    normalizeIranianMobile: normalizeIranianMobile,
    isValidIranianMobile: isValidIranianMobile,
    extractAjaxMessage: extractAjaxMessage,
    extractNonce: extractNonce,
    bindFloatingOrderForm: bindFloatingOrderForm,
    boot: boot,
  };
});
