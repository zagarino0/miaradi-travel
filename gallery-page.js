(() => {
  "use strict";

  const API_BASE = "backend/public/api/";
  const LANGUAGE = (document.documentElement.lang || "fr").toLowerCase() === "en" ? "en" : "fr";
  const $ = (id) => document.getElementById(id);
  const params = new URLSearchParams(window.location.search);
  const requestedCircuit = (params.get("circuit") || "").trim();

  const image = $("gallery-stage-image");
  const video = $("gallery-stage-video");
  const stage = $("gallery-stage");
  const fallback = $("gallery-unavailable");
  const title = $("gallery-stage-title");
  const description = $("gallery-stage-description");
  const counter = $("gallery-page-counter");
  const thumbs = $("gallery-page-thumbnails");
  const suggestionsGrid = $("gallery-suggestions-grid");
  const prevButton = $("gallery-page-prev");
  const nextButton = $("gallery-page-next");
  const suggestionsPrev = $("gallery-suggestions-prev");
  const suggestionsNext = $("gallery-suggestions-next");

  let circuits = [];
  let activeCircuit = null;
  let allMedia = [];
  let activeIndex = 0;
  let frame = null;
  let autoplayTimer = null;
  let isManuallyPaused = false;
  const toggleButton = $("gallery-page-toggle");
  const fullscreenButton = $("gallery-page-fullscreen");
  const lightbox = $("gallery-lightbox");
  const lightboxImage = $("gallery-lightbox-image");
  const lightboxCaption = $("gallery-lightbox-caption");
  const lightboxClose = $("gallery-lightbox-close");
  const lightboxPrev = $("gallery-lightbox-prev");
  const lightboxNext = $("gallery-lightbox-next");
  const AUTOPLAY_DELAY = 3000;

  const text = (value, backup = "") => String(value == null || value === "" ? backup : value);
  const normalize = (value) => text(value).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
  const isVideo = (item) => { const type = normalize(item && (item.type || item.media_type || item.mediaType || item.kind)); const url = text(item && (item.url || item.external_url || item.src || item.video_url || item.file_path)); return /video|youtube|vimeo|mp4|webm|ogg/.test(type) || /\.(mp4|webm|ogg)(?:[?#].*)?$/i.test(url) || /(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:watch|embed|shorts|live)|vimeo\.com\/)/i.test(url); };
  const rootUrl = (value) => {
    if (!value) return "";
    try { return new URL(value, document.baseURI).href; } catch (_) { return ""; }
  };

  async function getJson(url) {
    const response = await fetch(url, { headers: { Accept: "application/json" }, credentials: "same-origin", cache: "no-store" });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) {
      throw new Error(payload.error?.message || "Impossible de charger les données de la galerie.");
    }
    if (payload.error) throw new Error(payload.error.message || "Une erreur est survenue.");
    return payload;
  }

  function clearCurrentMedia() {
    if (video) {
      video.pause();
      video.hidden = true;
      video.onerror = null;
      video.removeAttribute("src");
      video.load();
    }
    if (frame) {
      frame.remove();
      frame = null;
    }
    image.hidden = true;
    image.onerror = null;
    image.removeAttribute("src");
  }

  function showUnavailable(message) {
    clearCurrentMedia();
    fallback.hidden = false;
    fallback.querySelector("strong").textContent = message || (allMedia[activeIndex] && isVideo(allMedia[activeIndex])
      ? "Vidéo momentanément indisponible"
      : "Photo momentanément indisponible");
  }

  function videoEmbedUrl(rawUrl) {
    try {
      const url = new URL(rawUrl);
      const host = url.hostname.replace(/^www\./, "").toLowerCase();
      if (host === "youtu.be") {
        const id = url.pathname.split("/").filter(Boolean)[0];
        return id ? "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(id) + "?autoplay=1&mute=1&playsinline=1&rel=0" : "";
      }
      if (host === "youtube.com" || host === "m.youtube.com" || host === "youtube-nocookie.com") {
        let id = url.searchParams.get("v");
        if (!id && /^\/(embed|shorts|live)\//.test(url.pathname)) id = url.pathname.split("/")[2];
        return id ? "https://www.youtube-nocookie.com/embed/" + encodeURIComponent(id) + "?autoplay=1&mute=1&playsinline=1&rel=0" : "";
      }
      if (host === "vimeo.com" || host === "player.vimeo.com") {
        const match = url.pathname.match(/(?:video\/)?(\d+)/);
        return match ? "https://player.vimeo.com/video/" + match[1] + "?autoplay=1&muted=1&playsinline=1" : "";
      }
    } catch (_) {}
    return "";
  }

  function renderMediaContent(item) {
    clearCurrentMedia();
    fallback.hidden = true;

    if (isVideo(item)) {
      const mediaUrl = rootUrl(item.url);
      if (/\.(mp4|webm|ogg)(?:[?#].*)?$/i.test(text(item.url))) {
        video.hidden = false;
        video.autoplay = true;
        video.muted = true;
        video.defaultMuted = true;
        video.playsInline = true;
        video.setAttribute("playsinline", "");
        video.setAttribute("autoplay", "");
        video.setAttribute("muted", "");
        video.onerror = () => showUnavailable("Vidéo momentanément indisponible");
        video.src = mediaUrl;
        video.load();
        const playAttempt = video.play();
        if (playAttempt && typeof playAttempt.catch === "function") {
          playAttempt.catch(() => {
            // Le navigateur peut bloquer la lecture automatique selon ses réglages.
            // La vidéo reste disponible avec les contrôles pour lancer la lecture manuellement.
          });
        }
        return;
      }

      const embed = videoEmbedUrl(text(item.url));
      if (embed) {
        frame = document.createElement("iframe");
        frame.className = "gallery-page-stage-embed";
        frame.src = embed;
        frame.title = text(item.title, "Vidéo MIARADI-TRAVEL");
        frame.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
        frame.allowFullscreen = true;
        frame.loading = "eager";
        frame.referrerPolicy = "strict-origin-when-cross-origin";
        frame.addEventListener("error", () => showUnavailable("Vidéo momentanément indisponible"), { once: true });
        stage.insertBefore(frame, fallback);
        return;
      }

      showUnavailable("Lien vidéo indisponible");
      return;
    }

    image.hidden = false;
    image.alt = text(item.alt, text(item.title));
    image.onerror = () => showUnavailable("Photo momentanément indisponible");
    image.src = rootUrl(item.url);
  }

  function updateCounter() {
    counter.textContent = allMedia.length
      ? String(activeIndex + 1).padStart(2, "0") + " / " + String(allMedia.length).padStart(2, "0")
      : "00 / 00";
  }

  function showMedia(nextIndex) {
    if (!allMedia.length) {
      activeIndex = 0;
      title.textContent = "Aucun média publié pour ce circuit";
      description.textContent = "Les photos et vidéos de ce circuit apparaîtront ici dès leur publication dans l’administration.";
      updateCounter();
      prevButton.disabled = true;
      nextButton.disabled = true;
      thumbs.replaceChildren();
      showUnavailable("Galerie en cours de préparation");
      return;
    }

    activeIndex = (nextIndex + allMedia.length) % allMedia.length;
    const item = allMedia[activeIndex];
    const currentCircuitTitle = item.circuit && item.circuit.title ? item.circuit.title : (activeCircuit && activeCircuit.title ? activeCircuit.title : "");
    const circuitTitleElement = $("gallery-active-circuit-title");
    if (circuitTitleElement) circuitTitleElement.textContent = currentCircuitTitle;
    renderMediaContent(item);

    title.textContent = text(item.title, isVideo(item) ? "Vidéo du circuit" : "Photo du circuit");
    description.textContent = [item.circuit && item.circuit.title, text(item.description, activeCircuit && activeCircuit.summary || "Découvrez ce paysage de Madagascar.")].filter(Boolean).join(" · ");
    updateCounter();

    thumbs.querySelectorAll("[data-index]").forEach((button) => {
      const selected = Number(button.dataset.index) === activeIndex;
      button.classList.toggle("is-active", selected);
      button.setAttribute("aria-pressed", String(selected));
      if (selected) button.scrollIntoView({ behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block: "nearest", inline: "nearest" });
    });

    prevButton.disabled = allMedia.length < 2;
    nextButton.disabled = allMedia.length < 2;
    scheduleAutoAdvance();
    syncLightbox();
  }

  function stopAutoAdvance() {
    if (autoplayTimer !== null) {
      window.clearTimeout(autoplayTimer);
      autoplayTimer = null;
    }
  }

  function scheduleAutoAdvance() {
    stopAutoAdvance();
    if (isManuallyPaused || (lightbox && lightbox.open) || allMedia.length < 2 || document.hidden ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
        stage.matches(":hover") || stage.contains(document.activeElement)) return;

    // Les vidéos restent sous le contrôle du visiteur : seul le diaporama photo avance seul.
    if (isVideo(allMedia[activeIndex])) return;

    autoplayTimer = window.setTimeout(() => {
      autoplayTimer = null;
      showMedia(activeIndex + 1);
    }, AUTOPLAY_DELAY);
  }

  function renderThumbnails() {
    thumbs.replaceChildren();
    allMedia.forEach((item, index) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "gallery-page-thumb" + (isVideo(item) ? " is-video" : "");
      button.dataset.index = String(index);
      button.setAttribute("aria-pressed", "false");
      button.setAttribute("aria-label", text(item.title, "Média") + " — " + text(item.description, ""));
      button.addEventListener("click", () => showMedia(index));

      if (isVideo(item)) {
        const posterUrl = rootUrl(item.thumbnail);
        if (posterUrl) {
          const poster = document.createElement("img");
          poster.alt = "";
          poster.loading = "lazy";
          poster.src = posterUrl;
          poster.onerror = () => {
            poster.remove();
            button.classList.add("is-unavailable");
          };
          button.append(poster);
        } else {
          button.classList.add("is-unavailable");
          const label = document.createElement("span");
          label.className = "gallery-page-thumb-label";
          label.textContent = "▶ Vidéo";
          button.append(label);
        }
      } else {
        const thumb = document.createElement("img");
        thumb.alt = "";
        thumb.loading = "lazy";
        thumb.src = rootUrl(item.thumbnail || item.url);
        thumb.onerror = () => {
          thumb.remove();
          button.classList.add("is-unavailable");
          const label = document.createElement("span");
          label.className = "gallery-page-thumb-label";
          label.textContent = "Photo indisponible";
          button.append(label);
        };
        button.append(thumb);
      }

      const caption = document.createElement("span");
      caption.className = "gallery-page-thumb-label";
      caption.textContent = text(item.title, isVideo(item) ? "Vidéo" : "Photo");
      button.append(caption);
      thumbs.append(button);
    });
  }

  function circuitMatches(circuit, requested) {
    const needle = normalize(requested);
    return normalize(circuit.id) === needle ||
      normalize(circuit.slug) === needle ||
      normalize(circuit.title) === needle;
  }

  function chooseCircuit(list) {
    if (!list.length) return null;
    if (requestedCircuit) {
      const found = list.find((circuit) => circuitMatches(circuit, requestedCircuit));
      if (found) return found;
    }
    return list[0];
  }

  function setCircuitHeader(circuit, media) {
    activeCircuit = circuit;
    $("gallery-active-circuit-title").textContent = circuit.title || "";
    $("gallery-page-title").textContent = circuit.title;
    $("gallery-region").textContent = text(circuit.region, "MADAGASCAR · INSPIRATIONS").toUpperCase();
    $("gallery-region-short").textContent = text(circuit.region, "Madagascar");
    $("gallery-theme").textContent = text(circuit.theme, "Découverte");
    $("gallery-page-description").textContent = text(circuit.summary, "Découvrez Madagascar à travers nos inspirations de voyage.");
    $("gallery-media-count").textContent = media.length + " média" + (media.length > 1 ? "s" : "");
    $("gallery-page-thumbs-count").textContent = String(media.length).padStart(2, "0") + " MÉDIAS";
    $("gallery-page-quote").href = "index.html?circuit=" + encodeURIComponent(circuit.slug || circuit.id) + "#contact";
    document.title = circuit.title + " — Galerie MIARADI-TRAVEL";
  }

  function renderSuggestions(suggestions, mediaByCircuit) {
    suggestionsGrid.replaceChildren();
    if (!suggestions.length) {
      const note = document.createElement("p");
      note.className = "gallery-suggestions-empty";
      note.textContent = "D’autres circuits seront bientôt disponibles.";
      suggestionsGrid.append(note);
      return;
    }

    suggestions.forEach((circuit) => {
      const media = mediaByCircuit.get(String(circuit.id)) || [];
      const cover = media.find((item) => item.type !== "video" && item.url) || null;
      const card = document.createElement("article");
      card.className = "gallery-suggestion-card";

      const mainLink = document.createElement("a");
      mainLink.className = "gallery-suggestion-main";
      mainLink.href = "galerie.html?circuit=" + encodeURIComponent(circuit.slug || circuit.id);

      const visual = document.createElement("div");
      visual.className = "gallery-suggestion-image";
      if (cover) {
        const img = document.createElement("img");
        img.src = rootUrl(cover.thumbnail || cover.url);
        img.alt = text(cover.alt, text(cover.title, circuit.title));
        img.loading = "lazy";
        img.onerror = () => {
          img.remove();
          visual.classList.add("is-image-unavailable");
        };
        visual.append(img);
      } else if (circuit.image) {
        const img = document.createElement("img");
        img.src = rootUrl(circuit.image);
        img.alt = circuit.title;
        img.loading = "lazy";
        img.onerror = () => {
          img.remove();
          visual.classList.add("is-image-unavailable");
        };
        visual.append(img);
      } else {
        visual.classList.add("is-image-unavailable");
      }

      const badge = document.createElement("span");
      badge.textContent = text(circuit.region, "Madagascar");
      visual.append(badge);

      const copy = document.createElement("div");
      copy.className = "gallery-suggestion-copy";
      const heading = document.createElement("h3");
      heading.textContent = circuit.title;
      const summary = document.createElement("p");
      summary.textContent = text(circuit.summary, "Découvrez ce circuit à Madagascar.");
      copy.append(heading, summary);
      mainLink.append(visual, copy);
      card.append(mainLink);

      const actions = document.createElement("div");
      actions.className = "gallery-suggestion-actions";
      const photosLink = document.createElement("a");
      photosLink.className = "gallery-suggestion-gallery-link";
      photosLink.href = mainLink.href;
      photosLink.setAttribute("aria-label", "Découvrir les photos du circuit " + circuit.title);
      photosLink.innerHTML = 'Découvrir les photos <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>';
      actions.append(photosLink);
      const circuitVideos = media.filter((item) => isVideo(item));
      const videoLink = document.createElement("a");
      videoLink.className = "gallery-suggestion-video" + (circuitVideos.length ? "" : " is-video-unavailable");
      videoLink.href = "galerie.html?circuit=" + encodeURIComponent(circuit.slug || circuit.id) + "&media=video";
      videoLink.setAttribute("aria-label", circuitVideos.length
        ? "Voir la vidéo du circuit " + circuit.title
        : "Vidéo bientôt disponible pour " + circuit.title);
      videoLink.innerHTML = circuitVideos.length
        ? '<span aria-hidden="true">▶</span> Voir la vidéo' + (circuitVideos.length > 1 ? " (" + circuitVideos.length + ")" : "")
        : '<span aria-hidden="true">▶</span> Vidéo à venir';
      actions.append(videoLink);
      card.append(actions);
      suggestionsGrid.append(card);
    });

    // Carrousel infini : avance vers la gauche toutes les 3 secondes,
    // avec une copie des cartes pour éviter le retour visuel au début.
    if (suggestionsGrid._autoSlideTimer) {
      window.clearInterval(suggestionsGrid._autoSlideTimer);
      suggestionsGrid._autoSlideTimer = null;
    }
    suggestionsGrid.querySelectorAll("[data-carousel-clone]").forEach((node) => node.remove());
    const visibleCount = window.matchMedia("(min-width: 1101px)").matches ? 4
      : window.matchMedia("(min-width: 701px)").matches ? 3 : 1;
    const originalCards = Array.from(suggestionsGrid.querySelectorAll(".gallery-suggestion-card"));
    const reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    suggestionsGrid._carouselLoopWidth = 0;
    suggestionsGrid._carouselVisibleCount = visibleCount;
    if (originalCards.length > visibleCount) {
      originalCards.forEach((card) => {
        const clone = card.cloneNode(true);
        clone.dataset.carouselClone = "true";
        clone.setAttribute("aria-hidden", "true");
        clone.querySelectorAll("a, button, [tabindex]").forEach((item) => item.setAttribute("tabindex", "-1"));
        suggestionsGrid.append(clone);
      });
      const firstClone = suggestionsGrid.querySelector("[data-carousel-clone]");
      suggestionsGrid._carouselLoopWidth = firstClone.offsetLeft - originalCards[0].offsetLeft;
    }
    if (!reduceMotion && suggestionsGrid._carouselLoopWidth > 0) {
      let paused = false;
      const advance = () => {
        if (paused || !suggestionsGrid._carouselLoopWidth) return;
        const first = suggestionsGrid.querySelector(".gallery-suggestion-card");
        const styles = getComputedStyle(suggestionsGrid);
        const gap = parseFloat(styles.columnGap || styles.gap) || 0;
        const step = first.getBoundingClientRect().width + gap;
        const loopWidth = suggestionsGrid._carouselLoopWidth;
        const target = suggestionsGrid.scrollLeft + step;
        suggestionsGrid.scrollTo({ left: target, behavior: "smooth" });
        if (target >= loopWidth - 2) {
          window.setTimeout(() => {
            if (suggestionsGrid.scrollLeft >= loopWidth - 2) {
              suggestionsGrid.scrollLeft -= loopWidth;
            }
          }, 550);
        }
      };
      suggestionsGrid._autoSlideTimer = window.setInterval(advance, 3000);
      suggestionsGrid.addEventListener("mouseenter", () => { paused = true; });
      suggestionsGrid.addEventListener("mouseleave", () => { paused = false; });
      suggestionsGrid.addEventListener("focusin", () => { paused = true; });
      suggestionsGrid.addEventListener("focusout", () => { paused = false; });
      suggestionsGrid.addEventListener("touchstart", () => { paused = true; }, { passive: true });
      suggestionsGrid.addEventListener("touchend", () => { paused = false; }, { passive: true });
    }
  }


  function syncLightbox() {
    if (!lightbox || !lightbox.open) return;
    const item = allMedia[activeIndex];
    if (!item || isVideo(item)) {
      lightboxImage.removeAttribute("src");
      lightboxImage.alt = "";
      lightboxCaption.textContent = item ? "Les vidéos restent visibles dans la galerie." : "";
      return;
    }
    lightboxImage.src = rootUrl(item.url);
    lightboxImage.alt = text(item.alt, text(item.title, "Photo de Madagascar"));
    lightboxCaption.textContent = text(item.title, "Photo de Madagascar") + " · " + (activeIndex + 1) + " / " + allMedia.length;
  }

  function openLightbox() {
    const item = allMedia[activeIndex];
    if (!item || isVideo(item)) return;
    if (typeof lightbox.showModal === "function") lightbox.showModal();
    syncLightbox();
    stopAutoAdvance();
  }

  function closeLightbox() {
    if (lightbox && lightbox.open) lightbox.close();
    scheduleAutoAdvance();
  }

  if (fullscreenButton) fullscreenButton.addEventListener("click", openLightbox);
  if (lightboxClose) lightboxClose.addEventListener("click", closeLightbox);
  if (lightboxPrev) lightboxPrev.addEventListener("click", () => { showMedia(activeIndex - 1); syncLightbox(); });
  if (lightboxNext) lightboxNext.addEventListener("click", () => { showMedia(activeIndex + 1); syncLightbox(); });
  if (lightbox) {
    lightbox.addEventListener("click", (event) => { if (event.target === lightbox) closeLightbox(); });
    lightbox.addEventListener("close", scheduleAutoAdvance);
  }
  document.addEventListener("keydown", (event) => {
    if (lightbox && lightbox.open) {
      if (event.key === "ArrowLeft") { event.preventDefault(); showMedia(activeIndex - 1); syncLightbox(); }
      if (event.key === "ArrowRight") { event.preventDefault(); showMedia(activeIndex + 1); syncLightbox(); }
      if (event.key === "Escape") closeLightbox();
      return;
    }
  });


  let galleryTouchStartX = 0;
  let galleryTouchStartY = 0;
  if (stage) {
    stage.addEventListener("touchstart", (event) => {
      const touch = event.changedTouches && event.changedTouches[0];
      if (!touch) return;
      galleryTouchStartX = touch.clientX;
      galleryTouchStartY = touch.clientY;
    }, { passive: true });
    stage.addEventListener("touchend", (event) => {
      const touch = event.changedTouches && event.changedTouches[0];
      if (!touch) return;
      const dx = touch.clientX - galleryTouchStartX;
      const dy = touch.clientY - galleryTouchStartY;
      if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.25) {
        showMedia(activeIndex + (dx < 0 ? 1 : -1));
      }
    }, { passive: true });
  }

  async function init() {
    try {
      const circuitPayload = await getJson(API_BASE + "circuits.php?lang=" + encodeURIComponent(LANGUAGE));
      circuits = Array.isArray(circuitPayload.data) ? circuitPayload.data : [];
      if (!circuits.length) throw new Error("Aucun circuit publié n’est disponible pour le moment.");

      $("gallery-page-title").innerHTML = "Des paysages qui racontent <em>une histoire.</em>";
      $("gallery-page-description").textContent = "Explorez les régions, les rencontres et les merveilles de Madagascar à travers notre galerie.";
      $("gallery-region").textContent = "MADAGASCAR EN IMAGES";
      $("gallery-region-short").textContent = "Toutes les régions";
      $("gallery-theme").textContent = "Toutes les thématiques";
      document.title = "Madagascar en images — MIARADI-TRAVEL";

      let pages = [];
      try {
        const pagesPayload = await getJson(API_BASE + "circuit-pages.php?lang=" + encodeURIComponent(LANGUAGE));
        pages = Array.isArray(pagesPayload.data) ? pagesPayload.data : [];
      } catch (_) {
        // Les photos de la galerie restent disponibles même si les pages d'itinéraire ne répondent pas.
      }

      const mediaByCircuit = new Map();
      const globalSeen = new Set();
      allMedia = [];

      for (const circuit of circuits) {
        const circuitPage = pages.find((page) =>
          String(page.id) === String(circuit.id) ||
          normalize(page.slug) === normalize(circuit.slug) ||
          normalize(page.title_fr) === normalize(circuit.title)
        );
        const circuitMedia = [];
        const localSeen = new Set();

        const addMedia = (mediaItem, source, fallbackTitle) => {
          if (!mediaItem) return;
          const url = text(mediaItem.url || mediaItem.external_url || mediaItem.src || mediaItem.video_url || mediaItem.file_path || mediaItem.path).trim();
          const key = rootUrl(url) || url;
          if (!url || localSeen.has(key) || globalSeen.has(key)) return;
          const videoItem = isVideo({ ...mediaItem, url });
          localSeen.add(key);
          globalSeen.add(key);
          circuitMedia.push({
            id: text(mediaItem.id, "circuit-" + circuit.id + "-media-" + circuitMedia.length),
            circuit: { id: circuit.id, slug: circuit.slug, title: circuit.title },
            type: videoItem ? "video" : "image",
            source,
            title: text(mediaItem.title, text(mediaItem.alt, videoItem ? "Vidéo — " + circuit.title : fallbackTitle || circuit.title)),
            description: text(mediaItem.description, text(mediaItem.alt, text(circuit.summary, circuit.title))),
            alt: text(mediaItem.alt, text(mediaItem.title, circuit.title)),
            url,
            thumbnail: text(mediaItem.thumbnail, text(mediaItem.thumbnail_url, videoItem ? "" : url)),
            isHero: source === "circuit-cover"
          });
        };

        // La couverture ouvre chaque série, suivie des photos de l'itinéraire.
        if (circuit.image) addMedia({ url: circuit.image, title: circuit.title, alt: circuit.title, description: circuit.summary, type: "image" }, "circuit-cover", circuit.title);
        if (circuitPage && Array.isArray(circuitPage.gallery)) {
          circuitPage.gallery.forEach((mediaItem, index) => {
            addMedia(mediaItem, index === 0 && !circuit.image ? "circuit-cover" : "itinerary", circuit.title);
          });
        }

        try {
          const mediaPayload = await getJson(API_BASE + "gallery.php?circuit_id=" + encodeURIComponent(circuit.id) + "&lang=" + encodeURIComponent(LANGUAGE));
          const galleryMedia = Array.isArray(mediaPayload.data) ? mediaPayload.data : [];
          galleryMedia.forEach((mediaItem) => addMedia(mediaItem, "gallery", circuit.title));
        } catch (_) {
          // On conserve les photos déjà chargées pour ce circuit.
        }

        mediaByCircuit.set(String(circuit.id), circuitMedia);
        allMedia.push(...circuitMedia);
      }

      // Une URL ?circuit=... doit ouvrir la galerie du circuit demandé.
      // Sans paramètre, on conserve la galerie globale de tous les circuits.
      const selectedCircuit = requestedCircuit ? chooseCircuit(circuits) : null;
      if (selectedCircuit) {
        activeCircuit = selectedCircuit;
        allMedia = mediaByCircuit.get(String(selectedCircuit.id)) || [];
        if (normalize(params.get("media")) === "video") {
          allMedia = allMedia.filter((item) => isVideo(item));
          activeIndex = 0;
        }
        setCircuitHeader(selectedCircuit, allMedia);
      } else {
        $("gallery-media-count").textContent = allMedia.length + " photo" + (allMedia.length > 1 ? "s" : "");
        $("gallery-page-thumbs-count").textContent = String(allMedia.length).padStart(2, "0") + " PHOTOS";
        $("gallery-page-quote").href = "index.html#contact";
        $("gallery-page-quote").innerHTML = "Imaginer mon voyage <svg class=\"icon\" viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path d=\"M7 17 17 7M7 7h10v10\"/></svg>";
        activeCircuit = allMedia.length && allMedia[0].circuit
          ? circuits.find((circuit) => String(circuit.id) === String(allMedia[0].circuit.id)) || circuits[0]
          : circuits[0];
      }

      renderThumbnails();
      showMedia(activeIndex);

      const suggestions = circuits.filter((circuit) =>
        (mediaByCircuit.get(String(circuit.id)) || []).length > 0 &&
        (!selectedCircuit || String(circuit.id) !== String(selectedCircuit.id))
      );
      renderSuggestions(suggestions, mediaByCircuit);
      requestAnimationFrame(updateSuggestionsControls);

      if (!allMedia.length) {
        const status = $("gallery-page-load-status");
        if (status) {
          status.hidden = false;
          status.textContent = "Aucune photo publiée n’a été trouvée. Ajoutez des photos aux circuits ou à la galerie depuis l’administration.";
        }
      }
    } catch (error) {
      // Keep the error handler resilient: some optional counters/sections may not
      // exist on every gallery layout, and must not mask the original failure.
      const pageTitle = $("gallery-page-title");
      const pageDescription = $("gallery-page-description");
      const region = $("gallery-region");
      const regionShort = $("gallery-region-short");
      const mediaCount = $("gallery-media-count");
      const thumbsCount = $("gallery-page-thumbs-count");
      if (pageTitle) pageTitle.textContent = "Galerie momentanément indisponible";
      if (pageDescription) pageDescription.textContent = error.message || "Impossible de charger les photos de Madagascar.";
      if (region) region.textContent = "MIARADI-TRAVEL";
      if (regionShort) regionShort.textContent = "Madagascar";
      if (mediaCount) mediaCount.textContent = "0 photo";
      if (thumbsCount) thumbsCount.textContent = "00 PHOTOS";
      if (title) title.textContent = "La galerie n’a pas pu être chargée";
      if (description) description.textContent = "Vérifiez que l’API PHP et la base de données sont accessibles.";
      if (thumbs) thumbs.replaceChildren();
      if (suggestionsGrid) suggestionsGrid.replaceChildren();
      updateSuggestionsControls();
      if (fallback) showUnavailable("Galerie momentanément indisponible");
      if (prevButton) prevButton.disabled = true;
      if (nextButton) nextButton.disabled = true;
      const status = $("gallery-page-load-status");
      if (status) {
        status.hidden = false;
        status.textContent = error.message || "Erreur de chargement.";
      }
      console.error("[MIARADI galerie] Échec du chargement :", error);
    }
  }

  function updateSuggestionsControls() {
    if (!suggestionsGrid || !suggestionsPrev || !suggestionsNext) return;
    const maxScroll = Math.max(0, suggestionsGrid.scrollWidth - suggestionsGrid.clientWidth);
    suggestionsPrev.disabled = suggestionsGrid.scrollLeft <= 2;
    suggestionsNext.disabled = suggestionsGrid.scrollLeft >= maxScroll - 2;
    const hasOverflow = maxScroll > 2;
    suggestionsPrev.hidden = !hasOverflow;
    suggestionsNext.hidden = !hasOverflow;
  }

  function scrollSuggestions(direction) {
    if (!suggestionsGrid) return;
    const card = suggestionsGrid.querySelector(".gallery-suggestion-card");
    const styles = getComputedStyle(suggestionsGrid);
    const gap = parseFloat(styles.columnGap || styles.gap) || 22;
    const distance = card ? card.getBoundingClientRect().width + gap : suggestionsGrid.clientWidth * 0.8;
    suggestionsGrid.scrollBy({ left: direction * distance, behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth" });
  }

  suggestionsPrev?.addEventListener("click", () => scrollSuggestions(-1));
  suggestionsNext?.addEventListener("click", () => scrollSuggestions(1));
  suggestionsGrid?.addEventListener("scroll", updateSuggestionsControls, { passive: true });
  window.addEventListener("resize", updateSuggestionsControls);
  if (typeof ResizeObserver !== "undefined" && suggestionsGrid) {
    new ResizeObserver(updateSuggestionsControls).observe(suggestionsGrid);
  }

  toggleButton?.addEventListener("click", () => {
    isManuallyPaused = !isManuallyPaused;
    if (toggleButton) {
      toggleButton.innerHTML = isManuallyPaused
        ? '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m8 5 11 7-11 7Z"/></svg><span>Reprendre</span>'
        : '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg><span>Pause</span>';
      toggleButton.setAttribute("aria-pressed", String(isManuallyPaused));
      toggleButton.setAttribute("aria-label", isManuallyPaused ? "Reprendre le diaporama" : "Mettre le diaporama en pause");
    }
    if (isManuallyPaused) stopAutoAdvance();
    else scheduleAutoAdvance();
  });


  fullscreenButton?.addEventListener("click", async () => {
    try {
      if (!document.fullscreenElement) {
        await stage.requestFullscreen();
        fullscreenButton.setAttribute("aria-label", "Quitter le plein écran");
        fullscreenButton.setAttribute("title", "Quitter le plein écran");
      } else {
        await document.exitFullscreen();
      }
    } catch (_) {
      // Le plein écran peut être désactivé par le navigateur ou l'appareil.
    }
  });
  document.addEventListener("fullscreenchange", () => {
    const active = document.fullscreenElement === stage;
    if (fullscreenButton) {
      fullscreenButton.setAttribute("aria-label", active ? "Quitter le plein écran" : "Afficher la photo en plein écran");
      fullscreenButton.setAttribute("title", active ? "Quitter le plein écran" : "Plein écran");
    }
  });

  let touchStartX = 0;
  let touchStartY = 0;
  stage.addEventListener("touchstart", (event) => {
    if (!event.changedTouches.length) return;
    touchStartX = event.changedTouches[0].clientX;
    touchStartY = event.changedTouches[0].clientY;
    stopAutoAdvance();
  }, { passive: true });
  stage.addEventListener("touchend", (event) => {
    if (!event.changedTouches.length) return;
    const deltaX = event.changedTouches[0].clientX - touchStartX;
    const deltaY = event.changedTouches[0].clientY - touchStartY;
    if (Math.abs(deltaX) > 45 && Math.abs(deltaX) > Math.abs(deltaY) * 1.2) {
      showMedia(activeIndex + (deltaX < 0 ? 1 : -1));
    } else {
      scheduleAutoAdvance();
    }
  }, { passive: true });

  prevButton.addEventListener("click", () => showMedia(activeIndex - 1));
  nextButton.addEventListener("click", () => showMedia(activeIndex + 1));

  // Pause pendant l’interaction et reprise douce lorsque le visiteur quitte la zone.
  stage.addEventListener("mouseenter", stopAutoAdvance);
  stage.addEventListener("mouseleave", scheduleAutoAdvance);
  stage.addEventListener("focusin", stopAutoAdvance);
  stage.addEventListener("focusout", () => window.setTimeout(scheduleAutoAdvance, 0));
  document.addEventListener("visibilitychange", scheduleAutoAdvance);
  window.matchMedia("(prefers-reduced-motion: reduce)").addEventListener?.("change", scheduleAutoAdvance);
  document.addEventListener("keydown", (event) => {
    if (event.altKey || event.ctrlKey || event.metaKey || /INPUT|TEXTAREA|SELECT/.test(event.target.tagName)) return;
    if (event.key === "ArrowLeft") showMedia(activeIndex - 1);
    if (event.key === "ArrowRight") showMedia(activeIndex + 1);
    if (event.key === "Escape") window.location.href = "index.html#circuits";
  });

  init();
})();