<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) {
    header('Location: login.php');
    exit;
}
$csrf = (string) ($_SESSION['csrf_token'] ?? '');
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Politique de confidentialité — MIARADI-TRAVEL</title>
<style>
:root{--red:#922d20;--paper:#fbf8f5;--ink:#172238;--muted:#65738a;--line:#eadfdd;--white:#fff;--soft:#f4efff}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.55 Inter,"Segoe UI",Arial,sans-serif}
header{background:#fff;border-bottom:1px solid var(--line);padding:16px clamp(18px,4vw,52px);display:flex;align-items:center;justify-content:space-between;gap:18px}
.brand{font-weight:850;letter-spacing:.05em;color:var(--red)}a{color:var(--red)}.back{font-size:13px;text-decoration:none;font-weight:700}
main{max-width:1180px;margin:auto;padding:34px clamp(16px,4vw,44px) 60px}.kicker{font-size:11px;letter-spacing:.17em;font-weight:800;color:var(--red)}
h1{font-size:clamp(27px,4vw,38px);line-height:1.15;letter-spacing:-.04em;margin:8px 0 10px}.intro{max-width:760px;color:var(--muted);margin:0 0 24px}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:clamp(18px,3vw,30px);box-shadow:0 8px 24px #34221a08}
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.field{display:flex;flex-direction:column;gap:7px;min-width:0}.field label{font-weight:750;font-size:13px}
input[type=text],textarea{width:100%;border:1px solid #e3dbe8;border-radius:10px;background:#fdfcff;padding:12px 14px;color:var(--ink);font:inherit;outline-color:#a995ff}
textarea{min-height:340px;resize:vertical;line-height:1.65}.hint{font-size:12px;color:var(--muted);margin:0}
.publish{display:flex;align-items:flex-start;gap:10px;padding:15px;background:#faf7f4;border:1px solid var(--line);border-radius:10px;margin:22px 0}
.publish input{margin-top:5px;accent-color:var(--red);width:17px;height:17px}.publish strong{display:block}.publish span{font-size:13px;color:var(--muted)}
.actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.button{appearance:none;border:0;border-radius:10px;background:var(--red);color:white;padding:12px 18px;font:inherit;font-weight:800;cursor:pointer}.button:disabled{opacity:.55;cursor:wait}
.status{font-size:13px;color:var(--muted)}.status.error{color:#a52a24}.status.success{color:#247447}.preview{margin-top:24px;border-top:1px solid var(--line);padding-top:20px}.preview h2{font:clamp(23px,3vw,32px)/1.2 Georgia,serif;margin:0 0 12px}.preview-copy{white-space:pre-wrap;color:#514c4a;max-width:850px}
@media(max-width:760px){.grid{grid-template-columns:1fr}textarea{min-height:250px}header{align-items:flex-start}}
</style>
<style>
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
</style></head>
<body>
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
<a href="login.php">Déconnexion / Connexion</a>
</div>
</aside>
<header><div class="brand">MIARADI <span style="font-size:11px;color:var(--muted);font-weight:650">· ESPACE ADMIN</span></div><a class="back" href="index.php">← Retour au tableau de bord</a></header>
<main>
<p class="kicker">PARAMÈTRES DU SITE</p>
<h1>Politique de confidentialité</h1>
<p class="intro">Rédigez et gérez le texte présenté aux visiteurs lorsqu’ils cliquent sur « Politique de confidentialité » dans le formulaire de demande de devis. Vous pouvez enregistrer un brouillon sans le rendre public.</p>
<form class="card" id="policy-form">
<div class="grid">
<div class="field"><label for="title_fr">Titre (FR)</label><input id="title_fr" name="title_fr" type="text" maxlength="220" required value="Politique de confidentialité"></div>
<div class="field"><label for="title_en">Title (EN)</label><input id="title_en" name="title_en" type="text" maxlength="220" required value="Privacy policy"></div>
<div class="field"><label for="content_fr">Contenu de la politique (FR)</label><textarea id="content_fr" name="content_fr" maxlength="30000" required placeholder="Décrivez les données collectées, leur usage, leur durée de conservation et les droits des personnes."></textarea><p class="hint">Texte brut : les paragraphes sont conservés à l’affichage.</p></div>
<div class="field"><label for="content_en">Policy content (EN)</label><textarea id="content_en" name="content_en" maxlength="30000" required placeholder="Explain the data collected, how it is used, retention and individual rights."></textarea><p class="hint">Plain text; paragraph breaks are preserved.</p></div>
</div>
<label class="publish"><input type="checkbox" id="is_published" name="is_published"><span><strong>Publier la politique sur le site</strong>Lorsqu’elle est publiée, la page devient accessible aux visiteurs. Vérifiez le contenu et les coordonnées avant publication.</span></label>
<div class="actions"><button class="button" id="save" type="submit">Enregistrer les modifications</button><span class="status" id="status" role="status" aria-live="polite">Chargement…</span></div>
<div class="preview"><p class="kicker">APERÇU FRANÇAIS</p><h2 id="preview-title">Politique de confidentialité</h2><div class="preview-copy" id="preview-copy"></div></div>
</form>
</main>
<script>
const csrf = <?=json_encode($csrf, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const form=document.getElementById('policy-form'), statusNode=document.getElementById('status'), saveButton=document.getElementById('save');
const fields=['title_fr','title_en','content_fr','content_en'];
async function api(method='GET',data=null){
 const response=await fetch('../api/privacy-policy.php',{method,credentials:'same-origin',headers:{Accept:'application/json',...(data?{'Content-Type':'application/json','X-CSRF-Token':csrf}:{})},body:data?JSON.stringify(data):undefined});
 const raw=await response.text();let payload;try{payload=JSON.parse(raw)}catch{throw new Error(raw.replace(/<[^>]*>/g,' ').replace(/\s+/g,' ').trim().slice(0,240)||'Réponse serveur invalide.')}
 if(!response.ok)throw new Error(payload.error?.message||'Une erreur est survenue.');return payload;
}
function preview(){document.getElementById('preview-title').textContent=form.elements.title_fr.value;document.getElementById('preview-copy').textContent=form.elements.content_fr.value}
fields.forEach(name=>form.elements[name].addEventListener('input',preview));
(async()=>{try{const p=(await api()).data;fields.forEach(name=>{form.elements[name].value=p[name]||''});form.elements.is_published.checked=Boolean(p.is_published);preview();statusNode.textContent=p.updated_at?'Dernière mise à jour : '+p.updated_at:'Nouveau paramètre — migration à vérifier';}catch(e){statusNode.textContent=e.message;statusNode.className='status error'}})();
form.addEventListener('submit',async event=>{event.preventDefault();saveButton.disabled=true;statusNode.className='status';statusNode.textContent='Enregistrement…';const data={};fields.forEach(name=>data[name]=form.elements[name].value);data.is_published=form.elements.is_published.checked;try{const p=(await api('POST',data)).data;statusNode.className='status success';statusNode.textContent='Politique enregistrée'+(p.is_published?' et publiée.': ' en brouillon.');}catch(e){statusNode.className='status error';statusNode.textContent=e.message}finally{saveButton.disabled=false}});
</script>
<script>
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
