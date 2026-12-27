<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Galerie — MIARADI-TRAVEL</title>
<style>
:root{--red:#922D20;--paper:#FBF8F5;--ink:#211d1a;--muted:#817a75;--line:#ece8e4;--soft:#f5f1ed;--surface:#fff;--shadow:0 8px 24px rgba(43,31,24,.045);--sans:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
*{box-sizing:border-box}body{margin:0;background:#f6f8fc;color:var(--ink);font:14px/1.5 var(--sans)}button,input,select,textarea{font:inherit}button{cursor:pointer}a{color:inherit}
.app-shell{display:grid;grid-template-columns:228px minmax(0,1fr);min-height:100vh}.sidebar{position:sticky;top:0;display:flex;flex-direction:column;gap:24px;height:100vh;padding:24px 15px;background:#fff;border-right:1px solid #edf0f5}.side-brand{display:flex;align-items:center;gap:10px;padding:3px 9px 22px;border-bottom:1px solid #edf0f5;color:var(--ink);font-weight:850;font-size:17px;letter-spacing:-.5px}.brand-mark{display:grid;place-items:center;width:30px;height:30px;border-radius:10px;background:#e7f4ff;color:#329fe8;font-size:18px}.side-label{padding:0 10px;color:#a09aa5;font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}.side-nav{display:grid;gap:5px}.side-nav a{display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:9px;color:#696673;text-decoration:none;font-size:12px;font-weight:650;transition:background .15s,color .15s}.side-nav a:hover{background:#f5f8fc;color:#2d2a35}.side-nav a.active{background:#e8f4ff;color:#248ed5}.nav-icon{display:grid;place-items:center;width:20px;font-size:17px}.side-bottom{margin-top:auto;padding:15px 10px 0;border-top:1px solid #edf0f5;color:#9a95a0;font-size:10px;line-height:1.8}
.workspace{min-width:0}.topbar{display:flex;align-items:center;justify-content:space-between;gap:16px;height:68px;padding:0 32px;background:#fff;border-bottom:1px solid #edf0f5}.breadcrumb{display:flex;align-items:center;gap:9px;color:#9a95a0;font-size:11px}.breadcrumb strong{color:#393541;font-weight:750}.top-actions{display:flex;align-items:center;gap:9px}.top-avatar{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#f4dfd7;color:var(--red);font-size:12px;font-weight:850}
.content{max-width:1600px;margin:0 auto;padding:28px 32px 48px}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;margin-bottom:23px}.eyebrow{margin:0 0 5px;color:var(--red);font-size:10px;font-weight:850;letter-spacing:1.5px;text-transform:uppercase}.page-heading h1{margin:0;color:#211d1a;font-size:clamp(24px,2.4vw,32px);font-weight:850;letter-spacing:-1.2px}.page-heading p{margin:7px 0 0;color:#89838d;font-size:12px}
.button{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:1px solid var(--red);border-radius:9px;padding:10px 14px;background:var(--red);color:white;text-decoration:none;font-size:11px;font-weight:750;transition:transform .15s,box-shadow .15s}.button:hover{box-shadow:0 5px 12px #922d2020;transform:translateY(-1px)}.button.secondary{border-color:#e8e5ed;background:#fff;color:#595463}.button.secondary:hover{background:#f9f8fb}.button:disabled{opacity:.5;cursor:not-allowed}
.kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}.kpi{display:flex;align-items:center;gap:13px;min-width:0;padding:17px;background:#fff;border:1px solid #edf0f5;border-radius:13px;box-shadow:var(--shadow)}.kpi-icon{display:grid;place-items:center;flex:0 0 42px;width:42px;height:42px;border-radius:11px;background:#eaf6ff;color:#3e9cdb;font-size:20px}.kpi-icon.warm{background:#fff1e8;color:#d07a47}.kpi-icon.green{background:#e9f8ef;color:#239564}.kpi-icon.purple{background:#f1edff;color:#8871dc}.kpi-label{color:#898491;font-size:10px}.kpi-value{margin-top:3px;color:#25212c;font-size:23px;font-weight:850;letter-spacing:-.8px;line-height:1.2}.kpi-note{margin-top:3px;color:#a09aa5;font-size:9px}
.panel{margin:0 0 20px;padding:22px;background:#fff;border:1px solid #edf0f5;border-radius:13px;box-shadow:var(--shadow)}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:17px}.panel-head h2{margin:0;color:#2b2733;font-size:15px;letter-spacing:-.25px}.panel-head p{margin:5px 0 0;color:#9993a0;font-size:10px}.notice{min-height:20px;margin:0 0 12px;color:var(--red);font-size:11px}.hidden{display:none!important}.hint{color:#98929f;font-size:10px}.muted{color:var(--muted)}.field{display:grid;gap:6px;margin:12px 0;color:#514b59;font-size:11px;font-weight:700}.field input,.field select,.field textarea{width:100%;min-width:0;padding:11px 12px;border:1px solid #e7e3eb;border-radius:8px;background:#fff;color:#302b38;font-size:12px;outline:none}.field input:focus,.field select:focus,.field textarea:focus{border-color:#9c91e7;box-shadow:0 0 0 3px #8876df18}.field textarea{min-height:90px;resize:vertical}.field input[type=checkbox]{width:auto;accent-color:var(--red)}.row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.media-toolbar{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:15px}.media-toolbar-left{display:flex;align-items:center;gap:9px;flex-wrap:nowrap;min-width:0}.media-toolbar-actions{display:flex;align-items:center;justify-content:flex-end;gap:10px;flex-wrap:nowrap}.media-toolbar-left input{width:250px}.media-toolbar-left select{width:180px}.media-toolbar-actions .button{white-space:nowrap}.select-all-label input[type=checkbox]{flex:0 0 15px}.media-toolbar input,.media-toolbar select{height:38px;padding:0 11px;border:1px solid #e9e6ee;border-radius:8px;background:#fff;color:#5e5866;font-size:11px;outline:none}.media-toolbar input{width:min(280px,100%)}.media-toolbar input:focus,.media-toolbar select:focus{border-color:#9c91e7}.media-summary{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:17px}.summary-chip{padding:6px 9px;border:1px solid #eeeaf2;border-radius:7px;background:#faf9fc;color:#716b7b;font-size:10px}.summary-chip strong{margin-left:4px;color:#393441}
.select-all-label{display:inline-flex;align-items:center;gap:7px;font-size:11px;white-space:nowrap;color:var(--muted)}.select-all-label input[type=checkbox],.media-select{appearance:auto;-webkit-appearance:checkbox;width:15px!important;height:15px!important;min-width:15px;min-height:15px;margin:0;accent-color:var(--red);cursor:pointer}.media-select{position:absolute;z-index:2;top:12px;left:12px}.media-select-label{position:absolute;inset:0 auto auto 0;z-index:3;width:40px;height:40px}.preview-wrap{position:relative}.button.danger{background:#963522;color:#fff;border:1px solid #963522;white-space:nowrap}.button.danger:disabled{opacity:.45;cursor:not-allowed}#selected-count{display:inline-block;min-width:1ch;margin:0 0 0 2px;font-variant-numeric:tabular-nums}.media-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.media-card{min-width:0;overflow:hidden;border:1px solid #ece9f0;border-radius:12px;background:#fff;transition:transform .18s,box-shadow .18s,border-color .18s}.media-card:hover{transform:translateY(-3px);border-color:#e2dced;box-shadow:0 10px 22px rgba(37,29,48,.07)}.preview-wrap{position:relative;overflow:hidden;background:#f0eef4;aspect-ratio:16/10}.preview{display:block;width:100%;height:100%;object-fit:cover;transition:transform .3s}.media-card:hover .preview{transform:scale(1.025)}.preview-placeholder{display:grid;place-items:center;width:100%;height:100%;background:linear-gradient(135deg,#f7f3ee,#e8f2fa);color:#7e96aa;font-size:30px}.media-type-badge{position:absolute;top:10px;left:10px;padding:5px 8px;border-radius:6px;background:#fffe;color:#393441;font-size:9px;font-weight:800;box-shadow:0 2px 8px #1e243015}.publish-badge{position:absolute;right:10px;top:10px;padding:5px 8px;border-radius:6px;background:#e9f8ef;color:#228558;font-size:9px;font-weight:800}.publish-badge.draft{background:#fff1dc;color:#9a6b18}.media-card-body{padding:13px}.media-card h3{margin:0 0 4px;overflow:hidden;color:#302b38;font-size:13px;font-weight:800;text-overflow:ellipsis;white-space:nowrap}.media-card .subtitle{min-height:16px;margin:0 0 12px;overflow:hidden;color:#96909d;font-size:10px;text-overflow:ellipsis;white-space:nowrap}.media-meta{display:flex;align-items:center;gap:5px;flex-wrap:wrap;margin-bottom:13px}.pill{display:inline-flex;align-items:center;max-width:100%;overflow:hidden;padding:4px 7px;border-radius:6px;background:#f5f3f8;color:#777181;font-size:9px;text-overflow:ellipsis;white-space:nowrap}.media-card-actions{display:flex;gap:6px;padding-top:11px;border-top:1px solid #f0edf3}.media-card-actions .button{flex:1;padding:8px 7px;font-size:10px}.empty-state{grid-column:1/-1;padding:45px 16px;border:1px dashed #e3deea;border-radius:12px;color:#96909d;text-align:center;font-size:11px}.empty-state strong{display:block;margin-bottom:5px;color:#494353;font-size:13px}
.login-screen{display:grid;place-items:center;min-height:100vh;padding:24px;background:radial-gradient(ellipse at 10% 10%,#e5f4ff 0,transparent 38%),radial-gradient(ellipse at 90% 85%,#f9e8e2 0,transparent 40%),#f6f8fc}.login{width:min(460px,100%);padding:30px;border:1px solid #e9e6ef;border-radius:16px;background:#fff;box-shadow:0 20px 55px #2b24320c}.login-brand{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:24px;color:var(--red);font-size:18px;font-weight:850}.login h2{margin:0;text-align:center;font-size:23px;letter-spacing:-.7px}.login>p{margin:9px 0 20px;text-align:center;color:#89838f;font-size:12px}.login .button{width:100%;margin-top:7px;padding:12px}
@media(max-width:1200px){.app-shell{grid-template-columns:205px minmax(0,1fr)}.content{padding:24px 22px}.topbar{padding:0 22px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.media-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.media-toolbar-left{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);flex-wrap:wrap}.media-toolbar-left input{grid-column:1/-1;width:100%}.media-toolbar-actions{justify-content:flex-start;flex-wrap:wrap}.app-shell{grid-template-columns:1fr}.sidebar{position:relative;height:auto;min-height:0;padding:12px;gap:12px;border-right:0;border-bottom:1px solid #edf0f5}.side-brand{padding:4px 8px 12px}.side-label,.side-bottom{display:none}.side-nav{display:flex;gap:5px;overflow-x:auto}.side-nav a{flex-shrink:0;padding:9px 11px}.topbar{height:54px;padding:0 15px}.content{padding:20px 14px 35px}.page-heading{align-items:flex-start;flex-direction:column}.page-heading>.actions{width:100%}.page-heading>.actions .button{flex:1}.panel{padding:15px}.media-toolbar{align-items:stretch;flex-direction:column}.media-toolbar-left{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.media-toolbar input{grid-column:1/-1;width:100%}.media-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.media-card-body{padding:10px}.media-card-actions{flex-wrap:wrap}.media-card-actions .button{min-width:calc(50% - 4px)}}
@media(max-width:480px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.kpi{gap:9px;padding:12px}.kpi-icon{flex-basis:34px;width:34px;height:34px;font-size:16px}.kpi-value{font-size:19px}.media-grid,.row{grid-template-columns:1fr}.media-card-actions .button{flex:1}.login{padding:22px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{transition:none!important;scroll-behavior:auto!important}}
</style>

<style id="miaradi-gallery-single-navbar">
/* La navigation partagée remplace l'ancien menu latéral et la barre breadcrumb de la galerie. */
.app-shell{display:block!important;grid-template-columns:minmax(0,1fr)!important;width:100%!important;min-width:0!important}
.app-shell>.sidebar,.app-shell>.workspace>.topbar{display:none!important}
.app-shell>.workspace{display:block!important;width:100%!important;min-width:0!important}
</style>
</head>
<body>
<?php require_once __DIR__ . '/_navbar.php'; ?>
<section class="login-screen" id="login-screen"><div class="login"><div class="login-brand"><span class="brand-mark">✦</span> MIARADI <span style="font-weight:500;color:#91858a">ADMIN</span></div><h2>Connexion administrateur</h2><p>Accédez à votre bibliothèque de médias MIARADI.</p><form id="login-form"><label class="field">Adresse e-mail<input type="email" name="email" autocomplete="username" required maxlength="254"></label><label class="field">Mot de passe<input type="password" name="password" autocomplete="current-password" required maxlength="1024"></label><button class="button" type="submit">Se connecter</button><p class="notice" id="login-status" role="status"></p></form></div></section>
<div class="app-shell hidden" id="dashboard"><aside class="sidebar"><div class="side-brand"><span class="brand-mark">✦</span> MIARADI <span style="color:#9b95a1;font-size:10px;font-weight:600;letter-spacing:1px">ADMIN</span></div><div><div class="side-label">Espace de gestion</div><nav class="side-nav" aria-label="Navigation principale"><a href="index.php"><span class="nav-icon">▦</span> Tableau de bord</a><a href="index.php"><span class="nav-icon">⌑</span> Catalogue des circuits</a><a href="index.php"><span class="nav-icon">✉</span> Demandes de devis</a><a class="active" href="gallery.php"><span class="nav-icon">▧</span> Galerie médias</a><a href="about-background.php"><span class="nav-icon">▧</span> Fond de la page À propos</a></nav></div><div class="side-bottom">MIARADI-TRAVEL<br>Administration sécurisée</div></aside>
<div class="workspace"><header class="topbar"><div class="breadcrumb"><span>Administration</span><span>/</span><strong>Galerie médias</strong></div><div class="top-actions"><span class="hint">Bibliothèque multimédia</span><span class="top-avatar">M</span><button class="button secondary" id="logout" type="button">Déconnexion</button></div></header>
<main class="content"><div class="page-heading"><div><p class="eyebrow">Contenus visuels</p><h1>Galerie multimédia</h1><p>Organisez les photos et vidéos qui racontent Madagascar.</p></div><div class="actions"><button class="button secondary" id="add-photo" type="button">＋ Ajouter une photo</button><button class="button" id="add-video" type="button">＋ Ajouter une vidéo</button></div></div>
<div class="kpi-grid"><article class="kpi"><span class="kpi-icon">▧</span><div><div class="kpi-label">Total des médias</div><div class="kpi-value" id="kpi-total">0</div><div class="kpi-note">Photos et vidéos</div></div></article><article class="kpi"><span class="kpi-icon warm">▣</span><div><div class="kpi-label">Photos</div><div class="kpi-value" id="kpi-images">0</div><div class="kpi-note">Images de Madagascar</div></div></article><article class="kpi"><span class="kpi-icon purple">▷</span><div><div class="kpi-label">Vidéos</div><div class="kpi-value" id="kpi-videos">0</div><div class="kpi-note">Clips et découvertes</div></div></article><article class="kpi"><span class="kpi-icon green">✓</span><div><div class="kpi-label">Médias publiés</div><div class="kpi-value" id="kpi-published">0</div><div class="kpi-note" id="kpi-draft-note">0 brouillon(s)</div></div></article></div><p class="notice" id="notice" role="status"></p>
<section class="panel hidden" id="media-form-panel"><div class="panel-head"><div><h2 id="form-title">Ajouter un média</h2><p>JPG, PNG, WebP (10 Mo), vidéo MP4/WebM (100 Mo) ou lien YouTube/Vimeo.</p></div><button class="button secondary hidden" id="cancel-edit" type="button">Annuler la modification</button></div><form id="media-form" enctype="multipart/form-data">
<input type="hidden" name="id"><div class="row">
<label class="field">Type de média<select name="media_type" id="media-type"><option value="image">Photo</option><option value="video">Vidéo</option></select></label>
<label class="field">Source vidéo<select name="video-source" id="video-source"><option value="external">Lien YouTube / Vimeo</option><option value="upload">Fichier vidéo</option></select></label>
</div>
<label class="field">Circuit associé<select name="circuit_id" id="circuit-id"><option value="">Galerie générale — Madagascar</option></select><span class="hint">Choisissez un circuit pour afficher ce média sur sa fiche et dans la galerie générale. Laissez vide pour un média général.</span></label>
<label class="field">Région de Madagascar<select name="region" id="media-region"><option value="">Toutes les régions / galerie générale</option></select><span class="hint">La région permet d'alimenter automatiquement les panoramas régionaux de la page d'accueil.</span></label>
<div class="row"><label class="field">Titre français<input name="title_fr" required maxlength="200"></label><label class="field">Titre anglais<input name="title_en" maxlength="200"></label></div>
<div class="row"><label class="field">Description française<textarea name="description_fr" maxlength="10000"></textarea></label><label class="field">Description anglaise<textarea name="description_en" maxlength="10000"></textarea></label></div>
<label class="field" id="alt-field">Texte alternatif (accessibilité)<input name="alt_text" maxlength="250"></label>
<label class="field hidden" id="url-field">Lien YouTube ou Vimeo<input name="external_url" type="url" placeholder="https://youtu.be/..."></label>
<label class="field" id="file-field">Fichier média<input name="media" id="media-file" type="file" accept="image/jpeg,image/png,image/webp" required><span class="hint" id="file-hint">JPG, PNG ou WebP — 10 Mo maximum.</span></label>
<div class="row"><label class="field">Ordre d’affichage<input name="sort_order" type="number" value="0" min="-100000" max="100000" required></label><label class="field"><span><input name="is_published" type="checkbox"> Publier sur le site</span><span class="hint">Les brouillons restent visibles uniquement dans l’administration.</span></label></div>
<label class="field"><span><input name="is_hero" type="checkbox"> Utiliser comme image de fond du hero</span><span class="hint">Disponible uniquement pour les photos publiées. Vous pouvez sélectionner plusieurs images pour le diaporama d’accueil.</span></label>
<div class="actions"><button class="button" type="submit" id="save-button">Enregistrer le média</button></div><p class="notice" id="form-status" role="status"></p>
</form></section>
<section class="panel"><div class="panel-head"><div><h2>Bibliothèque de médias</h2><p>Prévisualisez, recherchez et gérez les ressources de votre site.</p></div></div><div class="media-toolbar"><div class="media-toolbar-left"><input id="media-search" type="search" placeholder="Rechercher un média…" aria-label="Rechercher un média"><select id="filter" aria-label="Filtrer les médias"><option value="all">Tous les médias</option><option value="image">Photos</option><option value="video">Vidéos</option><option value="draft">Brouillons</option><option value="published">Publiés</option></select></div><div class="media-toolbar-actions"><label class="select-all-label"><input type="checkbox" id="select-all-media"> <span>Tout sélectionner</span></label><button type="button" class="button danger" id="delete-selected" disabled>🗑 Supprimer la sélection (<span id="selected-count">0</span>)</button><button type="button" class="button secondary" id="open-trash">Corbeille <span id="trash-count">0</span></button><span class="hint" id="media-result-count">0 média</span></div></div><div class="media-summary"><span class="summary-chip">Photos <strong id="summary-images">0</strong></span><span class="summary-chip">Vidéos <strong id="summary-videos">0</strong></span><span class="summary-chip">Publiés <strong id="summary-published">0</strong></span></div><div class="media-grid" id="media-list"></div></section><div class="modal-backdrop hidden" id="trash-modal" role="dialog" aria-modal="true" aria-labelledby="trash-title"><section class="modal-card trash-modal-card"><div class="panel-head"><div><h2 id="trash-title">Corbeille des médias</h2><p>Les médias supprimés sont conservés ici jusqu’à leur suppression définitive.</p></div><button class="button secondary" type="button" id="close-trash">Fermer</button></div><p class="notice" id="trash-status" role="status"></p><div class="trash-list" id="trash-list"></div></section></div>
<style>.trash-modal-card{width:min(900px,100%)}.trash-list{display:grid;gap:10px}.trash-item{display:grid;grid-template-columns:110px minmax(0,1fr) auto;align-items:center;gap:13px;padding:10px;border:1px solid #ece8ef;border-radius:10px}.trash-item img,.trash-item video{display:block;width:110px;height:76px;object-fit:cover;border-radius:7px;background:#f3f1f5}.trash-item h3{margin:0 0 4px;font-size:12px}.trash-item p{margin:0;color:#85808d;font-size:10px}.trash-item-actions{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}.trash-item-actions .button{padding:8px 10px}.trash-empty{padding:28px;text-align:center;color:#8b8491;border:1px dashed #e4dfe9;border-radius:10px}@media(max-width:600px){.trash-item{grid-template-columns:76px minmax(0,1fr)}.trash-item img,.trash-item video{width:76px;height:66px}.trash-item-actions{grid-column:1/-1;justify-content:flex-start}.trash-item-actions .button{flex:1}}</style><div class="modal-backdrop hidden" id="source-image-modal" role="dialog" aria-modal="true" aria-labelledby="source-modal-title"><section class="modal-card"><div class="panel-head"><div><h2 id="source-modal-title">Modifier l’image du circuit</h2><p id="source-modal-description">Choisissez une image JPG, PNG ou WebP (10 Mo maximum).</p></div><button class="button secondary" type="button" id="source-modal-close">Fermer</button></div><form id="source-image-form" enctype="multipart/form-data"><input type="hidden" name="source_type"><input type="hidden" name="source_circuit_id"><input type="hidden" name="source_day_index"><input type="hidden" name="source_media_index"><label class="field">Nouvelle image<input type="file" name="media" id="source-image-file" accept="image/jpeg,image/png,image/webp" required><span class="hint">L’image actuelle reste en place si l’enregistrement échoue.</span></label><div class="source-preview-box"><img id="source-image-preview" alt="Aperçu de la nouvelle image" class="hidden"><p id="source-image-empty">L’aperçu de la nouvelle image apparaîtra ici.</p></div><div class="actions"><button class="button" type="submit" id="source-image-save">Enregistrer l’image</button><button class="button secondary" type="button" id="source-image-cancel">Annuler</button></div><p class="notice" id="source-image-status" role="status"></p></form></section></div>
<style>.modal-backdrop{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:18px;background:rgba(25,22,30,.48)}.modal-backdrop.hidden{display:none!important}.modal-card{width:min(520px,100%);max-height:calc(100vh - 36px);overflow:auto;padding:22px;border:1px solid var(--line);border-radius:14px;background:#fff;box-shadow:0 22px 70px #0003}.source-preview-box{display:grid;place-items:center;min-height:150px;margin:12px 0 18px;overflow:hidden;border:1px dashed #e5e0e8;border-radius:10px;background:#faf9fb;color:#8b8490;font-size:12px;text-align:center}.source-preview-box img{width:100%;max-height:260px;object-fit:contain}.source-preview-box img.hidden{display:none}@media(max-width:480px){.modal-card{padding:15px}.media-toolbar-actions{align-items:flex-start}.media-toolbar-actions .button{white-space:normal}}</style>
</main></div></div><script>
(() => {
const $=s=>document.querySelector(s); let csrf=''; let items=[]; let circuits=[]; let regions=[]; let trashItems=[]; const selectedMedia=new Set();
const api=path=>'../api/'+path;
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function notice(t){$('#notice').textContent=t||'';}
async function request(path,options={}){
 const headers={'Accept':'application/json',...(options.mutate?{'X-CSRF-Token':csrf}:{}),...(options.json?{'Content-Type':'application/json'}:{})};
 if(options.body instanceof FormData){
  return await new Promise((resolve,reject)=>{
   const xhr=new XMLHttpRequest();xhr.open(options.method||'POST',api(path),true);xhr.withCredentials=true;xhr.timeout=180000;
   Object.entries(headers).forEach(([key,value])=>xhr.setRequestHeader(key,value));
   const status=document.querySelector('#form-status');
   xhr.upload.addEventListener('progress',event=>{if(event.lengthComputable&&status){const percent=Math.min(100,Math.round(event.loaded/event.total*100));status.textContent=percent<100?'Envoi de la vidéo au serveur : '+percent+' %':'Transfert terminé (100 %). Traitement par le serveur…';}});
   xhr.addEventListener('load',()=>{let payload={};try{payload=JSON.parse(xhr.responseText||'{}');}catch(_){}if(xhr.status<200||xhr.status>=300){reject(new Error(payload.error?.message||('Le serveur a refusé le fichier (HTTP '+xhr.status+').')));return;}resolve(payload);});
   xhr.addEventListener('error',()=>reject(new Error('Erreur réseau pendant le transfert. Vérifiez la connexion puis réessayez.')));
   xhr.addEventListener('timeout',()=>reject(new Error('Le transfert ou le traitement dépasse 3 minutes. Vérifiez les limites PHP et les journaux du serveur.')));
   xhr.addEventListener('abort',()=>reject(new Error('Le transfert a été interrompu.')));
   xhr.send(options.body);
  });
 }
 const r=await fetch(api(path),{credentials:'same-origin',...options,headers});const p=await r.json().catch(()=>({}));if(!r.ok)throw new Error(p.error?.message||'Une erreur est survenue.');return p;
}
function show(session){csrf=session.csrfToken||'';$('#login-screen').classList.add('hidden');$('#dashboard').classList.remove('hidden');loadItems();}
async function session(){try{const r=await request('admin/session.php');if(r.data.authenticated)show(r.data);}catch(_){}}
$('#login-form').addEventListener('submit',async e=>{e.preventDefault();$('#login-status').textContent='Connexion…';const f=new FormData(e.currentTarget);try{const r=await request('admin/session.php',{method:'POST',json:true,body:JSON.stringify({email:f.get('email'),password:f.get('password')})});$('#login-status').textContent='';show(r.data);}catch(err){$('#login-status').textContent=err.message;}});
$('#logout').addEventListener('click',async()=>{try{await request('admin/session.php',{method:'POST',json:true,mutate:true,body:JSON.stringify({action:'logout'})});}catch(_){}location.reload();});
function updateSourceFields(){const type=$('#media-type').value, source=$('#video-source').value;const editing=Boolean($('#media-form').elements.id.value);$('#video-source').closest('.field')?.classList.toggle('hidden',type!=='video');$('#url-field').classList.toggle('hidden',type!=='video'||source!=='external');$('#file-field').classList.toggle('hidden',type==='video'&&source==='external');$('#alt-field').classList.toggle('hidden',type!=='image');const file=$('#media-file');file.accept=type==='image'?'image/jpeg,image/png,image/webp':'video/mp4,video/webm';file.required=!editing&&!(type==='video'&&source==='external');$('#file-hint').textContent=type==='image'?'JPG, PNG ou WebP — 10 Mo maximum.':'MP4 ou WebM — 100 Mo maximum.';$('#url-field').querySelector('input').required=type==='video'&&source==='external';}
$('#media-type').addEventListener('change',updateSourceFields);$('#video-source').addEventListener('change',updateSourceFields);
function resetForm(){const f=$('#media-form');f.reset();f.elements.id.value='';$('#form-title').textContent='Ajouter un média';$('#save-button').textContent='Enregistrer le média';$('#cancel-edit').classList.add('hidden');$('#form-status').textContent='';updateSourceFields();}
$('#cancel-edit').addEventListener('click',()=>{resetForm();$('#media-form-panel').classList.add('hidden');});
function startNewMedia(type){resetForm();$('#media-form-panel').classList.remove('hidden');$('#media-type').value=type;$('#video-source').value='external';updateSourceFields();$('#media-form').scrollIntoView({behavior:'smooth',block:'start'});(type==='video'?$('#url-field input'):$('#media-file')).focus({preventScroll:true});}
$('#add-photo').addEventListener('click',()=>startNewMedia('image'));
$('#add-video').addEventListener('click',()=>startNewMedia('video'));
function mediaSrc(value){let path=String(value||'').trim();if(!path)return '';if(/^https?:\/\//i.test(path)||path.startsWith('//'))return path;if(path.startsWith('backend/public/'))path=path.slice('backend/public/'.length);if(path.startsWith('/'))return path;return '../'+path;}
function render(){const filter=$('#filter').value;const query=($('#media-search')?.value||'').trim().toLocaleLowerCase('fr');const visible=items.filter(i=>{const matchesFilter=filter==='all'||(filter==='draft'?!i.is_published:filter==='published'?i.is_published:i.media_type===filter);const text=[i.title_fr,i.title_en,i.description_fr,i.description_en,i.circuit_title_fr,i.region,i.source_type].filter(Boolean).join(' ').toLocaleLowerCase('fr');return matchesFilter&&(!query||text.includes(query));});const images=items.filter(i=>i.media_type==='image').length;const videos=items.filter(i=>i.media_type==='video').length;const published=items.filter(i=>Boolean(i.is_published)).length;[['kpi-total',items.length],['kpi-images',images],['kpi-videos',videos],['kpi-published',published],['kpi-draft-note',items.length-published+' brouillon(s)'],['summary-images',images],['summary-videos',videos],['summary-published',published],['media-result-count',visible.length+(visible.length===1?' média':' médias')]].forEach(([id,value])=>{const node=document.getElementById(id);if(node)node.textContent=value;});$('#media-list').innerHTML=visible.map(i=>{const preview=i.thumbnail_path||i.file_path;const src=mediaSrc(preview);const isVideo=i.media_type==='video';const managed=i.is_managed!==false;const actions=managed?'<label class="media-select-label"><input class="media-select" type="checkbox" data-select-media="'+esc(i.id)+'" aria-label="Sélectionner '+esc(i.title_fr||'ce média')+'" '+(selectedMedia.has(String(i.id))?'checked':'')+'></label><button class="button secondary" data-edit="'+esc(i.id)+'">Modifier</button><button class="button secondary" data-toggle="'+esc(i.id)+'">'+(i.is_published?'Masquer':'Publier')+'</button><button class="button secondary" data-delete="'+esc(i.id)+'" aria-label="Mettre à la corbeille" title="Mettre à la corbeille">🗑 Supprimer</button>':'<button class="button secondary" data-edit-source="'+esc(i.id)+'">Modifier l’image du circuit</button>';const previewMarkup=src?(isVideo?'<video class="preview" controls preload="metadata" playsinline src="'+esc(src)+'" aria-label="'+esc(i.title_fr||'Vidéo')+'"></video>':'<img class="preview" loading="lazy" src="'+esc(src)+'" alt="'+esc(i.alt_text||i.title_fr||'')+'">'):'<div class="preview-placeholder">'+(isVideo?'▷':'▧')+'</div>';return '<article class="media-card"><div class="preview-wrap">'+previewMarkup+'<span class="media-type-badge">'+(isVideo?'▶ Vidéo':'▧ Photo')+'</span><span class="publish-badge '+(i.is_published?'':'draft')+'">'+(i.is_published?'Publié':'Brouillon')+'</span></div><div class="media-card-body"><h3 title="'+esc(i.title_fr)+'">'+esc(i.title_fr)+'</h3><p class="subtitle">'+esc(i.title_en||i.description_fr||'Aucune description')+'</p><div class="media-meta"><span class="pill">'+esc(i.circuit_title_fr||'Galerie générale')+'</span><span class="pill">'+esc(i.source_type||'Fichier')+'</span></div><div class="media-card-actions">'+actions+'</div></div></article>';}).join('')||'<div class="empty-state"><strong>'+(items.length?'Aucun résultat':'Votre galerie est vide')+'</strong>'+(items.length?'Essayez un autre filtre ou une autre recherche.':'Ajoutez votre première photo ou vidéo de Madagascar.')+'</div>';$('#media-list').querySelectorAll('[data-edit]').forEach(b=>b.addEventListener('click',()=>edit(b.dataset.edit)));$('#media-list').querySelectorAll('[data-edit-source]').forEach(b=>b.addEventListener('click',()=>editSource(b.dataset.editSource)));$('#media-list').querySelectorAll('[data-toggle]').forEach(b=>b.addEventListener('click',()=>toggle(b.dataset.toggle)));$('#media-list').querySelectorAll('[data-delete]').forEach(b=>b.addEventListener('click',()=>remove(b.dataset.delete)));$('#media-list').querySelectorAll('[data-select-media]').forEach(b=>b.addEventListener('change',()=>{if(b.checked)selectedMedia.add(String(b.dataset.selectMedia));else selectedMedia.delete(String(b.dataset.selectMedia));updateSelectionUi();}));updateSelectionUi(visible);}
function updateSelectionUi(visibleItems){const managedVisible=(visibleItems||items).filter(i=>i.is_managed!==false);const selectable=managedVisible.map(i=>String(i.id));for(const id of [...selectedMedia])if(!items.some(i=>String(i.id)===id&&i.is_managed!==false))selectedMedia.delete(id);const count=selectedMedia.size;$('#selected-count').textContent=count;$('#delete-selected').disabled=count===0;const selectAll=$('#select-all-media');if(selectAll){selectAll.checked=selectable.length>0&&selectable.every(id=>selectedMedia.has(id));selectAll.indeterminate=selectable.some(id=>selectedMedia.has(id))&&!selectAll.checked;}}
async function removeSelected(){const ids=[...selectedMedia].filter(id=>items.some(i=>String(i.id)===id&&i.is_managed!==false));if(!ids.length)return;if(!confirm('Mettre '+ids.length+' média(s) dans la corbeille ? Vous pourrez les restaurer ensuite.'))return;const button=$('#delete-selected');button.disabled=true;let deleted=0;try{for(const id of ids){await request('admin/gallery.php?id='+encodeURIComponent(id),{method:'DELETE',mutate:true});deleted++;selectedMedia.delete(id);}notice(deleted+' média(s) déplacé(s) dans la corbeille.');await loadItems();await refreshTrashCount();}catch(e){notice('Suppression interrompue après '+deleted+' élément(s) : '+e.message);await loadItems();}finally{updateSelectionUi();}}
$('#select-all-media').addEventListener('change',()=>{const filter=$('#filter').value;const query=($('#media-search')?.value||'').trim().toLocaleLowerCase('fr');items.filter(i=>i.is_managed!==false).filter(i=>{const mf=filter==='all'||(filter==='draft'?!i.is_published:filter==='published'?i.is_published:i.media_type===filter);const text=[i.title_fr,i.title_en,i.description_fr,i.description_en,i.circuit_title_fr,i.region,i.source_type].filter(Boolean).join(' ').toLocaleLowerCase('fr');return mf&&(!query||text.includes(query));}).forEach(i=>{$('#select-all-media').checked?selectedMedia.add(String(i.id)):selectedMedia.delete(String(i.id));});render();});
$('#delete-selected').addEventListener('click',removeSelected);
function renderCircuitOptions(){const select=$('#circuit-id');const current=select.value;select.innerHTML='<option value="">Galerie générale — Madagascar</option>'+circuits.map(c=>'<option value="'+c.id+'">'+esc(c.title_fr||c.slug)+(c.is_published?'':' (brouillon)')+'</option>').join('');select.value=current;}
function renderRegionOptions(){const select=$('#media-region');const current=select.value;select.innerHTML='<option value="">Toutes les régions / galerie générale</option>'+regions.map(r=>'<option value="'+esc(r.option_value)+'">'+esc(r.option_label)+'</option>').join('');select.value=current;}
async function loadItems(){try{const r=await request('admin/gallery.php');items=r.data;circuits=r.circuits||[];regions=r.regions||[];renderCircuitOptions();renderRegionOptions();render();await refreshTrashCount();}catch(e){notice(e.message);}}
function mediaPreviewPath(item){let value=String(item.thumbnail_path||item.file_path||'');if(/^https?:\/\//i.test(value)||value.startsWith('//'))return value;if(value.startsWith('backend/public/'))value=value.slice('backend/public/'.length);return value.startsWith('/')?value:'../'+value;}
async function refreshTrashCount(){try{const r=await request('admin/gallery.php?view=trash');trashItems=r.data||[];const node=$('#trash-count');if(node)node.textContent=trashItems.length;}catch(e){/* La galerie principale reste utilisable si la corbeille n'est pas disponible. */}}
function renderTrash(){const list=$('#trash-list');if(!trashItems.length){list.innerHTML='<div class="trash-empty">La corbeille est vide.</div>';return;}list.innerHTML=trashItems.map(item=>{const src=mediaPreviewPath(item);const media=item.media_type==='video'?'<video controls preload="metadata" src="'+esc(src)+'"></video>':(src?'<img loading="lazy" src="'+esc(src)+'" alt="">':'<div class="trash-empty">Aperçu indisponible</div>');const date=item.deleted_at?new Date(String(item.deleted_at).replace(' ','T')+(String(item.deleted_at).includes('Z')?'':'Z')).toLocaleString('fr-FR'):'Date inconnue';return '<article class="trash-item">'+media+'<div><h3>'+esc(item.title_fr||'Média sans titre')+'</h3><p>'+esc(item.media_type==='video'?'Vidéo':'Photo')+' · supprimé le '+esc(date)+'</p><p>'+esc(item.circuit_title_fr||'Galerie générale')+'</p></div><div class="trash-item-actions"><button class="button secondary" type="button" data-restore="'+esc(item.trash_id)+'">Restaurer</button><button class="button danger" type="button" data-purge="'+esc(item.trash_id)+'">Supprimer définitivement</button></div></article>';}).join('');list.querySelectorAll('[data-restore]').forEach(b=>b.addEventListener('click',()=>trashAction('restore',b.dataset.restore)));list.querySelectorAll('[data-purge]').forEach(b=>b.addEventListener('click',()=>trashAction('purge',b.dataset.purge)));}
async function openTrash(){await refreshTrashCount();renderTrash();$('#trash-modal').classList.remove('hidden');}
async function trashAction(action,id){const item=trashItems.find(x=>String(x.trash_id)===String(id));if(!item)return;if(action==='purge'&&!confirm('Supprimer définitivement « '+(item.title_fr||'ce média')+' » ? Cette action est irréversible.'))return;const status=$('#trash-status');status.textContent=action==='restore'?'Restauration…':'Suppression définitive…';try{await request('admin/gallery.php',{method:'POST',json:true,mutate:true,body:JSON.stringify({action,trash_id:Number(id)})});status.textContent=action==='restore'?'Média restauré.':'Média supprimé définitivement.';await refreshTrashCount();renderTrash();if(action==='restore')await loadItems();}catch(e){status.textContent=e.message||'Opération impossible.';}}
$('#open-trash').addEventListener('click',openTrash);$('#close-trash').addEventListener('click',()=>$('#trash-modal').classList.add('hidden'));$('#trash-modal').addEventListener('click',e=>{if(e.target===$('#trash-modal'))$('#trash-modal').classList.add('hidden');});
function edit(id){const item=items.find(i=>String(i.id)===String(id)&&i.is_managed!==false);if(!item)return;$('#media-form-panel').classList.remove('hidden');const f=$('#media-form');f.reset();f.elements.id.value=item.id;f.elements.media_type.value=item.media_type;$('#video-source').value=item.source_type==='upload'?'upload':'external';for(const k of ['title_fr','title_en','description_fr','description_en','alt_text','sort_order'])f.elements[k].value=item[k]??(k==='sort_order'?0:'');f.elements.circuit_id.value=item.circuit_id??'';f.elements.region.value=item.region??'';f.elements.external_url.value=item.external_url||'';f.elements.is_published.checked=item.is_published;f.elements.is_hero.checked=Boolean(item.is_hero);$('#form-title').textContent='Modifier le média';$('#save-button').textContent='Enregistrer les modifications';$('#cancel-edit').classList.remove('hidden');$('#form-status').textContent='';updateSourceFields();$('#media-file').required=false;$('#media-form').scrollIntoView({behavior:'smooth',block:'start'});}
let sourceEditItem=null;function closeSourceModal(){sourceEditItem=null;$('#source-image-form').reset();$('#source-image-modal').classList.add('hidden');$('#source-image-preview').classList.add('hidden');$('#source-image-preview').removeAttribute('src');$('#source-image-empty').classList.remove('hidden');$('#source-image-status').textContent='';}
function editSource(id){const item=items.find(x=>String(x.id)===String(id)&&x.is_managed===false);if(!item)return;sourceEditItem=item;const f=$('#source-image-form');f.reset();f.elements.source_type.value=item.source_type;f.elements.source_circuit_id.value=item.source_circuit_id||item.circuit_id;f.elements.source_day_index.value=item.source_day_index??'';f.elements.source_media_index.value=item.source_media_index??'';$('#source-modal-title').textContent='Modifier l’image du circuit';$('#source-modal-description').textContent=(item.title_fr||'Image du circuit')+' — JPG, PNG ou WebP, 10 Mo maximum.';$('#source-image-modal').classList.remove('hidden');$('#source-image-file').focus();}
$('#source-modal-close').addEventListener('click',closeSourceModal);$('#source-image-cancel').addEventListener('click',closeSourceModal);$('#source-image-modal').addEventListener('click',e=>{if(e.target===$('#source-image-modal'))closeSourceModal();});$('#source-image-file').addEventListener('change',()=>{const file=$('#source-image-file').files[0];if(!file){$('#source-image-preview').classList.add('hidden');$('#source-image-empty').classList.remove('hidden');return;}if(!['image/jpeg','image/png','image/webp'].includes(file.type)||file.size>10*1024*1024){$('#source-image-status').textContent='Choisissez une image JPG, PNG ou WebP de 10 Mo maximum.';$('#source-image-file').value='';return;}$('#source-image-status').textContent='';const preview=$('#source-image-preview');preview.src=URL.createObjectURL(file);preview.classList.remove('hidden');$('#source-image-empty').classList.add('hidden');});
$('#source-image-form').addEventListener('submit',async e=>{e.preventDefault();const file=$('#source-image-file').files[0];if(!sourceEditItem||!file){$('#source-image-status').textContent='Choisissez une image avant de continuer.';return;}const button=$('#source-image-save');button.disabled=true;$('#source-image-status').textContent='Envoi et enregistrement…';try{const form=new FormData(e.currentTarget);await request('admin/gallery.php',{method:'PATCH',mutate:true,body:form});closeSourceModal();notice('Image du circuit mise à jour. La galerie et la fiche publique utilisent maintenant la nouvelle source.');await loadItems();}catch(err){$('#source-image-status').textContent=err.message||'Impossible d’enregistrer cette image.';}finally{button.disabled=false;}});
async function toggle(id){const i=items.find(x=>String(x.id)===String(id)&&x.is_managed!==false);if(!i)return;const body={id,media_type:i.media_type,circuit_id:i.circuit_id,region:i.region||null,title_fr:i.title_fr,title_en:i.title_en,description_fr:i.description_fr,description_en:i.description_en,alt_text:i.alt_text,sort_order:i.sort_order,is_published:!i.is_published,is_hero:Boolean(i.is_hero)};if(i.media_type==='video')body.external_url=i.external_url;try{await request('admin/gallery.php',{method:'PATCH',json:true,mutate:true,body:JSON.stringify(body)});notice('Publication mise à jour.');await loadItems();}catch(e){notice(e.message);}}
async function remove(id){const item=items.find(x=>String(x.id)===String(id)&&x.is_managed!==false);if(!item)return;if(!confirm('Déplacer ce média dans la corbeille ?'))return;try{await request('admin/gallery.php?id='+encodeURIComponent(id),{method:'DELETE',mutate:true});notice('Média déplacé dans la corbeille.');await loadItems();await refreshTrashCount();}catch(e){notice(e.message);}}
$('#filter').addEventListener('change',render);$('#media-search').addEventListener('input',render);
$('#media-form').addEventListener('submit',async e=>{e.preventDefault();const f=e.currentTarget;const id=f.elements.id.value;const type=f.elements.media_type.value;const source=$('#video-source').value;const status=$('#form-status');status.textContent='Préparation de l’enregistrement…';$('#save-button').disabled=true;try{let result;if(!id&&!(type==='video'&&source==='external')){const data=new FormData(f);data.delete('video-source');data.set('media_type',type);data.set('circuit_id',f.elements.circuit_id.value);data.set('is_published',f.elements.is_published.checked?'1':'0');data.set('is_hero',f.elements.is_hero.checked?'1':'0');result=await request('admin/gallery.php',{method:'POST',mutate:true,body:data});}else{const body={media_type:type,circuit_id:f.elements.circuit_id.value||null,region:f.elements.region.value||null,title_fr:f.elements.title_fr.value.trim(),title_en:f.elements.title_en.value.trim()||null,description_fr:f.elements.description_fr.value.trim()||null,description_en:f.elements.description_en.value.trim()||null,alt_text:f.elements.alt_text.value.trim()||null,sort_order:Number(f.elements.sort_order.value||0),is_published:f.elements.is_published.checked,is_hero:f.elements.is_hero.checked};if(id)body.id=Number(id);if(type==='video'&&source==='external')body.external_url=f.elements.external_url.value.trim();else if(!id){status.textContent='Choisissez un fichier média ou un lien vidéo.';return;}result=await request('admin/gallery.php',{method:id?'PATCH':'POST',json:true,mutate:true,body:JSON.stringify(body)});}status.textContent='';notice('Média enregistré.');resetForm();$('#media-form-panel').classList.add('hidden');await loadItems();}catch(err){status.textContent=err.message;}finally{$('#save-button').disabled=false;}});
updateSourceFields();session();
})();
</script>
<style id="miaradi-remove-empty-gallery-kpi-space">
@media (max-width: 480px) {
  .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)) !important; gap:8px !important; }
  .kpi-grid > .kpi {
    position:relative !important;
    display:block !important;
    min-height:0 !important;
    height:auto !important;
    padding:10px 9px 11px !important;
  }
  .kpi-grid > .kpi > .kpi-icon,
  .kpi-grid > .kpi > .kpi-mark {
    position:absolute !important;
    top:9px !important;
    right:9px !important;
    left:auto !important;
    width:25px !important;
    height:25px !important;
    min-width:25px !important;
    margin:0 !important;
    font-size:13px !important;
  }
  .kpi-grid > .kpi > div { padding:0 !important; margin:0 !important; }
  .kpi-grid > .kpi .kpi-label { margin:0 30px 3px 0 !important; line-height:1.25 !important; }
  .kpi-grid > .kpi .kpi-value { margin:2px 0 3px !important; line-height:1.1 !important; }
  .kpi-grid > .kpi .kpi-note { margin:0 !important; line-height:1.3 !important; }
}
</style>

<style id="miaradi-admin-identical-button-css">
/* Une seule apparence pour tous les boutons de l'administration, y compris les onglets et actions secondaires. */
#dashboard button,
#dashboard .button,
#dashboard .btn,
#dashboard .upload-button,
#dashboard input[type="button"],
#dashboard input[type="submit"],
#dashboard input[type="reset"],
#dashboard [role="button"],
button.admin-button,
.button.admin-button {
  box-sizing: border-box;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 40px;
  padding: 10px 15px;
  border: 1px solid #922d20 !important;
  border-radius: 6px;
  background: #922d20 !important;
  color: #fff !important;
  font: inherit;
  font-weight: 650;
  line-height: 1.25;
  text-decoration: none;
  box-shadow: none;
  cursor: pointer;
  transition: background-color .16s ease, border-color .16s ease, color .16s ease, box-shadow .16s ease !important;
}
/* Tous les boutons partagent exactement le même état hover : aucun texte sombre sur fond foncé. */
#dashboard button:not(:disabled):hover,
#dashboard .button:not(:disabled):hover,
#dashboard .btn:not(:disabled):hover,
#dashboard .upload-button:not(:disabled):hover,
#dashboard input[type="button"]:not(:disabled):hover,
#dashboard input[type="submit"]:not(:disabled):hover,
#dashboard input[type="reset"]:not(:disabled):hover,
#dashboard [role="button"]:not([aria-disabled="true"]):hover,
button.admin-button:not(:disabled):hover,
.button.admin-button:not(:disabled):hover {
  background: #762319 !important;
  border-color: #762319 !important;
  color: #fff !important;
  box-shadow: 0 3px 9px rgba(118, 35, 25, .16) !important;
  transform: none !important;
}
/* Les onglets restent fonctionnels mais utilisent la même apparence de bouton. */
#dashboard .tabs button,
#dashboard .quote-filter-tabs button,
#dashboard [role="tab"] {
  border: 1px solid #922d20 !important;
  border-radius: 6px !important;
  background: #922d20 !important;
  color: #fff !important;
  box-shadow: none !important;
}
#dashboard .tabs button.active,
#dashboard .quote-filter-tabs button.active,
#dashboard [role="tab"][aria-selected="true"] {
  background: #762319 !important;
  border-color: #762319 !important;
  color: #fff !important;
}
#dashboard button:disabled,
#dashboard .button:disabled,
#dashboard .btn:disabled,
#dashboard .upload-button:disabled,
#dashboard input[type="button"]:disabled,
#dashboard input[type="submit"]:disabled,
#dashboard input[type="reset"]:disabled {
  opacity: .55;
  cursor: not-allowed !important;
  box-shadow: none !important;
  transform: none !important;
}
#dashboard button:focus-visible,
#dashboard .button:focus-visible,
#dashboard .btn:focus-visible,
#dashboard .upload-button:focus-visible,
#dashboard input[type="button"]:focus-visible,
#dashboard input[type="submit"]:focus-visible,
#dashboard input[type="reset"]:focus-visible,
#dashboard [role="button"]:focus-visible {
  outline: 3px solid rgba(146, 45, 32, .3) !important;
  outline-offset: 2px !important;
}
@media (prefers-reduced-motion: reduce) {
  #dashboard button, #dashboard .button, #dashboard .btn, #dashboard .upload-button,
  #dashboard input[type="button"], #dashboard input[type="submit"], #dashboard input[type="reset"],
  #dashboard [role="button"] { transition: none !important; }
}
</style>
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


<style id="miaradi-compact-mobile-kpis">
@media screen and (max-width: 480px) {
  .kpi-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 8px !important;
  }
  .kpi {
    min-height: 104px !important;
    height: auto !important;
    padding: 9px 10px !important;
    border-radius: 10px !important;
    gap: 5px !important;
  }
  .kpi-mark, .kpi-icon {
    width: 25px !important;
    height: 25px !important;
    flex-basis: 25px !important;
    margin-bottom: 4px !important;
  }
  .kpi-label { font-size: 10px !important; line-height: 1.25 !important; }
  .kpi-value { font-size: 21px !important; line-height: 1.1 !important; margin-bottom: 2px !important; }
  .kpi-note { font-size: 9px !important; line-height: 1.3 !important; }
}
</style>



<style id="miaradi-gallery-unified-button-states">
/* États homogènes pour tous les boutons de cette page, malgré les anciens styles globaux. */
button, .button, .btn {
  -webkit-tap-highlight-color: transparent;
  transition: color .16s ease, background-color .16s ease, border-color .16s ease,
              box-shadow .16s ease, transform .16s ease !important;
}
button:not(:disabled):not(.secondary):not(.soft):hover,
.button:not(:disabled):not(.secondary):not(.soft):hover,
.btn:not(:disabled):not(.secondary):not(.soft):hover {
  color: #fff !important;
  background: #762319 !important;
  border-color: #762319 !important;
  box-shadow: 0 3px 9px rgba(118, 35, 25, .16) !important;
}
button.secondary:not(:disabled):hover,
.button.secondary:not(:disabled):hover,
.btn.secondary:not(:disabled):hover,
.btn.soft:not(:disabled):hover,
.secondary:not(:disabled):hover {
  color: #762319 !important;
  background: #fff7f5 !important;
  border-color: #d9a59d !important;
  box-shadow: 0 3px 9px rgba(118, 35, 25, .08) !important;
}
button.danger:not(:disabled):hover,
.button.danger:not(:disabled):hover,
.btn.danger:not(:disabled):hover {
  color: #fff !important;
  background: #762319 !important;
  border-color: #762319 !important;
}
button:disabled, .button:disabled, .btn:disabled {
  cursor: not-allowed !important;
  box-shadow: none !important;
  transform: none !important;
}
button:focus-visible, .button:focus-visible, .btn:focus-visible {
  outline: 3px solid rgba(146, 45, 32, .3) !important;
  outline-offset: 2px !important;
}
@media (prefers-reduced-motion: reduce) {
  button, .button, .btn { transition: none !important; }
}
</style>
