/**
 * MIARADI — composant typographique partagé pour l’administration.
 *
 * Utilisation :
 *   <script src="assets/typography-editor.js" defer></script>
 *   <input type="hidden" name="textStyles" value="{}">
 *   <script>
 *     MIARADITypographyEditor.mount(document.querySelector('#content-form'), {
 *       storageField: 'textStyles',
 *       onChange: () => { /* activer le bouton Enregistrer */ }
 *     });
 *   </script>
 *
 * Le composant ne sauvegarde pas lui-même côté serveur : il met à jour le champ
 * JSON indiqué, qui doit être envoyé avec les autres champs par la page hôte.
 */
(function (window, document) {
  'use strict';

  if (window.MIARADITypographyEditor) return;

  const DEFAULT_STYLE = Object.freeze({
    fontFamily: 'Open Sans',
    fontSize: '16',
    color: '#222431',
    bold: false,
    italic: false,
    underline: false,
    strike: false,
    align: 'left',
    letterSpacing: 'normal'
  });

  const FONTS = [
    ['Open Sans', 'Open Sans'],
    ['Inter', 'Inter'],
    ['Arial', 'Arial'],
    ['Georgia', 'Georgia'],
    ['Verdana', 'Verdana'],
    ['system-ui', 'Police système']
  ];
  const SIZES = [12, 14, 16, 18, 20, 24, 28, 32, 40, 48, 58, 64];
  const SKIP_NAMES = new Set(['textStyles']);
  const SKIP_TYPES = new Set(['hidden', 'color', 'file', 'submit', 'button', 'reset', 'checkbox', 'radio']);

  function normalize(style) {
    const value = style && typeof style === 'object' ? style : {};
    const size = String(value.fontSize || DEFAULT_STYLE.fontSize);
    return {
      fontFamily: FONTS.some(([font]) => font === value.fontFamily) ? value.fontFamily : DEFAULT_STYLE.fontFamily,
      fontSize: SIZES.includes(Number(size)) ? size : DEFAULT_STYLE.fontSize,
      color: /^#[0-9a-f]{6}$/i.test(value.color || '') ? value.color : DEFAULT_STYLE.color,
      bold: Boolean(value.bold),
      italic: Boolean(value.italic),
      underline: Boolean(value.underline),
      strike: Boolean(value.strike),
      align: ['left', 'center', 'right', 'justify'].includes(value.align) ? value.align : DEFAULT_STYLE.align,
      letterSpacing: value.letterSpacing === 'normal' ? 'normal' : DEFAULT_STYLE.letterSpacing
    };
  }

  function addStyles() {
    if (document.getElementById('miaradi-typography-editor-styles')) return;
    const style = document.createElement('style');
    style.id = 'miaradi-typography-editor-styles';
    style.textContent = `
      .miaradi-typo-field{position:relative;min-width:0}
      .miaradi-typo-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:5px;width:420px;max-width:100%;min-height:40px;padding:5px 8px;margin:0 0 7px;border:1px solid #dedfe5;border-radius:9px;background:transparent;box-shadow:none;opacity:.92;transition:border-color .15s ease,opacity .15s ease}
      .miaradi-typo-toolbar:focus-within,.miaradi-typo-field:hover .miaradi-typo-toolbar{border-color:#b9bbc5;opacity:1}
      .miaradi-typo-toolbar select{width:auto;max-width:125px;min-width:0;height:29px;padding:3px 6px;border:1px solid transparent;border-radius:5px;background:transparent;color:inherit;font:inherit;font-size:12px}
      .miaradi-typo-toolbar input[type=color]{width:24px;height:24px;padding:0;border:0;border-radius:3px;background:transparent;cursor:pointer}
      .miaradi-typo-toolbar button{display:inline-flex;align-items:center;justify-content:center;min-width:25px;height:28px;padding:0 6px;border:1px solid transparent;border-radius:5px;background:transparent;color:inherit;font:600 13px/1 system-ui,sans-serif;cursor:pointer}
      .miaradi-typo-toolbar button:hover,.miaradi-typo-toolbar button[aria-pressed=true]{border-color:#ead0ca;background:#f8eeeb;color:#922d20}
      .miaradi-typo-toolbar button:focus-visible,.miaradi-typo-toolbar select:focus-visible,.miaradi-typo-toolbar input:focus-visible{outline:2px solid #922d20;outline-offset:2px}
      .miaradi-typo-divider{width:1px;height:20px;background:#e5e5e9;margin:0 2px}
      @media(max-width:520px){.miaradi-typo-toolbar{width:100%;gap:3px;padding:5px}.miaradi-typo-toolbar select{max-width:110px}}
      @media(prefers-reduced-motion:reduce){.miaradi-typo-toolbar{transition:none}}
    `;
    document.head.appendChild(style);
  }

  function mount(root, options) {
    if (!root || typeof root.querySelectorAll !== 'function') {
      throw new TypeError('MIARADITypographyEditor.mount attend un formulaire ou un conteneur DOM.');
    }
    addStyles();
    const config = Object.assign({ storageField: 'textStyles', onChange: null, selector: 'input:not([type]),input[type=text],input[type=search],input[type=url],input[type=email],textarea' }, options || {});
    const storage = root.querySelector('[name="' + config.storageField + '"]');
    let styles = {};
    try {
      const parsed = JSON.parse(storage ? storage.value || '{}' : '{}');
      if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) styles = parsed;
    } catch (_) { styles = {}; }

    function notify(key, field) {
      if (storage) storage.value = JSON.stringify(styles);
      if (typeof config.onChange === 'function') config.onChange({ key, field, styles: Object.assign({}, styles) });
      root.dispatchEvent(new CustomEvent('miaradi:typography-change', { bubbles: true, detail: { key, field, styles: Object.assign({}, styles) } }));
    }

    function apply(key, field) {
      const value = normalize(styles[key]);
      field.style.fontFamily = value.fontFamily;
      field.style.fontSize = value.fontSize + 'px';
      field.style.color = value.color;
      field.style.fontWeight = value.bold ? '700' : '';
      field.style.fontStyle = value.italic ? 'italic' : '';
      field.style.textDecoration = [value.underline ? 'underline' : '', value.strike ? 'line-through' : ''].filter(Boolean).join(' ') || '';
      field.style.textAlign = value.align;
      field.style.letterSpacing = value.letterSpacing;
    }

    function buildToolbar(field) {
      if (!field.name || SKIP_NAMES.has(field.name) || SKIP_TYPES.has((field.type || '').toLowerCase()) ||
          field.tagName === 'SELECT' || field.dataset.typoToolbar === 'ready' ||
          field.disabled || field.readOnly || field.closest('[data-no-typography]')) return null;

      const wrapper = field.closest('.field,.form-field,.form-group,label') || field.parentElement;
      if (!wrapper || wrapper.querySelector('.miaradi-typo-toolbar')) return null;
      wrapper.classList.add('miaradi-typo-field');
      field.dataset.typoToolbar = 'ready';
      const key = field.name;
      const toolbar = document.createElement('div');
      toolbar.className = 'miaradi-typo-toolbar';
      toolbar.setAttribute('role', 'toolbar');
      toolbar.setAttribute('aria-label', 'Typographie : ' + key.replace(/([A-Z])/g, ' $1').trim());
      let value = normalize(styles[key]);

      function update(patch) {
        value = normalize(Object.assign({}, value, patch));
        styles[key] = value;
        syncControls();
        apply(key, field);
        notify(key, field);
      }

      function select(label, items, selected, callback) {
        const el = document.createElement('select');
        el.setAttribute('aria-label', label);
        el.title = label;
        items.forEach(([v, text]) => {
          const option = document.createElement('option');
          option.value = v;
          option.textContent = text;
          el.appendChild(option);
        });
        el.value = String(selected);
        el.addEventListener('change', () => callback(el.value));
        toolbar.appendChild(el);
        return el;
      }

      const font = select('Police', FONTS, value.fontFamily, fontFamily => update({ fontFamily }));
      const size = select('Taille du texte', SIZES.map(n => [String(n), n + ' px']), value.fontSize, fontSize => update({ fontSize }));
      const color = document.createElement('input');
      color.type = 'color';
      color.value = value.color;
      color.title = 'Couleur du texte';
      color.setAttribute('aria-label', 'Couleur du texte');
      color.addEventListener('input', () => update({ color: color.value }));
      toolbar.appendChild(color);

      const divider = document.createElement('span');
      divider.className = 'miaradi-typo-divider';
      divider.setAttribute('aria-hidden', 'true');
      toolbar.appendChild(divider);

      const buttons = [
        ['B', 'Gras', 'bold', true],
        ['I', 'Italique', 'italic', true],
        ['U', 'Souligné', 'underline', true],
        ['S', 'Barré', 'strike', true],
        ['≡', 'Aligner à gauche', 'left', false],
        ['☷', 'Centrer', 'center', false],
        ['☰', 'Aligner à droite', 'right', false],
        ['▤', 'Justifier', 'justify', false]
      ];
      const buttonRefs = [];
      buttons.forEach(([symbol, title, property, toggle]) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = symbol;
        button.title = title;
        button.setAttribute('aria-label', title);
        if (property === 'bold') button.style.fontWeight = '800';
        if (property === 'italic') button.style.fontStyle = 'italic';
        if (property === 'underline') button.style.textDecoration = 'underline';
        if (property === 'strike') button.style.textDecoration = 'line-through';
        button.addEventListener('click', () => {
          if (toggle) update({ [property]: !value[property] });
          else update({ align: property });
        });
        toolbar.appendChild(button);
        buttonRefs.push({ button, property, toggle });
      });

      function syncControls() {
        font.value = value.fontFamily;
        size.value = value.fontSize;
        color.value = value.color;
        buttonRefs.forEach(({ button, property, toggle }) => {
          button.setAttribute('aria-pressed', String(toggle ? Boolean(value[property]) : value.align === property));
        });
      }
      syncControls();
      wrapper.insertBefore(toolbar, field);
      apply(key, field);
      return { field, toolbar, key };
    }

    const fields = Array.from(root.querySelectorAll(config.selector));
    const mounted = fields.map(buildToolbar).filter(Boolean);
    return {
      styles,
      fields: mounted,
      refresh() {
        Array.from(root.querySelectorAll(config.selector)).forEach(field => {
          if (field.dataset.typoToolbar !== 'ready') {
            const item = buildToolbar(field);
            if (item) mounted.push(item);
          }
        });
      },
      applyAll() { mounted.forEach(item => apply(item.key, item.field)); },
      getStyles() { return Object.assign({}, styles); },
      destroy() {
        mounted.forEach(({ field, toolbar }) => {
          toolbar.remove();
          delete field.dataset.typoToolbar;
          field.removeAttribute('style');
        });
      }
    };
  }

  window.MIARADITypographyEditor = Object.freeze({ mount, normalize, defaults: DEFAULT_STYLE });
})(window, document);
