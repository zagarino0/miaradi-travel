<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Utilisateurs — MIARADI-TRAVEL</title>
<style>:root{--red:#922D20;--paper:#FBF8F5;--ink:#28201d;--muted:#756861;--line:#ded5ce}*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.5 system-ui,Arial,sans-serif}.wrap{max-width:1100px;margin:40px auto;padding:0 18px}.top{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}h1{font-size:32px;margin:0}p{color:var(--muted)}.panel{background:white;border:1px solid var(--line);border-radius:14px;padding:22px;margin:22px 0}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}label{display:block;font-weight:650;font-size:13px}input,select{width:100%;padding:12px;margin-top:6px;border:1px solid var(--line);border-radius:7px;font:inherit}button,.btn{background:var(--red);color:white;border:0;border-radius:7px;padding:12px 16px;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block}button.secondary{background:white;color:var(--red);border:1px solid var(--red)}.msg{min-height:22px;color:var(--red)}.tablewrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:680px}th,td{text-align:left;padding:12px;border-bottom:1px solid var(--line)}th{font-size:12px;color:var(--muted)}.pill{display:inline-block;border-radius:20px;padding:3px 9px;background:#f4e9e4;color:var(--red);font-size:12px}@media(max-width:600px){.wrap{margin:24px auto}.panel{padding:16px}h1{font-size:26px}}</style>
<style id="users-page-design-v2">
:root{
 --user-accent:#922f22;--user-accent-dark:#74251b;--user-ink:#282421;
 --user-muted:#756e68;--user-line:#e9e2dc;--user-paper:#f7f5f2;
 --user-surface:#fff;--user-soft:#fbf4ef;--user-shadow:0 8px 28px rgba(47,35,28,.055);
}
html{scroll-behavior:smooth}
body{background:var(--user-paper);color:var(--user-ink);font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif;font-size:14px;line-height:1.55}
.wrap{width:min(1320px,100% - 48px);max-width:1320px;margin:34px auto 72px;padding:0}
.top{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:6px 2px 24px;margin-bottom:26px;border-bottom:1px solid var(--user-line)}
.top>div{max-width:760px}
.top h1{font-size:clamp(27px,3vw,36px);font-weight:800;letter-spacing:-.045em;line-height:1.15;margin:0 0 9px}
.top p{font-size:14px;line-height:1.7;margin:0;color:var(--user-muted)}
.top:before{content:"ESPACE ADMINISTRATEUR  /  ÉQUIPE";display:block;position:absolute;transform:translateY(-43px);font-size:10px;letter-spacing:.16em;font-weight:800;color:var(--user-accent)}
.btn,button{font-family:inherit;font-size:12px;line-height:1.3;transition:background .16s,border-color .16s,transform .16s}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:42px;padding:0 17px;border-radius:9px;white-space:nowrap}
button{min-height:40px;padding:10px 15px;border-radius:9px}
.btn:hover,button:not(.secondary):hover{background:var(--user-accent-dark);transform:translateY(-1px)}
button.secondary{background:#fff;color:var(--user-ink);border:1px solid var(--user-line)}
button.secondary:hover{background:var(--user-soft);border-color:#d9b8ad;color:var(--user-accent)}
.panel{position:relative;margin:0 0 22px;padding:26px 28px;background:var(--user-surface);border:1px solid var(--user-line);border-radius:16px;box-shadow:var(--user-shadow)}
.panel h2{display:flex;align-items:center;gap:10px;margin:0 0 7px;font-size:19px;font-weight:780;letter-spacing:-.025em;line-height:1.35}
.panel h2:before{content:"";display:block;width:4px;height:23px;flex:0 0 4px;border-radius:5px;background:var(--user-accent)}
.panel>p{margin:0 0 20px;color:var(--user-muted);font-size:12px;line-height:1.7}
#message{margin:12px 0 0}
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px 18px}
#create .grid{grid-template-columns:repeat(4,minmax(0,1fr))}
label{display:block;min-width:0;color:#514942;font-size:12px;font-weight:700;line-height:1.45}
input,select,#team-partners-panel textarea{display:block;width:100%;min-width:0;min-height:43px;padding:10px 12px;margin-top:7px;border:1px solid #ded8d2;border-radius:9px;background:#fff;color:var(--user-ink);font-family:inherit;font-size:13px;font-weight:500;line-height:1.45;outline:none;transition:border-color .15s,box-shadow .15s}
input:focus,select:focus,#team-partners-panel textarea:focus{border-color:#b85d4d;box-shadow:0 0 0 3px rgba(146,47,34,.09)}
input[type=file]{min-height:42px;padding:8px;background:#fff;font-size:12px}
#create>p{margin:13px 0 16px;font-size:11px}
.tablewrap{overflow:auto;border:1px solid var(--user-line);border-radius:11px;background:#fff}
table{width:100%;min-width:760px;border-collapse:separate;border-spacing:0}
th,td{text-align:left;padding:14px 15px;border-bottom:1px solid #f0ebe7;vertical-align:middle}
th{background:#faf8f6;color:#7c736c;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
td{font-size:12px}
tbody tr:last-child td{border-bottom:0}
tbody tr:hover td{background:#fdfbf9}
td select{min-width:145px;min-height:36px;margin:0;padding:7px 9px;font-size:12px}
td button{min-height:34px;padding:7px 10px;font-size:11px}
.pill{display:inline-flex;align-items:center;gap:5px;border-radius:99px;padding:5px 10px;background:#eaf5ed;color:#26713c;font-size:11px;font-weight:750;white-space:nowrap}
#team-partners-panel{padding:0;overflow:hidden}
#team-partners-panel>h2{margin:0;padding:25px 28px 0}
#team-partners-panel>p{margin:0;padding:6px 28px 20px;border-bottom:1px solid var(--user-line)}
#team-content-form{padding:24px 28px 28px}
#team-content-form>.grid:first-child{grid-template-columns:repeat(3,minmax(0,1fr));padding:20px;background:#faf8f6;border:1px solid #f0eae5;border-radius:12px}
#team-content-form>.grid:nth-child(2){grid-template-columns:repeat(3,minmax(0,1fr));margin-top:18px!important}
#team-partners-panel textarea{min-height:112px;resize:vertical}
#team-partners-panel .team-member-grid{counter-reset:team-member;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin-top:24px}
#team-partners-panel .team-member-card{counter-increment:team-member;display:flex;flex-direction:column;gap:0;min-width:0;padding:18px;background:#fff;border:1px solid var(--user-line);border-radius:13px;transition:border-color .18s,box-shadow .18s}
#team-partners-panel .team-member-card:focus-within{border-color:#d6a69b;box-shadow:0 4px 18px rgba(80,43,32,.05)}
#team-partners-panel .team-member-card h3{display:flex;align-items:center;gap:10px;margin:0 0 15px;font-size:14px;font-weight:800}
#team-partners-panel .team-member-card h3:before{content:counter(team-member);display:grid;place-items:center;width:27px;height:27px;border-radius:8px;background:var(--user-soft);color:var(--user-accent)}
#team-partners-panel .team-member-card img{display:block;width:100%;height:200px;object-fit:contain;background:#f4f1ee;border:1px solid #f0eae5;border-radius:9px;margin:0 0 17px;color:var(--user-muted);font-size:12px}
#team-partners-panel .team-member-card label{margin:0 0 13px}
#team-partners-panel .team-member-card label:last-of-type{margin-bottom:0}
#team-partners-panel .team-member-card textarea{min-height:86px}
#team-partners-panel small{display:block;color:var(--user-muted);font-size:11px;font-weight:450;margin-top:6px}
#team-partners-panel .team-actions{position:sticky;bottom:12px;z-index:4;display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin:26px -10px -10px;padding:13px 15px;background:rgba(255,255,255,.96);border:1px solid var(--user-line);border-radius:12px;box-shadow:0 8px 24px rgba(40,32,27,.08);backdrop-filter:blur(10px)}
#team-partners-panel .team-actions .msg{margin:0;font-size:12px}
#team-save:disabled{opacity:.6;cursor:wait}
@media(max-width:980px){
 .wrap{width:calc(100% - 32px);margin-top:28px}
 .panel{padding:22px}
 #create .grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 #team-content-form>.grid:first-child{grid-template-columns:repeat(2,minmax(0,1fr))}
 #team-content-form>.grid:nth-child(2){grid-template-columns:1fr}
}
@media(max-width:640px){
 .wrap{width:calc(100% - 22px);margin:23px auto 48px}
 .top{align-items:flex-start;flex-direction:column;gap:16px;padding-bottom:20px}
 .top:before{position:static;transform:none;order:-1;margin-bottom:-12px}
 .top h1{font-size:28px}
 .top .btn{width:100%}
 .panel{padding:18px;margin-bottom:15px;border-radius:13px}
 .panel h2{font-size:17px}
 #create .grid,.grid,#team-content-form>.grid:first-child,#team-content-form>.grid:nth-child(2),#team-partners-panel .team-member-grid{grid-template-columns:1fr}
 #team-partners-panel>h2{padding:20px 18px 0}
 #team-partners-panel>p{padding:6px 18px 17px}
 #team-content-form{padding:17px 14px 20px}
 #team-content-form>.grid:first-child{padding:15px}
 #team-partners-panel .team-member-card{padding:14px}
 #team-partners-panel .team-member-card img{height:180px}
 #team-partners-panel .team-actions{position:static;margin:20px 0 0;padding:12px}
 #team-partners-panel .team-actions button{width:100%}
}
</style>
<link rel="stylesheet" href="admin-buttons.css?v=1">
</head><body>
<?php require_once __DIR__ . '/_navbar.php'; ?><main class="wrap">
<div class="top"><div><h1>Gestion des utilisateurs</h1><p>Créez des comptes et gérez les niveaux d’accès de l’équipe MIARADI.</p></div><a class="btn" href="index.php">Retour au tableau de bord</a></div>
<section class="panel"><h2>Ajouter un utilisateur</h2><form id="create"><div class="grid"><label>Nom complet<input name="display_name" required maxlength="180" autocomplete="name"></label><label>E-mail professionnel<input name="email" type="email" required maxlength="254" autocomplete="email"></label><label>Mot de passe temporaire (12 caractères minimum)<input name="password" type="password" required minlength="12" maxlength="72" autocomplete="new-password"></label><label>Rôle<select name="role"><option value="manager">Gestionnaire</option><option value="editor">Éditeur</option><option value="super_admin">Super administrateur</option></select></label></div><p>Transmettez le mot de passe temporaire de manière sécurisée et demandez à l’utilisateur de le modifier après sa première connexion.</p><button type="submit">Créer le compte</button></form><p id="message" class="msg" role="status"></p></section>
<dialog id="edit-user-modal"><form id="edit-user-form"><h2>Modifier l’utilisateur</h2><input type="hidden" name="id"><label>Nom complet<input name="display_name" required maxlength="180"></label><label>E-mail professionnel<input name="email" type="email" required maxlength="254"></label><div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px"><button type="button" class="secondary" id="cancel-edit-user">Annuler</button><button type="submit">Enregistrer</button></div></form></dialog><style>#edit-user-modal{width:min(460px,calc(100% - 28px));border:1px solid var(--line);border-radius:14px;padding:24px;color:var(--ink);box-shadow:0 20px 70px #0003}#edit-user-modal::backdrop{background:#20191566}#edit-user-modal label{display:block;margin:12px 0}</style><section class="panel"><h2>Comptes existants</h2><div class="tablewrap"><table><thead><tr><th>Utilisateur</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr></thead><tbody id="users"><tr><td colspan="6">Chargement…</td></tr></tbody></table></div></section>

<section class="panel" id="team-partners-panel">
  <h2>Équipe et partenaires du site</h2>
  <p>L’équipe MIARADI associe une équipe dédiée à un réseau de guides, chauffeurs-accompagnateurs, hébergeurs, artisans et partenaires locaux. Ensemble, ils conçoivent des voyages authentiques et veillent à ce que chaque rencontre valorise les personnes et les territoires de Madagascar.</p>
  <form id="team-content-form">
    <div class="team-toolbar"><p>Gérez les membres un par un. Vous pouvez retirer un profil puis ajouter un nouveau membre à sa place.</p><button type="button" class="secondary" id="team-add-member">+ Ajouter un membre</button></div><div class="team-member-grid">
      <article class="team-member-card" data-member-card="1"><div class="team-card-heading"><h3>Membre 1</h3><div class="team-row-actions"><button type="button" class="team-edit-member secondary icon-only" data-edit-member="1" aria-expanded="false" class="icon-only" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button type="button" class="team-remove-member secondary" data-remove-member="1" aria-label="Supprimer le membre" title="Supprimer le membre"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></div><img data-team-preview="team1Image" alt="" src=""><div class="team-member-summary" aria-live="polite"><strong data-member-name>Nom du membre</strong><span data-member-role>Fonction</span><p data-member-bio></p></div><div class="team-member-editor"><label>Fonction<input data-team-field="team1Role" maxlength="200"></label><label>Nom<input data-team-field="team1Name" maxlength="200"></label><label>Description<textarea data-team-field="team1Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team1ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team1Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label></div><input type="hidden" data-team-field="team1Image"></article><article class="team-member-card" data-member-card="2"><div class="team-card-heading"><h3>Membre 2</h3><div class="team-row-actions"><button type="button" class="team-edit-member secondary icon-only" data-edit-member="2" aria-expanded="false" class="icon-only" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button type="button" class="team-remove-member secondary" data-remove-member="2" aria-label="Supprimer le membre" title="Supprimer le membre"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></div><img data-team-preview="team2Image" alt="" src=""><div class="team-member-summary" aria-live="polite"><strong data-member-name>Nom du membre</strong><span data-member-role>Fonction</span><p data-member-bio></p></div><div class="team-member-editor"><label>Fonction<input data-team-field="team2Role" maxlength="200"></label><label>Nom<input data-team-field="team2Name" maxlength="200"></label><label>Description<textarea data-team-field="team2Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team2ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team2Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label></div><input type="hidden" data-team-field="team2Image"></article><article class="team-member-card" data-member-card="3"><div class="team-card-heading"><h3>Membre 3</h3><div class="team-row-actions"><button type="button" class="team-edit-member secondary icon-only" data-edit-member="3" aria-expanded="false" class="icon-only" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button type="button" class="team-remove-member secondary" data-remove-member="3" aria-label="Supprimer le membre" title="Supprimer le membre"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></div><img data-team-preview="team3Image" alt="" src=""><div class="team-member-summary" aria-live="polite"><strong data-member-name>Nom du membre</strong><span data-member-role>Fonction</span><p data-member-bio></p></div><div class="team-member-editor"><label>Fonction<input data-team-field="team3Role" maxlength="200"></label><label>Nom<input data-team-field="team3Name" maxlength="200"></label><label>Description<textarea data-team-field="team3Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team3ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team3Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label></div><input type="hidden" data-team-field="team3Image"></article><article class="team-member-card" data-member-card="4"><div class="team-card-heading"><h3>Membre 4</h3><div class="team-row-actions"><button type="button" class="team-edit-member secondary icon-only" data-edit-member="4" aria-expanded="false" class="icon-only" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button type="button" class="team-remove-member secondary" data-remove-member="4" aria-label="Supprimer le membre" title="Supprimer le membre"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></div><img data-team-preview="team4Image" alt="" src=""><div class="team-member-summary" aria-live="polite"><strong data-member-name>Nom du membre</strong><span data-member-role>Fonction</span><p data-member-bio></p></div><div class="team-member-editor"><label>Fonction<input data-team-field="team4Role" maxlength="200"></label><label>Nom<input data-team-field="team4Name" maxlength="200"></label><label>Description<textarea data-team-field="team4Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team4ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team4Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label></div><input type="hidden" data-team-field="team4Image"></article><article class="team-member-card" data-member-card="5"><div class="team-card-heading"><h3>Membre 5</h3><div class="team-row-actions"><button type="button" class="team-edit-member secondary icon-only" data-edit-member="5" aria-expanded="false" class="icon-only" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button type="button" class="team-remove-member secondary" data-remove-member="5" aria-label="Supprimer le membre" title="Supprimer le membre"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></div><img data-team-preview="team5Image" alt="" src=""><div class="team-member-summary" aria-live="polite"><strong data-member-name>Nom du membre</strong><span data-member-role>Fonction</span><p data-member-bio></p></div><div class="team-member-editor"><label>Fonction<input data-team-field="team5Role" maxlength="200"></label><label>Nom<input data-team-field="team5Name" maxlength="200"></label><label>Description<textarea data-team-field="team5Bio" rows="3" maxlength="2000"></textarea></label><label>Texte alternatif de la photo<input data-team-field="team5ImageAlt" maxlength="250"></label><label>Remplacer la photo<input type="file" data-team-upload="team5Image" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label></div><input type="hidden" data-team-field="team5Image"></article>
    </div>
    <div class="team-actions"><span id="team-message" class="msg" role="status" aria-live="polite">Chargement du contenu…</span></div>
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

#team-partners-panel .team-toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;margin:20px 0 0}
#team-partners-panel .team-toolbar p{margin:0;color:var(--user-muted);font-size:12px}
#team-partners-panel .team-card-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:15px}
#team-partners-panel .team-card-heading h3{margin:0}
#team-partners-panel .team-remove-member{min-height:32px;padding:7px 10px;font-size:11px;color:#922f22;border-color:#ead4ce}
#team-partners-panel .team-member-card[hidden]{display:none!important}
@media(max-width:640px){#team-partners-panel .team-toolbar{align-items:stretch;flex-direction:column}#team-partners-panel .team-toolbar button{width:100%}}

/* Membres en liste : avatar, identité visible et actions à droite */
#team-partners-panel .team-member-grid{counter-reset:team-member;display:flex;flex-direction:column;gap:0;margin-top:18px;border:1px solid var(--user-line);border-radius:10px;overflow:hidden;background:#fff}
#team-partners-panel .team-member-card{counter-increment:team-member;display:grid;grid-template-columns:58px minmax(0,1fr) auto;grid-template-areas:"heading heading actions" "photo summary actions" "editor editor editor";gap:8px 14px;align-items:center;min-width:0;padding:13px 16px;border:0;border-bottom:1px solid #eee9e5;border-radius:0;background:#fff}
#team-partners-panel .team-member-card:last-child{border-bottom:0}
#team-partners-panel .team-member-card:hover{background:#fdfcfb}
#team-partners-panel .team-card-heading{display:contents}
#team-partners-panel .team-card-heading h3{grid-area:heading;display:flex;align-items:center;gap:8px;margin:0;font-size:12px;font-weight:800}
#team-partners-panel .team-card-heading h3:before{content:counter(team-member);display:grid;place-items:center;width:24px;height:24px;border-radius:7px;background:var(--user-soft);color:var(--user-accent);font-size:11px}
#team-partners-panel .team-row-actions{grid-area:actions;display:flex;align-items:center;justify-content:flex-end;gap:7px}
#team-partners-panel .team-row-actions button{min-height:30px;padding:6px 10px;border:1px solid #e5e5ec;border-radius:6px;background:#fff;color:#555565;font-size:10px;white-space:nowrap}
#team-partners-panel .team-row-actions .team-remove-member{color:#922f22;border-color:#ead4ce}
#team-partners-panel .team-row-actions button:hover{background:#fff1ef;color:var(--user-accent);border-color:#edc9c1}
#team-partners-panel .team-member-card>img{grid-area:photo;display:block;width:48px;height:48px;object-fit:cover;margin:0;border:1px solid var(--user-line);border-radius:50%;background:#f7f4f1;color:transparent;font-size:0}
#team-partners-panel .team-member-summary{grid-area:summary;min-width:0;display:flex;flex-direction:column;gap:2px}
#team-partners-panel .team-member-summary strong{color:var(--user-ink);font-size:13px;font-weight:750;overflow-wrap:anywhere}
#team-partners-panel .team-member-summary span{color:var(--user-muted);font-size:11px}
#team-partners-panel .team-member-summary p{margin:3px 0 0;color:var(--user-muted);font-size:11px;line-height:1.5;overflow-wrap:anywhere}
#team-partners-panel .team-member-editor{grid-area:editor;display:none;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 14px;min-width:0;padding-top:10px;border-top:1px solid #f0ebe7}
#team-partners-panel .team-member-card.is-editing .team-member-editor{display:grid}
#team-partners-panel .team-member-editor>label{display:block;min-width:0;margin:0;font-size:11px;line-height:1.4}
#team-partners-panel .team-member-card.is-editing{grid-template-columns:58px minmax(0,1fr) auto;grid-template-areas:"heading heading actions" "photo summary summary" "editor editor editor";align-items:start}
#team-partners-panel .team-member-editor>label:nth-of-type(3){grid-column:1 / -1}
#team-partners-panel .team-member-editor>label:nth-of-type(4){grid-column:1}
#team-partners-panel .team-member-editor>label:nth-of-type(5){grid-column:2}
#team-partners-panel .team-member-editor>label input:not([type=file]),#team-partners-panel .team-member-editor>label textarea{min-height:35px;margin-top:5px;padding:7px 9px;font-size:11px;line-height:1.4;border-radius:6px}
#team-partners-panel .team-member-editor>label textarea{height:70px;min-height:70px;resize:vertical}
#team-partners-panel .team-member-editor>label input[type=file]{min-height:32px;margin-top:5px;padding:5px;font-size:10px;border-radius:6px}
#team-partners-panel .team-member-card small{font-size:9px;line-height:1.4;margin-top:4px}
#team-partners-panel .team-member-card[hidden]{display:none!important}
/* Edition des membres dans une vraie fenêtre visuelle superposée */
#team-partners-panel:has(.team-member-card.is-editing)::before{content:"";position:fixed;inset:0;background:rgba(25,20,18,.52);backdrop-filter:blur(3px);z-index:1000}
#team-partners-panel .team-member-card.is-editing .team-member-editor{position:fixed;z-index:1001;left:50%;top:50%;transform:translate(-50%,-50%);display:grid;width:min(760px,calc(100vw - 32px));max-height:calc(100vh - 36px);overflow:auto;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;padding:24px;background:#fff;border:1px solid var(--user-line);border-radius:16px;box-shadow:0 24px 90px rgba(0,0,0,.24)}
#team-partners-panel .team-member-card.is-editing .team-member-editor::before{content:"Modifier le membre";grid-column:1/-1;font-size:19px;font-weight:800;color:var(--user-ink);padding-bottom:12px;border-bottom:1px solid var(--user-line)}
#team-partners-panel .team-member-card.is-editing .team-member-editor .team-modal-actions{grid-column:1/-1;display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid var(--user-line)}
@media(max-width:560px){#team-partners-panel .team-member-card.is-editing .team-member-editor{grid-template-columns:1fr;padding:18px;max-height:calc(100vh - 24px)}#team-partners-panel .team-member-card.is-editing .team-member-editor>label{grid-column:1/-1!important}}
@media(max-width:900px){
 #team-partners-panel .team-member-card{grid-template-columns:52px minmax(0,1fr) auto;gap:8px 10px;padding:12px}
 #team-partners-panel .team-member-card>img{width:44px;height:44px}
 #team-partners-panel .team-member-editor{grid-template-columns:1fr}
 #team-partners-panel .team-member-editor>label{grid-column:1 / -1!important}
}
@media(max-width:560px){
 #team-partners-panel .team-card-heading h3{font-size:11px}
 #team-partners-panel .team-row-actions{gap:5px}
 #team-partners-panel .team-row-actions button{padding:6px 7px;font-size:10px}
 #team-partners-panel .team-member-summary p{font-size:10px}
 #team-partners-panel .team-toolbar{align-items:stretch;flex-direction:column}
 #team-partners-panel .team-toolbar button{width:100%}
}

</style>
</main><script>
(()=>{let csrf='';let currentAdminId=null;const $=s=>document.querySelector(s);const labels={super_admin:'Super administrateur',manager:'Gestionnaire',editor:'Éditeur'};
async function request(method='GET',body){const r=await fetch('../api/admin/session.php',{credentials:'same-origin'});const s=await r.json();if(!s.data?.authenticated){location.href='login.php';throw new Error('Connexion requise.')}csrf=s.data.csrfToken;currentAdminId=Number(s.data.admin?.id)||null;
const res=await fetch('../api/admin/users.php',{method,credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-Token':csrf},...(body?{body:JSON.stringify(body)}:{})});const data=await res.json();if(!res.ok)throw new Error(data.error?.message||'Une erreur est survenue.');return data.data;}
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
async function load(){try{const d=await request();$('#users').innerHTML=d.users.map(u=>'<tr'+(Number(u.id)===currentAdminId?' data-current-admin="1"':'')+'><td>'+esc(u.display_name)+'</td><td>'+esc(u.email)+'</td><td><select data-role="'+u.id+'">'+Object.entries(labels).map(([v,l])=>'<option value="'+v+'" '+(u.role===v?'selected':'')+'>'+l+'</option>').join('')+'</select></td><td><span class="pill">'+(Number(u.is_active)===1?'Actif':'Désactivé')+'</span></td><td>'+esc(u.last_login_at||'Jamais')+'</td><td><div style="display:flex;gap:6px;flex-wrap:wrap"><button data-active="'+u.id+'" data-enabled="'+(Number(u.is_active)===1?'1':'0')+'">'+(Number(u.is_active)===1?'Désactiver':'Réactiver')+'</button><button class="secondary icon-only" data-edit-user="'+u.id+'" data-name="'+esc(u.display_name)+'" data-email="'+esc(u.email)+'" aria-label="Modifier" title="Modifier"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button><button class="secondary icon-only" data-delete-user="'+u.id+'" aria-label="Supprimer l’utilisateur" title="Supprimer l’utilisateur"><svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg></button></div></td></tr>').join('')||'<tr><td colspan="6">Aucun utilisateur.</td></tr>';document.querySelectorAll('[data-role]').forEach(sel=>{sel.dataset.previous=sel.value;if(Number(sel.dataset.role)===currentAdminId){sel.disabled=true;sel.title='Le rôle du compte connecté ne peut pas être modifié ici.';return;}sel.onchange=async()=>{const previous=sel.dataset.previous;sel.disabled=true;try{await request('PATCH',{id:Number(sel.dataset.role),role:sel.value});sel.dataset.previous=sel.value;$('#message').textContent='Rôle enregistré automatiquement.';}catch(e){sel.value=previous;$('#message').textContent=e.message;}finally{sel.disabled=false;}};});document.querySelectorAll('[data-edit-user]').forEach(b=>{if(Number(b.dataset.editUser)===currentAdminId){b.disabled=true;b.title='Le compte connecté ne peut pas être modifié ici.';return;}b.onclick=()=>{const modal=$('#edit-user-modal');modal.querySelector('[name="id"]').value=b.dataset.editUser;modal.querySelector('[name="display_name"]').value=b.dataset.name;modal.querySelector('[name="email"]').value=b.dataset.email;modal.showModal();};});document.querySelectorAll('[data-delete-user]').forEach(b=>{if(Number(b.dataset.deleteUser)===currentAdminId){b.disabled=true;b.title='Le compte connecté ne peut pas être supprimé ici.';return;}b.onclick=async()=>{if(!confirm('Supprimer définitivement ce compte utilisateur ? Cette action est irréversible.'))return;try{await request('DELETE',{id:Number(b.dataset.deleteUser)});$('#message').textContent='Compte supprimé.';await load()}catch(e){$('#message').textContent=e.message}};});document.querySelectorAll('[data-active]').forEach(b=>{if(Number(b.dataset.active)===currentAdminId){b.disabled=true;b.title='Le statut du compte connecté ne peut pas être modifié ici.';return;}b.onclick=async()=>{try{await request('PATCH',{id:Number(b.dataset.active),is_active:b.dataset.enabled!=='1'});$('#message').textContent='Statut mis à jour.';await load()}catch(e){$('#message').textContent=e.message}};});}catch(e){$('#message').textContent=e.message;}}
$('#cancel-edit-user').onclick=()=>$('#edit-user-modal').close();$('#edit-user-form').addEventListener('submit',async e=>{e.preventDefault();const data=new FormData(e.currentTarget);try{await request('PATCH',{id:Number(data.get('id')),display_name:String(data.get('display_name')).trim(),email:String(data.get('email')).trim()});$('#edit-user-modal').close();$('#message').textContent='Utilisateur modifié.';await load();}catch(err){$('#message').textContent=err.message;}});$('#create').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.currentTarget);const body=Object.fromEntries(f.entries());try{await request('POST',body);e.currentTarget.reset();$('#message').textContent='Compte créé avec succès.';await load()}catch(err){$('#message').textContent=err.message}});load();})();
</script>
<script src="../media-url.js"></script>
<script>
(()=> {
  const form=document.getElementById('team-content-form');
  if(!form)return;
  const message=document.getElementById('team-message');
  const save=document.getElementById('team-save');
  let fields=[...form.querySelectorAll('[data-team-field]')];
  const dirty=new Set();
  const uploads=new Map();
  let csrf='';
  let fieldMap=Object.fromEntries(fields.map(el=>[el.dataset.teamField,el]));
  const modalSnapshots=new WeakMap();
  function snapshotMember(card){
    modalSnapshots.set(card,{hidden:card.hidden,fields:[...card.querySelectorAll('[data-team-field]')].map(el=>({key:el.dataset.teamField,value:el.value})),previews:[...card.querySelectorAll('[data-team-preview]')].map(img=>({el:img,src:img.getAttribute('src')}))});
  }
  function cancelMemberEdit(card){
    const snapshot=modalSnapshots.get(card);
    if(snapshot){
      snapshot.fields.forEach(item=>{const field=fieldMap[item.key];if(field)field.value=item.value;dirty.delete(item.key);});
      snapshot.previews.forEach(item=>{if(item.src===null)item.el.removeAttribute('src');else item.el.setAttribute('src',item.src);});
      card.querySelectorAll('input[type="file"]').forEach(input=>{input.value='';});
      card.hidden=snapshot.hidden;
      modalSnapshots.delete(card);
    }
    card.classList.remove('is-editing');
    syncMemberCards();
    message.textContent='Modifications annulées.';
  }
  function imageUrl(path){
    if(!path)return '';
    path=String(path).trim().replace(/^\.\//,'');
    if(window.miaradiImageUrl&&(path.includes('uploads/')||/^team[1-9][0-9]*Image-/i.test(path))){const resolved=window.miaradiImageUrl(path);if(resolved)return resolved;}
    if(/^https?:\/\//i.test(path)||path.startsWith('data:'))return path;
    const marker='backend/public/uploads/';
    const index=path.indexOf(marker);
    if(index>=0)return '../uploads/'+path.slice(index+marker.length);
    if(path.startsWith('/backend/public/uploads/'))return '../uploads/'+path.slice('/backend/public/uploads/'.length);
    if(path.startsWith('uploads/homepage-media/'))return '../'+path;
    if(/^team[1-9][0-9]*Image-[a-f0-9]+\.(?:jpe?g|png|webp)$/i.test(path)||/^[a-f0-9-]+\.(?:jpe?g|png|webp)$/i.test(path))return '../uploads/homepage-media/'+path;
    if(path.startsWith('/'))return path;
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
      const existingIds=Object.keys(d.data||{}).map(key=>/^team(\\d+)(?:Name|Role|Bio|Image|ImageAlt)$/.exec(key)).filter(Boolean).map(match=>Number(match[1]));
      const highest=Math.max(5,...existingIds);
      while(memberCards.length<highest)makeMemberCard(memberCards.length+1);
      refreshFields();
      fields.forEach(el=>{el.value=d.data?.[el.dataset.teamField]??'';});
      syncMemberCards();
      form.querySelectorAll('[data-team-preview]').forEach(img=>{
        const key=img.dataset.teamPreview;
        img.src=imageUrl(fieldMap[key]?.value);
        img.alt=fieldMap[key.replace('Image','ImageAlt')]?.value||'';
      });
      message.textContent='Informations chargées.';
    }catch(e){message.textContent=e.message;}
  }

  let memberCards=[...form.querySelectorAll('[data-member-card]')];
  const addMemberButton=document.getElementById('team-add-member');
  const grid=form.querySelector('.team-member-grid');
  function refreshFields(){fields=[...form.querySelectorAll('[data-team-field]')];fieldMap=Object.fromEntries(fields.map(el=>[el.dataset.teamField,el]));memberCards=[...form.querySelectorAll('[data-member-card]')];addMemberModalActions();}
  function addMemberModalActions(){
    memberCards.forEach(card=>{
      const editor=card.querySelector('.team-member-editor');
      if(editor&&!editor.querySelector('.team-modal-actions')){
        const actions=document.createElement('div');actions.className='team-modal-actions';
        actions.innerHTML='<button type="button" class="secondary" data-team-modal-action="cancel">Annuler</button><button type="button" data-team-modal-action="done">Terminé</button>';
        editor.appendChild(actions);
      }
    });
  }
  function refreshMemberSummary(card){
    const get=suffix=>card.querySelector('[data-team-field="team'+card.dataset.memberCard+suffix+'"]')?.value.trim()||'';
    const name=card.querySelector('[data-member-name]'),role=card.querySelector('[data-member-role]'),bio=card.querySelector('[data-member-bio]');
    if(name)name.textContent=get('Name')||'Nom du membre';
    if(role)role.textContent=get('Role')||'Fonction non renseignée';
    if(bio)bio.textContent=get('Bio');
    const edit=card.querySelector('[data-edit-member]');
    if(edit){edit.innerHTML=card.classList.contains('is-editing')?'<svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg>':'<svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg>';edit.title=card.classList.contains('is-editing')?'Terminer la modification':'Modifier';edit.setAttribute('aria-expanded',card.classList.contains('is-editing')?'true':'false');}
    const heading=card.querySelector('.team-card-heading h3');if(heading)heading.textContent='Membre '+card.dataset.memberCard;
  }
  function memberHasContent(card){return [...card.querySelectorAll('[data-team-field]')].some(el=>el.value.trim()!=='');}
  function syncMemberCards(){
    refreshFields();
    memberCards.forEach(card=>{refreshMemberSummary(card);const active=memberHasContent(card);card.hidden=!active;const remove=card.querySelector('[data-remove-member]');if(remove)remove.disabled=!active;});
    addMemberButton.disabled=false;
    addMemberButton.textContent='+ Ajouter un membre';
  }
  function makeMemberCard(id){
    const source=memberCards[memberCards.length-1];
    const card=source.cloneNode(true);
    card.dataset.memberCard=String(id);card.hidden=true;card.classList.remove('is-editing');
    card.querySelectorAll('[data-team-field]').forEach(el=>{el.dataset.teamField=el.dataset.teamField.replace(/^team\\d+/, 'team'+id);el.value='';});
    card.querySelectorAll('[data-team-upload]').forEach(el=>{el.dataset.teamUpload=el.dataset.teamUpload.replace(/^team\\d+/, 'team'+id);el.value='';});
    card.querySelectorAll('[data-team-preview]').forEach(img=>{img.dataset.teamPreview=img.dataset.teamPreview.replace(/^team\\d+/, 'team'+id);img.removeAttribute('src');img.alt='';});
    card.querySelectorAll('[data-edit-member]').forEach(el=>{el.dataset.editMember=String(id);el.setAttribute('aria-expanded','false');el.innerHTML='<svg aria-hidden="true" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 4 4 4M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg>';el.title='Modifier';});
    card.querySelectorAll('[data-remove-member]').forEach(el=>{el.dataset.removeMember=String(id);el.disabled=true;});
    const heading=card.querySelector('.team-card-heading h3');if(heading)heading.textContent='Membre '+id;
    card.querySelectorAll('[data-member-name]').forEach(el=>el.textContent='Nom du membre');
    card.querySelectorAll('[data-member-role]').forEach(el=>el.textContent='Fonction non renseignée');
    card.querySelectorAll('[data-member-bio]').forEach(el=>el.textContent='');
    grid.appendChild(card);refreshFields();return card;
  }
  async function saveChanges(){
    if(uploads.size)await Promise.all([...uploads.values()]);
    if(!dirty.size){message.textContent='Aucune modification à enregistrer.';return;}
    const payload=Object.fromEntries([...dirty].map(key=>[key,fieldMap[key]?.value??'']));
    const response=await fetch('../api/about-settings.php',{method:'PUT',credentials:'same-origin',headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify(payload)});
    const data=await response.json();
    if(!response.ok)throw new Error(data.error?.message||'Impossible d’enregistrer les informations.');
    dirty.clear();
    memberCards.forEach(card=>{if(card.classList.contains('is-editing'))modalSnapshots.delete(card);});
    message.textContent='Modifications enregistrées automatiquement.';
  }
  form.addEventListener('click',async e=>{
    const edit=e.target.closest('[data-edit-member]');
    if(edit){const card=edit.closest('[data-member-card]');if(!card)return;const wasEditing=card.classList.contains('is-editing');memberCards.forEach(item=>item.classList.remove('is-editing'));if(!wasEditing){snapshotMember(card);card.hidden=false;card.classList.add('is-editing');refreshMemberSummary(card);card.querySelector('[data-team-field$="Name"]')?.focus();}return;}
    const modalAction=e.target.closest('[data-team-modal-action]');if(modalAction){const card=modalAction.closest('[data-member-card]');if(!card)return;if(modalAction.dataset.teamModalAction==='cancel'){cancelMemberEdit(card);return;}modalAction.disabled=true;try{await saveChanges();card.classList.remove('is-editing');syncMemberCards();}catch(error){message.textContent=error.message;}finally{modalAction.disabled=false;}return;}
    const removeButton=e.target.closest('[data-remove-member]');
    if(removeButton){const card=removeButton.closest('[data-member-card]');if(!card||!memberHasContent(card))return;if(!confirm('Supprimer ce membre de la page publique ?'))return;
      card.querySelectorAll('[data-team-field]').forEach(el=>{el.value='';dirty.add(el.dataset.teamField);});
      const img=card.querySelector('[data-team-preview]');if(img)img.removeAttribute('src');
      const file=card.querySelector('input[type=file]');if(file)file.value='';
      syncMemberCards();message.textContent='Membre retiré. Enregistrez pour appliquer la modification.';
    }
  });
  addMemberButton.addEventListener('click',()=>{
    refreshFields();
    let card=memberCards.find(item=>item.hidden);
    if(!card){const max=memberCards.reduce((n,item)=>Math.max(n,Number(item.dataset.memberCard)||0),0);card=makeMemberCard(max+1);}
    memberCards.forEach(item=>item.classList.remove('is-editing'));snapshotMember(card);card.hidden=false;card.classList.add('is-editing');refreshMemberSummary(card);
    card.querySelector('[data-team-field$="Name"]')?.focus();
    message.textContent='Renseignez le nouveau profil puis enregistrez.';
  });
  form.addEventListener('input',e=>{const el=e.target.closest('[data-team-field]');if(!el)return;dirty.add(el.dataset.teamField);if(el.closest('[data-member-card]'))syncMemberCards();});
  form.addEventListener('change',e=>{const input=e.target.closest('[data-team-upload]');if(!input)return;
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
  });
  form.addEventListener('submit',e=>e.preventDefault());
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
