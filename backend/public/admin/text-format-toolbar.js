(() => {
  'use strict';
  // Composant partagé : barre de typographie pour les champs texte des formulaires admin.
  // Les pages ayant une sauvegarde de styles dédiée (ex. À propos) conservent leur adaptateur.
  const initTextToolbars = () => {
    if (window.location.pathname.endsWith('/about-content.php')) return;
    const fields = document.querySelectorAll(
      'form input:not([type]), form input[type="text"], form input[type="email"], form input[type="url"], form input[type="search"], form textarea'
    );
    fields.forEach((field) => {
      if (field.disabled || field.readOnly || field.closest('[data-no-format-toolbar]')) return;
      const host = field.parentElement;
      if (!host || host.querySelector(':scope > .miaradi-text-toolbar')) return;
      const toolbar = document.createElement('div');
      toolbar.className = 'miaradi-text-toolbar';
      toolbar.setAttribute('role', 'toolbar');
      toolbar.setAttribute('aria-label', 'Mise en forme du texte');
      const style = {
        fontFamily: field.dataset.fontFamily || 'Open Sans',
        fontSize: field.dataset.fontSize || '16',
        color: field.dataset.textColor || '#222431',
        bold: field.dataset.bold === 'true',
        italic: field.dataset.italic === 'true',
        underline: field.dataset.underline === 'true',
        strike: field.dataset.strike === 'true',
        align: field.dataset.textAlign || 'left'
      };
      const apply = () => {
        field.style.fontFamily = style.fontFamily;
        field.style.fontSize = style.fontSize + 'px';
        field.style.color = style.color;
        field.style.fontWeight = style.bold ? '700' : '';
        field.style.fontStyle = style.italic ? 'italic' : '';
        field.style.textDecoration = [style.underline ? 'underline' : '', style.strike ? 'line-through' : ''].filter(Boolean).join(' ') || '';
        field.style.textAlign = style.align;
        Object.entries(style).forEach(([key, value]) => {
          const dataKey = key === 'color' ? 'textColor' : key === 'align' ? 'textAlign' : key;
          field.dataset[dataKey] = String(value);
        });
        toolbar.querySelectorAll('button[data-style]').forEach((button) => button.setAttribute('aria-pressed', String(!!style[button.dataset.style])));
      };
      const addSelect = (label, values, current, onChange) => {
        const select = document.createElement('select');
        select.setAttribute('aria-label', label);
        values.forEach(([value, text]) => {
          const option = document.createElement('option');
          option.value = value;
          option.textContent = text;
          select.appendChild(option);
        });
        select.value = current;
        select.addEventListener('change', () => onChange(select.value));
        toolbar.appendChild(select);
      };
      addSelect('Police de caractères', [
        ['Open Sans','Open Sans'],['Inter','Inter'],['Arial','Arial'],['Georgia','Georgia'],['Verdana','Verdana'],['system-ui','Système']
      ], style.fontFamily, (value) => { style.fontFamily = value; apply(); });
      addSelect('Taille du texte', [12,14,16,18,20,24,28,32,40,48,58,64].map((n) => [String(n), n + ' px']), style.fontSize, (value) => { style.fontSize = value; apply(); });
      const color = document.createElement('input');
      color.type = 'color';
      color.value = style.color;
      color.title = 'Couleur du texte';
      color.setAttribute('aria-label', 'Couleur du texte');
      color.addEventListener('input', () => { style.color = color.value; apply(); });
      toolbar.appendChild(color);
      const addButton = (symbol, label, key) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = symbol;
        button.title = label;
        button.setAttribute('aria-label', label);
        if (key.startsWith('align:')) {
          button.addEventListener('click', () => { style.align = key.split(':')[1]; apply(); });
        } else {
          button.dataset.style = key;
          button.addEventListener('click', () => { style[key] = !style[key]; apply(); });
        }
        toolbar.appendChild(button);
      };
      addButton('B','Gras','bold');
      addButton('I','Italique','italic');
      addButton('U','Souligné','underline');
      addButton('S','Barré','strike');
      addButton('≡','Aligner à gauche','align:left');
      addButton('☷','Centrer','align:center');
      addButton('▤','Justifier','align:justify');
      host.classList.add('miaradi-text-toolbar-host');
      host.insertBefore(toolbar, field);
      apply();
    });
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTextToolbars, { once: true });
  else initTextToolbars();
  const toolbarStyle = document.createElement('style');
  toolbarStyle.textContent = '.miaradi-text-toolbar-host{position:relative}.miaradi-text-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:4px;margin:0 0 7px;padding:5px 7px;border:1px solid #e2ded9;border-radius:7px;background:transparent;opacity:0;max-height:0;overflow:hidden;pointer-events:none;transition:opacity .16s ease,max-height .16s ease}.miaradi-text-toolbar-host:hover>.miaradi-text-toolbar,.miaradi-text-toolbar-host:focus-within>.miaradi-text-toolbar{opacity:1;max-height:160px;pointer-events:auto}.miaradi-text-toolbar select{max-width:120px;min-width:0;padding:5px;border:1px solid transparent;border-radius:5px;background:transparent;font:12px system-ui}.miaradi-text-toolbar input[type=color]{width:28px;height:28px;padding:2px;border:0;background:transparent}.miaradi-text-toolbar button{min-width:28px;height:28px;padding:3px 7px;border:1px solid transparent;border-radius:5px;background:transparent;color:#34312f;font:600 13px system-ui;cursor:pointer}.miaradi-text-toolbar button[aria-pressed=true]{background:transparent;border-color:transparent;color:#922d20}@media(prefers-reduced-motion:reduce){.miaradi-text-toolbar{transition:none}}';
  document.head.appendChild(toolbarStyle);
})();
