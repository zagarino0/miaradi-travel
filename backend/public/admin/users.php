<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Utilisateurs — MIARADI-TRAVEL</title>
<style>:root{--red:#922D20;--paper:#FBF8F5;--ink:#28201d;--muted:#756861;--line:#ded5ce}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.5 system-ui,Arial,sans-serif}.wrap{max-width:1100px;margin:40px auto;padding:0 18px}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}h1{font-size:32px;margin:0}p{color:var(--muted)}.panel{background:white;border:1px solid var(--line);border-radius:14px;padding:22px;margin:22px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}label{display:block;font-weight:650;font-size:13px}input,select{width:100%;padding:12px;margin-top:6px;border:1px solid var(--line);border-radius:7px;font:inherit}button,.btn{background:var(--red);color:white;border:0;border-radius:7px;padding:12px 16px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block}button.secondary{background:white;color:var(--red);border:1px solid var(--red)}.msg{min-height:22px;color:var(--red)}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th,td{text-align:left;padding:12px;border-bottom:1px solid var(--line)}th{font-size:12px;color:var(--muted)}.pill{display:inline-block;border-radius:20px;padding:3px 9px;background:#f4e9e4;color:var(--red);font-size:12px}@media(max-width:600px){.wrap{margin:24px auto}.panel{padding:16px}h1{font-size:26px}}</style></head><body>
<?php require_once __DIR__ . '/_navbar.php'; ?><main class="wrap">
<div class="top"><div><h1>Gestion des utilisateurs</h1><p>Créez des comptes et gérez les niveaux d’accès de l’équipe MIARADI.</p></div><a class="btn" href="index.php">Retour au tableau de bord</a></div>
<section class="panel"><h2>Ajouter un utilisateur</h2><form id="create"><div class="grid"><label>Nom complet<input name="display_name" required maxlength="180" autocomplete="name"></label><label>E-mail professionnel<input name="email" type="email" required maxlength="254" autocomplete="email"></label><label>Mot de passe temporaire (12 caractères minimum)<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label>Rôle<select name="role"><option value="manager">Gestionnaire</option><option value="editor">Éditeur</option><option value="super_admin">Super administrateur</option></select></label></div><p>Transmettez le mot de passe temporaire de manière sécurisée et demandez à l’utilisateur de le modifier après sa première connexion.</p><button type="submit">Créer le compte</button></form><p id="message" class="msg" role="status"></p></section>
<section class="panel"><h2>Comptes existants</h2><div class="tablewrap"><table><thead><tr><th>Utilisateur</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr></thead><tbody id="users"><tr><td colspan="6">Chargement…</td></tr></tbody></table></div></section>

<section class="panel" id="team-partners-panel">
  <h2>Équipe et partenaires du site</h2>
  <p>Gérez ici les textes, les cinq profils et leurs photos affichés sur la page publique « À propos ». Ces informations sont distinctes des comptes de connexion administrateur.</p>
  <form id="team-content-form">
    <div class="grid">
      <label>Petit titre<input data-team-field="teamEyebrow" maxlength="200"></label>
      <label>Titre principal<input data-team-field="teamTitle" maxlength="200"></label>
      <label>Accent du titre<input data-team-field="teamAccent" maxlength="200"></label>
      <label>Nombre de personnes dans l’équipe<input data-team-field="teamSize" maxlength="20"></label>
      <label>Libellé de l’équipe<input data-team-field="teamSizeLabel" maxlength="200"></label>
      <label>Nombre de partenaires<input data-team-field="partnerCount" maxlength="20"></label>
      <label>Libellé des partenaires<input data-team-field="partnerCountLabel" maxlength="200"></label>
    </div>
    <div class="grid" style="margin-top:14px">
      <label>Paragraphe 1<textarea data-team-field="teamP1" rows="4" maxlength="2000"></textarea></label>
      <label>Paragraphe 2<textarea data-team-field="teamP2" rows="4" maxlength="2000"></textarea></label>
      <label>Paragraphe 3<textarea data-team-field="teamP3" rows="4" maxlength="2000"></textarea></label>
    </div>
    <div class="team-member-grid">
      <article class="team-member-card"><h3>Membre 1</h3><img data-team-preview="team1Image" alt="" src=""><label>Fonction<input data-team-field="team1Role" maxlength="200"></label><label>Nom<input data-team-field="team1Name" maxlength="200"></label><label>Description<textarea data-team-field="team1Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team1ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team1Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><input type="hidden" data-team-field="team1Image"></article><article class="team-member-card"><h3>Membre 2</h3><img data-team-preview="team2Image" alt="" src=""><label>Fonction<input data-team-field="team2Role" maxlength="200"></label><label>Nom<input data-team-field="team2Name" maxlength="200"></label><label>Description<textarea data-team-field="team2Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team2ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team2Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><input type="hidden" data-team-field="team2Image"></article><article class="team-member-card"><h3>Membre 3</h3><img data-team-preview="team3Image" alt="" src=""><label>Fonction<input data-team-field="team3Role" maxlength="200"></label><label>Nom<input data-team-field="team3Name" maxlength="200"></label><label>Description<textarea data-team-field="team3Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team3ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team3Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><input type="hidden" data-team-field="team3Image"></article><article class="team-member-card"><h3>Membre 4</h3><img data-team-preview="team4Image" alt="" src=""><label>Fonction<input data-team-field="team4Role" maxlength="200"></label><label>Nom<input data-team-field="team4Name" maxlength="200"></label><label>Description<textarea data-team-field="team4Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team4ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team4Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><input type="hidden" data-team-field="team4Image"></article><article class="team-member-card"><h3>Membre 5</h3><img data-team-preview="team5Image" alt="" src=""><label>Fonction<input data-team-field="team5Role" maxlength="200"></label><label>Nom<input data-team-field="team5Name" maxlength="200"></label><label>Description<textarea data-team-field="team5Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team5ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team5Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><input type="hidden" data-team-field="team5Image"></article>
    </div>
    <div class="team-actions"><button type="submit" id="team-save">Enregistrer l’équipe et les partenaires</button><span id="team-message" class="msg" role="status" aria-live="polite">Chargement du contenu…</span></div>
  </form>
</section>
<style>
#team-partners-panel .team-member-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-top:22px}
#team-partners-panel .team-member-card{min-width:0;padding:16px;border:1px solid var(--line);border-radius:10px;background:#fff}
#team-partners-panel .team-member-card h3{margin:0 0 12px}
#team-partners-panel .team-member-card img{display:block;width:100%;height:180px;object-fit:cover;background:#f1eeeb;border-radius:8px;margin-bottom:14px}
#team-partners-panel .team-member-card label{margin:10px 0}
#team-partners-panel textarea{width:100%;padding:12px;margin-top:6px;border:1px solid var(--line);border-radius:7px;font:inherit;resize:vertical}
#team-partners-panel small{display:block;color:var(--muted);font-weight:400;margin-top:5px}
#team-partners-panel .team-actions{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:20px}
@media(max-width:700px){#team-partners-panel .team-member-grid{grid-template-columns:1fr}}
</style>
</main><script>
(()=>{let csrf='';const $=s=>document.querySelector(s);const labels={super_admin:'Super administrateur',manager:'Gestionnaire',editor:'Éditeur'};
async function request(method='GET',body){const r=await fetch('../api/admin/session.php',{credentials:'same-origin'});const s=await r.json();if(!s.data?.authenticated){location.href='login.php';throw new Error('Connexion requise.')}csrf=s.data.csrfToken;
const res=await fetch('../api/admin/users.php',{method,credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-Token':csrf},...(body?{body:JSON.stringify(body)}:{})});const data=await res.json();if(!res.ok)throw new Error(data.error?.message||'Une erreur est survenue.');return data.data;}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
async function load(){try{const d=await request();$('#users').innerHTML=d.users.map(u=>'<tr><td>'+esc(u.display_name)+'</td><td>'+esc(u.email)+'</td><td><select data-role="'+u.id+'">'+Object.entries(labels).map(([v,l])=>'<option value="'+v+'" '+(u.role===v?'selected':'')+'>'+l+'</option>').join('')+'</select></td><td><span class="pill">'+(Number(u.is_active)===1?'Actif':'Désactivé')+'</span></td><td>'+esc(u.last_login_at||'Jamais')+'</td><td><button class="secondary" data-save="'+u.id+'">Enregistrer</button> <button data-active="'+u.id+'" data-enabled="'+(Number(u.is_active)===1?'1':'0')+'">'+(Number(u.is_active)===1?'Désactiver':'Réactiver')+'</button></td></tr>').join('')||'<tr><td colspan="6">Aucun utilisateur.</td></tr>';document.querySelectorAll('[data-save]').forEach(b=>b.onclick=async()=>{try{await request('PATCH',{id:Number(b.dataset.save),role:$('[data-role="'+b.dataset.save+'"]').value});$('#message').textContent='Rôle mis à jour.';await load()}catch(e){$('#message').textContent=e.message}});document.querySelectorAll('[data-active]').forEach(b=>b.onclick=async()=>{try{await request('PATCH',{id:Number(b.dataset.active),is_active:b.dataset.enabled!=='1'});$('#message').textContent='Statut mis à jour.';await load()}catch(e){$('#message').textContent=e.message}});}catch(e){$('#message').textContent=e.message;}}
$('#create').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.currentTarget);const body=Object.fromEntries(f.entries());try{await request('POST',body);e.currentTarget.reset();$('#message').textContent='Compte créé avec succès.';await load()}catch(err){$('#message').textContent=err.message}});load();})();
</script>
<script>
(()=> {
  const form=document.getElementById('team-content-form');
  if(!form)return;
  const message=document.getElementById('team-message');
  const save=document.getElementById('team-save');
  const fields=[...form.querySelectorAll('[data-team-field]')];
  const dirty=new Set();
  const uploads=new Map();
  let csrf='';
  const fieldMap=Object.fromEntries(fields.map(el=>[el.dataset.teamField,el]));
  function imageUrl(path){
    if(!path)return '';
    path=String(path).trim().replace(/^\.\//,'');
    if(/^https?:\/\//i.test(path)||path.startsWith('data:')||path.startsWith('/'))return path;
    const marker='backend/public/uploads/';
    const index=path.indexOf(marker);
    if(index>=0)return '../uploads/'+path.slice(index+marker.length);
    if(path.startsWith('images/'))return '../../../'+path;
    if(path.startsWith('assets/'))return '../../../'+path;
    return path;
  }
  async function session(){
    const r=await fetch('../api/admin/session.php',{credentials:'same-origin',headers:{Accept:'application/json'}});
    const d=await r.json();
    if(!r.ok||!d.data?.authenticated){location.href='login.php';throw new Error('Connexion requise.');}
    csrf=d.data.csrfToken;
  }
  async function load(){
    try{
      await session();
      const r=await fetch('../api/about-settings.php',{credentials:'same-origin',headers:{Accept:'application/json'}});
      const d=await r.json();
      if(!r.ok)throw new Error(d.error?.message||'Impossible de charger les informations de l’équipe.');
      fields.forEach(el=>{el.value=d.data?.[el.dataset.teamField]??'';});
      form.querySelectorAll('[data-team-preview]').forEach(img=>{
        const key=img.dataset.teamPreview;
        img.src=imageUrl(fieldMap[key]?.value);
        img.alt=fieldMap[key.replace('Image','ImageAlt')]?.value||'';
      });
      message.textContent='Informations chargées.';
    }catch(e){message.textContent=e.message;}
  }
  fields.forEach(el=>el.addEventListener('input',()=>dirty.add(el.dataset.teamField)));
  form.querySelectorAll('[data-team-upload]').forEach(input=>input.addEventListener('change',()=>{
    const file=input.files?.[0];if(!file)return;
    const slot=input.dataset.teamUpload;
    const task=(async()=>{
      try{
        if(file.size>8*1024*1024)throw new Error('L’image doit peser 8 Mo maximum.');
        message.textContent='Téléversement de la photo…';
        const body=new FormData();body.append('slot',slot);body.append('image',file);
        const r=await fetch('../api/page-content-image.php',{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','X-CSRF-Token':csrf},body});
        const d=await r.json();
        if(!r.ok)throw new Error(d.error?.message||'Échec du téléversement.');
        fieldMap[slot].value=d.data.path;dirty.add(slot);
        const img=form.querySelector('[data-team-preview="'+slot+'"]');img.src=imageUrl(d.data.path);
        message.textContent='Photo téléversée. Enregistrez pour appliquer le changement.';
      }catch(e){message.textContent=e.message;throw e;}
      finally{uploads.delete(slot);}
    })();
    uploads.set(slot,task);task.catch(()=>{});
  }));
  form.addEventListener('submit',async e=>{
    e.preventDefault();
    if(!dirty.size&&!uploads.size){message.textContent='Aucune modification détectée.';return;}
    save.disabled=true;
    try{
      if(uploads.size)await Promise.all([...uploads.values()]);
      if(!dirty.size){message.textContent='Aucune modification à enregistrer.';return;}
      const payload=Object.fromEntries([...dirty].map(key=>[key,fieldMap[key]?.value??'']));
      const r=await fetch('../api/about-settings.php',{method:'PUT',credentials:'same-origin',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify(payload)});
      const d=await r.json();
      if(!r.ok)throw new Error(d.error?.message||'Impossible d’enregistrer les informations.');
      dirty.clear();message.textContent='Équipe et partenaires enregistrés.';
    }catch(e){message.textContent=e.message;}
    finally{save.disabled=false;}
  });
  load();
})();
</script>
</body></html>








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
