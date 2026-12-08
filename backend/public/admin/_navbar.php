<?php
declare(strict_types=1);
?>
<style id="miaradi-admin-shared-navbar">
  :root{--miaradi-nav-ink:#34312f;--miaradi-nav-muted:#77716c;--miaradi-nav-line:#ece8e4;--miaradi-nav-hover:#f7f3f0;--miaradi-nav-accent:#922d20}
  body{padding-left:0!important}
  .miaradi-global-rail{display:none!important}
  .layout:has(>.side){display:block!important}
  .layout>.side{display:none!important}
  .miaradi-admin-navbar{position:sticky;top:0;z-index:10000;display:grid;grid-template-columns:minmax(120px,1fr) auto minmax(120px,1fr);align-items:center;gap:16px;width:100%;min-height:68px;padding:10px clamp(14px,2.5vw,36px);box-sizing:border-box;background:rgba(255,255,255,.97);border-bottom:1px solid var(--miaradi-nav-line);backdrop-filter:blur(12px);font:600 12px/1.2 Inter,"Segoe UI",system-ui,sans-serif;color:var(--miaradi-nav-ink)}
  .miaradi-admin-navbar *{box-sizing:border-box}
  .miaradi-admin-brand{display:inline-flex;align-items:center;gap:10px;min-width:0;color:inherit;text-decoration:none;white-space:nowrap}
  .miaradi-admin-brand img{display:block;width:40px;height:40px;object-fit:contain;border-radius:9px;background:#fff}
  .miaradi-admin-brand-label{display:flex;flex-direction:column;gap:3px;letter-spacing:.08em;font-weight:850}
  .miaradi-admin-brand-label small{color:var(--miaradi-nav-muted);font-size:9px;letter-spacing:.14em}
  .miaradi-admin-menu{display:flex;align-items:center;justify-content:center;gap:clamp(2px,.4vw,7px);min-width:0;margin:0;padding:0;list-style:none}
  .miaradi-admin-menu-item{position:relative;display:flex;align-items:center;height:44px;flex:0 0 auto}
  .miaradi-admin-menu-trigger,.miaradi-admin-menu-link{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:44px;min-height:44px;padding:0 10px;border:0;border-radius:0;background:transparent!important;border:0!important;box-shadow:none!important;color:var(--miaradi-nav-ink);font:inherit;text-decoration:none;white-space:nowrap;cursor:pointer;transition:background .15s,color .15s}
  .miaradi-admin-menu-icon{display:inline-flex;align-items:center;justify-content:center;width:17px;flex:0 0 17px;font-size:15px;line-height:1;color:var(--miaradi-nav-muted)}
  .miaradi-admin-menu-trigger:hover,.miaradi-admin-menu-trigger:focus-visible,.miaradi-admin-menu-item:hover>.miaradi-admin-menu-trigger,.miaradi-admin-menu-item:focus-within>.miaradi-admin-menu-trigger,.miaradi-admin-menu-item.is-active>.miaradi-admin-menu-trigger,.miaradi-admin-menu-link:hover,.miaradi-admin-menu-link:focus-visible{background:transparent;color:var(--miaradi-nav-accent);outline:none}
  .miaradi-admin-dropdown{position:absolute;top:calc(100% + 1px);left:0;display:none;flex-direction:column;gap:3px;min-width:255px;max-width:min(340px,calc(100vw - 24px));padding:8px;background:#fff;border:1px solid var(--miaradi-nav-line);border-radius:12px;box-shadow:0 16px 36px rgba(35,27,22,.14)}
  .miaradi-admin-menu-item:hover>.miaradi-admin-dropdown,.miaradi-admin-menu-item:focus-within>.miaradi-admin-dropdown,.miaradi-admin-menu-item[aria-expanded="true"]>.miaradi-admin-dropdown{display:flex}
  .miaradi-admin-dropdown a{display:flex;align-items:center;gap:10px;min-height:40px;padding:9px 11px;border:0;border-radius:8px;background:transparent;color:var(--miaradi-nav-ink);font-size:12px;font-weight:550;line-height:1.35;text-decoration:none}
  .miaradi-admin-dropdown a:hover,.miaradi-admin-dropdown a:focus-visible,.miaradi-admin-dropdown a[aria-current="page"]{background:var(--miaradi-nav-hover);color:var(--miaradi-nav-accent);outline:none}
  .miaradi-admin-dropdown .miaradi-nav-section{padding:8px 11px 5px;color:var(--miaradi-nav-muted);font-size:9px;font-weight:800;letter-spacing:.13em;text-transform:uppercase}
  .miaradi-admin-nav-right{display:flex;justify-content:flex-end;align-items:center;min-width:0}
  .miaradi-admin-nav-right a{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 10px;border-radius:9px;color:var(--miaradi-nav-ink);text-decoration:none;white-space:nowrap}
  .miaradi-admin-nav-right a:hover{background:var(--miaradi-nav-hover);color:var(--miaradi-nav-accent)}
  @media(max-width:1050px){.miaradi-admin-navbar{grid-template-columns:auto minmax(0,1fr) auto;gap:8px;padding:8px 12px}.miaradi-admin-navbar>nav{min-width:0;overflow:visible}.miaradi-admin-menu{grid-column:auto;grid-row:auto;justify-content:flex-start;flex-wrap:wrap;overflow:visible;overflow-x:visible;overflow-y:visible;padding-bottom:2px;scrollbar-width:none;max-width:100%}.miaradi-admin-nav-right{grid-column:3;grid-row:1}.miaradi-admin-brand-label{display:none}.miaradi-admin-menu-trigger,.miaradi-admin-menu-link{padding:0 9px;font-size:11px}.miaradi-admin-nav-right a{padding:0 6px;font-size:11px}}
  @media(max-width:560px){.miaradi-admin-navbar{grid-template-columns:auto minmax(0,1fr);gap:5px}.miaradi-admin-navbar>nav{grid-column:1/-1;grid-row:2}.miaradi-admin-menu{gap:2px;flex-wrap:wrap;overflow:visible;max-width:100%}.miaradi-admin-menu-item{height:40px}.miaradi-admin-menu-trigger,.miaradi-admin-menu-link{gap:6px;padding:0 8px;font-size:11px;height:40px;min-height:40px}.miaradi-admin-menu-icon{width:15px;flex-basis:15px}.miaradi-admin-dropdown{position:fixed;top:var(--miaradi-dropdown-top,76px);left:var(--miaradi-dropdown-left,8px);right:auto;width:min(340px,calc(100vw - 16px));max-width:calc(100vw - 16px);max-height:65vh;overflow:auto;z-index:10002}.miaradi-admin-nav-right{grid-column:2;grid-row:1}.miaradi-admin-nav-right a{font-size:11px}}
  @media(prefers-reduced-motion:reduce){.miaradi-admin-menu-trigger,.miaradi-admin-menu-link{transition:none}}

  /* Verrouille le même style sur toutes les pages admin, même si une feuille locale stylise les boutons. */
  header.miaradi-admin-navbar button.miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar a.miaradi-admin-menu-link,
  header.miaradi-admin-navbar .miaradi-admin-nav-right a {
    background: transparent !important;
    background-color: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
    color: var(--miaradi-nav-ink) !important;
    border-radius: 0 !important;
  }
  header.miaradi-admin-navbar button.miaradi-admin-menu-trigger:hover,
  header.miaradi-admin-navbar button.miaradi-admin-menu-trigger:focus-visible,
  header.miaradi-admin-navbar .miaradi-admin-menu-item:hover > button.miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar .miaradi-admin-menu-item:focus-within > button.miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar .miaradi-admin-menu-item.is-active > button.miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar a.miaradi-admin-menu-link:hover,
  header.miaradi-admin-navbar .miaradi-admin-nav-right a:hover {
    background: transparent !important;
    background-color: transparent !important;
    color: var(--miaradi-nav-accent) !important;
  }
  header.miaradi-admin-navbar button.miaradi-admin-menu-trigger > span,
  header.miaradi-admin-navbar a.miaradi-admin-menu-link > span {
    color: inherit;
  }
</style>

<style id="miaradi-navbar-responsive-v2">
/* Navigation commune : alignements cohérents sur ordinateur, tablette et mobile. */
header.miaradi-admin-navbar {
  grid-template-columns: minmax(110px, 1fr) auto minmax(100px, 1fr);
  gap: clamp(8px, 1.5vw, 20px);
}
header.miaradi-admin-navbar > nav { min-width: 0; }
header.miaradi-admin-navbar .miaradi-admin-menu {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: nowrap;
  gap: clamp(3px, .65vw, 12px);
}
header.miaradi-admin-navbar .miaradi-admin-menu-trigger,
header.miaradi-admin-navbar .miaradi-admin-menu-link {
  gap: 7px;
  padding-inline: clamp(6px, .8vw, 12px);
  font-size: 12px;
}
header.miaradi-admin-navbar .miaradi-admin-menu-icon {
  width: 16px;
  flex-basis: 16px;
}
@media (min-width: 561px) and (max-width: 1100px) {
  header.miaradi-admin-navbar {
    grid-template-columns: auto minmax(0, 1fr) auto;
    gap: 8px;
    padding: 8px 12px;
  }
  header.miaradi-admin-navbar .miaradi-admin-brand img { width: 34px; height: 34px; }
  header.miaradi-admin-navbar .miaradi-admin-brand-label { display: none; }
  header.miaradi-admin-navbar .miaradi-admin-menu {
    flex-wrap: wrap;
    justify-content: center;
    gap: 0 8px;
  }
  header.miaradi-admin-navbar .miaradi-admin-menu-item { height: 40px; }
  header.miaradi-admin-navbar .miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar .miaradi-admin-menu-link {
    height: 40px;
    min-height: 40px;
    font-size: 11px;
    padding-inline: 7px;
  }
}
@media (max-width: 560px) {
  header.miaradi-admin-navbar {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 4px 8px;
    min-height: 0;
    padding: 8px 12px 9px;
  }
  header.miaradi-admin-navbar .miaradi-admin-brand {
    grid-column: 1;
    grid-row: 1;
    justify-self: start;
  }
  header.miaradi-admin-navbar .miaradi-admin-brand img {
    width: 34px;
    height: 34px;
  }
  header.miaradi-admin-navbar .miaradi-admin-brand-label { display: none; }
  header.miaradi-admin-navbar .miaradi-admin-nav-right {
    grid-column: 2;
    grid-row: 1;
    justify-self: end;
  }
  header.miaradi-admin-navbar .miaradi-admin-nav-right a {
    min-height: 34px;
    padding: 0 4px;
    font-size: 11px;
  }
  header.miaradi-admin-navbar > nav {
    grid-column: 1 / -1;
    grid-row: 2;
    width: 100%;
    min-width: 0;
  }
  header.miaradi-admin-navbar .miaradi-admin-menu {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 3px 6px;
    justify-content: stretch;
    width: 100%;
    margin: 0;
    padding: 0;
  }
  header.miaradi-admin-navbar .miaradi-admin-menu-item {
    display: block;
    position: relative;
    min-width: 0;
    width: 100%;
    height: auto;
  }
  header.miaradi-admin-navbar .miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar .miaradi-admin-menu-link {
    display: flex;
    justify-content: flex-start;
    width: 100%;
    min-width: 0;
    height: 38px;
    min-height: 38px;
    padding: 0 5px;
    gap: 6px;
    font-size: 11px;
    line-height: 1.15;
    white-space: normal;
    text-align: left;
  }
  header.miaradi-admin-navbar .miaradi-admin-menu-icon {
    width: 15px;
    min-width: 15px;
    flex-basis: 15px;
    font-size: 14px;
  }
  header.miaradi-admin-navbar .miaradi-admin-dropdown {
    position: fixed;
    top: 150px;
    left: 8px;
    right: 8px;
    width: auto;
    min-width: 0;
    max-width: none;
    max-height: min(60vh, 380px);
    overflow-y: auto;
    z-index: 10002;
  }
}
@media (max-width: 360px) {
  header.miaradi-admin-navbar { padding-inline: 8px; }
  header.miaradi-admin-navbar .miaradi-admin-menu-trigger,
  header.miaradi-admin-navbar .miaradi-admin-menu-link { font-size: 10px; }
}
</style>

<header class="miaradi-admin-navbar" aria-label="Navigation principale de l'administration MIARADI">
  <a class="miaradi-admin-brand" href="index.php" title="Tableau de bord MIARADI">
    <img src="../../../assets/miaradi-logo.png" alt="MIARADI">
    <span class="miaradi-admin-brand-label">MIARADI<small>ESPACE ADMIN</small></span>
  </a>
  <nav aria-label="Menu principal">
    <ul class="miaradi-admin-menu">
      <li class="miaradi-admin-menu-item">
        <button class="miaradi-admin-menu-trigger" type="button"><span class="miaradi-admin-menu-icon" aria-hidden="true">▦</span>Catalogue &amp; médias</button>
        <div class="miaradi-admin-dropdown">
          <span class="miaradi-nav-section">Catalogue</span>
          <a href="index.php?tab=circuits">Catalogue des circuits</a>
          <a href="circuit-pages.php">Pages détaillées des circuits</a>
          <a href="gallery.php">Galerie médias</a>
            </div>
      </li>
      <li class="miaradi-admin-menu-item">
        <button class="miaradi-admin-menu-trigger" type="button"><span class="miaradi-admin-menu-icon" aria-hidden="true">✉</span>Demandes clients</button>
        <div class="miaradi-admin-dropdown">
          <a href="index.php?tab=quotes">Demandes de devis</a>
          <a href="index.php?tab=quotes">Suivi des demandes</a>
        </div>
      </li>
      <li class="miaradi-admin-menu-item">
        <button class="miaradi-admin-menu-trigger" type="button"><span class="miaradi-admin-menu-icon" aria-hidden="true">✎</span>Pages du site</button>
        <div class="miaradi-admin-dropdown">
          <span class="miaradi-nav-section">Contenu du site</span>
          <a href="content.php">Page d’accueil</a>
          <a href="about-content.php">Page À propos</a>
          <a href="engagement-pages.php">Pages des engagements</a>
          <a href="footer-partners.php">Partenaires du pied de page</a>
          <a href="privacy-policy.php">Politique de confidentialité</a>
        </div>
      </li>
      <li class="miaradi-admin-menu-item">
        <button class="miaradi-admin-menu-trigger" type="button"><span class="miaradi-admin-menu-icon" aria-hidden="true">⚙</span>Administration</button>
        <div class="miaradi-admin-dropdown">
          <a href="users.php">Gestion des utilisateurs</a>
          <a href="site-settings.php">Paramètres du site</a>
                    <a href="index.php?tab=account">Mon compte et déconnexion</a>
        </div>
      </li>
    </ul>
  </nav>
  <div class="miaradi-admin-nav-right"><a href="../index.php" target="_blank" rel="noopener"><span class="miaradi-admin-menu-icon" aria-hidden="true">↗</span>Voir le site</a></div>
</header>
<script>
(() => {
  const nav = document.querySelector('.miaradi-admin-navbar');
  if (!nav) return;
  const current = new URL(window.location.href);
  nav.querySelectorAll('.miaradi-admin-dropdown a').forEach(link => {
    const target = new URL(link.href, window.location.href);
    if (target.pathname === current.pathname && (!target.hash || target.hash === current.hash)) {
      link.setAttribute('aria-current', 'page');
      link.closest('.miaradi-admin-menu-item')?.classList.add('is-active');
    }
  });
  // Barre de typographie commune aux formulaires des pages du site.
  // La page À propos possède déjà son propre système de styles sauvegardés.
  const initTextToolbars = () => {
    if (/(^|\\/)about-content\\.php$/.test(window.location.pathname)) return;
    const fields = document.querySelectorAll('form input:not([type]), form input[type="text"], form input[type="email"], form input[type="url"], form input[type="search"], form textarea');
    fields.forEach((field) => {
      if (field.disabled || field.readOnly || field.closest('[data-no-format-toolbar]')) return;
      const host = field.parentElement;
      if (!host || host.querySelector(':scope > .miaradi-text-toolbar')) return;
      const toolbar = document.createElement('div');
      toolbar.className = 'miaradi-text-toolbar';
      toolbar.setAttribute('role', 'toolbar');
      toolbar.setAttribute('aria-label', 'Mise en forme du texte');
      const style = {fontFamily: field.dataset.fontFamily || 'Open Sans', fontSize: field.dataset.fontSize || '16', color: field.dataset.textColor || '#222431', bold: field.dataset.bold === 'true', italic: field.dataset.italic === 'true', underline: field.dataset.underline === 'true', strike: field.dataset.strike === 'true', align: field.dataset.textAlign || 'left'};
      const apply = () => {
        field.style.fontFamily = style.fontFamily;
        field.style.fontSize = style.fontSize + 'px';
        field.style.color = style.color;
        field.style.fontWeight = style.bold ? '700' : '';
        field.style.fontStyle = style.italic ? 'italic' : '';
        field.style.textDecoration = [style.underline ? 'underline' : '', style.strike ? 'line-through' : ''].filter(Boolean).join(' ') || '';
        field.style.textAlign = style.align;
        Object.entries(style).forEach(([key, value]) => { field.dataset[key === 'color' ? 'textColor' : key === 'align' ? 'textAlign' : key === 'fontFamily' ? 'fontFamily' : key === 'fontSize' ? 'fontSize' : key] = String(value); });
        toolbar.querySelectorAll('button[data-style]').forEach((button) => button.setAttribute('aria-pressed', String(!!style[button.dataset.style])));
      };
      const font = document.createElement('select');
      font.setAttribute('aria-label', 'Police de caractères');
      [['Open Sans','Open Sans'],['Inter','Inter'],['Arial','Arial'],['Georgia','Georgia'],['Verdana','Verdana'],['system-ui','Système']].forEach(([value,label]) => { const option = document.createElement('option'); option.value = value; option.textContent = label; font.appendChild(option); });
      font.value = style.fontFamily;
      font.addEventListener('change', () => { style.fontFamily = font.value; apply(); });
      toolbar.appendChild(font);
      const size = document.createElement('select');
      size.setAttribute('aria-label', 'Taille du texte');
      [12,14,16,18,20,24,28,32,40,48,58,64].forEach((value) => { const option = document.createElement('option'); option.value = String(value); option.textContent = value + ' px'; size.appendChild(option); });
      size.value = style.fontSize;
      size.addEventListener('change', () => { style.fontSize = size.value; apply(); });
      toolbar.appendChild(size);
      const color = document.createElement('input');
      color.type = 'color'; color.value = style.color; color.setAttribute('aria-label', 'Couleur du texte'); color.title = 'Couleur du texte';
      color.addEventListener('input', () => { style.color = color.value; apply(); });
      toolbar.appendChild(color);
      const addButton = (symbol, label, key) => {
        const button = document.createElement('button'); button.type = 'button'; button.textContent = symbol; button.title = label; button.setAttribute('aria-label', label);
        if (key.startsWith('align:')) {
          button.addEventListener('click', () => { style.align = key.split(':')[1]; apply(); });
        } else {
          button.dataset.style = key; button.addEventListener('click', () => { style[key] = !style[key]; apply(); });
        }
        toolbar.appendChild(button);
      };
      addButton('B','Gras','bold'); addButton('I','Italique','italic'); addButton('U','Souligné','underline'); addButton('S','Barré','strike');
      addButton('≡','Aligner à gauche','align:left'); addButton('☷','Centrer','align:center'); addButton('▤','Justifier','align:justify');
      host.classList.add('miaradi-text-toolbar-host');
      host.insertBefore(toolbar, field);
      apply();
    });
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initTextToolbars, {once:true});
  else initTextToolbars();
  const toolbarStyle = document.createElement('style');
  toolbarStyle.textContent = '.miaradi-text-toolbar-host{position:relative}.miaradi-text-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:4px;margin:0 0 7px;padding:5px;border:1px solid #e7ded8;border-radius:8px;background:#fff;opacity:0;max-height:0;overflow:hidden;pointer-events:none;transition:opacity .16s ease,max-height .16s ease}.miaradi-text-toolbar-host:hover>.miaradi-text-toolbar,.miaradi-text-toolbar-host:focus-within>.miaradi-text-toolbar{opacity:1;max-height:160px;pointer-events:auto}.miaradi-text-toolbar select{max-width:120px;min-width:0;padding:5px;border:1px solid #e6e1dd;border-radius:5px;background:#fff;font:12px system-ui}.miaradi-text-toolbar input[type=color]{width:28px;height:28px;padding:2px;border:1px solid #e6e1dd;border-radius:5px}.miaradi-text-toolbar button{min-width:28px;height:28px;padding:3px 7px;border:1px solid #e6e1dd;border-radius:5px;background:#fff;color:#34312f;font:600 13px system-ui;cursor:pointer}.miaradi-text-toolbar button[aria-pressed=true]{background:#f5e8e2;border-color:#922d20;color:#922d20}@media(prefers-reduced-motion:reduce){.miaradi-text-toolbar{transition:none}}';
  document.head.appendChild(toolbarStyle);
  nav.querySelectorAll('.miaradi-admin-menu-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.miaradi-admin-menu-item');
      const open = item.getAttribute('aria-expanded') === 'true';
      nav.querySelectorAll('.miaradi-admin-menu-item').forEach(other => other.setAttribute('aria-expanded', 'false'));
      item.setAttribute('aria-expanded', String(!open));
    });
  });
  document.addEventListener('click', event => {
    if (!nav.contains(event.target)) nav.querySelectorAll('.miaradi-admin-menu-item').forEach(item => item.setAttribute('aria-expanded', 'false'));
  });
})();
</script>
