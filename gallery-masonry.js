(() => {
  "use strict";

  const root = document.querySelector(".gallery-page-main");
  if (!root || document.getElementById("gallery-masonry-page")) return;

  const page = document.createElement("section");
  page.id = "gallery-masonry-page";
  page.className = "gallery-masonry-page";
  page.setAttribute("aria-labelledby", "gallery-masonry-title");
  page.innerHTML = `
    <div class="gallery-intro">
      <div class="gallery-intro-main">
        <p class="gallery-eyebrow">Galerie — Madagascar en images</p>
        <h1 class="gallery-title" id="gallery-masonry-title">Madagascar <em>en images</em></h1>
      </div>
      <p class="gallery-lead">Explorez les régions, les rencontres et les merveilles de Madagascar à travers notre galerie.</p>
    </div>
    <div class="gallery-toolbar">
      <div class="gallery-filters" role="group" aria-label="Filtrer les photos">
        <button class="gallery-filter is-active" type="button" data-filter="all" aria-pressed="true">Toutes</button>
        <button class="gallery-filter" type="button" data-filter="landscape" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="1"/><circle cx="8" cy="9" r="1.5"/><path d="m4 17 5-5 4 4 3-3 4 4"/></svg>Paysages</button>
        <button class="gallery-filter" type="button" data-filter="wildlife" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-8-4.5-8-11a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6.5-8 11-8 11Z"/><path d="M8 11h.01M16 11h.01"/></svg>Faune & flore</button>
        <button class="gallery-filter" type="button" data-filter="culture" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M15 15a4.5 4.5 0 0 1 6 4v1"/></svg>Rencontres</button>
        <button class="gallery-filter" type="button" data-filter="coast" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16c2.5-2 4.5-2 7 0s4.5 2 7 0 4.5-2 7 0M3 20c2.5-2 4.5-2 7 0s4.5 2 7 0 4.5-2 7 0M12 3v8m-4-4 4 4 4-4"/></svg>Plages & lagons</button>
        <button class="gallery-filter" type="button" data-filter="adventure" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 19 7-14 4 8 2-4 5 10Z"/><path d="M8 9h.01M15 15h.01"/></svg>Aventures</button>
      </div>
      <label class="gallery-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input id="gallery-masonry-search" type="search" placeholder="Rechercher une photo…" aria-label="Rechercher une photo"></label>
    </div>
    <section class="gallery-masonry" id="gallery-masonry-grid" aria-label="Photos de Madagascar">
      <div class="gallery-column"></div><div class="gallery-column"></div><div class="gallery-column"></div><div class="gallery-column"></div><div class="gallery-column"></div>
    </section>
    <p class="gallery-empty" id="gallery-masonry-empty" hidden>Aucune photo ne correspond à votre recherche.</p>
    <p class="gallery-count" id="gallery-masonry-count" aria-live="polite"></p>
  `;
  root.insertAdjacentElement("afterend", page);

  let data = [];
  const columns = [...page.querySelectorAll(".gallery-column")];
  const filters = [...page.querySelectorAll(".gallery-filter")];
  const search = page.querySelector("#gallery-masonry-search");
  const empty = page.querySelector("#gallery-masonry-empty");
  const count = page.querySelector("#gallery-masonry-count");
  const lightbox = document.createElement("dialog");
  lightbox.className = "gallery-masonry-lightbox";
  lightbox.id = "gallery-masonry-lightbox";
  lightbox.setAttribute("aria-label", "Photo agrandie");
  lightbox.innerHTML = '<button class="gallery-lightbox-close" type="button" aria-label="Fermer la photo">×</button><button class="gallery-lightbox-nav gallery-lightbox-prev" type="button" aria-label="Photo précédente">‹</button><figure><img id="gallery-masonry-lightbox-image" alt=""><figcaption id="gallery-masonry-lightbox-caption"></figcaption></figure><button class="gallery-lightbox-nav gallery-lightbox-next" type="button" aria-label="Photo suivante">›</button>';
  document.body.append(lightbox);
  const lightboxImage = lightbox.querySelector("#gallery-masonry-lightbox-image");
  const lightboxCaption = lightbox.querySelector("#gallery-masonry-lightbox-caption");
  let activeFilter = "all";
  let visiblePhotos = [];
  let lightboxIndex = 0;
  let savedScrollY = 0;
  let savedBodyStyles = null;

  const imageUrl = value => {
    if (!value) return "";
    try { return new URL(value, document.baseURI).href; } catch (_) { return ""; }
  };

  function categoryFor(item) {
    const text = [item.title, item.region, item.description, item.alt].filter(Boolean).join(" ").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    if (/lemur|indri|cam[eé]leon|faune|oiseau|foret|for[eê]t|flore|parc national|animal/.test(text)) return "wildlife";
    if (/rencontre|culture|artisan|village|tradition|peuple|marche|march[eé]/.test(text)) return "culture";
    if (/plage|lagon|mer|cote|côte|nosy|ankao|baie|littoral|pirogu/.test(text)) return "coast";
    if (/tsingy|isalo|aventure|canyon|randon|montagne|massif|route|rn7/.test(text)) return "adventure";
    return "landscape";
  }

  async function loadGallery() {
    const lang = (document.documentElement.lang || "fr").toLowerCase() === "en" ? "en" : "fr";
    try {
      const response = await fetch("backend/public/api/media.php?lang=" + encodeURIComponent(lang), {
        headers: { Accept: "application/json" },
        credentials: "same-origin",
        cache: "no-store"
      });
      const payload = await response.json().catch(() => ({}));
      if (!response.ok || payload.error) {
        throw new Error(payload.error?.message || "L’API de la galerie est momentanément indisponible.");
      }
      data = (Array.isArray(payload.data) ? payload.data : [])
        .map((item, index) => {
          const type = String(item.type || item.media_type || "image").toLowerCase();
          const isVideo = type === "video";
          const source = item.url || item.file_path || "";
          const thumbnailCandidate = item.thumbnail || item.thumbnail_url || (isVideo ? "" : source);
          const thumbnail = isVideo && thumbnailCandidate && imageUrl(thumbnailCandidate) === imageUrl(source) ? "" : thumbnailCandidate;
          return {
            id: item.id,
            type: isVideo ? "video" : "image",
            title: item.title || item.alt || "Madagascar en images",
            region: item.region || item.circuit?.title || "Madagascar",
            category: categoryFor(item),
            image: imageUrl(source),
            thumbnail: imageUrl(thumbnail),
            ratio: [1.12, 1.2, .91, 1.12, 1.3, 1.03, 1.16, 1.02, 1.12, 1.18, 1.05, 1.12][index % 12],
            alt: item.alt || item.title || (isVideo ? "Vidéo de Madagascar" : "Photo de Madagascar"),
            description: item.description || ""
          };
        })
        .filter(item => item.image);
      empty.textContent = data.length
        ? "Aucun média ne correspond à votre recherche."
        : "Aucun média publié n’est disponible dans la galerie pour le moment.";
      render();
    } catch (error) {
      data = [];
      empty.textContent = "Impossible de charger les photos depuis l’API de la galerie. Réessayez plus tard.";
      count.textContent = "Galerie indisponible";
      empty.hidden = false;
      page.querySelector("#gallery-masonry-grid").hidden = true;
    }
  }

  function lockPageScroll() {
    if (document.body.dataset.masonryScrollLocked === "true") return;
    savedScrollY = window.scrollY || window.pageYOffset || 0;
    savedBodyStyles = {
      position: document.body.style.position,
      top: document.body.style.top,
      left: document.body.style.left,
      right: document.body.style.right,
      width: document.body.style.width,
      overflow: document.body.style.overflow
    };
    document.body.dataset.masonryScrollLocked = "true";
    document.body.style.position = "fixed";
    document.body.style.top = "-" + savedScrollY + "px";
    document.body.style.left = "0";
    document.body.style.right = "0";
    document.body.style.width = "100%";
    document.body.style.overflow = "hidden";
    document.documentElement.style.overflow = "hidden";
  }
  function unlockPageScroll() {
    if (document.body.dataset.masonryScrollLocked !== "true") return;
    const saved = savedBodyStyles || {};
    document.body.style.position = saved.position || "";
    document.body.style.top = saved.top || "";
    document.body.style.left = saved.left || "";
    document.body.style.right = saved.right || "";
    document.body.style.width = saved.width || "";
    document.body.style.overflow = saved.overflow || "";
    document.documentElement.style.overflow = "";
    delete document.body.dataset.masonryScrollLocked;
    savedBodyStyles = null;
    document.body.classList.remove("gallery-masonry-open");
    window.scrollTo(0, savedScrollY);
  }
  function closeLightbox() {
    if (!lightbox) return;
    if (lightbox.open) lightbox.close();
    unlockPageScroll();
  }
  function openPhoto(photo) {
    if (!lightbox || !lightboxImage || !lightboxCaption) return;
    const idx = visiblePhotos.findIndex(item => item === photo);
    lightboxIndex = idx >= 0 ? idx : 0;
    lockPageScroll();
    renderLightboxPhoto();
    if (!lightbox.open) lightbox.showModal();
    document.body.classList.add("gallery-masonry-open");
    lightbox.querySelector(".gallery-lightbox-close")?.focus();
  }
  function renderLightboxPhoto() {
    const photo = visiblePhotos[lightboxIndex];
    if (!photo || !lightboxImage || !lightboxCaption) return;
    lightboxImage.src = imageUrl(photo.image);
    lightboxImage.alt = photo.alt;
    lightboxCaption.replaceChildren();
    const heading = document.createElement("strong");
    heading.textContent = photo.title;
    const region = document.createElement("span");
    region.textContent = photo.region + " · " + (lightboxIndex + 1) + " / " + visiblePhotos.length;
    lightboxCaption.append(heading, region);
  }
  function navigateLightbox(delta) {
    if (!visiblePhotos.length) return;
    lightboxIndex = (lightboxIndex + delta + visiblePhotos.length) % visiblePhotos.length;
    renderLightboxPhoto();
  }
  function render() {
    columns.forEach(column => column.replaceChildren());
    const term = search.value.trim().toLocaleLowerCase("fr");
    visiblePhotos = data.filter(photo =>
      (activeFilter === "all" || photo.category === activeFilter) &&
      (photo.title + " " + photo.region + " " + photo.alt).toLocaleLowerCase("fr").includes(term)
    );
    visiblePhotos.forEach((photo, index) => {
      const tile = document.createElement("button");
      tile.type = "button";
      tile.className = "gallery-tile";
      tile.style.setProperty("--tile-ratio", String(photo.ratio));
      tile.setAttribute("aria-label", photo.type === "video" ? "Lire la vidéo : " + photo.title : "Agrandir : " + photo.title);
      if (photo.type === "video" && !photo.thumbnail) {
        const poster = document.createElement("span");
        poster.className = "gallery-video-placeholder";
        poster.textContent = "▶ Vidéo";
        tile.append(poster);
      } else {
        const img = document.createElement("img");
        img.src = imageUrl(photo.type === "video" ? photo.thumbnail : photo.image);
        img.alt = photo.alt;
        img.loading = index < 8 ? "eager" : "lazy";
        img.decoding = "async";
        img.addEventListener("error", () => {
          if (photo.type === "video") { img.remove(); return; }
          // Retirer uniquement la photo indisponible : reconstruire toute la mosaïque
          // pendant le défilement provoque des sauts de mise en page et de scroll.
          data = data.filter(item => item !== photo);
          visiblePhotos = visiblePhotos.filter(item => item !== photo);
          tile.remove();
          empty.hidden = visiblePhotos.length > 0;
          page.querySelector("#gallery-masonry-grid").hidden = visiblePhotos.length === 0;
          count.textContent = visiblePhotos.length + (visiblePhotos.length > 1 ? " médias affichés" : " média affiché");
        }, { once: true });
        tile.append(img);
      }
      if (photo.type === "video") {
        const play = document.createElement("span");
        play.className = "gallery-video-play";
        play.setAttribute("aria-hidden", "true");
        play.textContent = "▶";
        tile.append(play);
      }
      const caption = document.createElement("span");
      caption.className = "gallery-tile-caption";
      const heading = document.createElement("strong");
      heading.textContent = photo.title;
      const location = document.createElement("small");
      location.textContent = photo.region;
      caption.append(heading, location);
      tile.append(caption);
      tile.addEventListener("click", () => {
        if (photo.type === "video") {
          window.open(imageUrl(photo.image), "_blank", "noopener");
          return;
        }
        openPhoto(photo);
      });
      columns[index % columns.length].append(tile);
    });
    empty.hidden = visiblePhotos.length > 0;
    page.querySelector("#gallery-masonry-grid").hidden = visiblePhotos.length === 0;
    count.textContent = visiblePhotos.length + (visiblePhotos.length > 1 ? " médias affichés" : " média affiché");
  }
  filters.forEach(filter => filter.addEventListener("click", () => {
    activeFilter = filter.dataset.filter;
    filters.forEach(item => {
      const active = item === filter;
      item.classList.toggle("is-active", active);
      item.setAttribute("aria-pressed", String(active));
    });
    render();
  }));
  search.addEventListener("input", render);
  if (lightbox) {
    /* Navigation tactile : glisser horizontalement pour changer de photo sur mobile. */
    let touchStartX = 0;
    let touchStartY = 0;
    lightbox.addEventListener("touchstart", event => {
      if (!lightbox.open || !event.changedTouches || !event.changedTouches.length) return;
      touchStartX = event.changedTouches[0].clientX;
      touchStartY = event.changedTouches[0].clientY;
    }, { passive: true });
    lightbox.addEventListener("touchend", event => {
      if (!lightbox.open || !event.changedTouches || !event.changedTouches.length) return;
      const touch = event.changedTouches[0];
      const deltaX = touch.clientX - touchStartX;
      const deltaY = touch.clientY - touchStartY;
      if (Math.abs(deltaX) < 45 || Math.abs(deltaX) < Math.abs(deltaY) * 1.25) return;
      navigateLightbox(deltaX < 0 ? 1 : -1);
    }, { passive: true });
    lightbox.querySelector(".gallery-lightbox-close")?.addEventListener("click", closeLightbox);
    lightbox.querySelector(".gallery-lightbox-prev")?.addEventListener("click", () => navigateLightbox(-1));
    lightbox.querySelector(".gallery-lightbox-next")?.addEventListener("click", () => navigateLightbox(1));
    lightbox.addEventListener("click", event => {
      if (event.target === lightbox) closeLightbox();
    });
    lightbox.addEventListener("close", unlockPageScroll);
    document.addEventListener("keydown", event => {
      if (!lightbox.open) return;
      if (event.key === "Escape") closeLightbox();
      else if (event.key === "ArrowLeft") navigateLightbox(-1);
      else if (event.key === "ArrowRight") navigateLightbox(1);
    });
  }
  count.textContent = "Chargement des photos…";
  loadGallery();
})();