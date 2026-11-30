<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrf = (string)$_SESSION['csrf_token'];
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Partenaires du pied de page — MIARADI</title><style>
*{box-sizing:border-box}body{margin:0;background:#f6f4f2;color:#211d1a;font:14px/1.5 Inter,system-ui,sans-serif}button,input{font:inherit}.layout{min-height:100vh;display:grid;grid-template-columns:240px 1fr}.side{position:sticky;top:0;height:100vh;background:#fff;border-right:1px solid #ece8e4;padding:24px 16px;display:flex;flex-direction:column;gap:20px}.brand{font-weight:850;letter-spacing:.06em;padding:8px 10px 22px;border-bottom:1px solid #ece8e4}.brand small{display:block;color:#9b938d;font-size:10px;letter-spacing:.14em}.side a{display:block;text-decoration:none;padding:12px;border-radius:9px;color:#69636f;font-size:12px;font-weight:650}.side a.active,.side a:hover{background:#f4e9e6;color:#922d20}.sidefoot{margin-top:auto;color:#a29b98;font-size:11px}.main{min-width:0}.top{height:68px;background:#fff;border-bottom:1px solid #ece8e4;display:flex;align-items:center;justify-content:space-between;padding:0 28px;color:#8a8380;font-size:12px}.content{max-width:1250px;padding:30px;margin:auto}.eyebrow{color:#922d20;font-size:10px;letter-spacing:.17em;font-weight:850}.heading{margin-bottom:22px}.heading h1{font-size:30px;letter-spacing:-.04em;margin:4px 0}.heading p,.hint{color:#817a75;font-size:12px}.panel{background:#fff;border:1px solid #ece8e4;border-radius:15px;padding:22px;margin-bottom:20px}.panel h2{font-size:17px;margin:0 0 6px}.formgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.field{display:grid;gap:7px;font-size:12px;font-weight:700}.field input{width:100%;padding:11px;border:1px solid #ded8d3;border-radius:8px}.full{grid-column:1/-1}.check{display:flex;align-items:center;gap:8px;font-size:12px}.btn{border:1px solid #922d20;border-radius:8px;padding:10px 14px;background:#922d20;color:#fff;font-size:12px;font-weight:750;cursor:pointer}.btn.secondary{background:#fff;color:#5d5551;border-color:#e6dfdb}.btn.danger{background:#fff;color:#a32d25;border-color:#efd9d5}.actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:15px}.status{font-size:12px;color:#817a75}.ok{color:#16835c}.error{color:#b42318}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:620px}th,td{text-align:left;padding:12px 9px;border-bottom:1px solid #f0ece9;font-size:12px}th{color:#8c8580;font-size:10px;text-transform:uppercase}.logo{width:80px;height:44px;object-fit:contain;background:#fbf9f7;border:1px solid #f0ece8;border-radius:7px;padding:4px}.tag{padding:4px 7px;border-radius:6px;background:#e8f7ee;color:#167b4b;font-size:10px;font-weight:800}.off{background:#f2efed;color:#817a75}.empty{text-align:center;padding:25px;color:#817a75}@media(max-width:760px){.layout{grid-template-columns:1fr}.side{position:relative;height:auto}.sidefoot{display:none}.content{padding:18px 12px}.top{padding:0 14px}.formgrid{grid-template-columns:1fr}.full{grid-column:auto}.heading h1{font-size:24px}}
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
</aside><div class="layout"><aside class="side"><div class="brand">MIARADI<small>ESPACE ADMIN</small></div><a href="index.php">▦ Catalogue des circuits</a><a href="index.php">✉ Demandes de devis</a><p class="hint">PARAMÈTRES DU SITE</p><a href="network.php">▧ Images du réseau local</a><a href="gallery.php">▧ Galerie médias</a><a href="content.php">✎ Contenu de la page d’accueil</a><a href="about-content.php">✎ Contenu de la page À propos</a><a class="active" href="footer-partners.php">♧ Partenaires du pied de page</a><div class="sidefoot">MIARADI-TRAVEL<br>Administration sécurisée</div></aside><main class="main"><header class="top">Espace de travail / <strong>Partenaires du pied de page</strong><a href="index.php">Tableau de bord</a></header><div class="content"><div class="heading"><div class="eyebrow">PARAMÈTRES DU SITE</div><h1>Partenaires du pied de page</h1><p>Ajoutez les logos des partenaires affichés au bas de toutes les pages.</p></div>
<section class="panel"><h2 id="form-title">Ajouter un partenaire</h2><p class="hint">Le nom et le logo sont obligatoires. Le lien du site est facultatif.</p><form id="form" enctype="multipart/form-data"><input type="hidden" name="id" id="id" value="0"><div class="formgrid"><label class="field">Nom du partenaire<input name="name" id="name" maxlength="120" required placeholder="Nom du partenaire"></label><label class="field">Site web (facultatif)<input name="website_url" id="url" type="url" maxlength="500" placeholder="https://exemple.mg"></label><label class="field">Logo (PNG, JPG, WebP ou SVG)<input name="logo" id="logo" type="file" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp"><span class="hint" id="logo-hint">5 Mo maximum. Obligatoire pour un nouveau partenaire.</span></label><label class="field">Texte alternatif<input name="alt_text" id="alt" maxlength="180" placeholder="Logo du partenaire"></label><label class="field">Ordre d’affichage<input name="sort_order" id="order" type="number" min="0" max="10000" value="0"></label><label class="check"><input name="is_published" id="published" type="checkbox" checked> Publier dans le pied de page</label></div><div class="actions"><button class="btn" id="save" type="submit">Enregistrer le partenaire</button><button class="btn secondary" id="cancel" type="button" hidden>Annuler</button><span class="status" id="status" role="status"></span></div></form></section>
<section class="panel"><h2>Partenaires enregistrés</h2><p class="hint">Les partenaires publiés seront visibles sur le site public.</p><div class="tablewrap"><table><thead><tr><th>Logo</th><th>Nom</th><th>Lien</th><th>Ordre</th><th>Statut</th><th>Actions</th></tr></thead><tbody id="rows"><tr><td colspan="6" class="empty">Chargement…</td></tr></tbody></table></div></section></div></main></div>
<script>
const API='../api/admin/footer-partners.php';const CSRF=<?= json_encode($csrf) ?>;const form=document.querySelector('#form'),rows=document.querySelector('#rows'),status=document.querySelector('#status');let items=[];
async function req(url,opt={}){const r=await fetch(url,{credentials:'same-origin',...opt});const d=await r.json().catch(()=>({}));if(!r.ok)throw Error(d?.error?.message||'Erreur serveur');return d}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
async function load(){try{items=(await req(API)).data||[];rows.innerHTML=items.length?items.map(p=>'<tr><td><img class="logo" src="'+esc(p.logo_url)+'" alt="'+esc(p.alt_text||p.name)+'"></td><td><strong>'+esc(p.name)+'</strong></td><td>'+(p.website_url?'<a href="'+esc(p.website_url)+'" target="_blank" rel="noopener">Ouvrir ↗</a>':'—')+'</td><td>'+p.sort_order+'</td><td><span class="tag '+(p.is_published?'':'off')+'">'+(p.is_published?'Publié':'Masqué')+'</span></td><td><div class="actions" style="margin:0"><button class="btn secondary" data-edit="'+p.id+'">Modifier</button><button class="btn danger" data-del="'+p.id+'">Supprimer</button></div></td></tr>').join(''):'<tr><td colspan="6" class="empty">Aucun partenaire enregistré.</td></tr>'}catch(e){rows.innerHTML='<tr><td colspan="6" class="empty">'+esc(e.message)+'</td></tr>'}}
function reset(){form.reset();document.querySelector('#id').value='0';document.querySelector('#order').value='0';document.querySelector('#published').checked=true;document.querySelector('#logo').required=true;document.querySelector('#logo-hint').textContent='5 Mo maximum. Obligatoire pour un nouveau partenaire.';document.querySelector('#form-title').textContent='Ajouter un partenaire';document.querySelector('#save').textContent='Enregistrer le partenaire';document.querySelector('#cancel').hidden=true;status.textContent=''}
rows.addEventListener('click',async e=>{const ed=e.target.closest('[data-edit]'),del=e.target.closest('[data-del]');if(ed){const p=items.find(x=>x.id===+ed.dataset.edit);if(!p)return;document.querySelector('#id').value=p.id;document.querySelector('#name').value=p.name;document.querySelector('#url').value=p.website_url||'';document.querySelector('#alt').value=p.alt_text||'';document.querySelector('#order').value=p.sort_order;document.querySelector('#published').checked=p.is_published;document.querySelector('#logo').required=false;document.querySelector('#logo-hint').textContent='Laisser vide pour conserver le logo actuel.';document.querySelector('#form-title').textContent='Modifier '+p.name;document.querySelector('#save').textContent='Enregistrer les modifications';document.querySelector('#cancel').hidden=false;form.scrollIntoView({behavior:'smooth'});return}if(del){const p=items.find(x=>x.id===+del.dataset.del);if(!p||!confirm('Supprimer « '+p.name+' » ?'))return;const fd=new FormData();fd.set('action','delete');fd.set('id',p.id);try{await req(API,{method:'POST',headers:{'X-CSRF-Token':CSRF},body:fd});await load()}catch(err){alert(err.message)}}});
form.addEventListener('submit',async e=>{e.preventDefault();status.className='status';status.textContent='Enregistrement…';const fd=new FormData(form);fd.set('is_published',document.querySelector('#published').checked?'1':'0');try{await req(API,{method:'POST',headers:{'X-CSRF-Token':CSRF},body:fd});status.className='status ok';status.textContent='Partenaire enregistré.';reset();await load()}catch(err){status.className='status error';status.textContent=err.message}});
document.querySelector('#cancel').addEventListener('click',reset);document.querySelector('#logo').required=true;load();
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