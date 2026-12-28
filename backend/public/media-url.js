(function (window, document) {
  'use strict';

  // On the current OVH deployment, uploaded media is physically served from
  // /backend/public/public/uploads/homepage-media/.
  const resolverScript = document.currentScript;

  function mediaBase() {
    if (resolverScript && resolverScript.src) {
      return new URL('public/uploads/homepage-media/', resolverScript.src);
    }
    return new URL('/backend/public/public/uploads/homepage-media/', window.location.origin);
  }

  window.miaradiImageUrl = function (value) {
    if (typeof value !== 'string' || !value.trim()) return '';

    const path = value.trim().replace(/^\.\//, '');
    if (/^(?:https?:|data:|blob:)/i.test(path)) return path;

    // Database values use the canonical backend/public/uploads path, while
    // OVH currently serves the files from backend/public/public/uploads.
    const marker = 'backend/public/uploads/homepage-media/';
    const markerIndex = path.indexOf(marker);
    if (markerIndex >= 0) {
      return new URL(path.slice(markerIndex + marker.length), mediaBase()).href;
    }

    if (path.startsWith('/backend/public/uploads/homepage-media/')) {
      return new URL(path.slice('/backend/public/uploads/homepage-media/'.length), mediaBase()).href;
    }

    if (path.startsWith('uploads/homepage-media/')) {
      return new URL(path.slice('uploads/homepage-media/'.length), mediaBase()).href;
    }

    if (/^(?:team[1-9][0-9]*Image|(?:hero|story|vision)Image)-[a-f0-9]+\.(?:jpe?g|png|webp)$/i.test(path)) {
      return new URL(path, mediaBase()).href;
    }

    return path;
  };
})(window, document);
