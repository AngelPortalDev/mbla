(function () {
  'use strict';

  var form = document.getElementById('enrolForm');
  if (!form) { return; }
  var current = null;

  // Keep the original selects as the source of truth for FormData and validation.
  form.querySelectorAll('select').forEach(function (select) {
    var wrapper = document.createElement('div');
    wrapper.className = 'zf-select';
    select.before(wrapper);
    wrapper.appendChild(select);

    var label = select.getAttribute('aria-label') ||
      (select.labels.length ? select.labels[0].textContent.replace('*', '').trim() : select.name);
    var trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'zf-select-trigger';
    trigger.setAttribute('aria-label', label);
    trigger.setAttribute('aria-haspopup', 'dialog');
    trigger.setAttribute('aria-expanded', 'false');
    wrapper.appendChild(trigger);

    var panel = document.createElement('div');
    panel.className = 'zf-select-panel';
    panel.id = select.id + '-panel';
    panel.hidden = true;
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', label);
    trigger.setAttribute('aria-controls', panel.id);

    var search = document.createElement('input');
    search.type = 'search';
    search.className = 'zf-select-search';
    search.placeholder = 'Search options...';
    search.autocomplete = 'off';
    search.setAttribute('aria-label', 'Search ' + label);
    search.setAttribute('role', 'combobox');
    search.setAttribute('aria-autocomplete', 'list');
    search.setAttribute('aria-expanded', 'true');
    var list = document.createElement('div');
    list.className = 'zf-select-options';
    list.id = select.id + '-options';
    list.setAttribute('role', 'listbox');
    list.setAttribute('aria-label', label);
    search.setAttribute('aria-controls', list.id);
    var empty = document.createElement('p');
    empty.className = 'zf-select-empty';
    empty.textContent = 'No results found.';
    empty.setAttribute('role', 'status');
    panel.append(search, list, empty);
    document.body.appendChild(panel);

    var visible = [];
    var active = -1;
    function activate(index, scroll) {
      active = index;
      visible.forEach(function (item, i) { item.node.classList.toggle('is-active', i === active); });
      if (visible[active]) {
        search.setAttribute('aria-activedescendant', visible[active].node.id);
        if (scroll) { visible[active].node.scrollIntoView({ block: 'nearest' }); }
      } else { search.removeAttribute('aria-activedescendant'); }
    }
    function choose(index) {
      var item = visible[index];
      if (!item || item.option.disabled) { return; }
      // Use the option index because country calling codes can share values.
      select.selectedIndex = item.index;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      close(true);
    }
    function render() {
      var query = search.value.trim().toLocaleLowerCase();
      list.replaceChildren();
      visible = [];
      Array.from(select.options).forEach(function (option, index) {
        if (option.hidden || !option.textContent.toLocaleLowerCase().includes(query)) { return; }
        var node = document.createElement('div');
        node.className = 'zf-select-option';
        node.id = select.id + '-option-' + index;
        node.setAttribute('role', 'option');
        node.setAttribute('aria-selected', String(index === select.selectedIndex));
        node.setAttribute('aria-disabled', String(option.disabled));
        node.textContent = option.textContent;
        var itemIndex = visible.length;
        node.addEventListener('click', function () { choose(itemIndex); });
        visible.push({ node: node, option: option, index: index });
        list.appendChild(node);
      });
      empty.hidden = visible.length !== 0;
      var selected = visible.findIndex(function (item) { return item.index === select.selectedIndex && !item.option.disabled; });
      activate(selected >= 0 ? selected : visible.findIndex(function (item) { return !item.option.disabled; }), false);
      list.scrollTop = 0;
    }
    function position() {
      var rect = trigger.getBoundingClientRect();
      var viewport = window.visualViewport;
      var left = viewport ? viewport.offsetLeft : 0;
      var top = viewport ? viewport.offsetTop : 0;
      var width = viewport ? viewport.width : window.innerWidth;
      var height = viewport ? viewport.height : window.innerHeight;
      var panelWidth = Math.min(Math.max(rect.width, 280), width - 24);
      var anchorBottom = Math.max(top + 12, Math.min(rect.bottom, top + height - 12));
      var anchorTop = Math.max(top + 12, Math.min(rect.top, top + height - 12));
      var below = top + height - anchorBottom - 16;
      var above = anchorTop - top - 16;
      var upwards = below < 220 && above > below;
      panel.style.width = panelWidth + 'px';
      panel.style.left = Math.max(left + 12, Math.min(rect.left, left + width - panelWidth - 12)) + 'px';
      panel.style.maxHeight = Math.max(0, Math.min(340, upwards ? above : below)) + 'px';
      panel.style.top = (upwards ? Math.max(top + 12, anchorTop - panel.getBoundingClientRect().height - 4) : anchorBottom + 4) + 'px';
    }
    function sync() {
      var option = select.options[select.selectedIndex];
      trigger.textContent = option ? option.textContent : 'Select an option';
      trigger.title = trigger.textContent;
      trigger.disabled = select.disabled;
      var cell = select.closest('.zf-cell');
      trigger.setAttribute('aria-invalid', String(!!cell && cell.classList.contains('has-error')));
      if (cell && cell.dataset.req === '1') { search.setAttribute('aria-required', 'true'); }
    }
    function close(focus) {
      panel.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
      if (current && current.panel === panel) { current = null; }
      if (focus) { trigger.focus({ preventScroll: true }); }
    }
    function open() {
      if (select.disabled) { return; }
      if (current) { current.close(false); }
      search.value = '';
      render();
      panel.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      current = { panel: panel, wrapper: wrapper, close: close, position: position };
      position();
      search.focus({ preventScroll: true });
      if (visible[active]) { list.scrollTop = visible[active].node.offsetTop - list.offsetTop; }
    }
    trigger.addEventListener('click', function () { if (panel.hidden) { open(); } else { close(false); } });
    trigger.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') { event.preventDefault(); open(); }
    });
    search.addEventListener('input', function () { render(); position(); });
    panel.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { event.preventDefault(); close(true); }
      if (event.key === 'Tab') {
        // Return to the trigger so the browser tabs to the adjacent form field.
        close(true);
      }
      if (event.key === 'Enter') { event.preventDefault(); choose(active); }
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        var step = event.key === 'ArrowDown' ? 1 : -1;
        var next = active + step;
        while (visible[next] && visible[next].option.disabled) { next += step; }
        if (visible[next]) { activate(next, true); }
      }
    });
    select.addEventListener('change', sync);
    form.addEventListener('reset', function () { close(false); setTimeout(sync, 0); });
    if (select.labels) {
      Array.from(select.labels).forEach(function (element) {
        element.addEventListener('click', function (event) { event.preventDefault(); trigger.focus(); });
      });
    }
    var cell = select.closest('.zf-cell');
    if (cell) { new MutationObserver(sync).observe(cell, { attributes: true, attributeFilter: ['class'] }); }
    new MutationObserver(sync).observe(select, { attributes: true, attributeFilter: ['disabled'] });
    sync();
    select.classList.add('zf-select-native');
  });

  document.addEventListener('pointerdown', function (event) {
    if (current && !current.panel.contains(event.target) && !current.wrapper.contains(event.target)) { current.close(false); }
  });
  document.addEventListener('focusin', function (event) {
    if (current && !current.panel.contains(event.target) && !current.wrapper.contains(event.target)) { current.close(false); }
  });
  window.addEventListener('resize', function () { if (current) { current.position(); } });
  window.addEventListener('scroll', function () { if (current) { current.position(); } }, true);
  if (window.visualViewport) {
    window.visualViewport.addEventListener('resize', function () { if (current) { current.position(); } });
    window.visualViewport.addEventListener('scroll', function () { if (current) { current.position(); } });
  }
}());
