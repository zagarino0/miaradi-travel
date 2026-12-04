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

  const data = [
    {title:"Allée des Baobabs",region:"Région Menabe",category:"landscape",image:"Walking_the_Avenue_of_the_Baobabs.jpg",ratio:1.12,alt:"Baobabs majestueux de Madagascar"},
    {title:"Indri d’Andasibe",region:"Faune endémique",category:"wildlife",image:"Indri_Andasibe.JPG",ratio:1.2,alt:"Indri dans la forêt humide d’Andasibe"},
    {title:"Cascade naturelle",region:"Région Analamanga",category:"landscape",image:"Andasibe-Mantadia_National_Park.jpg",ratio:.91,alt:"Végétation luxuriante et cascade naturelle"},
    {title:"Anakao",region:"Côte Sud-Ouest",category:"coast",image:"Nosy_Iranja_Madagascar.jpg",ratio:1.12,alt:"Lagon turquoise et plage de sable blanc"},
    {title:"Massif de l’Isalo",region:"Région Ihorombe",category:"adventure",image:"Isalo-madagascar.jpg",ratio:1.3,alt:"Montagnes rocheuses du massif de l’Isalo"},
    {title:"Caméléon de Madagascar",region:"Faune endémique",category:"wildlife",image:"Furcifer_pardalis.jpg",ratio:1.03,alt:"Caméléon coloré de Madagascar"},
    {title:"Nosy Be",region:"Plages & lagons",category:"coast",image:"Beach_at_Nosy_Be.jpg",ratio:1.16,alt:"Plage et lagon lumineux de Nosy Be"},
    {title:"Pirogue au coucher du soleil",region:"Littoral malgache",category:"coast",image:"Madagascar_RN7.jpg",ratio:1.02,alt:"Paysage du littoral malgache au coucher du soleil"},
    {title:"Artisanat local",region:"Culture malgache",category:"culture",image:"Malagasy_crafts.jpg",ratio:1.12,alt:"Objets artisanaux et savoir-faire malgaches"},
    {title:"Les forêts de l’Est",region:"Andasibe · Est",category:"wildlife",image:"Andasibe-Mantadia_National_Park.jpg",ratio:1.18,alt:"Forêt humide de l’Est de Madagascar"},
    {title:"Canyons du Sud",region:"Région Ihorombe",category:"adventure",image:"Isalo_landscape.jpg",ratio:1.05,alt:"Canyons et vastes espaces du Sud"},
    {title:"Tsingy de Bemaraha",region:"Ouest malgache",category:"adventure",image:"Tsingy_de_Bemaraha,_Madagascar.jpg",ratio:1.12,alt:"Formations calcaires spectaculaires des Tsingy"},
    {title:"Lémurien dans les arbres",region:"Faune endémique",category:"wildlife",image:"Indri_indri_Andasibe.jpg",ratio:.94,alt:"Lémurien observé dans la végétation"},
    {title:"Paysages des Hautes Terres",region:"Centre de Madagascar",category:"landscape",image:"Antsirabe_Madagascar_landscape.jpg",ratio:1.14,alt:"Paysages vallonnés des Hautes Terres"},
    {title:"Plage de Sainte-Marie",region:"Côte Est",category:"coast",image:"Sainte_Marie_Madagascar_beach.jpg",ratio:1.04,alt:"Littoral et plages de Sainte-Marie"},
    {title:"Rencontres malgaches",region:"Culture malgache",category:"culture",image:"Madagascar_Highlands_landscape.jpg",ratio:1.14,alt:"Vie et traditions de Madagascar"},
    {title:"Route vers le Sud",region:"Route nationale 7",category:"adventure",image:"Isalo-madagascar.jpg",ratio:1.22,alt:"La route et les paysages du Sud malgache"},
    {title:"Forêt tropicale",region:"Faune & flore",category:"wildlife",image:"Andasibe-Mantadia_National_Park.jpg",ratio:1,alt:"Canopée de la forêt tropicale"},
    {title:"Baobabs de l’Ouest",region:"Région Menabe",category:"landscape",image:"Avenue_of_the_Baobabs_Madagascar.jpg",ratio:1.16,alt:"Baobabs dans les paysages de l’Ouest"},
    {title:"Eaux turquoise",region:"Plages & lagons",category:"coast",image:"Beach_at_Nosy_Be.jpg",ratio:1,alt:"Eaux claires d’un lagon malgache"}
  ];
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

  const imageUrl = file => "https://commons.wikimedia.org/wiki/Special:FilePath/" + file.split("/").map(encodeURIComponent).join("/") + "?width=1200";

  function closeLightbox() {
    if (!lightbox) return;
    if (lightbox.open) lightbox.close();
    document.body.classList.remove("gallery-masonry-open");
  }
  function openPhoto(photo) {
    if (!lightbox || !lightboxImage || !lightboxCaption) return;
    const idx = visiblePhotos.findIndex(item => item === photo);
    lightboxIndex = idx >= 0 ? idx : 0;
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
      tile.setAttribute("aria-label", "Agrandir : " + photo.title);
      const img = document.createElement("img");
      img.src = imageUrl(photo.image);
      img.alt = photo.alt;
      img.loading = index < 8 ? "eager" : "lazy";
      img.decoding = "async";
      img.addEventListener("error", () => {
        tile.classList.add("gallery-image-unavailable");
        img.alt = "Image indisponible : " + photo.alt;
      });
      const caption = document.createElement("span");
      caption.className = "gallery-tile-caption";
      const heading = document.createElement("strong");
      heading.textContent = photo.title;
      const location = document.createElement("small");
      location.textContent = photo.region;
      caption.append(heading, location);
      tile.append(img, caption);
      tile.addEventListener("click", () => openPhoto(photo));
      columns[index % columns.length].append(tile);
    });
    empty.hidden = visiblePhotos.length > 0;
    page.querySelector("#gallery-masonry-grid").hidden = visiblePhotos.length === 0;
    count.textContent = visiblePhotos.length + (visiblePhotos.length > 1 ? " photos affichées" : " photo affichée");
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
    lightbox.querySelector(".gallery-lightbox-close")?.addEventListener("click", closeLightbox);
    lightbox.querySelector(".gallery-lightbox-prev")?.addEventListener("click", () => navigateLightbox(-1));
    lightbox.querySelector(".gallery-lightbox-next")?.addEventListener("click", () => navigateLightbox(1));
    lightbox.addEventListener("click", event => {
      if (event.target === lightbox) closeLightbox();
    });
    lightbox.addEventListener("close", () => document.body.classList.remove("gallery-masonry-open"));
    document.addEventListener("keydown", event => {
      if (!lightbox.open) return;
      if (event.key === "Escape") closeLightbox();
      else if (event.key === "ArrowLeft") navigateLightbox(-1);
      else if (event.key === "ArrowRight") navigateLightbox(1);
    });
  }
  render();
})();