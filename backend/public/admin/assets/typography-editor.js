/**
 * MIARADI Typography Component
 * Shared, reusable typography controls for every admin editor.
 * Contract: mount(container, { storageField, onChange, selector })
 * Stores per-field settings in the named hidden JSON input.
 */
(function (window, document) {
  'use strict';

  const GLOBAL = 'MIARADITypographyEditor';
  if (window[GLOBAL] && window[GLOBAL].version === '2.0.0') return;

  const DEFAULTS = Object.freeze({
    fontFamily: 'Inter',
    fontSize: '16',
    color: '#222431',
    bold: false,
    italic: false,
    underline: false,
    strike: false,
    align: 'left'
  });
  const FONTS = [
    ['Inter', 'Inter'],
    ['Open Sans', 'Open Sans'],
    ['Arial', 'Arial'],
    ['Georgia', 'Georgia'],
    ['Verdana', 'Verdana'],
    ['system-ui', 'Système']
  ];
  const SIZES = [12, 14, 16, 18, 20, 24, 28, 32, 40, 48, 56, 64];
  const ALIGNMENTS = [
    ['left', 'Gauche', '≡'],
    ['center', 'Centrer', '☰'],
    ['right', 'Droite', '≡'],
    ['justify', 'Justifier', '▤']
  ];
  const SKIP_TYPES = new Set(['hidden', 'color', 'file', 'submit', 'button', 'reset', 'checkbox', 'radio', 'password']);
  const SKIP_NAMES = new Set(['textStyles', 'csrf_token', '_csrf']);

  function parseStyles(raw) {
    try {
      const parsed = JSON.parse(raw || '{}');
      return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
    } catch (_) { return {}; }
  }

  function normalize(input) {
    const value = input && typeof input === 'object' ? input : {};
    const size = String(value.fontSize || DEFAULTS.fontSize);
    return {
      fontFamily: FONTS.some(item => item[0] === value.fontFamily) ? value.fontFamily : DEFAULTS.fontFamily,
      fontSize: SIZES.includes(Number(size)) ? size : DEFAULTS.fontSize,
      color: typeof value.color === 'string' && /^#[0-9a-f]{6}$/i.test(value.color) ? value.color : DEFAULTS.color,
      bold: value.bold === true,
      italic: value.italic === true,
      underline: value.underline === true,
      strike: value.strike === true,
      align: ['left', 'center', 'right', 'justify'].includes(value.align) ? value.align : DEFAULTS.align
    };
  }

  function injectStyles() {
    if (document.getElementById('miaradi-typography-v2-styles')) return;
    const style = document.createElement('style');
    style.id = 'miaradi-typography-v2-styles';
    style.textContent = `
      .miaradi-typo-field{position:relative;min-width:0}
      .miaradi-typo-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:4px;width:420px;max-width:100%;min-height:40px;margin:0 0 7px;padding:5px 7px;border:1px solid #dedfe5;border-radius:8px;background:transparent;box-shadow:none}
      .miaradi-typo-toolbar:focus-within,.miaradi-typo-field:hover>.miaradi-typo-toolbar{border-color:#b7b9c3}
      .miaradi-typo-toolbar select{width:auto;min-width:0;max-width:125px;height:29px;padding:3px 5px;border:1px solid transparent;border-radius:5px;background:transparent;color:inherit;font:inherit;font-size:12px}
      .miaradi-typo-toolbar input[type=color]{width:25px;height:25px;padding:1px;border:1px solid #dedfe5;border-radius:5px;background:transparent;cursor:pointer}
      .miaradi-typo-toolbar button{display:inline-flex;align-items:center;justify-content:center;min-width:27px;height:28px;padding:0 6px;border:1px solid transparent;border-radius:5px;background:transparent;color:inherit;font:600 13px/1 system-ui,sans-serif;cursor:pointer}
      .miaradi-typo-toolbar button:hover,.miaradi-typo-toolbar button[aria-pressed=true]{border-color:#ead0ca;background:#f8eeeb;color:#922d20}
      .miaradi-typo-toolbar button:focus-visible,.miaradi-typo-toolbar select:focus-visible,.miaradi-typo-toolbar input:focus-visible{outline:2px solid #922d20;outline-offset:2px}
      .miaradi-typo-toolbar .miaradi-typo-separator{width:1px;height:20px;margin:0 2px;background:#e5e5e9}
      @media(max-width:520px){.miaradi-typo-toolbar{width:100%;gap:3px;padding:5px}.miaradi-typo-toolbar select{max-width:105px}}
      @media(prefers-reduced-motion:reduce){.miaradi-typo-toolbar{transition:none}}
    `;
    document.head.appendChild(style);
  }

  function mount(root, options) {
    if (!root || typeof root.querySelectorAll !== 'function') {
      throw new TypeError('MIARADITypographyEditor.mount attend un formulaire ou un conteneur.');
    }
    injectStyles();
    const config = Object.assign({
      storageField: 'textStyles',
      onChange: null,
      selector: 'input:not([type]),input[type="text"],input[type="search"],input[type="url"],input[type="email"],textarea'
    }, options || {});
    const storage = root.querySelector('[name="' + config.storageField + '"]');
    const styles = parseStyles(storage ? storage.value : '{}');
    const mounted = new Map();

    function persist(key, field) {
      if (storage) storage.value = JSON.stringify(styles);
      const detail = { key, field, styles: Object.assign({}, styles) };
      if (typeof config.onChange === 'function') config.onChange(detail);
      root.dispatchEvent(new CustomEvent('miaradi:typography-change', { bubbles: true, detail }));
    }

    function apply(key, field) {
      if (!Object.prototype.hasOwnProperty.call(styles, key)) {
        field.style.removeProperty('font-family');
        field.style.removeProperty('font-size');
        field.style.removeProperty('color');
        field.style.removeProperty('font-weight');
        field.style.removeProperty('font-style');
        field.style.removeProperty('text-decoration');
        field.style.removeProperty('text-align');
        return;
      }
      const s = normalize(styles[key]);
      field.style.fontFamily = s.fontFamily === 'system-ui' ? 'system-ui, sans-serif' : s.fontFamily;
      field.style.fontSize = s.fontSize + 'px';
      field.style.color = s.color;
      field.style.fontWeight = s.bold ? '700' : '400';
      field.style.fontStyle = s.italic ? 'italic' : 'normal';
      field.style.textDecoration = [s.underline ? 'underline' : '', s.strike ? 'line-through' : ''].filter(Boolean).join(' ') || 'none';
      field.style.textAlign = s.align;
    }

    function createButton(toolbar, label, symbol, pressed, action, styleHint) {
      const button = document.createElement('button');
      button.type = 'button';
      button.textContent = symbol;
      button.title = label;
      button.setAttribute('aria-label', label);
      button.setAttribute('aria-pressed', String(Boolean(pressed)));
      if (styleHint) Object.assign(button.style, styleHint);
      button.addEventListener('click', action);
      toolbar.appendChild(button);
      return button;
    }

    function build(field) {
      if (!field.name || SKIP_NAMES.has(field.name) || SKIP_TYPES.has((field.type || '').toLowerCase()) ||
          field.tagName === 'SELECT' || field.readOnly || field.dataset.typoSkip !== undefined ||
          field.closest('[data-no-typography]') || mounted.has(field)) return;
      const key = field.name;
      const wrapper = document.createElement('div');
      wrapper.className = 'miaradi-typo-field';
      field.parentNode.insertBefore(wrapper, field);
      wrapper.appendChild(field);
      const toolbar = document.createElement('div');
      toolbar.className = 'miaradi-typo-toolbar';
      toolbar.setAttribute('role', 'toolbar');
      toolbar.setAttribute('aria-label', 'Typographie : ' + key.replace(/([A-Z])/g, ' $1'));
      let current = normalize(styles[key]);
      const buttons = [];

      function update(patch) {
        current = normalize(Object.assign({}, current, patch));
        styles[key] = current;
        sync();
        apply(key, field);
        persist(key, field);
      }
      function addSelect(label, items, value, callback) {
        const select = document.createElement('select');
        select.setAttribute('aria-label', label);
        select.title = label;
        items.forEach(([itemValue, text]) => {
          const option = document.createElement('option');
          option.value = itemValue;
          option.textContent = text;
          select.appendChild(option);
        });
        select.value = String(value);
        select.addEventListener('change', () => callback(select.value));
        toolbar.appendChild(select);
        return select;
      }
      const font = addSelect('Police', FONTS, current.fontFamily, fontFamily => update({ fontFamily }));
      const size = addSelect('Taille', SIZES.map(n => [String(n), n + ' px']), current.fontSize, fontSize => update({ fontSize }));
      const color = document.createElement('input');
      color.type = 'color';
      color.value = current.color;
      color.title = 'Couleur du texte';
      color.setAttribute('aria-label', 'Couleur du texte');
      color.addEventListener('input', () => update({ color: color.value }));
      toolbar.appendChild(color);
      const separator = document.createElement('span');
      separator.className = 'miaradi-typo-separator';
      separator.setAttribute('aria-hidden', 'true');
      toolbar.appendChild(separator);
      [
        ['Gras', 'B', 'bold', { fontWeight: '800' }],
        ['Italique', 'I', 'italic', { fontStyle: 'italic' }],
        ['Souligné', 'U', 'underline', { textDecoration: 'underline' }],
        ['Barré', 'S', 'strike', { textDecoration: 'line-through' }]
      ].forEach(([label, symbol, property, hint]) => {
        buttons.push({ button: createButton(toolbar, label, symbol, current[property], () => update({ [property]: !current[property] }), hint), property, toggle: true });
      });
      ALIGNMENTS.forEach(([align, label, symbol]) => {
        buttons.push({ button: createButton(toolbar, label, symbol, current.align === align, () => update({ align }), null), property: align, toggle: false });
      });
      function sync() {
        font.value = current.fontFamily;
        size.value = current.fontSize;
        color.value = current.color;
        buttons.forEach(({ button, property, toggle }) => {
          button.setAttribute('aria-pressed', String(toggle ? current[property] : current.align === property));
        });
      }
      wrapper.insertBefore(toolbar, field);
      mounted.set(field, { key, field, wrapper, toolbar });
      apply(key, field);
    }

    function refresh() {
      Array.from(root.querySelectorAll(config.selector)).forEach(build);
    }
    refresh();
    return {
      version: '2.0.0',
      getStyles() { return Object.assign({}, styles); },
      applyAll() { mounted.forEach(item => apply(item.key, item.field)); },
      refresh,
      destroy() {
        mounted.forEach(({ field, wrapper }) => {
          if (wrapper.parentNode) {
            wrapper.parentNode.insertBefore(field, wrapper);
            wrapper.remove();
          }
          field.removeAttribute('style');
        });
        mounted.clear();
      }
    };
  }

  window[GLOBAL] = Object.freeze({ version: '2.0.0', mount, normalize, defaults: DEFAULTS });
})(window, document);
