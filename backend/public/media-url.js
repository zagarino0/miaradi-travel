(function (window, document) {
  'use strict';
  const resolverScript = document.currentScript;
  function mediaBase() {
    if (resolverScript && resolverScript.src) return new URL('uploads/homepage-media/', resolverScript.src);
    const path = window.location.pathname;
    const publicRoot = path.includes('/backend/public/admin/') ? '/backend/public/' : '/backend/public/';
    return new URL(publicRoot + 'uploads/homepage-media/', window.location.origin);
  }
  window.miaradiImageUrl = function (value) {
    if (typeof value !== 'string' || !value.trim()) return '';
    const path = value.trim().replace(/^\.\//, '');
    if (/^(?:https?:|data:|blob:)/i.test(path)) return path;
    const marker = 'backend/public/uploads/';
    const markerIndex = path.indexOf(marker);
    if (markerIndex >= 0) return new URL(path.slice(markerIndex + marker.length), new URL('../', mediaBase())).href;
    if (path.startsWith('/backend/public/uploads/')) return new URL(path, document.baseURI).href;
    if (path.startsWith('uploads/homepage-media/')) return new URL(path.slice('uploads/homepage-media/'.length), mediaBase()).href;
    if (/^team[1-9][0-9]*Image-[a-f0-9]+\.(?:jpe?g|png|webp)$/i.test(path) || /^[a-f0-9-]+\.(?:jpe?g|png|webp)$/i.test(path)) {
      return new URL(path, mediaBase()).href;
    }
    return path;
  };
})(window, document);
