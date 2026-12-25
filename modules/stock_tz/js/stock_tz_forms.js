// Stock TZ form helpers (Stage 5 sweep, 2026-12-17).
//
// The purchase/assignments pages originally loaded
// js/check_stock_purchase_items_form*.js, which never existed in the
// repo, so Search/Add/Delete/"I'm finished" did nothing. These are
// plain-form stubs: selections are carried to the next step as
// item_no[] / order_no[] hidden fields, which is what the step
// controllers and GUIs already read.

function stock_tz_form(el) {
  if (!el) return document.forms[0];
  if (el.tagName && el.tagName.toLowerCase() === 'form') return el;
  if (el.form) return el.form;
  var node = el;
  while (node && !(node.tagName && node.tagName.toLowerCase() === 'form')) {
    node = node.parentNode;
  }
  return node || document.forms[0];
}

function stock_tz_selected_list(form) {
  // Step 2 collects supplier orders; step 1 / assignments collect
  // druglist items.
  return form.elements['selected_order_list[]'] ||
         form.elements['selected_item_list[]'] || null;
}

function item_add() {
  var form = document.forms[0];
  if (!form) return false;
  var source = form.elements['itemlist[]'];
  var target = stock_tz_selected_list(form);
  if (!source || !target) return false;
  for (var i = 0; i < source.options.length; i++) {
    var opt = source.options[i];
    if (!opt.selected) continue;
    var exists = false;
    for (var j = 0; j < target.options.length; j++) {
      if (target.options[j].value === opt.value) { exists = true; break; }
    }
    if (!exists) {
      target.options[target.options.length] = new Option(opt.text, opt.value);
    }
  }
  return false;
}

function item_delete() {
  var form = document.forms[0];
  if (!form) return false;
  var lists = [form.elements['selected_order_list[]'],
               form.elements['selected_item_list[]']];
  for (var k = 0; k < lists.length; k++) {
    var list = lists[k];
    if (!list) continue;
    for (var i = list.options.length - 1; i >= 0; i--) {
      if (list.options[i].selected) list.options[i] = null;
    }
  }
  return false;
}

function stock_tz_carry(form, listName, fieldName) {
  var list = form.elements[listName];
  if (!list) return;
  for (var i = 0; i < list.options.length; i++) {
    var hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = fieldName;
    hidden.value = list.options[i].value;
    form.appendChild(hidden);
  }
}

function submit_form(el, target, sid, mode) {
  var form = stock_tz_form(el);
  if (!form) return false;
  // Carry current selections so searching again or moving to the
  // next step does not lose them.
  stock_tz_carry(form, 'selected_item_list[]', 'item_no[]');
  stock_tz_carry(form, 'selected_order_list[]', 'order_no[]');
  var modeField = document.createElement('input');
  modeField.type = 'hidden';
  modeField.name = 'mode';
  modeField.value = mode || '';
  form.appendChild(modeField);
  form.method = 'post';
  form.action = target + (sid ? '?sid=' + encodeURIComponent(sid) : '');
  form.submit();
  return false;
}

// Receive-items radios call toggle_tr(); the row element does not
// exist in that GUI, so this only has to not throw.
function toggle_tr(myelem, show, id) {
  var row = document.getElementById(myelem);
  if (row) row.style.display = show ? '' : 'none';
  return false;
}
