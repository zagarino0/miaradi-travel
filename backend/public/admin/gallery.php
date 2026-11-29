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
.media-toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:15px}.media-toolbar-left{display:flex;align-items:center;gap:9px;flex-wrap:wrap}.media-toolbar input,.media-toolbar select{height:38px;padding:0 11px;border:1px solid #e9e6ee;border-radius:8px;background:#fff;color:#5e5866;font-size:11px;outline:none}.media-toolbar input{width:min(280px,100%)}.media-toolbar input:focus,.media-toolbar select:focus{border-color:#9c91e7}.media-summary{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:17px}.summary-chip{padding:6px 9px;border:1px solid #eeeaf2;border-radius:7px;background:#faf9fc;color:#716b7b;font-size:10px}.summary-chip strong{margin-left:4px;color:#393441}
.media-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.media-card{min-width:0;overflow:hidden;border:1px solid #ece9f0;border-radius:12px;background:#fff;transition:transform .18s,box-shadow .18s,border-color .18s}.media-card:hover{transform:translateY(-3px);border-color:#e2dced;box-shadow:0 10px 22px rgba(37,29,48,.07)}.preview-wrap{position:relative;overflow:hidden;background:#f0eef4;aspect-ratio:16/10}.preview{display:block;width:100%;height:100%;object-fit:cover;transition:transform .3s}.media-card:hover .preview{transform:scale(1.025)}.preview-placeholder{display:grid;place-items:center;width:100%;height:100%;background:linear-gradient(135deg,#f7f3ee,#e8f2fa);color:#7e96aa;font-size:30px}.media-type-badge{position:absolute;top:10px;left:10px;padding:5px 8px;border-radius:6px;background:#fffe;color:#393441;font-size:9px;font-weight:800;box-shadow:0 2px 8px #1e243015}.publish-badge{position:absolute;right:10px;top:10px;padding:5px 8px;border-radius:6px;background:#e9f8ef;color:#228558;font-size:9px;font-weight:800}.publish-badge.draft{background:#fff1dc;color:#9a6b18}.media-card-body{padding:13px}.media-card h3{margin:0 0 4px;overflow:hidden;color:#302b38;font-size:13px;font-weight:800;text-overflow:ellipsis;white-space:nowrap}.media-card .subtitle{min-height:16px;margin:0 0 12px;overflow:hidden;color:#96909d;font-size:10px;text-overflow:ellipsis;white-space:nowrap}.media-meta{display:flex;align-items:center;gap:5px;flex-wrap:wrap;margin-bottom:13px}.pill{display:inline-flex;align-items:center;max-width:100%;overflow:hidden;padding:4px 7px;border-radius:6px;background:#f5f3f8;color:#777181;font-size:9px;text-overflow:ellipsis;white-space:nowrap}.media-card-actions{display:flex;gap:6px;padding-top:11px;border-top:1px solid #f0edf3}.media-card-actions .button{flex:1;padding:8px 7px;font-size:10px}.empty-state{grid-column:1/-1;padding:45px 16px;border:1px dashed #e3deea;border-radius:12px;color:#96909d;text-align:center;font-size:11px}.empty-state strong{display:block;margin-bottom:5px;color:#494353;font-size:13px}
.login-screen{display:grid;place-items:center;min-height:100vh;padding:24px;background:radial-gradient(ellipse at 10% 10%,#e5f4ff 0,transparent 38%),radial-gradient(ellipse at 90% 85%,#f9e8e2 0,transparent 40%),#f6f8fc}.login{width:min(460px,100%);padding:30px;border:1px solid #e9e6ef;border-radius:16px;background:#fff;box-shadow:0 20px 55px #2b24320c}.login-brand{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:24px;color:var(--red);font-size:18px;font-weight:850}.login h2{margin:0;text-align:center;font-size:23px;letter-spacing:-.7px}.login>p{margin:9px 0 20px;text-align:center;color:#89838f;font-size:12px}.login .button{width:100%;margin-top:7px;padding:12px}
@media(max-width:1200px){.app-shell{grid-template-columns:205px minmax(0,1fr)}.content{padding:24px 22px}.topbar{padding:0 22px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.media-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.app-shell{grid-template-columns:1fr}.sidebar{position:relative;height:auto;min-height:0;padding:12px;gap:12px;border-right:0;border-bottom:1px solid #edf0f5}.side-brand{padding:4px 8px 12px}.side-label,.side-bottom{display:none}.side-nav{display:flex;gap:5px;overflow-x:auto}.side-nav a{flex-shrink:0;padding:9px 11px}.topbar{height:54px;padding:0 15px}.content{padding:20px 14px 35px}.page-heading{align-items:flex-start;flex-direction:column}.page-heading>.actions{width:100%}.page-heading>.actions .button{flex:1}.panel{padding:15px}.media-toolbar{align-items:stretch;flex-direction:column}.media-toolbar-left{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.media-toolbar input{grid-column:1/-1;width:100%}.media-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.media-card-body{padding:10px}.media-card-actions{flex-wrap:wrap}.media-card-actions .button{min-width:calc(50% - 4px)}}
@media(max-width:480px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.kpi{gap:9px;padding:12px}.kpi-icon{flex-basis:34px;width:34px;height:34px;font-size:16px}.kpi-value{font-size:19px}.media-grid,.row{grid-template-columns:1fr}.media-card-actions .button{flex:1}.login{padding:22px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{transition:none!important;scroll-behavior:auto!important}}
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
<body><aside class="miaradi-global-rail" id="miaradi-global-rail" aria-label="Navigation administration">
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
<section class="login-screen" id="login-screen"><div class="login"><div class="login-brand"><span class="brand-mark">✦</span> MIARADI <span style="font-weight:500;color:#91858a">ADMIN</span></div><h2>Connexion administrateur</h2><p>Accédez à votre bibliothèque de médias MIARADI.</p><form id="login-form"><label class="field">Adresse e-mail<input type="email" name="email" autocomplete="username" required maxlength="254"></label><label class="field">Mot de passe<input type="password" name="password" autocomplete="current-password" required maxlength="1024"></label><button class="button" type="submit">Se connecter</button><p class="notice" id="login-status" role="status"></p></form></div></section>
<div class="app-shell hidden" id="dashboard"><aside class="sidebar"><div class="side-brand"><span class="brand-mark">✦</span> MIARADI <span style="color:#9b95a1;font-size:10px;font-weight:600;letter-spacing:1px">ADMIN</span></div><div><div class="side-label">Espace de gestion</div><nav class="side-nav" aria-label="Navigation principale"><a href="index.php"><span class="nav-icon">▦</span> Tableau de bord</a><a href="index.php"><span class="nav-icon">⌑</span> Catalogue des circuits</a><a href="index.php"><span class="nav-icon">✉</span> Demandes de devis</a><a class="active" href="gallery.php"><span class="nav-icon">▧</span> Galerie médias</a></nav></div><div class="side-bottom">MIARADI-TRAVEL<br>Administration sécurisée</div></aside>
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
<section class="panel"><div class="panel-head"><div><h2>Bibliothèque de médias</h2><p>Prévisualisez, recherchez et gérez les ressources de votre site.</p></div></div><div class="media-toolbar"><div class="media-toolbar-left"><input id="media-search" type="search" placeholder="Rechercher un média…" aria-label="Rechercher un média"><select id="filter" aria-label="Filtrer les médias"><option value="all">Tous les médias</option><option value="image">Photos</option><option value="video">Vidéos</option><option value="draft">Brouillons</option><option value="published">Publiés</option></select></div><span class="hint" id="media-result-count">0 média</span></div><div class="media-summary"><span class="summary-chip">Photos <strong id="summary-images">0</strong></span><span class="summary-chip">Vidéos <strong id="summary-videos">0</strong></span><span class="summary-chip">Publiés <strong id="summary-published">0</strong></span></div><div class="media-grid" id="media-list"></div></section></main></div></div><script>
(() => {
const $=s=>document.querySelector(s); let csrf=''; let items=[]; let circuits=[]; let regions=[];
const api=path=>'../api/'+path;
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function notice(t){$('#notice').textContent=t||'';}
async function request(path,options={}){const headers={'Accept':'application/json',...(options.mutate?{'X-CSRF-Token':csrf}:{}),...(options.json?{'Content-Type':'application/json'}:{})};const r=await fetch(api(path),{credentials:'same-origin',...options,headers});const p=await r.json().catch(()=>({}));if(!r.ok)throw new Error(p.error?.message||'Une erreur est survenue.');return p;}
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
function render(){const filter=$('#filter').value;const query=($('#media-search')?.value||'').trim().toLocaleLowerCase('fr');const visible=items.filter(i=>{const matchesFilter=filter==='all'||(filter==='draft'?!i.is_published:filter==='published'?i.is_published:i.media_type===filter);const text=[i.title_fr,i.title_en,i.description_fr,i.description_en,i.circuit_title_fr,i.region,i.source_type].filter(Boolean).join(' ').toLocaleLowerCase('fr');return matchesFilter&&(!query||text.includes(query));});const images=items.filter(i=>i.media_type==='image').length;const videos=items.filter(i=>i.media_type==='video').length;const published=items.filter(i=>Boolean(i.is_published)).length;[['kpi-total',items.length],['kpi-images',images],['kpi-videos',videos],['kpi-published',published],['kpi-draft-note',items.length-published+' brouillon(s)'],['summary-images',images],['summary-videos',videos],['summary-published',published],['media-result-count',visible.length+(visible.length===1?' média':' médias')]].forEach(([id,value])=>{const node=document.getElementById(id);if(node)node.textContent=value;});$('#media-list').innerHTML=visible.map(i=>{const preview=i.thumbnail_path||i.file_path;const src=preview?(preview.startsWith('http')||preview.startsWith('/')?preview:'../'+preview):'';const isVideo=i.media_type==='video';return '<article class="media-card"><div class="preview-wrap">'+(src?'<img class="preview" loading="lazy" src="'+esc(src)+'" alt="'+esc(i.alt_text||i.title_fr||'')+'">':'<div class="preview-placeholder">'+(isVideo?'▷':'▧')+'</div>')+'<span class="media-type-badge">'+(isVideo?'▶ Vidéo':'▧ Photo')+'</span><span class="publish-badge '+(i.is_published?'':'draft')+'">'+(i.is_published?'Publié':'Brouillon')+'</span></div><div class="media-card-body"><h3 title="'+esc(i.title_fr)+'">'+esc(i.title_fr)+'</h3><p class="subtitle">'+esc(i.title_en||i.description_fr||'Aucune description')+'</p><div class="media-meta"><span class="pill">'+esc(i.circuit_title_fr||'Galerie générale')+'</span><span class="pill">'+esc(i.source_type||'Fichier')+'</span></div><div class="media-card-actions"><button class="button secondary" data-edit="'+i.id+'">Modifier</button><button class="button secondary" data-toggle="'+i.id+'">'+(i.is_published?'Masquer':'Publier')+'</button><button class="button secondary" data-delete="'+i.id+'">Supprimer</button></div></div></article>';}).join('')||'<div class="empty-state"><strong>'+(items.length?'Aucun résultat':'Votre galerie est vide')+'</strong>'+(items.length?'Essayez un autre filtre ou une autre recherche.':'Ajoutez votre première photo ou vidéo de Madagascar.')+'</div>';$('#media-list').querySelectorAll('[data-edit]').forEach(b=>b.addEventListener('click',()=>edit(Number(b.dataset.edit))));$('#media-list').querySelectorAll('[data-toggle]').forEach(b=>b.addEventListener('click',()=>toggle(Number(b.dataset.toggle))));$('#media-list').querySelectorAll('[data-delete]').forEach(b=>b.addEventListener('click',()=>remove(Number(b.dataset.delete))));}
function renderCircuitOptions(){const select=$('#circuit-id');const current=select.value;select.innerHTML='<option value="">Galerie générale — Madagascar</option>'+circuits.map(c=>'<option value="'+c.id+'">'+esc(c.title_fr||c.slug)+(c.is_published?'':' (brouillon)')+'</option>').join('');select.value=current;}
function renderRegionOptions(){const select=$('#media-region');const current=select.value;select.innerHTML='<option value="">Toutes les régions / galerie générale</option>'+regions.map(r=>'<option value="'+esc(r.option_value)+'">'+esc(r.option_label)+'</option>').join('');select.value=current;}
async function loadItems(){try{const r=await request('admin/gallery.php');items=r.data;circuits=r.circuits||[];regions=r.regions||[];renderCircuitOptions();renderRegionOptions();render();}catch(e){notice(e.message);}}
function edit(id){const item=items.find(i=>i.id===id);if(!item)return;$('#media-form-panel').classList.remove('hidden');const f=$('#media-form');f.reset();f.elements.id.value=item.id;f.elements.media_type.value=item.media_type;$('#video-source').value=item.source_type==='upload'?'upload':'external';for(const k of ['title_fr','title_en','description_fr','description_en','alt_text','sort_order'])f.elements[k].value=item[k]??(k==='sort_order'?0:'');f.elements.circuit_id.value=item.circuit_id??'';f.elements.region.value=item.region??'';f.elements.external_url.value=item.external_url||'';f.elements.is_published.checked=item.is_published;f.elements.is_hero.checked=Boolean(item.is_hero);$('#form-title').textContent='Modifier le média';$('#save-button').textContent='Enregistrer les modifications';$('#cancel-edit').classList.remove('hidden');$('#form-status').textContent='';updateSourceFields();$('#media-file').required=false;$('#media-form').scrollIntoView({behavior:'smooth',block:'start'});}
async function toggle(id){const i=items.find(x=>x.id===id);if(!i)return;const body={id,media_type:i.media_type,circuit_id:i.circuit_id,region:i.region||null,title_fr:i.title_fr,title_en:i.title_en,description_fr:i.description_fr,description_en:i.description_en,alt_text:i.alt_text,sort_order:i.sort_order,is_published:!i.is_published,is_hero:Boolean(i.is_hero)};if(i.media_type==='video')body.external_url=i.external_url;try{await request('admin/gallery.php',{method:'PATCH',json:true,mutate:true,body:JSON.stringify(body)});notice('Publication mise à jour.');await loadItems();}catch(e){notice(e.message);}}
async function remove(id){if(!confirm('Supprimer définitivement ce média ?'))return;try{await request('admin/gallery.php?id='+id,{method:'DELETE',mutate:true});notice('Média supprimé.');await loadItems();}catch(e){notice(e.message);}}
$('#filter').addEventListener('change',render);$('#media-search').addEventListener('input',render);
$('#media-form').addEventListener('submit',async e=>{e.preventDefault();const f=e.currentTarget;const id=f.elements.id.value;const type=f.elements.media_type.value;const source=$('#video-source').value;const status=$('#form-status');status.textContent='Enregistrement…';try{let result;if(!id&&!(type==='video'&&source==='external')){const data=new FormData(f);data.delete('video-source');data.set('media_type',type);data.set('circuit_id',f.elements.circuit_id.value);data.set('is_published',f.elements.is_published.checked?'1':'0');data.set('is_hero',f.elements.is_hero.checked?'1':'0');result=await request('admin/gallery.php',{method:'POST',mutate:true,body:data});}else{const body={media_type:type,circuit_id:f.elements.circuit_id.value||null,region:f.elements.region.value||null,title_fr:f.elements.title_fr.value.trim(),title_en:f.elements.title_en.value.trim()||null,description_fr:f.elements.description_fr.value.trim()||null,description_en:f.elements.description_en.value.trim()||null,alt_text:f.elements.alt_text.value.trim()||null,sort_order:Number(f.elements.sort_order.value||0),is_published:f.elements.is_published.checked,is_hero:f.elements.is_hero.checked};if(id)body.id=Number(id);if(type==='video'&&source==='external')body.external_url=f.elements.external_url.value.trim();else if(!id){status.textContent='Choisissez un fichier média ou un lien vidéo.';return;}result=await request('admin/gallery.php',{method:id?'PATCH':'POST',json:true,mutate:true,body:JSON.stringify(body)});}status.textContent='';notice('Média enregistré.');resetForm();$('#media-form-panel').classList.add('hidden');await loadItems();}catch(err){status.textContent=err.message;}});
updateSourceFields();session();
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

<style id="admin-design-harmony">
/* MIARADI admin — harmonisation visuelle avec les autres sections */
:root{--admin-red:#922D20;--admin-paper:#FBF8F5;--admin-ink:#29231f;--admin-muted:#827a75;--admin-line:#e9e1dc;--admin-radius:14px}
body{background:var(--admin-paper);color:var(--admin-ink)}
.content{max-width:1500px;padding:26px 28px 54px}
.topbar{height:auto;min-height:64px;padding:12px 24px}
.page-heading{align-items:flex-start;margin-bottom:20px}
.panel{border-color:var(--admin-line)!important;border-radius:14px!important;box-shadow:0 5px 20px rgba(52,35,24,.045)!important}
.button{border-radius:9px}
.field input,.field select,.field textarea{border-radius:9px}
.media-toolbar{gap:10px;flex-wrap:wrap}
@media(max-width:760px){
 .content{padding:18px 12px 36px!important}
 .topbar{padding:10px 12px;flex-wrap:wrap}
 .page-heading{flex-direction:column;align-items:stretch;gap:12px}
 .page-heading h1{font-size:25px}
 .panel{padding:15px!important}
 .media-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}
}
@media(max-width:420px){.media-grid{grid-template-columns:minmax(0,1fr)!important}}
</style>

<style id="miaradi-admin-redesign-v2">
:root{--ink:#25211f;--muted:#817873;--line:#e9e1db;--paper:#f7f4f1;--brand:#922d20;--radius:18px;--shadow:0 12px 34px rgba(46,31,22,.055)}
html,body{background:var(--paper)!important;color:var(--ink);font-family:Inter,"Segoe UI",system-ui,sans-serif!important}
.topbar{height:auto!important;min-height:70px;padding:12px clamp(14px,3vw,40px)!important;background:#fff!important;border-bottom:1px solid var(--line)!important}
.content{max-width:1650px!important;margin:0 auto;padding:28px clamp(12px,3vw,40px) 60px!important}
.page-heading{padding-bottom:22px;border-bottom:1px solid var(--line);margin-bottom:24px!important}
.page-heading h1{font-size:clamp(26px,3vw,36px)!important;letter-spacing:-.045em;line-height:1.15}
.panel{border:1px solid var(--line)!important;border-radius:18px!important;background:#fff!important;box-shadow:var(--shadow)!important;padding:22px!important}
.button,.btn{border-radius:10px!important;min-height:42px!important;font-weight:750!important}
.button:not(.secondary),.btn:not(.secondary){background:#922d20!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{border:1px solid #e5dcd6!important;border-radius:10px!important;background:#fdfbf9!important;min-height:43px;padding:10px 12px!important}
input:focus,select:focus,textarea:focus{outline:0!important;border-color:#cda59a!important;box-shadow:0 0 0 3px rgba(146,45,32,.07)!important}
@media(max-width:760px){.topbar{padding:10px 12px!important;flex-wrap:wrap}.content{padding:20px 12px 40px!important}.page-heading{flex-direction:column;align-items:stretch}.page-heading h1{font-size:27px!important}.panel{padding:15px!important}}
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
