<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
$geoRegistry = require dirname(__DIR__, 2) . '/src/geo-registry.php';
$geoDestinations = $geoRegistry['destinations'] ?? [];
$geoRegions = $geoRegistry['regions'] ?? [];
?><!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pages détaillées des circuits — MIARADI</title>
<style>
:root{--red:#922D20;--paper:#f7f6fb;--ink:#292633;--muted:#898596;--line:#e9e6ef;--lav:#f2edff;--purple:#7061d3}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.55 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}button,input,select,textarea{font:inherit}button{cursor:pointer}.top{height:70px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:2}.brand{display:flex;align-items:center;gap:12px;font-weight:850;letter-spacing:.06em}.brand img{width:42px;height:42px;object-fit:contain;background:#fbf4f0;border-radius:12px;padding:4px}.brand small{display:block;font-size:9px;color:#9993a4;letter-spacing:.16em}.top a{color:var(--red);text-decoration:none;font-weight:700}.wrap{max-width:1450px;margin:auto;padding:30px 26px 70px}.heading{position:sticky;top:70px;z-index:6;display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:24px;padding:12px 0;background:var(--paper);border-bottom:1px solid var(--line)}.eyebrow{font-size:10px;letter-spacing:.17em;text-transform:uppercase;color:var(--red);font-weight:800}.heading h1{font-size:30px;letter-spacing:-.04em;margin:5px 0}.heading p{margin:0;color:var(--muted)}.layout{display:grid;grid-template-columns:310px minmax(0,1fr);gap:20px;align-items:start}.layout>.panel{position:sticky;top:164px;max-height:calc(100vh - 180px);overflow-y:auto;overscroll-behavior:contain}.panel{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 5px 22px #30205a05}.panel h2{position:sticky;top:-22px;z-index:3;background:#fff;font-size:19px;margin:-22px -22px 15px;padding:22px 22px 12px;border-radius:16px 16px 0 0;border-bottom:1px solid var(--line)}.list{display:grid;gap:8px}.page-item{display:block;width:100%;text-align:left;background:#fff;border:1px solid var(--line);border-radius:11px;padding:13px;color:var(--ink)}.page-item.active,.page-item:hover{border-color:#cfc6fa;background:#f7f4ff}.page-item strong{display:block;font-size:13px}.page-item small{color:var(--muted);display:block;margin-top:3px}.empty{color:var(--muted);font-size:12px;padding:15px 0}.btn{border:1px solid var(--red);background:var(--red);color:#fff;border-radius:10px;padding:10px 14px;font-weight:750;font-size:12px}.btn:hover{filter:brightness(.94)}.btn.secondary{background:#fff;border-color:var(--line);color:#5e596b}.btn.soft{background:var(--lav);border-color:var(--lav);color:var(--purple)}.toolbar{display:flex;gap:8px;flex-wrap:wrap}.field{display:grid;gap:6px;margin:13px 0;font-weight:700;font-size:12px}.field input,.field select,.field textarea{width:100%;border:1px solid #e4e0ea;background:#fdfcff;border-radius:9px;padding:11px 12px;color:var(--ink);font-weight:400;min-width:0}.field textarea{min-height:90px;resize:vertical}.grid2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.separator{height:1px;background:var(--line);margin:22px 0}.day{border:1px solid var(--line);border-radius:13px;padding:16px;margin:13px 0;background:#fff}.day-content[hidden]{display:none}.day-toggle{display:flex;align-items:center;gap:8px;border:0;background:transparent;color:var(--ink);font-weight:800;padding:8px 0;text-align:left}.day-toggle .chevron{display:inline-block;transition:transform .18s}.day.is-collapsed .day-toggle .chevron{transform:rotate(-90deg)}#add-day{position:fixed;right:22px;bottom:92px;z-index:25;box-shadow:0 6px 20px #30205a25}.images>.day-head{position:sticky;top:76px;z-index:4;background:rgba(255,255,255,.97);backdrop-filter:blur(8px);padding:8px 0;border-bottom:1px solid var(--line)}.images>.day-head .add-image{box-shadow:0 4px 14px #30205a12}.day-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:5px}.day-head strong{font-size:14px}.image-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto auto;gap:8px;align-items:end}.image-file{display:none}.image-preview{display:block;max-width:190px;max-height:110px;object-fit:cover;border-radius:8px;margin-top:6px}.hero-tools{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.hero-preview{display:block;max-width:220px;max-height:130px;object-fit:cover;border-radius:8px;margin-top:8px}.notice{min-height:22px;margin:10px 0;color:var(--red);font-weight:700;font-size:12px}.help{font-size:11px;color:var(--muted);font-weight:400}.toggle{display:flex;align-items:center;gap:9px;font-weight:700;font-size:12px}.toggle input{width:17px;height:17px;accent-color:var(--red)}.tag{display:inline-flex;padding:4px 8px;background:#eaf7ef;color:#23824b;border-radius:7px;font-size:10px;font-weight:800}.preview-link{display:inline-block;margin-top:10px;color:var(--red);font-weight:750;text-decoration:none}.hidden{display:none!important}.form-actions{position:sticky;bottom:10px;z-index:20;background:rgba(255,255,255,.97);backdrop-filter:blur(10px);padding:12px;border:1px solid var(--line);border-radius:12px;box-shadow:0 8px 24px #30205a18;margin:18px -4px 12px}.form-actions .btn{min-height:42px}@media(max-width:600px){.wrap{padding:18px 14px 70px}.heading{top:70px;gap:10px;padding:10px 0}.heading h1{font-size:23px}.layout{grid-template-columns:minmax(0,1fr)}.layout>.panel{top:150px;max-height:34vh}.form-actions{bottom:6px;padding:9px;gap:6px}.form-actions .btn{flex:1}}
@media(max-width:900px){.layout{grid-template-columns:1fr}.list{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.top{padding:0 13px}.wrap{padding:20px 12px 115px}.panel{padding:16px}.heading{display:block}.heading h1{font-size:25px}.grid2,.image-row{grid-template-columns:1fr}.list{grid-template-columns:1fr}#add-day{right:12px;bottom:104px;max-width:calc(100vw - 24px)}}
</style><style>
.miaradi-global-rail{position:fixed;inset:0 auto 0 0;width:58px;z-index:9999;box-sizing:border-box;background:#111;color:#fff;display:flex;flex-direction:column;align-items:stretch;padding:9px 4px;box-shadow:2px 0 12px #0000000d}
.miaradi-global-brand{height:49px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;padding-bottom:9px;border-bottom:1px solid #303030}
.miaradi-global-brand img{width:38px;height:38px;object-fit:contain;background:#fff;border-radius:9px}
.miaradi-global-icons{display:flex;flex-direction:column;gap:8px}
.miaradi-global-icons a,.miaradi-global-icons button{min-height:52px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:5px 1px;border:0;border-radius:9px;background:transparent;color:#d9d9df;text-decoration:none;font:inherit;cursor:pointer}
.miaradi-global-icons span{font-size:20px;line-height:1}.miaradi-global-icons small{font-size:8px;line-height:1.1;text-align:center;color:inherit}
.miaradi-global-icons a:hover,.miaradi-global-icons button:hover,.miaradi-global-icons button.active,.miaradi-global-icons button:focus-visible{background:#292929;color:#fff;box-shadow:inset 3px 0 #922d20;outline:0}
.miaradi-global-flyout{position:absolute;left:58px;top:68px;width:246px;box-sizing:border-box;display:none;flex-direction:column;gap:4px;padding:12px;background:#fff;color:#343143;border:1px solid #eeeaf3;border-left:0;border-radius:0 12px 12px 0;box-shadow:0 10px 28px #17102020}
.miaradi-global-rail:has([data-menu="catalogue"]:hover) [data-flyout="catalogue"],.miaradi-global-rail:has([data-menu="requests"]:hover) [data-flyout="requests"],.miaradi-global-rail:has([data-menu="pages"]:hover) [data-flyout="pages"],.miaradi-global-rail:has([data-menu="admin"]:hover) [data-flyout="admin"],.miaradi-global-rail[data-open-menu="catalogue"] [data-flyout="catalogue"],.miaradi-global-rail[data-open-menu="requests"] [data-flyout="requests"],.miaradi-global-rail[data-open-menu="pages"] [data-flyout="pages"],.miaradi-global-rail[data-open-menu="admin"] [data-flyout="admin"],.miaradi-global-rail:has([data-menu="catalogue"]:focus-visible) [data-flyout="catalogue"],.miaradi-global-rail:has([data-menu="requests"]:focus-visible) [data-flyout="requests"],.miaradi-global-rail:has([data-menu="pages"]:focus-visible) [data-flyout="pages"],.miaradi-global-rail:has([data-menu="admin"]:focus-visible) [data-flyout="admin"]{display:flex}
.miaradi-global-flyout strong{padding:8px 9px 12px;margin-bottom:3px;border-bottom:1px solid #eeeaf3;font-size:14px}
.miaradi-global-flyout a{padding:10px 9px;border-radius:8px;color:#686579;text-decoration:none;font-size:13px;line-height:1.3}
.miaradi-global-flyout a:hover{background:#f2edff;color:#6254ca}.miaradi-global-flyout hr{width:100%;border:0;border-top:1px solid #eeeaf3;margin:5px 0}
body{padding-left:58px!important}
@media(max-width:760px){.miaradi-global-rail{width:50px;padding:8px 3px}.miaradi-global-brand{height:42px}.miaradi-global-brand img{width:34px;height:34px}.miaradi-global-icons a,.miaradi-global-icons button{min-height:48px}.miaradi-global-flyout{left:50px;width:min(246px,calc(100vw - 50px))}body{padding-left:50px!important}}

/* Navigation mobile des pages détaillées : header lisible et sans rail latéral. */
@media (max-width: 760px) {
  html body { padding-left: 0 !important; margin-left: 0 !important; }
  html body aside#miaradi-global-rail,
  html body .miaradi-global-rail,
  html body .miaradi-global-flyout { display: none !important; visibility: hidden !important; pointer-events: none !important; }
  html body > .top {
    position: relative !important;
    top: auto !important;
    height: auto !important;
    min-height: 64px;
    width: 100% !important;
    padding: 10px 12px !important;
    gap: 8px 12px !important;
    flex-wrap: wrap !important;
    align-items: center !important;
  }
  html body > .top .brand { flex: 1 1 135px; min-width: 0; gap: 8px; }
  html body > .top .brand img { width: 34px; height: 34px; flex: 0 0 34px; }
  html body > .top .brand > div { min-width: 0; overflow-wrap: anywhere; }
  html body > .top .brand small { font-size: 8px; line-height: 1.35; letter-spacing: .1em; }
  html body > .top > a,
  html body > .top > .top-actions { flex: 0 1 auto; max-width: 100%; font-size: 12px; }
  html body > .wrap { width: 100% !important; max-width: 100% !important; margin: 0 !important; }
}
</style></head><body>
<?php require_once __DIR__ . '/_navbar.php'; ?><aside class="miaradi-global-rail" id="miaradi-global-rail" aria-label="Navigation administration">
<a class="miaradi-global-brand" href="index.php" title="Tableau de bord"><img src="../../../assets/miaradi-logo.png" alt="MIARADI"></a>
<nav class="miaradi-global-icons">
<button type="button" class="miaradi-global-trigger" data-menu="catalogue" aria-label="Catalogue et médias" title="Catalogue et médias"><span>▦</span><small>Catalogue</small></button>
<button type="button" class="miaradi-global-trigger" data-menu="requests" aria-label="Demandes clients" title="Demandes clients"><span>✉</span><small>Demandes</small></button>
<button type="button" class="miaradi-global-trigger active" data-menu="pages" aria-label="Pages du site à modifier" title="Pages du site"><span>✎</span><small>Pages</small></button>
<button type="button" class="miaradi-global-trigger" data-menu="admin" aria-label="Administration" title="Administration"><span>⚙</span><small>Admin</small></button>
</nav>
<div class="miaradi-global-flyout" data-flyout="catalogue">
<strong>Catalogue & médias</strong>
<a href="index.php">Tableau de bord / Catalogue des circuits</a>
<a href="circuit-pages.php">Pages détaillées des circuits</a>
<a href="gallery.php">Galerie médias</a>
<a href="network.php">Images du réseau local</a>
</div>
<div class="miaradi-global-flyout" data-flyout="requests">
<strong>Demandes clients</strong>
<a href="index.php#quotes">Demandes de devis</a>
<a href="index.php#quotes">Suivi des demandes</a>
</div>
<div class="miaradi-global-flyout" data-flyout="pages">
<strong>Pages du site à modifier</strong>
<a href="content.php">Page d’accueil</a>
<a href="about-content.php">Page À propos</a>
<a href="engagement-pages.php">Pages des engagements</a>
<a href="footer-partners.php">Partenaires du pied de page</a>
<a href="privacy-policy.php">Politique de confidentialité</a>
<a href="circuit-pages.php">Pages détaillées des circuits</a>
<a href="gallery.php">Galerie médias</a>
</div>
<div class="miaradi-global-flyout" data-flyout="admin">
<strong>Administration</strong>
<a href="users.php">Utilisateurs et rôles</a>
<a href="network.php">Images du réseau local</a>
<a href="index.php">Retour au tableau de bord</a>
<a href="index.php">Mon compte</a>
</div>
</aside>
<header class="top"><div class="brand"><img src="../../../assets/miaradi-logo.png" alt=""><span>MIARADI<small>ESPACE ADMIN · PAGES CIRCUITS</small></span></div><div class="toolbar"><a href="index.php">← Retour à l’administration</a></div></header>
<main class="wrap"><div class="heading"><div><div class="eyebrow">Éditeur de pages de voyage</div><h1>Pages détaillées des circuits</h1><p>Créez des pages immersives avec une introduction, un hero et un programme jour par jour.</p></div><button class="btn" id="new-page">＋ Nouvelle page</button></div>
<div id="global-notice" class="notice hidden" role="status" aria-live="polite"></div><datalist id="geo-destination-list"><?php foreach ($geoDestinations as $destination): ?><option value="<?= htmlspecialchars((string)$destination['name'], ENT_QUOTES, 'UTF-8') ?>"></option><?php endforeach; ?><?php foreach ($geoRegions as $region): ?><option value="<?= htmlspecialchars((string)$region['name'], ENT_QUOTES, 'UTF-8') ?>"></option><?php endforeach; ?></datalist><button type="button" id="toggle-saved-pages" class="toggle-saved-pages" aria-expanded="false">Afficher les pages enregistrées</button><div class="layout"><aside class="panel" id="saved-pages-panel"><h2>Pages enregistrées</h2><div id="pages-list" class="list"><div class="empty">Chargement…</div></div><div class="separator"></div><p class="help">Une page détaillée est associée à un circuit du catalogue. Le contenu peut rester en brouillon jusqu’à sa publication.</p></aside>
<section class="panel hidden" id="editor-panel"><form id="page-form"><input type="hidden" id="page-id">
<div class="grid2"><div><label class="field">Circuit du catalogue<select id="circuit-id" required><option value="">Choisir un circuit…</option></select></label><button class="btn soft" type="button" id="show-create-circuit">＋ Créer un circuit</button><div id="edit-circuit-panel" class="day hidden"><div class="day-head"><strong>Modifier le circuit associé</strong></div><label class="field">Titre du circuit (FR)<input id="edit-circuit-title" maxlength="200"></label><label class="field">Résumé du circuit (FR)<textarea id="edit-circuit-summary" maxlength="10000"></textarea></label><div class="grid2"><label class="field">Nombre de jours (1 à 364)<input id="edit-circuit-days" type="number" min="1" max="364" step="1"></label><label class="field">Nombre de nuits (0 à 363)<input id="edit-circuit-nights" type="number" min="0" max="363" step="1"></label></div><p class="help">Saisissez librement la durée du voyage. Les jours et les nuits sont enregistrés sur le circuit existant.</p><div class="toolbar"><button class="btn soft" type="button" id="save-circuit-details">Enregistrer les informations du circuit</button></div><div class="notice" id="edit-circuit-notice" role="status" aria-live="polite"></div></div><div id="create-circuit-panel" class="day hidden"><div class="day-head"><strong>Nouveau circuit du catalogue</strong><button class="btn secondary" type="button" id="cancel-create-circuit">Annuler</button></div><div class="grid2"><label class="field">Titre du circuit (FR) *<input id="new-circuit-title" maxlength="200" placeholder="Ex. Découverte du Nord"></label><label class="field">Slug (URL) *<input id="new-circuit-slug" maxlength="180" placeholder="decouverte-du-nord"></label></div><label class="field">Résumé (FR) *<textarea id="new-circuit-summary" maxlength="10000" placeholder="Présentez ce voyage en quelques phrases."></textarea></label><div class="grid2"><div><label class="field">Région<select id="new-circuit-region"><option value="">Non définie</option></select></label><button class="btn soft option-create" type="button" data-option-type="region">＋ Créer une région</button></div><div><label class="field">Thématique<select id="new-circuit-theme"><option value="">Non définie</option></select></label><button class="btn soft option-create" type="button" data-option-type="theme">＋ Créer une thématique</button></div></div><div class="grid2"><label class="field">Nombre de jours (1 à 364) *<input id="new-circuit-days" type="number" min="1" max="364" step="1" placeholder="Ex. 12"></label><label class="field">Nombre de nuits (0 à 363)<input id="new-circuit-nights" type="number" min="0" max="363" step="1" placeholder="Ex. 11" value="0"></label></div><p class="help">Saisissez la durée exacte du voyage. Le nombre de nuits ne peut pas dépasser le nombre de jours.</p><div class="toolbar"><button class="btn" type="button" id="create-circuit-submit">Créer et associer</button></div><div id="create-circuit-notice" class="notice" role="status" aria-live="polite"></div></div></div><div class="field"><label for="hero-image">Image principale (URL ou chemin local)</label><input id="hero-image" placeholder="assets/images/hero.jpg"><div class="hero-tools"><button class="btn soft" type="button" id="hero-import">＋ Importer une image</button><span class="help">JPG, PNG ou WebP · 8 Mo maximum.</span></div><input class="image-file" id="hero-file" type="file" accept="image/jpeg,image/png,image/webp"><img id="hero-preview" class="hero-preview hidden" alt="Aperçu de l’image principale"></div></div>
<div class="grid2"><label class="field">Titre principal (FR)<input id="hero-fr" placeholder="Madagascar du Sud au Nord"></label><label class="field">Titre principal (EN)<input id="hero-en" placeholder="Madagascar from South to North"></label></div>
<div class="grid2"><label class="field">Introduction (FR)<textarea id="intro-fr" placeholder="Présentez l’esprit du voyage, ses régions et ses expériences."></textarea></label><label class="field">Introduction (EN)<textarea id="intro-en" placeholder="Describe the journey, its regions and experiences."></textarea></label></div>
<div class="separator"></div><div class="day-head"><div><h2 style="margin:0">Programme jour par jour</h2><span class="help">Ajoutez chaque étape et jusqu’à 5 images par journée.</span></div><button type="button" class="btn soft" id="add-day">＋ Ajouter une journée</button></div>
<div id="days"></div>
<div class="separator"></div><label class="toggle"><input type="checkbox" id="published" checked> Publier cette page sur le site</label><p class="help">Par défaut, une nouvelle page est publiée dans « L’esprit MIARADI » et « Nos circuits phares ». Décochez cette option pour conserver un brouillon.</p>
<p class="help">La publication rend la page accessible via le lien de prévisualisation public. Vérifiez les textes et les images avant de publier.</p>
<div class="toolbar form-actions"><button class="btn" type="submit" id="save">Enregistrer la page</button><button class="btn secondary" type="button" id="reset">Annuler</button><button class="btn secondary hidden" type="button" id="delete">Supprimer</button></div><div class="notice" id="notice" role="status" aria-live="polite"></div><a id="preview" class="preview-link hidden" target="_blank" rel="noopener">↗ Ouvrir la page publique</a>
</form></section></div></main>
<script>
(() => {
'use strict';
// Le paramètre circuit_id sert uniquement à ouvrir la fiche depuis le catalogue une fois.
const initialUrl=new URL(window.location.href);
const requestedCircuitId=Number(initialUrl.searchParams.get('circuit_id')||0);
if(initialUrl.searchParams.has('circuit_id')){
  initialUrl.searchParams.delete('circuit_id');
  window.history.replaceState({},'',initialUrl.pathname+initialUrl.search+initialUrl.hash);
}
const $=s=>document.querySelector(s); const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let csrf='', pages=[], circuits=[], selected=null, catalogueOptions=[];
async function request(path,options={}){const headers={'Accept':'application/json',...(options.body?{'Content-Type':'application/json'}:{}),...(options.mutate?{'X-CSRF-Token':csrf}:{})};const res=await fetch('../api/'+path,{credentials:'same-origin',...options,headers});const data=await res.json().catch(()=>({}));if(!res.ok)throw new Error(data.error?.message||'Une erreur est survenue.');return data;}
function note(s){$('#notice').textContent=s||''}
function showEditor(){ $('#editor-panel').classList.remove('hidden'); $('#global-notice').classList.add('hidden'); $('#global-notice').textContent=''; }
function hideEditor(message=''){ $('#editor-panel').classList.add('hidden'); $('#global-notice').textContent=message; $('#global-notice').classList.toggle('hidden',!message); }
function resetForm(hide=true){selected=null;$('#page-id').value='';$('#edit-circuit-panel').classList.add('hidden');$('#edit-circuit-notice').textContent='';$('#circuit-id').disabled=false;$('#show-create-circuit').classList.remove('hidden');$('#circuit-id').value='';$('#hero-image').value='';$('#hero-file').value='';$('#hero-preview').removeAttribute('src');$('#hero-preview').classList.add('hidden');$('#hero-fr').value='';$('#hero-en').value='';$('#intro-fr').value='';$('#intro-en').value='';$('#published').checked=true;$('#days').innerHTML='';$('#delete').classList.add('hidden');$('#preview').classList.add('hidden');$('#save').textContent='Enregistrer la page';note('');if(hide)hideEditor();else showEditor();renderList();}
function addDay(day={}){const n=$('#days').children.length+1;const section=document.createElement('section');section.className='day';section.innerHTML='<div class="day-head"><button class="day-toggle" type="button" aria-expanded="true"><span class="chevron">▾</span><strong>Journée <span class="day-number">'+n+'</span></strong></button><button class="btn secondary remove-day" type="button">Retirer</button></div><div class="day-content"><div class="grid2"><label class="field">Titre de l’étape *<input class="day-title" required maxlength="220" placeholder="Arrivée à Mahajanga" value="'+esc(day.title||'')+'"></label><label class="field">Sous-titre<input class="day-subtitle" maxlength="220" placeholder="Découverte de la région" value="'+esc(day.subtitle||'')+'"></label></div><div class="grid2"><label class="field">Ville ou lieu principal sur la carte<input class="day-location" list="geo-destination-list" maxlength="120" placeholder="Ex. Mahajanga, Katsepy, Namoroka" value="'+esc(day.location||'')+'"><small>Un seul lieu principal pour cette journée. Laissez vide si aucun lieu précis n’est prévu.</small></label><label class="field">Coordonnées GPS (facultatif)<div class="grid2"><input class="day-lat" type="number" step="any" min="-26" max="-11" placeholder="Latitude" value="'+esc(day.lat??'')+'"><input class="day-lng" type="number" step="any" min="43" max="51" placeholder="Longitude" value="'+esc(day.lng??'')+'"></div><small>À renseigner uniquement si le lieu n’est pas reconnu automatiquement.</small></label></div><label class="field">Description<textarea class="day-description" placeholder="Décrivez les visites, paysages et rencontres…">'+esc(day.description||'')+'</textarea></label><label class="field">Nuitée<input class="day-overnight" maxlength="500" placeholder="Nuitée : hôtel à…" value="'+esc(day.overnight||'')+'"></label><div class="images"><div class="day-head"><strong>Images de l’étape</strong><button class="btn soft add-image" type="button">＋ Image</button></div></div></div>';
 const imgs=section.querySelector('.images');(Array.isArray(day.images)?day.images:[]).forEach(img=>addImage(imgs,img));if(!day.images||!day.images.length)addImage(imgs);section.querySelector('.remove-day').addEventListener('click',()=>{section.remove();renumberDays()});section.querySelector('.day-toggle').addEventListener('click',()=>{const content=section.querySelector('.day-content'),collapsed=!content.hidden;content.hidden=collapsed;section.classList.toggle('is-collapsed',collapsed);section.querySelector('.day-toggle').setAttribute('aria-expanded',String(!collapsed));});section.querySelector('.add-image').addEventListener('click',()=>{if(imgs.querySelectorAll('.image-row').length>=5){note('Maximum 5 images par journée.');return;}addImage(imgs);});$('#days').appendChild(section);renumberDays();}
async function uploadImage(file,button,onSuccess){if(!file)return;const old=button.textContent;button.disabled=true;button.textContent='Import…';note('');try{const form=new FormData();form.append('image',file);const response=await fetch('../api/admin/circuit-page-image.php',{method:'POST',credentials:'same-origin',headers:{'X-CSRF-Token':csrf,'Accept':'application/json'},body:form});const data=await response.json().catch(()=>({}));if(!response.ok)throw new Error(data.error?.message||'Impossible d’importer cette image.');onSuccess(data.data.path);note('Image importée avec succès.');}catch(error){note(error.message)}finally{button.disabled=false;button.textContent=old;}}
function addImage(container,img={}){const row=document.createElement('div');row.className='image-row';row.innerHTML='<label class="field">URL / chemin image<input class="image-url" placeholder="https://… ou assets/…" value="'+esc(img.url||'')+'"></label><label class="field">Texte alternatif<input class="image-alt" placeholder="Description de la photo" value="'+esc(img.alt||'')+'"></label><button class="btn soft import-image" type="button">Importer</button><button class="btn secondary remove-image" type="button">×</button>';const picker=document.createElement('input');picker.type='file';picker.accept='image/jpeg,image/png,image/webp';picker.className='image-file';row.appendChild(picker);const url=row.querySelector('.image-url');const preview=document.createElement('img');preview.className='image-preview'+(img.url?'':' hidden');preview.alt=img.alt||'Aperçu de l’image';if(img.url)preview.src=img.url;row.querySelector('.field').appendChild(preview);const importButton=row.querySelector('.import-image');importButton.addEventListener('click',()=>picker.click());picker.addEventListener('change',()=>{const file=picker.files?.[0];uploadImage(file,importButton,path=>{url.value=path;preview.src='../'+path;preview.classList.remove('hidden');});});url.addEventListener('change',()=>{if(url.value.trim()){preview.src=url.value.trim().startsWith('uploads/')?'../'+url.value.trim():url.value.trim();preview.classList.remove('hidden')}else preview.classList.add('hidden')});row.querySelector('.remove-image').addEventListener('click',()=>row.remove());container.appendChild(row);}
function renumberDays(){[...$('#days').children].forEach((el,i)=>el.querySelector('.day-number').textContent=i+1)}
function collectDays(){return [...$('#days').children].map(el=>({title:el.querySelector('.day-title').value.trim(),subtitle:el.querySelector('.day-subtitle').value.trim(),location:el.querySelector('.day-location').value.trim(),lat:el.querySelector('.day-lat').value===''?null:Number(el.querySelector('.day-lat').value),lng:el.querySelector('.day-lng').value===''?null:Number(el.querySelector('.day-lng').value),description:el.querySelector('.day-description').value.trim(),overnight:el.querySelector('.day-overnight').value.trim(),images:[...el.querySelectorAll('.image-row')].map(row=>({url:row.querySelector('.image-url').value.trim(),alt:row.querySelector('.image-alt').value.trim()})).filter(x=>x.url)}))}
function renderList(){const el=$('#pages-list');if(!pages.length){el.innerHTML='<div class="empty">Aucune page détaillée créée pour le moment.</div>';return;}el.innerHTML=pages.map(p=>{const circuit=circuits.find(c=>Number(c.id)===Number(p.circuit_id));const min=circuit?.duration_min,max=circuit?.duration_max;const duration=min==null&&max==null?'Durée non définie':(min===max?min+' jour'+(min>1?'s':''):(min==null?'':min)+'–'+(max==null?'':max)+' jours')+(circuit?.duration_nights==null?'':' · '+circuit.duration_nights+' nuit'+(circuit.duration_nights>1?'s':''));return '<button type="button" class="page-item '+(selected&&Number(selected.id)===Number(p.id)?'active':'')+'" data-id="'+Number(p.id)+'"><strong>'+esc(p.hero_title_fr||p.title_fr)+'</strong><small>'+esc(p.title_fr)+' · '+(p.is_published?'<span class="tag">Publiée</span>':'Brouillon')+'</small><small>Durée du circuit : '+esc(duration)+'</small></button>';}).join('');el.querySelectorAll('[data-id]').forEach(b=>b.addEventListener('click',()=>openPage(pages.find(p=>Number(p.id)===Number(b.dataset.id)))));}
function fillCircuitSelect(selectedId){$('#circuit-id').innerHTML='<option value="">Choisir un circuit…</option>'+circuits.map(c=>'<option value="'+Number(c.id)+'">'+esc(c.title_fr)+' ('+esc(c.slug)+')</option>').join('');if(selectedId)$('#circuit-id').value=String(selectedId);}
function fillEditCircuit(circuitId){
 const circuit=circuits.find(item=>Number(item.id)===Number(circuitId));
 if(!circuit)return;
 $('#edit-circuit-title').value=circuit.title_fr||'';
 $('#edit-circuit-summary').value=circuit.summary_fr||'';
 $('#edit-circuit-days').value=circuit.duration_min==null?(circuit.duration_max==null?'':String(circuit.duration_max)):String(circuit.duration_max??circuit.duration_min);
 $('#edit-circuit-nights').value=circuit.duration_nights==null?'':String(circuit.duration_nights);
}
function parseEditDuration(){
 const days=Number($('#edit-circuit-days').value),nights=Number($('#edit-circuit-nights').value);
 if(!Number.isInteger(days)||days<1||days>364)throw new Error('Le nombre de jours doit être compris entre 1 et 364.');
 if(!Number.isInteger(nights)||nights<0||nights>363)throw new Error('Le nombre de nuits doit être compris entre 0 et 363.');
 if(nights>days)throw new Error('Le nombre de nuits ne peut pas dépasser le nombre de jours.');
 return {duration_min:days,duration_max:days,duration_nights:nights};
}
$('#save-circuit-details').addEventListener('click',async()=>{
 const id=Number($('#circuit-id').value),circuit=circuits.find(item=>Number(item.id)===id),notice=$('#edit-circuit-notice'),button=$('#save-circuit-details');
 if(!circuit){notice.textContent='Circuit associé introuvable.';return;}
 const title=$('#edit-circuit-title').value.trim(),summary=$('#edit-circuit-summary').value.trim();
 if(!title||!summary){notice.textContent='Le titre et le résumé du circuit sont obligatoires.';return;}
 try{
  const duration=parseEditDuration();
  button.disabled=true;notice.textContent='Enregistrement…';
  const payload={id,slug:circuit.slug,title_fr:title,title_en:circuit.title_en||'',summary_fr:summary,summary_en:circuit.summary_en||'',region:circuit.region||'',theme:circuit.theme||'',...duration,image_path:circuit.image_path||'',is_published:!!circuit.is_published,sort_order:Number(circuit.sort_order||0)};
  await request('admin/circuits.php',{method:'PATCH',mutate:true,body:JSON.stringify(payload)});
  const refreshed=await request('admin/circuits.php');circuits=refreshed.data||[];fillCircuitSelect(id);fillEditCircuit(id);
  notice.textContent='Titre, résumé, nombre de jours et nombre de nuits enregistrés. Aucun nouveau circuit n’a été créé.';
 }catch(error){notice.textContent=error.message;}finally{button.disabled=false;}
});
function slugify(value){return value.toLocaleLowerCase('fr').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,180);}
function fillNewCircuitOptions(selected={}){
 const fill=(id,type)=>{const el=$(id),items=catalogueOptions.filter(o=>o.option_type===type&&o.is_active);el.innerHTML='<option value="">Non définie</option>'+items.map(o=>'<option value="'+esc(o.option_label)+'">'+esc(o.option_label)+'</option>').join('');if(selected[type])el.value=selected[type];};
 fill('#new-circuit-region','region');fill('#new-circuit-theme','theme');

}
async function refreshNewCircuitOptions(selected={}){
 const result=await request('admin/filter-options.php');catalogueOptions=result.data||[];fillNewCircuitOptions(selected);
}
async function createCatalogueOption(type){
 const notice=$('#create-circuit-notice');
 try{
  let label='',value='';
  if(type==='region'||type==='theme'){
   const promptLabel=type==='region'?'Nom de la région (ex. Boeny, Sofia)':'Nom de la thématique (ex. Nature, Culture)';
   label=(window.prompt(promptLabel)||'').trim();if(!label)return;
   value=slugify(label);if(!value){notice.textContent='Saisissez un nom valide.';return;}
  }else{
   const raw=(window.prompt('Durée en jours (1 à 364), plage (ex. 3-5) ou « sur mesure » :')||'').trim().toLocaleLowerCase('fr');if(!raw)return;
   if(raw==='sur mesure'||raw==='sur-mesure'){value='custom';label='Sur mesure';}
   else if(/^\d{1,3}(?:-\d{1,3})?$/.test(raw)){
    if(raw.includes('-')){const [min,max]=raw.split('-').map(Number);if(min<1||max<min||max>364){notice.textContent='La plage doit être comprise entre 1 et 364 jours.';return;}value=raw;label=min+'–'+max+' jours';}
    else {const days=Number(raw);if(days<1||days>364){notice.textContent='La durée doit être comprise entre 1 et 364 jours.';return;}value=raw;label=days+' jour'+(days>1?'s':'');}
   }else{notice.textContent='Indiquez un nombre de jours (5), une plage (3-5) ou « sur mesure ».';return;}
  }
  const exists=catalogueOptions.some(o=>o.option_type===type&&(o.option_value===value||o.option_label.toLocaleLowerCase('fr')===label.toLocaleLowerCase('fr')));
  if(exists){notice.textContent='Cette option existe déjà. Elle est disponible dans la liste.';await refreshNewCircuitOptions({[type]:type==='duration'?value:label});return;}
  const button=document.querySelector('[data-option-type="'+type+'"]');if(button)button.disabled=true;
  try{
   await request('admin/filter-options.php',{method:'POST',mutate:true,body:JSON.stringify({option_type:type,option_label:label,option_value:value,sort_order:0})});
   await refreshNewCircuitOptions({[type]:type==='duration'?value:label});
   notice.textContent=(type==='region'?'Région':type==='theme'?'Thématique':'Durée')+' créée et sélectionnée.';
  }finally{if(button)button.disabled=false;}
 }catch(error){notice.textContent=error.message||'Impossible de créer cette option.';}
}
function resetCreateCircuit(){['#new-circuit-title','#new-circuit-slug','#new-circuit-summary','#new-circuit-days'].forEach(id=>$(id).value='');$('#new-circuit-nights').value='0';$('#create-circuit-notice').textContent='';$('#create-circuit-panel').classList.add('hidden');}
$('#show-create-circuit').addEventListener('click',async()=>{const panel=$('#create-circuit-panel');panel.classList.toggle('hidden');if(!panel.classList.contains('hidden')){try{await refreshNewCircuitOptions();$('#new-circuit-title').focus();}catch(error){$('#create-circuit-notice').textContent='Impossible de charger les paramètres du catalogue : '+error.message;}}});
$('#cancel-create-circuit').addEventListener('click',resetCreateCircuit);
document.querySelectorAll('[data-option-type]').forEach(button=>button.addEventListener('click',()=>createCatalogueOption(button.dataset.optionType)));
$('#new-circuit-title').addEventListener('input',()=>{const slug=$('#new-circuit-slug');if(!slug.dataset.edited)slug.value=slugify($('#new-circuit-title').value);});
$('#new-circuit-slug').addEventListener('input',()=>{$('#new-circuit-slug').dataset.edited='1';});
$('#new-circuit-title').addEventListener('change',()=>{if(!$('#new-circuit-slug').value)$('#new-circuit-slug').value=slugify($('#new-circuit-title').value);});
$('#create-circuit-submit').addEventListener('click',async()=>{
 const title=$('#new-circuit-title').value.trim(),slug=slugify($('#new-circuit-slug').value),summary=$('#new-circuit-summary').value.trim();
 const notice=$('#create-circuit-notice'),button=$('#create-circuit-submit');notice.textContent='';
 if(!title||!slug||!summary){notice.textContent='Renseignez le titre, le slug et le résumé du circuit.';return;}
 if(!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug)){notice.textContent='Le slug doit contenir uniquement des minuscules, chiffres et tirets simples.';return;}
 const durationMin=Number($('#new-circuit-days').value),durationNights=Number($('#new-circuit-nights').value||0);
 if(!Number.isInteger(durationMin)||durationMin<1||durationMin>364){notice.textContent='Le nombre de jours doit être compris entre 1 et 364.';return;}
 if(!Number.isInteger(durationNights)||durationNights<0||durationNights>363||durationNights>durationMin){notice.textContent='Le nombre de nuits doit être compris entre 0 et 363 et ne peut pas dépasser les jours.';return;}
 button.disabled=true;
 try{
  const payload={slug,title_fr:title,title_en:'',summary_fr:summary,summary_en:'',region:$('#new-circuit-region').value,theme:$('#new-circuit-theme').value,duration_min:durationMin,duration_max:durationMin,duration_nights:durationNights,image_path:'',is_published:false,sort_order:0};
  const result=await request('admin/circuits.php',{method:'POST',mutate:true,body:JSON.stringify(payload)});
  const list=await request('admin/circuits.php');circuits=list.data||[];fillCircuitSelect(Number(result.data.id));resetCreateCircuit();note('Circuit créé et associé au formulaire. Complétez la page détaillée puis enregistrez-la.'); 
 }catch(error){notice.textContent=error.message;}finally{button.disabled=false;}
});
async function openPage(p){if(!p)return;resetCreateCircuit();showEditor();selected=p;$('#page-id').value=p.id;$('#show-create-circuit').classList.add('hidden');$('#edit-circuit-panel').classList.remove('hidden');$('#edit-circuit-notice').textContent='';$('#circuit-id').disabled=true;fillCircuitSelect(p.circuit_id);await refreshNewCircuitOptions();fillEditCircuit(p.circuit_id);$('#hero-image').value=p.hero_image||'';$('#hero-preview').src=p.hero_image?(p.hero_image.startsWith('uploads/')?'../'+p.hero_image:p.hero_image):'';$('#hero-preview').classList.toggle('hidden',!p.hero_image);$('#hero-fr').value=p.hero_title_fr||'';$('#hero-en').value=p.hero_title_en||'';$('#intro-fr').value=p.intro_fr||'';$('#intro-en').value=p.intro_en||'';$('#published').checked=!!p.is_published;$('#days').innerHTML='';(p.days||[]).forEach(addDay);$('#delete').classList.remove('hidden');$('#save').textContent='Enregistrer les modifications';$('#preview').classList.toggle('hidden',!p.is_published);if(p.is_published)$('#preview').href='../circuit-detail.php?slug='+encodeURIComponent(p.slug);note('');renderList();}
async function load(){const list=$('#pages-list');list.innerHTML='<div class="empty">Chargement…</div>';try{const s=await request('admin/session.php');if(!s.data?.authenticated){location.replace('login.php');return;}csrf=s.data.csrfToken||'';const circuitData=await request('admin/circuits.php');circuits=circuitData.data||[];const data=await request('admin/circuit-pages.php');pages=data.data||[];fillCircuitSelect();renderList();note('');if(requestedCircuitId&&circuits.some(c=>Number(c.id)===requestedCircuitId)){const existingPage=pages.find(p=>Number(p.circuit_id)===requestedCircuitId);if(existingPage){await openPage(existingPage);}else{resetForm(false);fillCircuitSelect(requestedCircuitId);$('#circuit-id').value=String(requestedCircuitId);showEditor();addDay();note('Complétez le programme jour par jour de ce circuit, puis enregistrez la page détaillée.');}}}catch(e){list.innerHTML='<div class="empty">Impossible de charger les pages : '+esc(e.message)+' <button type="button" class="btn secondary" id="retry-load-pages">Réessayer</button></div>';$('#retry-load-pages')?.addEventListener('click',load);note(e.message);}}
$('#hero-import').addEventListener('click',()=>$('#hero-file').click());
$('#hero-file').addEventListener('change',()=>{const file=$('#hero-file').files?.[0];uploadImage(file,$('#hero-import'),path=>{$('#hero-image').value=path;$('#hero-preview').src='../'+path;$('#hero-preview').classList.remove('hidden');});});
$('#hero-image').addEventListener('change',()=>{const path=$('#hero-image').value.trim();$('#hero-preview').src=path?(path.startsWith('uploads/')?'../'+path:path):'';$('#hero-preview').classList.toggle('hidden',!path);});
$('#new-page').addEventListener('click',()=>{resetForm(false);addDay();$('#circuit-id').focus();});
$('#add-day').addEventListener('click',()=>{if($('#days').children.length>=60){note('Maximum 60 journées par circuit.');return;}addDay();note('')});
$('#reset').addEventListener('click',resetForm);
$('#page-form').addEventListener('submit',async e=>{e.preventDefault();note('');const circuitId=Number($('#circuit-id').value);if(!circuitId){note('Sélectionnez un circuit du catalogue.');return;}const days=collectDays();if(!days.length){note('Ajoutez au moins une journée au programme.');return;}if(days.some(d=>!d.title)){note('Chaque journée doit avoir un titre.');return;}const payload={circuit_id:circuitId,hero_image:$('#hero-image').value.trim(),hero_title_fr:$('#hero-fr').value.trim(),hero_title_en:$('#hero-en').value.trim(),intro_fr:$('#intro-fr').value.trim(),intro_en:$('#intro-en').value.trim(),is_published:$('#published').checked,days};const id=$('#page-id').value;if(id)payload.id=Number(id);const saveButton=$('#save');saveButton.disabled=true;saveButton.textContent='Enregistrement…';try{const r=await request('admin/circuit-pages.php',{method:id?'PATCH':'POST',mutate:true,body:JSON.stringify(payload)});await load();const savedPage=pages.find(x=>Number(x.id)===Number(r.data.id));resetForm(true);renderList();hideEditor(payload.is_published?'Modifications enregistrées avec succès et page publiée. Le circuit du catalogue a été synchronisé.':'Modifications enregistrées avec succès. La page reste en brouillon.');if(!savedPage){$('#global-notice').textContent+=' La liste a été actualisée, mais la page enregistrée est introuvable dans la réponse.';}}catch(err){note(err.message)}finally{saveButton.disabled=false;saveButton.textContent=id?'Enregistrer les modifications':'Enregistrer la page';}});
$('#delete').addEventListener('click',async()=>{if(!selected||!confirm('Supprimer cette page détaillée ? Le circuit du catalogue sera conservé.'))return;try{await request('admin/circuit-pages.php?id='+selected.id,{method:'DELETE',mutate:true});resetForm(true);await load();hideEditor('Page supprimée.');}catch(e){note(e.message)}});

document.addEventListener('change',event=>{const input=event.target;if(!input.matches('.day-location'))return;const section=input.closest('.day');if(!section)return;const name=input.value.trim().toLocaleLowerCase('fr');const destinations=<?=json_encode(array_map(static fn($d)=>['name'=>$d['name'],'lat'=>$d['lat'],'lng'=>$d['lng'],'keys'=>$d['keys']??[]],$geoDestinations),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>;const regions=<?=json_encode(array_map(static fn($g)=>['name'=>$g['name'],'capital'=>$g['capital'],'lat'=>$g['lat'],'lng'=>$g['lng']],$geoRegions),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>;const destination=destinations.find(d=>[d.name,...d.keys].some(k=>String(k).toLocaleLowerCase('fr')===name));const region=regions.find(r=>r.name.toLocaleLowerCase('fr')===name||r.capital.toLocaleLowerCase('fr')===name);const point=destination||region;if(point){section.querySelector('.day-lat').value=point.lat;section.querySelector('.day-lng').value=point.lng;}});
load();
})();
</script><script>
(()=>{const rail=document.getElementById('miaradi-global-rail');if(!rail)return;
const triggers=[...rail.querySelectorAll('[data-menu]')];
triggers.forEach(button=>button.addEventListener('click',()=>{
 const key=button.dataset.menu;
 const next=rail.dataset.openMenu===key?'':key;
 rail.dataset.openMenu=next;
 triggers.forEach(item=>item.classList.toggle('active',item.dataset.menu===next || (!next && item.dataset.menu==='pages')));
}));
document.addEventListener('keydown',event=>{if(event.key==='Escape'){delete rail.dataset.openMenu;}});
})();
</script></body></html>
<style>
/* Sur tablette et mobile, masquer la liste des pages pendant l'édition du programme. */
@media (max-width: 1024px) {
  .layout:has(> #editor-panel:not(.hidden)) > aside.panel {
    display: none !important;
  }
  .layout:has(> #editor-panel:not(.hidden)) {
    grid-template-columns: minmax(0, 1fr) !important;
  }
  .layout:has(> #editor-panel:not(.hidden)) > #editor-panel {
    width: 100%;
    min-width: 0;
  }
}
</style>

<style>
/* Mobile/tablette : la liste enregistrée est repliée par défaut pour privilégier le formulaire. */
.toggle-saved-pages{display:none}
@media(max-width:1024px){
  .toggle-saved-pages{display:flex;align-items:center;justify-content:center;width:100%;min-height:42px;margin:10px 0 12px;padding:10px 14px;border:1px solid #e6dff0;border-radius:10px;background:#fff;color:#343143;font:inherit;font-weight:700;cursor:pointer}
  .layout:not(.show-saved-pages) > #saved-pages-panel{display:none!important}
  .layout.show-saved-pages > #saved-pages-panel{display:block!important;position:static!important;top:auto!important;width:100%!important;max-height:65vh!important;min-height:45vh;overflow:auto;padding:20px!important;box-sizing:border-box}
  .layout.show-saved-pages > #saved-pages-panel h2{font-size:20px;margin-bottom:16px}
  .layout.show-saved-pages > #saved-pages-panel .list{display:grid;grid-template-columns:1fr!important;gap:12px}
  .layout.show-saved-pages > #saved-pages-panel .page-item{padding:16px!important;min-height:92px}
  .layout.show-saved-pages > #saved-pages-panel .help{font-size:13px;line-height:1.6}
  .layout:has(> #editor-panel:not(.hidden)) + #toggle-saved-pages,
  body:has(.layout > #editor-panel:not(.hidden)) .toggle-saved-pages{display:none!important}
  .layout:has(> #editor-panel:not(.hidden)) > #saved-pages-panel{display:none!important}
  .layout:has(> #editor-panel:not(.hidden)){grid-template-columns:minmax(0,1fr)!important}
}
</style>
<script>
(()=> {
 const button=document.getElementById('toggle-saved-pages');
 const layout=document.querySelector('.layout');
 const editor=document.getElementById('editor-panel');
 const list=document.getElementById('pages-list');
 if(!button||!layout)return;
 const sync=()=>{
   const editing=!!editor&&!editor.classList.contains('hidden');
   button.hidden=editing;
   if(editing){layout.classList.remove('show-saved-pages');button.setAttribute('aria-expanded','false');button.textContent='Afficher les pages enregistrées';}
 };
 button.addEventListener('click',()=>{
   const open=layout.classList.toggle('show-saved-pages');
   button.setAttribute('aria-expanded',String(open));
   button.textContent=open?'Masquer les pages enregistrées':'Afficher les pages enregistrées';
 });
 new MutationObserver(sync).observe(editor,{attributes:true,attributeFilter:['class']});
 if(list)new MutationObserver(()=>{const count=list.querySelectorAll('.page-item').length;if(count)button.textContent=layout.classList.contains('show-saved-pages')?'Masquer les pages enregistrées ('+count+')':'Afficher les pages enregistrées ('+count+')';}).observe(list,{childList:true,subtree:true});
 sync();
})();
</script>

<style>
/* Mobile : le formulaire de modification doit être une page fluide, sans panneau coincé ni boutons superposés. */
@media (max-width: 760px) {
  body { overflow-x: hidden; }
  .wrap { width: 100%; max-width: 100%; padding: 14px 10px 32px !important; }
  .heading { position: static !important; margin-bottom: 14px !important; }
  .layout { display: block !important; width: 100%; min-width: 0; }
  .layout > #saved-pages-panel { display: none !important; }
  .layout > #editor-panel:not(.hidden) {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    max-height: none !important;
    height: auto !important;
    overflow: visible !important;
    position: static !important;
    margin: 0 !important;
    padding: 14px 12px !important;
  }
  #page-form { width: 100%; min-width: 0; }
  #page-form .grid2,
  #page-form .image-row { display: grid !important; grid-template-columns: minmax(0,1fr) !important; gap: 12px !important; }
  #page-form input,
  #page-form select,
  #page-form textarea { width: 100%; max-width: 100%; min-width: 0; }
  #days, #days .day { min-width: 0; width: 100%; }
  #days .day { padding: 12px 10px !important; }
  .form-actions {
    position: static !important;
    bottom: auto !important;
    display: flex !important;
    flex-wrap: wrap !important;
    width: 100% !important;
    margin: 18px 0 0 !important;
    padding: 10px !important;
    gap: 8px !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
  }
  .form-actions .btn { flex: 1 1 125px; min-width: 0; white-space: normal; }
  #add-day { position: static !important; }
}
</style>

<style>
/* Mobile : masquer le rail noir dans toutes les vues d'administration des circuits. */
@media (max-width: 760px) {
  .miaradi-global-rail,
  #miaradi-global-rail,
  .miaradi-global-flyout { display: none !important; }
  body { padding-left: 0 !important; }
}
</style>









<style id="miaradi-admin-audit-refactor-v2">
:root{--admin-bg:#f6f7fb;--admin-surface:#fff;--admin-ink:#222431;--admin-muted:#777b8c;--admin-line:#e6e8f0;--admin-accent:#6258d9;--admin-accent-hover:#5147c4;--admin-accent-soft:#efedff;--admin-success:#16856b;--admin-warning:#a96d19;--admin-radius:12px;--admin-shadow:0 2px 5px rgba(30,34,65,.025),0 8px 24px rgba(30,34,65,.035)}
html,body{background:var(--admin-bg)!important;color:var(--admin-ink)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px;line-height:1.55}
body{min-width:320px}h1,h2,h3,h4{color:var(--admin-ink)!important;letter-spacing:-.025em}p{color:var(--admin-muted)}a{transition:color .16s,background .16s}
.app-shell,.workspace{background:var(--admin-bg)!important;min-width:0}.sidebar,.side-brand{background:#fff!important;box-shadow:none!important}.sidebar{border-right:1px solid var(--admin-line)!important}.side-brand{border-bottom:1px solid var(--admin-line)!important}
.side-label,.eyebrow{color:#85899a!important;letter-spacing:.13em!important;font-size:10px!important;font-weight:800!important}.side-nav a,.side-nav button,.miaradi-global-trigger{border-radius:8px!important;transition:background .16s,color .16s!important}.side-nav a:hover,.side-nav button:hover,.miaradi-global-trigger:hover{background:#f5f5fb!important;color:var(--admin-accent)!important}.side-nav .active,.miaradi-global-trigger.active{background:var(--admin-accent-soft)!important;color:var(--admin-accent)!important}.side-nav .active{box-shadow:inset 3px 0 var(--admin-accent)!important}
.topbar,.top{background:rgba(255,255,255,.96)!important;border-bottom:1px solid var(--admin-line)!important;box-shadow:none!important;backdrop-filter:blur(10px)}.crumb,.breadcrumb{color:#565a69!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:26px clamp(13px,2.3vw,36px) 52px!important;min-width:0}.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;padding:4px 0 20px!important;margin:0 0 22px!important;border-bottom:1px solid var(--admin-line)!important}.page-heading h1,.heading h1,h1{font-size:clamp(25px,2.4vw,34px)!important;line-height:1.16!important;font-weight:800!important}.page-heading p,.heading p{max-width:700px;font-size:12px!important;line-height:1.7!important;color:var(--admin-muted)!important}
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap,.list,.layout>.panel{background:var(--admin-surface)!important;border:1px solid var(--admin-line)!important;border-radius:var(--admin-radius)!important;box-shadow:var(--admin-shadow)!important}.panel{padding:20px!important}.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:8px!important;font-weight:700!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important;max-width:100%}button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--admin-accent)!important;border-color:var(--admin-accent)!important;color:#fff!important}button:not(:disabled):hover,.button:hover,.btn:hover{background-color:var(--admin-accent-hover)!important}button.secondary,.button.secondary,.btn.secondary,.btn.soft,.secondary{background:#fff!important;color:#4f5362!important;border:1px solid var(--admin-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;min-width:0;box-sizing:border-box!important;border:1px solid #dfe2eb!important;border-radius:8px!important;background:#fff!important;color:var(--admin-ink)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}textarea{line-height:1.6!important}input:focus,select:focus,textarea:focus{outline:none!important;border-color:#aaa4f3!important;box-shadow:0 0 0 3px rgba(98,88,217,.10)!important}label,.field label{color:#454958!important;font-weight:700!important}.hint,.help,.muted,.kpi-note,.subtitle{color:var(--admin-muted)!important}.notice,.msg{border-radius:9px!important}
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:132px!important;padding:17px 18px!important;overflow:hidden!important}.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:34px!important;height:34px!important;flex:0 0 34px!important;margin:0 0 10px auto!important;border-radius:9px!important;background:var(--admin-accent-soft)!important;color:var(--admin-accent)!important;opacity:1!important;font-size:15px!important}.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--admin-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--admin-ink)!important;font-size:27px!important;line-height:1.15!important;font-weight:800!important}.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e4f5ef!important;color:var(--admin-success)!important}.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fff3df!important;color:var(--admin-warning)!important}.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#efedff!important;color:var(--admin-accent)!important}
.circuits-workspace{padding:20px!important;border-radius:14px!important;background:#fff!important;border:1px solid var(--admin-line)!important;box-shadow:var(--admin-shadow)!important}.catalogue-heading{margin-bottom:16px!important}.catalogue-toolbar{gap:10px!important;margin-bottom:17px!important}.catalogue-search{min-width:0!important;overflow:hidden!important}.catalogue-search input{min-width:0!important;border-radius:8px!important}.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:15px!important}.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:12px!important;transition:box-shadow .18s!important}.circuit-card:hover,.media-card:hover{box-shadow:0 8px 24px rgba(30,34,65,.075)!important}.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#f0f1f6!important}.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}.circuit-card-body{padding:15px!important}.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}.circuit-summary{line-height:1.65!important}.circuit-card-footer{border-top:1px solid var(--admin-line)!important;padding-top:12px!important;margin-top:12px!important}.circuit-chip,.pill,.tag,.summary-chip{border-radius:6px!important}.media-grid{gap:14px!important}.media-card{overflow:hidden!important}.preview-wrap,.preview{background:#f4f5fa!important}.tabs,.quote-filter-tabs{border-radius:9px!important}
table{width:100%;border-collapse:separate!important;border-spacing:0!important}th{background:#f7f8fb!important;color:#777b8c!important;font-size:10px!important;text-transform:uppercase;letter-spacing:.06em}td,th{border-bottom:1px solid var(--admin-line)!important;padding:11px 12px!important}.form-actions,.actions,.sticky-save{gap:9px}.grid2,.panel-layout,.fields{min-width:0}img{max-width:100%}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:17px 12px 34px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:11px!important;padding-bottom:16px!important;margin-bottom:17px!important}.page-heading h1,.heading h1,h1{font-size:26px!important}.panel{padding:14px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}.kpi{min-height:122px!important;padding:12px!important;border-radius:10px!important}.kpi-mark,.kpi-icon{width:28px!important;height:28px!important;flex-basis:28px!important;margin-bottom:8px!important}.kpi-value{font-size:23px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:11px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important;flex-wrap:wrap!important}.catalogue-search{flex-basis:100%!important;width:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar{min-height:52px!important}.layout,.panel-layout,.grid2{grid-template-columns:minmax(0,1fr)!important}.sticky-save{position:sticky;bottom:0;background:#fff!important;padding:10px!important;border-top:1px solid var(--admin-line)!important;z-index:10}.tablewrap,.table-wrap{overflow-x:auto!important}.tablewrap table,.table-wrap table{min-width:560px}.miaradi-global-flyout{max-width:calc(100vw - 54px)!important}}
@media(max-width:420px){.kpi-grid{gap:8px!important}.kpi{padding:10px!important}.kpi-value{font-size:21px!important}.page-heading h1,.heading h1,h1{font-size:24px!important}}
</style>
<style id="miaradi-minimal-saas-final-v1">
:root{--m-bg:#f7f7fa;--m-card:#fff;--m-text:#242431;--m-muted:#777889;--m-line:#e8e8ef;--m-brand:#922d20;--m-brand-hover:#762319;--m-brand-soft:#f8eeeb;--m-radius:13px;--m-shadow:0 2px 4px rgba(31,31,49,.025),0 8px 24px rgba(31,31,49,.035)}
html,body{background:var(--m-bg)!important;color:var(--m-text)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px;line-height:1.55}
body{min-width:320px}h1,h2,h3,h4{color:var(--m-text)!important;letter-spacing:-.025em}p{color:var(--m-muted)}img{max-width:100%}
.app-shell,.workspace,.wrap,.shell{background:var(--m-bg)!important;min-width:0}
.sidebar,.side-brand,.miaradi-global-rail{background:#fff!important;box-shadow:none!important}.sidebar,.miaradi-global-rail{border-right:1px solid var(--m-line)!important}.side-brand{border-bottom:1px solid var(--m-line)!important}
.side-label,.eyebrow{color:#8b8997!important;letter-spacing:.14em!important;font-size:10px!important;font-weight:800!important}
.side-nav a,.side-nav button,.miaradi-global-trigger{border-radius:8px!important;transition:background .16s,color .16s!important}
.side-nav a:hover,.side-nav button:hover,.miaradi-global-trigger:hover{background:#f8f5f4!important;color:var(--m-brand)!important}
.side-nav .active,.miaradi-global-trigger.active{background:var(--m-brand-soft)!important;color:var(--m-brand)!important}
.side-nav .active{box-shadow:inset 3px 0 var(--m-brand)!important}
.topbar,.top,.toolbar{background:rgba(255,255,255,.96)!important;border-bottom:1px solid var(--m-line)!important;box-shadow:none!important;backdrop-filter:blur(10px)}
.crumb,.breadcrumb{color:#565666!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:26px clamp(13px,2.3vw,36px) 52px!important;min-width:0}
.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;padding:4px 0 20px!important;margin:0 0 22px!important;border-bottom:1px solid var(--m-line)!important}
.page-heading h1,.heading h1,h1{font-size:clamp(25px,2.4vw,34px)!important;line-height:1.16!important;font-weight:800!important}
.page-heading p,.heading p,.intro{max-width:720px;font-size:12px!important;line-height:1.7!important;color:var(--m-muted)!important}
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap,.list,.layout>.panel{background:var(--m-card)!important;border:1px solid var(--m-line)!important;border-radius:var(--m-radius)!important;box-shadow:var(--m-shadow)!important}
.panel{padding:20px!important}.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:8px!important;font-weight:700!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important;max-width:100%}
button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--m-brand)!important;border-color:var(--m-brand)!important;color:#fff!important}
button:not(:disabled):hover,.button:hover,.btn:hover{background-color:var(--m-brand-hover)!important;border-color:var(--m-brand-hover)!important}
button.secondary,.button.secondary,.btn.secondary,.btn.soft,.secondary{background:#fff!important;color:#51515f!important;border:1px solid var(--m-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;min-width:0;box-sizing:border-box!important;border:1px solid #e0e0e9!important;border-radius:8px!important;background:#fff!important;color:var(--m-text)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}
textarea{line-height:1.6!important}input:focus,select:focus,textarea:focus{outline:none!important;border-color:#c58e83!important;box-shadow:0 0 0 3px rgba(146,45,32,.09)!important}
label,.field label{color:#454553!important;font-weight:700!important}.hint,.help,.muted,.kpi-note,.subtitle{color:var(--m-muted)!important}.notice,.msg{border-radius:9px!important}
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}
.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:132px!important;padding:17px 18px!important;overflow:hidden!important}
.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:34px!important;height:34px!important;flex:0 0 34px!important;margin:0 0 10px auto!important;border-radius:9px!important;background:var(--m-brand-soft)!important;color:var(--m-brand)!important;opacity:1!important;font-size:15px!important}
.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--m-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}
.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--m-text)!important;font-size:27px!important;line-height:1.15!important;font-weight:800!important}
.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}
.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e5f5ee!important;color:#16856b!important}.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fff3df!important;color:#a96d19!important}.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#efedff!important;color:#6258d9!important}
.circuits-workspace{padding:20px!important;border-radius:14px!important;background:#fff!important;border:1px solid var(--m-line)!important;box-shadow:var(--m-shadow)!important}
.catalogue-heading{margin-bottom:16px!important}.catalogue-toolbar{gap:10px!important;margin-bottom:17px!important}.catalogue-search{min-width:0!important;overflow:hidden!important}.catalogue-search input{min-width:0!important;border-radius:8px!important}
.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:15px!important}
.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:12px!important;transition:box-shadow .18s!important}.circuit-card:hover,.media-card:hover{box-shadow:0 8px 24px rgba(31,31,49,.075)!important}
.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#f0f1f5!important}.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}
.circuit-card-body{padding:15px!important}.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}.circuit-summary{line-height:1.65!important}.circuit-card-footer{border-top:1px solid var(--m-line)!important;padding-top:12px!important;margin-top:12px!important}
.circuit-chip,.pill,.tag,.summary-chip{border-radius:6px!important}.media-grid{gap:14px!important}.media-card{overflow:hidden!important}.preview-wrap,.preview{background:#f4f4f8!important}
table{width:100%;border-collapse:separate!important;border-spacing:0!important}th{background:#f8f8fb!important;color:#777889!important;font-size:10px!important;text-transform:uppercase;letter-spacing:.06em}td,th{border-bottom:1px solid var(--m-line)!important;padding:11px 12px!important}
.form-actions,.actions,.sticky-save{gap:9px}.grid2,.panel-layout,.fields{min-width:0}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:17px 12px 34px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:11px!important;padding-bottom:16px!important;margin-bottom:17px!important}.page-heading h1,.heading h1,h1{font-size:26px!important}.panel{padding:14px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}.kpi{min-height:122px!important;padding:12px!important;border-radius:10px!important}.kpi-mark,.kpi-icon{width:28px!important;height:28px!important;flex-basis:28px!important;margin-bottom:8px!important}.kpi-value{font-size:23px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:11px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important;flex-wrap:wrap!important}.catalogue-search{flex-basis:100%!important;width:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar,.top{min-height:52px!important}.layout,.panel-layout,.grid2{grid-template-columns:minmax(0,1fr)!important}.sticky-save,.sticky{position:sticky;bottom:0;background:#fff!important;padding:10px!important;border-top:1px solid var(--m-line)!important;z-index:10}.tablewrap,.table-wrap{overflow-x:auto!important}.tablewrap table,.table-wrap table{min-width:560px}.miaradi-global-flyout{max-width:calc(100vw - 54px)!important}.miaradi-global-rail{z-index:40!important}.miaradi-global-trigger{min-height:42px!important}}
@media(max-width:420px){.kpi-grid{gap:8px!important}.kpi{padding:10px!important}.kpi-value{font-size:21px!important}.page-heading h1,.heading h1,h1{font-size:24px!important}}
</style>
