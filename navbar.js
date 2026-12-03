(() => {
  "use strict";

  const host = document.querySelector("[data-miaradi-navbar]");
  if (!host) return;

  const backendPublic = /\/backend\/public\//i.test(window.location.pathname);
  const base = backendPublic ? "../../" : "";
  const home = base + "index.html";
  const circuits = base + "circuits.html";
  const about = base + "a-propos.html";
  const faq = base + "faq.html";
  const gallery = base + "galerie.html";
  const path = window.location.pathname.toLowerCase();
  const isHome = !backendPublic && (path.endsWith("/") || path.endsWith("/index.html"));
  const contact = isHome ? "#contact" : home + "#contact";
  const isCircuits = /circuits\.html$|catalogue\.html$|circuit-detail\.php$/.test(path);
  const isAbout = path.endsWith("/a-propos.html");
  const isGallery = path.endsWith("/galerie.html");

  host.outerHTML = `
    <header class="site-header" id="top">
      <div class="container header-inner">
        <a class="brand" href="${home}#top" aria-label="MIARADI, accueil">
          <img class="brand-logo" src="${base}assets/miaradi-logo.png" alt="MIARADI — Tour Operator Madagascar">
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Ouvrir le menu">
          <span></span><span></span>
        </button>
        <nav class="primary-nav" id="primary-nav" aria-label="Navigation principale">
          <a href="${circuits}" ${isCircuits ? 'aria-current="page"' : ""}>Nos circuits</a>
          <div class="nav-dropdown">
            <a href="${about}#about-story" class="nav-dropdown-trigger" ${isAbout ? 'aria-current="page"' : ""} aria-haspopup="true" aria-expanded="false">
              Esprit MIARADI <span class="nav-chevron" aria-hidden="true">⌄</span>
            </a>
            <div class="nav-dropdown-menu"><a href="${faq}">FAQ</a></div>
          </div>
          <a href="${gallery}" ${isGallery ? 'aria-current="page"' : ""}>Galerie</a>
          <a href="${contact}">Contactez-nous</a>
          <a class="nav-cta" href="${contact}">Préparer mon voyage
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
        </nav>
      </div>
    </header>`;

  const toggle = document.querySelector(".site-header .menu-toggle");
  const nav = document.querySelector(".site-header #primary-nav");
  if (!toggle || !nav) return;

  const closeMenu = () => {
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-label", "Ouvrir le menu");
    nav.classList.remove("is-open");
    document.body.classList.remove("menu-open");
  };

  toggle.addEventListener("click", () => {
    const open = toggle.getAttribute("aria-expanded") !== "true";
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Fermer le menu" : "Ouvrir le menu");
    nav.classList.toggle("is-open", open);
    document.body.classList.toggle("menu-open", open);
  });

  nav.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      if (window.matchMedia("(max-width: 900px)").matches) closeMenu();
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") closeMenu();
  });
})();