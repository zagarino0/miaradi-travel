(function (window, document) {
  'use strict';

  // Keep public URLs aligned with page-content-image.php, which stores files
  // in backend/public/public/uploads/homepage-media on the current OVH hosting.
  const resolverScript = document.currentScript;

  function mediaBase() {
    if (resolverScript && resolverScript.src) {
      return new URL('public/uploads/homepage-media/', resolverScript.src);
    }
    return new URL('/backend/public/public/uploads/homepage-media/', window.location.origin);
  }

  window.miaradiImageUrl = function (value) {
    if (typeof value !== 'string' || !value.trim()) return '';

    let path = value.trim().replace(/^\.\//, '');
    if (/^(?:https?:|data:|blob:)/i.test(path)) return path;

    // Repair legacy About-page references whose original filenames are no longer
    // present on OVH. Use the filenames confirmed in the live homepage-media folder.
    const legacyAboutImages = {
      'team3Image-4e5b128a31c091dad4564043.jpg': 'team3Image.jpg',
      'team5Image-efe93998cbb71f91bdaa9873.png': 'team5Image-a9dfb80162a041856d7d1f5e.jpg'
    };
    const basename = path.split('/').pop();
    if (legacyAboutImages[basename]) {
      path = path.slice(0, path.length - basename.length) + legacyAboutImages[basename];
    }

    // Older database values may use backend/public/uploads; resolve them to the live OVH directory.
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
