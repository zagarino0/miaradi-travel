/* MIARADI — composant typographique commun
 * Une seule barre et un seul ensemble de règles visuelles pour les champs éditoriaux.
 * API : MIARADITypography.mount(field, options) / .mountAll(root)
 */
(() => {
  'use strict';
  if (window.MIARADITypography) return;

  const DEFAULTS = Object.freeze({
    fontFamily: 'Inter',
    fontSize: '16',
    color: '#282532',
    align: 'left',
    bold: false,
    italic: false,
    underline: false
  });
  const FONTS = [
    ['Inter', 'Inter'],
    ['Arial', 'Arial'],
    ['Georgia', 'Georgia'],
    ['system-ui', 'Police système']
  ];
  const SIZES = ['12','13','14','15','16','18','20','22','24','28','32','36','40','48'];

  function safeParse(value) {
    try { return value ? JSON.parse(value) : {}; } catch (_) { return {}; }
  }
  function clampStyle(input) {
    const s = { ...DEFAULTS, ...(input || {}) };
    if (!FONTS.some(([value]) => value === s.fontFamily)) s.fontFamily = DEFAULTS.fontFamily;
    if (!SIZES.includes(String(s.fontSize))) s.fontSize = DEFAULTS.fontSize;
    if (!/^#[0-9a-f]{6}$/i.test(s.color)) s.color = DEFAULTS.color;
    if (!['left','center','right','justify'].includes(s.align)) s.align = DEFAULTS.align;
    s.fontSize = String(s.fontSize);
    ['bold','italic','underline'].forEach(k => s[k] = Boolean(s[k]));
    return s;
  }
  function makeButton(label, title, active, onClick) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'miaradi-typo-button' + (active ? ' is-active' : '');
    b.textContent = label;
    b.title = title;
    b.setAttribute('aria-label', title);
    b.setAttribute('aria-pressed', String(Boolean(active)));
    b.addEventListener('click', onClick);
    return b;
  }
  function mount(field, options = {}) {
    if (!(field instanceof HTMLElement) || field.dataset.miaradiTypoMounted === 'true') return null;
    if (!field.matches('input:not([type]),input[type="text"],textarea,[contenteditable="true"]')) return null;

    field.dataset.miaradiTypoMounted = 'true';
    const initial = clampStyle(safeParse(field.dataset.typographyStyle));
    const wrap = document.createElement('div');
    wrap.className = 'miaradi-typo';
    const toolbar = document.createElement('div');
    toolbar.className = 'miaradi-typo-toolbar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'Mise en forme du texte');
    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = options.storageName || (field.name ? field.name + '__typography' : '');
    hidden.value = JSON.stringify(initial);
    hidden.className = 'miaradi-typo-value';

    const originalParent = field.parentNode;
    const originalNext = field.nextSibling;
    originalParent.insertBefore(wrap, field);
    wrap.append(toolbar, field, hidden);

    let style = initial;
    const update = (emitChange = false) => {
      style = clampStyle(style);
      field.style.setProperty('font-family', style.fontFamily + ', system-ui, sans-serif', 'important');
      field.style.setProperty('font-size', style.fontSize + 'px', 'important');
      field.style.setProperty('color', style.color, 'important');
      field.style.setProperty('text-align', style.align, 'important');
      field.style.setProperty('font-weight', style.bold ? '700' : '500', 'important');
      field.style.setProperty('font-style', style.italic ? 'italic' : 'normal', 'important');
      field.style.setProperty('text-decoration', style.underline ? 'underline' : 'none', 'important');
      hidden.value = JSON.stringify(style);
      field.dataset.typographyStyle = hidden.value;
      toolbar.querySelectorAll('[data-typo-control]').forEach(control => {
        const key = control.dataset.typoControl;
        if (key === 'fontFamily' || key === 'fontSize' || key === 'color') control.value = style[key];
        else if (key === 'align') control.value = style.align;
        else {
          control.setAttribute('aria-pressed', String(Boolean(style[key])));
          control.classList.toggle('is-active', Boolean(style[key]));
        }
      });
      if (emitChange) { field.dispatchEvent(new Event('input', { bubbles: true })); options.onChange?.(style, field); }
    };
    const addSelect = (key, label, items) => {
      const select = document.createElement('select');
      select.dataset.typoControl = key;
      select.setAttribute('aria-label', label);
      select.title = label;
      items.forEach(([value, text]) => {
        const option = document.createElement('option');
        option.value = value; option.textContent = text; select.append(option);
      });
      select.value = style[key];
      select.addEventListener('change', () => { style[key] = select.value; update(true); });
      toolbar.append(select);
    };
    addSelect('fontFamily', 'Police', FONTS);
    addSelect('fontSize', 'Taille du texte', SIZES.map(n => [n, n + ' px']));
    const color = document.createElement('input');
    color.type = 'color'; color.dataset.typoControl = 'color';
    color.setAttribute('aria-label', 'Couleur du texte'); color.title = 'Couleur du texte';
    color.value = style.color;
    color.addEventListener('input', () => { style.color = color.value; update(true); });
    toolbar.append(color);
    toolbar.append(makeButton('B', 'Gras', style.bold, () => { style.bold = !style.bold; update(true); }));
    toolbar.append(makeButton('I', 'Italique', style.italic, () => { style.italic = !style.italic; update(true); }));
    toolbar.append(makeButton('U', 'Souligné', style.underline, () => { style.underline = !style.underline; update(true); }));
    addSelect('align', 'Alignement', [['left','Gauche'],['center','Centré'],['right','Droite'],['justify','Justifié']]);
    update();

    return {
      field,
      getValue: () => ({ ...style }),
      setValue(value) { style = clampStyle(value); update(); },
      destroy() {
        delete field.dataset.miaradiTypoMounted;
        field.removeAttribute('style');
        wrap.parentNode?.insertBefore(field, wrap);
        wrap.remove();
      }
    };
  }

  function mountAll(root = document) {
    const scope = root instanceof Element || root === document ? root : document;
    return Array.from(scope.querySelectorAll('[data-typography]'))
      .map(field => mount(field, { storageName: field.dataset.typographyName || undefined }))
      .filter(Boolean);
  }

  const style = document.createElement('style');
  style.id = 'miaradi-typography-component-styles';
  style.textContent = `
    .miaradi-typo{display:grid;gap:6px;min-width:0;width:100%}
    .miaradi-typo-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:5px;padding:6px 7px;border:1px solid #e4e3e9;border-radius:9px;background:#fff;min-width:0}
    .miaradi-typo-toolbar select,.miaradi-typo-toolbar input[type=color]{height:32px;min-height:32px;width:auto;max-width:100%;padding:4px 7px;border:1px solid #e4e3e9;border-radius:6px;background:#fff;color:#302d3b;font:600 12px/1.2 Inter,system-ui,sans-serif}
    .miaradi-typo-toolbar input[type=color]{width:34px;padding:3px;cursor:pointer}
    .miaradi-typo-toolbar button.miaradi-typo-button{display:inline-grid;place-items:center;min-width:30px;height:30px;padding:0 8px;border:1px solid transparent;border-radius:6px;background:transparent;color:#494653;font:700 13px/1 Inter,system-ui,sans-serif;cursor:pointer}
    .miaradi-typo-toolbar button.miaradi-typo-button:hover,.miaradi-typo-toolbar button.miaradi-typo-button.is-active{background:#f8eeeb;color:#922d20;border-color:#ead0ca}
    .miaradi-typo-toolbar button[aria-label="Italique"]{font-style:italic}
    .miaradi-typo-toolbar button[aria-label="Souligné"]{text-decoration:underline}
    .miaradi-typo-value{display:none!important}
    @media(max-width:600px){.miaradi-typo-toolbar{gap:4px}.miaradi-typo-toolbar select{flex:1;min-width:80px}}
  `;
  document.head.append(style);
  window.MIARADITypography = { mount, mountAll, defaults: { ...DEFAULTS } };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => mountAll());
  else mountAll();
})();