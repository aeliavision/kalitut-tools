/* SPDX-License-Identifier: GPL-2.0-or-later */
(function () {
  'use strict';
  function add(parent, tag, value) { const el = document.createElement(tag); el.textContent = value; parent.appendChild(el); return el; }
  function init() {
    document.querySelectorAll('[data-kt-apt]').forEach(function (box) {
      const log = box.querySelector('[data-log]'), format = box.querySelector('[data-format]'), results = box.querySelector('[data-results]');
      box.querySelector('[data-analyze]').addEventListener('click', function () {
        const data = window.KaliTutAPT.diagnose(log.value, format.value); results.replaceChildren();
        if (data.status === 'empty') { add(results, 'p', 'Paste an APT error first.'); return; }
        add(results, 'p', data.status === 'matched' ? 'Possible causes (not a confirmed diagnosis):' : 'No known error matched. Check the complete error and consult the troubleshooting guides below.');
        data.matches.forEach(function (match) { const block = document.createElement('div'); block.className = 'kt-result'; add(block,'strong',match.title); add(block,'p',match.advice); results.appendChild(block); });
        add(results, 'p', data.formatHint);
      });
      box.querySelector('[data-clear]').addEventListener('click', function () { log.value = ''; format.value = 'unknown'; results.replaceChildren(); log.focus(); });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init); else init();
})();
