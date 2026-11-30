<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
$csrf = (string)($_SESSION['csrf_token'] ?? '');
?><!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pages des engagements — Administration MIARADI</title>
<style>
:root{--red:#922D20;--paper:#f7f4f0;--ink:#24211f;--muted:#706761;--line:#e5ddd6}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.6 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px clamp(18px,4vw,48px);background:#fff;border-bottom:1px solid var(--line)}header strong{font-size:16px}header a{color:var(--red);text-decoration:none;font-weight:700}
main{max-width:1000px;margin:0 auto;padding:36px 18px 80px}h1{margin:0 0 8px;font-size:clamp(26px,4vw,38px);letter-spacing:-.04em}.intro{margin:0 0 28px;color:var(--muted)}
fieldset{border:1px solid var(--line);border-radius:14px;background:#fff;padding:22px;margin:0 0 20px;min-width:0}legend{padding:0 8px;font-weight:800;font-size:18px}.field{display:grid;gap:6px;margin:14px 0}label{font-weight:700;font-size:13px}input,textarea{width:100%;border:1px solid #dcd3cc;border-radius:8px;padding:11px 12px;background:#fff;color:var(--ink);font:inherit}textarea{min-height:100px;resize:vertical}input:focus,textarea:focus{outline:3px solid #c98c7e66;border-color:var(--red)}
.actions{position:sticky;bottom:12px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px;box-shadow:0 8px 28px #211d1a18}.save{background:var(--red);color:#fff;border:0;border-radius:8px;padding:12px 20px;font-weight:800}.save:disabled{opacity:.5;cursor:not-allowed}#status{color:var(--muted);flex:1}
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
<a href="login.php">Déconnexion / Connexion</a>
</div>
</aside>
<header><strong>MIARADI-TRAVEL · Pages éditoriales</strong><a href="index.php">← Retour à l’administration</a></header>
<main><h1>Modifier les pages des engagements</h1><p class="intro">Modifiez les textes des trois pages accessibles depuis les cartes de la page d’accueil. Les changements sont enregistrés dans le contenu du site et affichés sur les pages publiques.</p>
<form id="engagement-form">
<fieldset><legend>Tourisme responsable</legend>
<div class="field"><label for="responsibleTitle">Titre de la page</label><input id="responsibleTitle" name="responsibleTitle" maxlength="200" required></div>
<div class="field"><label for="responsibleIntro">Texte d’introduction</label><textarea id="responsibleIntro" name="responsibleIntro" maxlength="2000" required></textarea></div>
<div class="field"><label for="responsibleText1">Texte — bloc 1</label><textarea id="responsibleText1" name="responsibleText1" maxlength="2000" required></textarea></div>
<div class="field"><label for="responsibleText2">Texte — bloc 2</label><textarea id="responsibleText2" name="responsibleText2" maxlength="2000" required></textarea></div>
</fieldset>
<fieldset><legend>Accompagnement dédié</legend>
<div class="field"><label for="supportTitle">Titre de la page</label><input id="supportTitle" name="supportTitle" maxlength="200" required></div>
<div class="field"><label for="supportIntro">Texte d’introduction</label><textarea id="supportIntro" name="supportIntro" maxlength="2000" required></textarea></div>
<div class="field"><label for="supportText1">Texte — bloc 1</label><textarea id="supportText1" name="supportText1" maxlength="2000" required></textarea></div>
<div class="field"><label for="supportText2">Texte — bloc 2</label><textarea id="supportText2" name="supportText2" maxlength="2000" required></textarea></div>
</fieldset>
<fieldset><legend>Voyage sur mesure</legend>
<div class="field"><label for="customTitle">Titre de la page</label><input id="customTitle" name="customTitle" maxlength="200" required></div>
<div class="field"><label for="customIntro">Texte d’introduction</label><textarea id="customIntro" name="customIntro" maxlength="2000" required></textarea></div>
<div class="field"><label for="customText1">Texte — bloc 1</label><textarea id="customText1" name="customText1" maxlength="2000" required></textarea></div>
<div class="field"><label for="customText2">Texte — bloc 2</label><textarea id="customText2" name="customText2" maxlength="2000" required></textarea></div>
</fieldset>
<div class="actions"><button class="save" id="save" type="submit" disabled>Enregistrer les textes</button><span id="status" role="status" aria-live="polite">Chargement des textes…</span></div>
</form></main>
<script>
const form=document.getElementById('engagement-form');
const saveButton=document.getElementById('save');
const statusNode=document.getElementById('status');
const csrf=<?=json_encode($csrf,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const keys=['responsibleTitle','responsibleIntro','responsibleText1','responsibleText2','supportTitle','supportIntro','supportText1','supportText2','customTitle','customIntro','customText1','customText2'];
const dirty=new Set();
async function api(method='GET',data=null){const response=await fetch('../api/homepage-settings.php',{method,credentials:'same-origin',headers:{Accept:'application/json',...(data?{'Content-Type':'application/json','X-CSRF-Token':csrf}:{})},body:data?JSON.stringify(data):undefined});const raw=await response.text();let payload;try{payload=JSON.parse(raw)}catch{throw new Error('Réponse invalide du serveur. Vérifiez les journaux PHP.')}if(!response.ok)throw new Error(payload.error?.message||'Impossible de traiter la demande.');return payload;}
(async()=>{try{const payload=await api();for(const key of keys){const field=form.elements[key];if(field)field.value=payload.data?.[key]||'';}statusNode.textContent='Textes chargés. Vous pouvez modifier les champs.';}catch(error){statusNode.textContent=error.message;}})();
for(const key of keys){const field=form.elements[key];field.addEventListener('input',()=>{dirty.add(key);saveButton.disabled=false;statusNode.textContent=dirty.size+' champ(s) modifié(s), non enregistré(s).';});}
form.addEventListener('submit',async event=>{event.preventDefault();if(!dirty.size)return;saveButton.disabled=true;statusNode.textContent='Enregistrement…';const data=Object.fromEntries([...dirty].map(key=>[key,form.elements[key].value]));try{await api('PUT',data);dirty.clear();statusNode.textContent='Modifications enregistrées. Les pages publiques afficheront les nouveaux textes.';}catch(error){statusNode.textContent=error.message;saveButton.disabled=false;}});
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