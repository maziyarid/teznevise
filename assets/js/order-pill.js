/**
 * TNS-101: hide #mz-float-order-btn while a page control sits in its box.
 * The MU plugin is outside this theme. body.tz-field-focus is not toggled on main.
 */
(function () {
  var slot = null;

  function tzFixedAncestor(el) {
    var node = el;
    while (node && node !== document.body) {
      var pos = window.getComputedStyle(node).position;
      if (pos === 'fixed' || pos === 'sticky') return true;
      node = node.parentElement;
    }
    return false;
  }

  function tzSyncOrderPill() {
    var pill = document.getElementById('mz-float-order-btn');
    if (!pill) return;
    var shown = window.getComputedStyle(pill).display !== 'none';
    if (shown) {
      var rect = pill.getBoundingClientRect();
      if (rect.width >= 2 && rect.height >= 2) {
        slot = { top: rect.top, right: rect.right, bottom: rect.bottom, left: rect.left };
      }
    }
    if (!slot) return;
    var occluded = false;
    var nodes = document.querySelectorAll('input, select, textarea, button');
    for (var i = 0; i < nodes.length; i++) {
      var el = nodes[i];
      if (el.closest('#mz-float-order-btn, #mz-float-order-panel, #tzFab, #tzLiveChat, .bottom-nav, .mobile-nav, .site-header')) continue;
      if (el.type === 'hidden' || tzFixedAncestor(el)) continue;
      var style = window.getComputedStyle(el);
      if (style.display === 'none' || style.visibility === 'hidden') continue;
      var box = el.getBoundingClientRect();
      if (box.width < 8 || box.height < 8) continue;
      var overlapX = Math.min(slot.right, box.right) - Math.max(slot.left, box.left);
      var overlapY = Math.min(slot.bottom, box.bottom) - Math.max(slot.top, box.top);
      if (overlapX > 0 && overlapY > 0) {
        occluded = true;
        break;
      }
    }
    document.body.classList.toggle('tz-order-occluded', occluded);
  }

  window.tzSyncOrderPill = tzSyncOrderPill;

  var queued = false;
  function queue() {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(function () {
      queued = false;
      tzSyncOrderPill();
    });
  }

  document.addEventListener('scroll', queue, { passive: true });
  window.addEventListener('resize', queue);
  document.addEventListener('focusin', queue);
  document.addEventListener('focusout', queue);
  function boot() {
    tzSyncOrderPill();
    window.requestAnimationFrame(tzSyncOrderPill);
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
  window.addEventListener('load', tzSyncOrderPill);
})();
