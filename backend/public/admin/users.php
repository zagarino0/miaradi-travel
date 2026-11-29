<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Utilisateurs — MIARADI-TRAVEL</title>
<style>:root{--red:#922D20;--paper:#FBF8F5;--ink:#28201d;--muted:#756861;--line:#ded5ce}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.5 system-ui,Arial,sans-serif}.wrap{max-width:1100px;margin:40px auto;padding:0 18px}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}h1{font-size:32px;margin:0}p{color:var(--muted)}.panel{background:white;border:1px solid var(--line);border-radius:14px;padding:22px;margin:22px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}label{display:block;font-weight:650;font-size:13px}input,select{width:100%;padding:12px;margin-top:6px;border:1px solid var(--line);border-radius:7px;font:inherit}button,.btn{background:var(--red);color:white;border:0;border-radius:7px;padding:12px 16px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block}button.secondary{background:white;color:var(--red);border:1px solid var(--red)}.msg{min-height:22px;color:var(--red)}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th,td{text-align:left;padding:12px;border-bottom:1px solid var(--line)}th{font-size:12px;color:var(--muted)}.pill{display:inline-block;border-radius:20px;padding:3px 9px;background:#f4e9e4;color:var(--red);font-size:12px}@media(max-width:600px){.wrap{margin:24px auto}.panel{padding:16px}h1{font-size:26px}}</style></head><body><main class="wrap">
<div class="top"><div><h1>Gestion des utilisateurs</h1><p>Créez des comptes et gérez les niveaux d’accès de l’équipe MIARADI.</p></div><a class="btn" href="index.php">Retour au tableau de bord</a></div>
<section class="panel"><h2>Ajouter un utilisateur</h2><form id="create"><div class="grid"><label>Nom complet<input name="display_name" required maxlength="180" autocomplete="name"></label><label>E-mail professionnel<input name="email" type="email" required maxlength="254" autocomplete="email"></label><label>Mot de passe temporaire (12 caractères minimum)<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label>Rôle<select name="role"><option value="manager">Gestionnaire</option><option value="editor">Éditeur</option><option value="super_admin">Super administrateur</option></select></label></div><p>Transmettez le mot de passe temporaire de manière sécurisée et demandez à l’utilisateur de le modifier après sa première connexion.</p><button type="submit">Créer le compte</button></form><p id="message" class="msg" role="status"></p></section>
<section class="panel"><h2>Comptes existants</h2><div class="tablewrap"><table><thead><tr><th>Utilisateur</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr></thead><tbody id="users"><tr><td colspan="6">Chargement…</td></tr></tbody></table></div></section>
</main><script>
(()=>{let csrf='';const $=s=>document.querySelector(s);const labels={super_admin:'Super administrateur',manager:'Gestionnaire',editor:'Éditeur'};
async function request(method='GET',body){const r=await fetch('../api/admin/session.php',{credentials:'same-origin'});const s=await r.json();if(!s.data?.authenticated){location.href='login.php';throw new Error('Connexion requise.')}csrf=s.data.csrfToken;
const res=await fetch('../api/admin/users.php',{method,credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-Token':csrf},...(body?{body:JSON.stringify(body)}:{})});const data=await res.json();if(!res.ok)throw new Error(data.error?.message||'Une erreur est survenue.');return data.data;}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
async function load(){try{const d=await request();$('#users').innerHTML=d.users.map(u=>'<tr><td>'+esc(u.display_name)+'</td><td>'+esc(u.email)+'</td><td><select data-role="'+u.id+'">'+Object.entries(labels).map(([v,l])=>'<option value="'+v+'" '+(u.role===v?'selected':'')+'>'+l+'</option>').join('')+'</select></td><td><span class="pill">'+(Number(u.is_active)===1?'Actif':'Désactivé')+'</span></td><td>'+esc(u.last_login_at||'Jamais')+'</td><td><button class="secondary" data-save="'+u.id+'">Enregistrer</button> <button data-active="'+u.id+'" data-enabled="'+(Number(u.is_active)===1?'1':'0')+'">'+(Number(u.is_active)===1?'Désactiver':'Réactiver')+'</button></td></tr>').join('')||'<tr><td colspan="6">Aucun utilisateur.</td></tr>';document.querySelectorAll('[data-save]').forEach(b=>b.onclick=async()=>{try{await request('PATCH',{id:Number(b.dataset.save),role:$('[data-role="'+b.dataset.save+'"]').value});$('#message').textContent='Rôle mis à jour.';await load()}catch(e){$('#message').textContent=e.message}});document.querySelectorAll('[data-active]').forEach(b=>b.onclick=async()=>{try{await request('PATCH',{id:Number(b.dataset.active),is_active:b.dataset.enabled!=='1'});$('#message').textContent='Statut mis à jour.';await load()}catch(e){$('#message').textContent=e.message}});}catch(e){$('#message').textContent=e.message;}}
$('#create').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.currentTarget);const body=Object.fromEntries(f.entries());try{await request('POST',body);e.currentTarget.reset();$('#message').textContent='Compte créé avec succès.';await load()}catch(err){$('#message').textContent=err.message}});load();})();
</script></body></html>
<style id="admin-design-harmony">
/* MIARADI admin — alignement visuel de la gestion des comptes */
:root{--admin-red:#922D20;--admin-paper:#FBF8F5;--admin-ink:#29231f;--admin-muted:#827a75;--admin-line:#e9e1dc}
body{background:var(--admin-paper);font:14px/1.55 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
.wrap{max-width:1500px;margin:0 auto;padding:28px 28px 56px}
.top{padding:18px 0 20px;border-bottom:1px solid var(--admin-line);margin-bottom:22px}
h1{font-size:clamp(24px,2.3vw,31px);letter-spacing:-.035em;line-height:1.2}
.panel{border-color:var(--admin-line);border-radius:14px;box-shadow:0 5px 20px rgba(52,35,24,.045);margin:0 0 18px;padding:22px}
button,.btn{border-radius:9px}
input,select{border-radius:9px}
@media(max-width:760px){.wrap{padding:18px 12px 36px}.top{align-items:stretch;flex-direction:column}.panel{padding:15px}.tablewrap{max-width:100%}}
</style>

<style id="miaradi-admin-redesign-v2">
:root{--ink:#25211f;--muted:#817873;--line:#e9e1db;--paper:#f7f4f1;--brand:#922d20;--radius:18px;--shadow:0 12px 34px rgba(46,31,22,.055)}
html,body{background:var(--paper)!important;color:var(--ink);font-family:Inter,"Segoe UI",system-ui,sans-serif!important}
.wrap{max-width:1500px!important;margin:0 auto;padding:28px clamp(12px,3vw,40px) 60px!important}
.top{padding:16px 0 20px!important;border-bottom:1px solid var(--line)!important;margin-bottom:24px!important}
h1{font-size:clamp(26px,3vw,36px)!important;letter-spacing:-.045em;line-height:1.15}
.panel{background:#fff!important;border:1px solid var(--line)!important;border-radius:18px!important;box-shadow:var(--shadow)!important;padding:22px!important;margin:0 0 20px!important}
button,.btn{border-radius:10px!important;min-height:40px;font-weight:750!important}
button:not(.secondary),.btn:not(.secondary){background:#922d20!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{border:1px solid #e5dcd6!important;border-radius:10px!important;background:#fdfbf9!important;min-height:43px;padding:10px 12px!important}
@media(max-width:760px){.wrap{padding:20px 12px 40px!important}.top{align-items:stretch;flex-direction:column}.panel{padding:15px!important}.tablewrap{max-width:100%;overflow-x:auto}}
</style>

<style id="miaradi-zenith-inspired-v1">
:root{--ink:#292630;--muted:#898592;--line:#e9e8ee;--paper:#f7f7fa;--surface:#fff;--brand:#922d20;--brand-soft:#f8ece8;--radius:14px;--shadow:0 1px 2px rgba(25,20,30,.035),0 5px 18px rgba(25,20,30,.035)}
html,body{background:var(--paper)!important;color:var(--ink)!important;font-family:Inter,"Segoe UI",system-ui,sans-serif!important}
.miaradi-global-rail{background:#242126!important}
.miaradi-global-trigger.active{background:#922d20!important;border-radius:9px!important}
.miaradi-global-flyout{background:#fff!important;border:1px solid var(--line)!important;box-shadow:0 10px 32px rgba(25,20,30,.12)!important;border-radius:12px!important}
.top,.topbar{background:#fff!important;border-bottom:1px solid var(--line)!important;box-shadow:none!important}
.wrap,.content{max-width:1650px!important;padding:28px clamp(12px,3vw,40px) 55px!important}
.heading,.page-heading{border-bottom:1px solid var(--line)!important;padding-bottom:20px!important;margin-bottom:24px!important}
h1,.heading h1,.page-heading h1{font-size:clamp(26px,3vw,36px)!important;letter-spacing:-.045em!important;line-height:1.15!important;color:#292630!important}
p{color:var(--muted)}
.panel{background:#fff!important;border:1px solid var(--line)!important;border-radius:14px!important;box-shadow:var(--shadow)!important;padding:22px!important}
button,.btn{border-radius:9px!important;font-weight:700!important;transition:background .18s,transform .18s!important}
button:not(.secondary),.btn:not(.secondary){background:#922d20!important;border-color:#922d20!important}
button:hover,.btn:hover{transform:translateY(-1px)}
input:not([type=checkbox]):not([type=radio]),select,textarea{border:1px solid #e7e5ec!important;border-radius:9px!important;background:#fcfbfd!important;color:#302c36!important;min-height:40px;padding:9px 11px!important;font-size:12px!important}
input:focus,select:focus,textarea:focus{outline:0!important;border-color:#cda59a!important;box-shadow:0 0 0 3px rgba(146,45,32,.07)!important}
@media(max-width:760px){.wrap,.content{padding:20px 12px 40px!important}.panel{padding:15px!important}h1,.heading h1,.page-heading h1{font-size:27px!important}}
</style>

<style id="miaradi-premium-admin-v3">
:root{--mp-ink:#29252a;--mp-muted:#837b79;--mp-paper:#f8f5f1;--mp-white:#fffdfa;--mp-line:#e9e0d9;--mp-red:#922d20;--mp-red-dark:#762419;--mp-red-soft:#f5e7e1;--mp-gold:#c29b72;--mp-shadow:0 8px 28px rgba(67,42,29,.045)}
html,body{background:var(--mp-paper)!important;color:var(--mp-ink)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px}
body{line-height:1.55}
h1,h2,h3,h4{color:var(--mp-ink)!important;letter-spacing:-.035em}
p{color:var(--mp-muted)}
/* Main administration shell */
.app-shell{background:var(--mp-paper)!important}
.sidebar{background:var(--mp-white)!important;border-right:1px solid var(--mp-line)!important;box-shadow:none!important}
.side-brand{border-bottom:1px solid var(--mp-line)!important}
.side-label,.eyebrow{color:var(--mp-red)!important;letter-spacing:.16em!important;font-size:10px!important;font-weight:800!important}
.side-nav a,.side-nav button{border-radius:10px!important;transition:background .18s,color .18s!important}
.side-nav a:hover,.side-nav button:hover{background:#f6eee8!important;color:var(--mp-red)!important}
.side-nav .active{background:var(--mp-red-soft)!important;color:var(--mp-red)!important;box-shadow:inset 3px 0 var(--mp-red)!important}
.workspace{background:var(--mp-paper)!important;min-width:0}
.topbar,.top{background:rgba(255,253,250,.94)!important;border-bottom:1px solid var(--mp-line)!important;box-shadow:none!important;backdrop-filter:blur(12px)}
.crumb,.breadcrumb{color:#6f6664!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:28px clamp(14px,2.4vw,38px) 56px!important}
.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;padding:4px 0 22px!important;margin:0 0 24px!important;border-bottom:1px solid var(--mp-line)!important}
.page-heading h1,.heading h1,h1{font-size:clamp(27px,2.5vw,36px)!important;line-height:1.12!important;font-weight:800!important}
.page-heading p,.heading p{max-width:680px;font-size:12px!important;line-height:1.7!important;color:var(--mp-muted)!important}
/* Consistent surfaces and form controls */
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap{background:var(--mp-white)!important;border:1px solid var(--mp-line)!important;border-radius:15px!important;box-shadow:var(--mp-shadow)!important}
.panel{padding:22px!important}
.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:9px!important;font-weight:750!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important}
button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--mp-red)!important;border-color:var(--mp-red)!important;color:#fff!important}
button:not(:disabled):hover,.button:hover,.btn:hover{transform:translateY(-1px)!important;background-color:var(--mp-red-dark)!important}
button.secondary,.button.secondary,.btn.secondary,.btn.soft{background:#fffdfa!important;color:#5c504c!important;border:1px solid var(--mp-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;box-sizing:border-box!important;border:1px solid #e5dcd5!important;border-radius:9px!important;background:#fffdfa!important;color:var(--mp-ink)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}
textarea{line-height:1.6!important}
input:focus,select:focus,textarea:focus{outline:none!important;border-color:#c69c8c!important;box-shadow:0 0 0 3px rgba(146,45,32,.08)!important}
label,.field label{color:#554b47!important;font-weight:700!important}
.hint,.help,.muted,.kpi-note{color:var(--mp-muted)!important}
.notice{border-radius:10px!important}
/* Dashboard statistics: icon and text must never overlap */
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}
.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:148px!important;padding:18px 20px!important;overflow:hidden!important}
.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:36px!important;height:36px!important;flex:0 0 36px!important;margin:0 0 12px auto!important;border-radius:11px!important;background:var(--mp-red-soft)!important;color:var(--mp-red)!important;opacity:1!important;font-size:16px!important}
.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--mp-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}
.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--mp-ink)!important;font-size:29px!important;line-height:1.15!important;font-weight:850!important}
.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}
.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e5f2ed!important;color:#357e69!important}
.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fbf0dd!important;color:#a66b27!important}
.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#eee9f9!important;color:#7860a9!important}
/* Circuit cards and media */
.circuits-workspace{padding:20px!important;border-radius:16px!important;background:var(--mp-white)!important;border:1px solid var(--mp-line)!important;box-shadow:var(--mp-shadow)!important}
.catalogue-heading{margin-bottom:18px!important}
.catalogue-toolbar{gap:10px!important;margin-bottom:18px!important}
.catalogue-search{min-width:0!important;overflow:hidden!important}
.catalogue-search input{min-width:0!important;border-radius:9px!important}
.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:16px!important}
.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:14px!important;transition:transform .2s,box-shadow .2s!important}
.circuit-card:hover,.media-card:hover{transform:translateY(-2px)!important;box-shadow:0 12px 30px rgba(67,42,29,.09)!important}
.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#efe7e0!important}
.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}
.circuit-card-body{padding:16px!important}
.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}
.circuit-summary{line-height:1.65!important}
.circuit-card-footer{border-top:1px solid var(--mp-line)!important;padding-top:12px!important;margin-top:12px!important}
.circuit-chip{border-radius:6px!important}
.media-grid{gap:15px!important}
.media-card{overflow:hidden!important}
.media-card .preview-wrap{background:#f1e8e1!important}
.tabs,.quote-filter-tabs{border-radius:10px!important}
table{border-collapse:separate!important;border-spacing:0!important}
th{background:#f7f0eb!important;color:#71635d!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.06em}
td,th{border-bottom:1px solid var(--mp-line)!important;padding:12px 13px!important}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:18px 12px 36px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:12px!important;padding-bottom:17px!important;margin-bottom:18px!important}.page-heading h1,.heading h1,h1{font-size:27px!important}.panel{padding:15px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}.kpi{min-height:132px!important;padding:13px!important;border-radius:12px!important}.kpi-mark,.kpi-icon{width:30px!important;height:30px!important;flex-basis:30px!important;margin-bottom:9px!important}.kpi-value{font-size:25px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:12px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important}.catalogue-search{flex-basis:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar{min-height:54px!important}}
</style>
