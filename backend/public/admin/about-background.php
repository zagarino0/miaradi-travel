<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Fond de la citation — Administration MIARADI</title>
<style>
:root{--red:#922d20;--paper:#f6f3ef;--ink:#25211f;--muted:#817872;--line:#e5ded8}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.6 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}a{color:var(--red)}button,input{font:inherit}.shell{max-width:960px;margin:0 auto;padding:28px 20px 60px}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:28px}.top a{font-weight:700;text-decoration:none}.eyebrow{color:var(--red);font-size:10px;letter-spacing:.15em;font-weight:800;text-transform:uppercase}.panel{background:#fff;border:1px solid var(--line);border-radius:14px;padding:clamp(18px,4vw,32px);box-shadow:0 8px 28px #2b201009}.panel h1{font-size:clamp(24px,4vw,34px);line-height:1.2;margin:6px 0 8px;letter-spacing:-.04em}.muted{color:var(--muted);margin-top:0}.field{display:grid;gap:7px;margin:22px 0 12px;font-weight:700}.field input{width:100%;border:1px solid #d9d0ca;border-radius:7px;padding:13px;background:#fff}.hint{font-size:12px;color:var(--muted);font-weight:400}.preview{min-height:240px;border-radius:10px;display:grid;place-items:center;text-align:center;padding:24px;margin:18px 0;background:#f8f4ef;color:#25211f;border:1px solid var(--line);background-size:cover;background-position:center}.preview blockquote{max-width:620px;margin:0;padding:24px;background:#fbf8f5e8;border-radius:8px;font:clamp(18px,3vw,27px)/1.5 Georgia,serif}.actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:18px}.button{border:1px solid var(--red);border-radius:7px;padding:11px 16px;background:var(--red);color:#fff;font-weight:700;cursor:pointer}.button.secondary{background:#fff;color:var(--ink);border-color:var(--line)}.status{min-height:24px;margin-top:14px;color:var(--muted)}.status.error{color:#a1261b}.status.ok{color:#18794e}@media(max-width:520px){.shell{padding:16px 12px 36px}.top{align-items:flex-start;flex-direction:column}.preview{min-height:200px}}
</style>
<style id="miaradi-admin-global-button-system">
/* Système commun : mêmes dimensions, typographie, couleurs et états pour tous les boutons admin. */
button, .button, .btn, .upload-button, .action-button, input[type="button"], input[type="submit"], input[type="reset"], [role="button"] {
  box-sizing:border-box;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  min-height:40px;
  padding:10px 15px;
  border:1px solid #922d20 !important;
  border-radius:6px !important;
  background:#922d20 !important;
  color:#fff !important;
  font:inherit;
  font-weight:650;
  line-height:1.25;
  text-decoration:none;
  box-shadow:none !important;
  transform:none !important;
  cursor:pointer;
  transition:background-color .16s ease,border-color .16s ease,color .16s ease,box-shadow .16s ease !important;
}
button:not(:disabled):not([aria-disabled="true"]):hover,
.button:not(:disabled):not([aria-disabled="true"]):hover,
.btn:not(:disabled):not([aria-disabled="true"]):hover,
.upload-button:not(:disabled):hover,
.action-button:not(:disabled):hover,
input[type="button"]:not(:disabled):hover,
input[type="submit"]:not(:disabled):hover,
input[type="reset"]:not(:disabled):hover,
[role="button"]:not([aria-disabled="true"]):hover {
  background:#762319 !important;
  border-color:#762319 !important;
  color:#fff !important;
  box-shadow:0 3px 9px rgba(118,35,25,.16) !important;
  transform:none !important;
}
button:disabled,.button:disabled,.btn:disabled,.upload-button:disabled,
input[type="button"]:disabled,input[type="submit"]:disabled,input[type="reset"]:disabled {
  opacity:.55;
  cursor:not-allowed !important;
  box-shadow:none !important;
  transform:none !important;
}
button:focus-visible,.button:focus-visible,.btn:focus-visible,.upload-button:focus-visible,
input[type="button"]:focus-visible,input[type="submit"]:focus-visible,input[type="reset"]:focus-visible,
[role="button"]:focus-visible {
  outline:3px solid rgba(146,45,32,.3) !important;
  outline-offset:2px !important;
}
@media(prefers-reduced-motion:reduce) {
  button,.button,.btn,.upload-button,.action-button,input[type="button"],input[type="submit"],input[type="reset"],[role="button"] {transition:none !important}
}
</style>
<link rel="stylesheet" href="admin-buttons.css?v=1">
</head>
<body>
<main class="shell">
  <header class="top"><a href="index.php">← Retour à l’administration</a><span class="eyebrow">MIARADI · Personnalisation du site</span></header>
  <section class="panel">
    <p class="eyebrow">Page À propos</p>
    <h1>Fond de la citation MIARADI</h1>
    <p class="muted">Modifiez l’image d’arrière-plan de la grande section blanche encadrée en rouge sur la page « À propos ». Le texte et le bouton restent au premier plan.</p>
    <form id="background-form">
      <label class="field" for="background-image">URL de l’image ou chemin du fichier
        <input id="background-image" name="image" type="text" inputmode="url" placeholder="https://… ou images/mon-image.webp" maxlength="1500">
        <span class="hint">Collez une URL HTTPS publique ou un chemin de fichier situé dans images/, assets/ ou uploads/. Laissez vide pour supprimer l’image de fond.</span>
      </label>
      <div class="preview" id="preview"><blockquote>MIARADI, c’est notre façon de voyager : découvrir Madagascar autrement, ensemble et pleinement.</blockquote></div>
      <div class="actions"><button class="button" type="submit">Enregistrer le fond</button><button class="button secondary" type="button" id="preview-button">Prévisualiser</button><button class="button secondary" type="button" id="clear-button">Retirer l’image</button></div>
      <p class="status" id="status" role="status" aria-live="polite"></p>
    </form>
  </section>
</main>
<script>
(() => {
  const form = document.getElementById('background-form');
  const field = document.getElementById('background-image');
  const preview = document.getElementById('preview');
  const status = document.getElementById('status');
  let csrfToken = '';
  const endpoint = '../api/admin/about-background.php';
  function applyPreview(value) {
    preview.style.backgroundImage = value ? 'linear-gradient(#211d1a38,#211d1a38),url("' + value.replace(/["\\\n\r]/g, '') + '")' : '';
  }
  async function request(url, options = {}) {
    const response = await fetch(url, { credentials:'same-origin', ...options });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.error?.message || 'Une erreur est survenue.');
    return payload;
  }
  async function init() {
    try {
      const session = await request('../api/admin/session.php');
      if (!session.data?.authenticated) { location.replace('login.php'); return; }
      csrfToken = session.data.csrfToken || '';
      const result = await request(endpoint);
      field.value = result.data?.image || '';
      applyPreview(field.value);
    } catch (error) {
      status.textContent = error.message;
      status.classList.add('error');
    }
  }
  document.getElementById('preview-button').addEventListener('click', () => {
    applyPreview(field.value.trim());
    status.textContent = 'Prévisualisation locale — enregistrez pour publier.';
    status.className = 'status';
  });
  document.getElementById('clear-button').addEventListener('click', () => {
    field.value = '';
    applyPreview('');
    status.textContent = 'L’image sera retirée après enregistrement.';
    status.className = 'status';
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    status.textContent = 'Enregistrement…';
    status.className = 'status';
    try {
      const result = await request(endpoint, {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrfToken},body:JSON.stringify({image:field.value.trim()})});
      field.value = result.data?.image || '';
      applyPreview(field.value);
      status.textContent = 'Fond enregistré. La page publique utilisera cette image après actualisation.';
      status.className = 'status ok';
    } catch (error) {
      status.textContent = error.message;
      status.className = 'status error';
    }
  });
  init();
})();
</script>
</body>
</html>
