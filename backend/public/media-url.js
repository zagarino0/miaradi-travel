(function (window, document) {
  'use strict';

  // Keep public URLs aligned with page-content-image.php, which stores files
  // in backend/public/public/uploads/homepage-media on the current OVH hosting.
  const resolverScript = document.currentScript;

  function mediaBase() {
    if (resolverScript && resolverScript.src) {
      return new URL('/backend/public/public/uploads/homepage-media/', window.location.origin);
    }
    return new URL('/backend/public/public/uploads/homepage-media/', window.location.origin);
  }

  window.miaradiImageUrl = function (value) {
    if (typeof value !== 'string' || !value.trim()) return '';

    let path = value.trim().replace(/^\.\//, '');
    if (/^(?:https?:|data:|blob:)/i.test(path)) return path;

    // Older database values may use backend/public/uploads; resolve them to the live OVH directory.
    const physicalMarker = 'backend/public/public/uploads/homepage-media/';
    const physicalIndex = path.indexOf(physicalMarker);
    if (physicalIndex >= 0) {
      return new URL(path.slice(physicalIndex + physicalMarker.length), mediaBase()).href;
    }

    const marker = 'backend/public/uploads/homepage-media/';
    const markerIndex = path.indexOf(marker);
    if (markerIndex >= 0) {
      return new URL(path.slice(markerIndex + marker.length), mediaBase()).href;
    }

    if (path.startsWith('/backend/public/public/uploads/homepage-media/')) {
      return new URL(path.slice('/backend/public/public/uploads/homepage-media/'.length), mediaBase()).href;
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
