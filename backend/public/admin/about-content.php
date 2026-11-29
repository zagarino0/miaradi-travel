<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
$csrf = (string)($_SESSION['csrf_token'] ?? '');
$groups = json_decode('{"Navigation":["navHome","navCircuits","navAbout","navFaq","navQuote","navQuoteButton"],"Référencement SEO":["metaTitle","metaDescription"],"Circuit signature — fleuve Sofia":["sofiaEyebrow","sofiaTitle","sofiaAccent","sofiaText","sofiaButton","sofiaLink"],"Hero et image principale":["heroEyebrow","heroTitle","heroAccent","heroText","heroButton"],"Présentation de MIARADI":["storyEyebrow","storyTitle","storyAccent","storyLead","storyP1","storyP2","storyP3"],"Notre engagement":["engagementEyebrow","engagementTitle","engagementAccent","engagementP1","engagementStrong","engagementP2","engagementP3"],"Équipe et partenaires":["teamEyebrow","teamTitle","teamAccent","teamSize","teamSizeLabel","partnerCount","partnerCountLabel","teamP1","teamP2","teamP3"],"Notre message de conclusion":["closingText","closingLink"],"Vision du tourisme":["visionEyebrow","visionTitle","visionAccent","visionText","pillar1Title","pillar1Text","pillar2Title","pillar2Text","pillar3Title","pillar3Text","visionCaption"],"Réseau local":["networkEyebrow","networkTitle","networkAccent","networkP1","networkP2","networkStrong","networkLink"],"FAQ — introduction":["faqEyebrow","faqTitle","faqAccent","faqIntro","faqLink"],"FAQ — questions et réponses 1 à 6":["faq1Q","faq1A","faq2Q","faq2A","faq3Q","faq3A","faq4Q","faq4A","faq5Q","faq5A","faq6Q","faq6A"],"FAQ — questions et réponses 7 à 12":["faq7Q","faq7A","faq8Q","faq8A","faq8Value1","faq8Value2","faq8Value3","faq8Value4","faq8Value5","faq9Q","faq9A","faq10Q","faq10A","faq11Q","faq11A","faq12Q","faq12A"],"Appel à l’action final":["ctaEyebrow","ctaTitle","ctaAccent","ctaButton"],"Pied de page":["footerTagline","footerHome","footerCircuits","footerContact","footerFaq","footerBackTop"]}', true, 512, JSON_THROW_ON_ERROR);
$labels = json_decode('{"navHome":"Lien Accueil","navCircuits":"Lien Nos circuits","navAbout":"Lien Esprit MIARADI","navFaq":"Lien FAQ","navQuote":"Bouton préparer le voyage","navQuoteButton":"Texte du bouton principal","sofiaEyebrow":"Petit titre au-dessus du circuit","sofiaTitle":"Titre principal du circuit","sofiaAccent":"Titre en italique","sofiaText":"Description du circuit","sofiaButton":"Texte du bouton","sofiaLink":"Lien de la page circuit (URL relative)","heroEyebrow":"Petit titre du hero","heroTitle":"Titre principal","heroAccent":"Titre en italique","heroText":"Description du hero","heroButton":"Texte du bouton","storyEyebrow":"Petit titre","storyTitle":"Titre principal","storyAccent":"Titre en italique","storyLead":"Paragraphe mis en avant","storyP1":"Paragraphe 1","storyP2":"Paragraphe 2","storyP3":"Paragraphe 3","engagementEyebrow":"Petit titre","engagementTitle":"Titre principal","engagementAccent":"Accent du titre","engagementP1":"Paragraphe 1","engagementStrong":"Texte mis en avant","engagementP2":"Paragraphe 2","engagementP3":"Paragraphe 3","teamEyebrow":"Petit titre","teamTitle":"Titre principal","teamAccent":"Accent du titre","teamSize":"Nombre de personnes dans l’équipe","teamSizeLabel":"Libellé de l’équipe","partnerCount":"Nombre de partenaires","partnerCountLabel":"Libellé des partenaires","teamP1":"Paragraphe 1","teamP2":"Paragraphe 2","teamP3":"Paragraphe 3","closingText":"Texte de conclusion","closingLink":"Texte du lien","visionEyebrow":"Petit titre","visionTitle":"Titre principal","visionAccent":"Accent du titre","visionText":"Introduction","pillar1Title":"Pilier 1 — titre","pillar1Text":"Pilier 1 — description","pillar2Title":"Pilier 2 — titre","pillar2Text":"Pilier 2 — description","pillar3Title":"Pilier 3 — titre","pillar3Text":"Pilier 3 — description","visionCaption":"Légende de l’image","networkEyebrow":"Petit titre","networkTitle":"Titre principal","networkAccent":"Accent du titre","networkP1":"Paragraphe 1","networkP2":"Paragraphe 2","networkStrong":"Texte mis en avant","networkLink":"Texte du lien","faqEyebrow":"Petit titre","faqTitle":"Titre principal","faqAccent":"Accent du titre","faqIntro":"Texte d’introduction","faqLink":"Texte du lien","ctaEyebrow":"Petit titre","ctaTitle":"Titre principal","ctaAccent":"Accent du titre","ctaButton":"Texte du bouton","footerTagline":"Phrase sous le logo","footerHome":"Lien Accueil","footerCircuits":"Lien Nos circuits","footerContact":"Lien Contact","footerFaq":"Lien FAQ","footerBackTop":"Lien retour en haut"}', true, 512, JSON_THROW_ON_ERROR);
$textareas = json_decode('["storyLead","storyP1","storyP2","storyP3","engagementP1","engagementStrong","engagementP2","engagementP3","teamP1","teamP2","teamP3","closingText","visionText","pillar1Text","pillar2Text","pillar3Text","visionCaption","networkP1","networkP2","networkStrong","faqIntro","faq1A","faq2A","faq3A","faq4A","faq5A","faq6A","faq7A","faq8A","faq9A","faq10A","faq11A","faq12A","heroText"]', true, 512, JSON_THROW_ON_ERROR);
$textareas[] = 'metaDescription';
$labels['metaTitle'] = 'Titre de la page dans les résultats de recherche';
$labels['metaDescription'] = 'Description de la page dans les résultats de recherche';
function field_label(string $key, array $labels): string {
  if (isset($labels[$key])) return $labels[$key];
  if (preg_match('/^faq(\d+)(Q|A)$/', $key, $m)) return 'Question '.$m[1].($m[2] === 'Q' ? ' — intitulé' : ' — réponse');
  return ucfirst(trim(preg_replace('/([a-z])([A-Z])/', '$1 $2', $key)));
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Contenu de la page À propos — MIARADI</title>
<style>
:root{--ink:#172238;--red:#922d20;--paper:#fbf8f5;--muted:#64748b;--line:#e8ded8;--white:#fff}*{box-sizing:border-box}body{margin:0;background:#f6f3f0;color:var(--ink);font:15px/1.6 Inter,system-ui,-apple-system,sans-serif}.shell{max-width:1440px;margin:auto;padding:36px 28px 100px}.top{display:flex;justify-content:space-between;align-items:end;gap:24px;margin-bottom:28px}.eyebrow{font-size:11px;letter-spacing:.16em;font-weight:800;color:var(--red);text-transform:uppercase}h1{font-size:clamp(28px,4vw,42px);line-height:1.1;margin:8px 0}h2{font-size:24px;line-height:1.2;margin:0 0 10px}.muted{color:var(--muted);max-width:780px}.top a,.media-empty a{color:var(--red);text-decoration:none}.notice{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px 18px;margin:20px 0}.panel{background:#fff;border:1px solid var(--line);border-radius:18px;margin:18px 0;overflow:hidden;box-shadow:0 8px 30px #17223808}.panel-layout{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr)}.panel-copy{padding:28px}.panel-media{background:#fbf8f5;border-left:1px solid var(--line);padding:24px}.instructions{color:var(--muted);margin:0 0 22px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.field{display:flex;flex-direction:column;gap:7px;font-size:13px;font-weight:700}.field.wide{grid-column:1/-1}input,textarea{width:100%;border:1px solid #d8cec8;border-radius:9px;padding:12px 13px;background:#fff;color:var(--ink);font:inherit;font-weight:500;min-width:0}textarea{min-height:95px;resize:vertical}.field small,.hint{font-size:12px;color:var(--muted);font-weight:400}.media-heading{margin-bottom:16px}.media-heading h3{margin:0;font-size:18px}.media-card{border:1px solid var(--line);border-radius:12px;overflow:hidden;background:#fff;margin-bottom:16px}.media-card img{display:block;width:100%;height:190px;object-fit:cover;background:#e7e1dc}.media-body{padding:15px}.media-body h4{margin:0 0 10px}.sticky{position:fixed;bottom:0;left:0;right:0;background:#fffF;border-top:1px solid var(--line);backdrop-filter:blur(12px);padding:14px max(24px,calc((100vw - 1384px)/2));display:flex;align-items:center;gap:18px;z-index:10}.button{border:0;border-radius:999px;background:var(--red);color:#fff;font-weight:750;padding:13px 22px;cursor:pointer}.button:disabled{opacity:.6;cursor:wait}.status{color:var(--muted);font-size:13px}.helper{font-size:13px;color:var(--muted)}@media(max-width:850px){.shell{padding:22px 14px 100px}.top{align-items:start;flex-direction:column}.panel-layout{grid-template-columns:1fr}.panel-media{border-left:0;border-top:1px solid var(--line)}.fields{grid-template-columns:1fr}.field.wide{grid-column:auto}.sticky{padding:12px 14px;align-items:flex-start;flex-direction:column;gap:6px}}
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
</style></head><body><aside class="miaradi-global-rail" id="miaradi-global-rail" aria-label="Navigation administration">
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
</aside><main class="shell"><header class="top"><div><div class="eyebrow">Administration MIARADI · Paramètres du site</div><h1>Contenu de la page « À propos »</h1><p class="muted">Modifiez les textes de la page a-propos.html et les images qui leur correspondent. Chaque panneau suit l’ordre de lecture de la page publique. Les changements sont publiés après enregistrement.</p></div><a href="index.php">← Retour au tableau de bord</a></header>
<div class="notice"><strong>Conseil :</strong> gardez les titres courts. Pour les questions fréquentes, modifiez l’intitulé et la réponse dans le même panneau afin de repérer facilement chaque paire.</div>
<form id="about-form">
<?php foreach ($groups as $groupName => $keys): ?>
<section class="panel"><div class="panel-layout"><div class="panel-copy"><div class="eyebrow">Modification du contenu</div><h2><?=htmlspecialchars($groupName, ENT_QUOTES, 'UTF-8')?></h2><p class="instructions"><?php if(str_starts_with($groupName,'FAQ')): ?>Chaque question et sa réponse sont regroupées ici. Les numéros et la mise en page restent automatiques.<?php elseif($groupName==='Circuit signature — fleuve Sofia'): ?><div class="media-heading"><h3>Image du circuit du fleuve Sofia</h3><p class="helper">Cette photo sera affichée en arrière-plan de la section « Nord – Nord-Ouest » sur la page À propos.</p></div><article class="media-card"><img data-preview="sofiaImage" src="" alt=""><div class="media-body"><label class="field">Remplacer la photo<input type="file" data-upload="sofiaImage" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><label class="field" style="margin-top:12px">Texte alternatif<input name="sofiaImageAlt" maxlength="250"></label><input type="hidden" name="sofiaImage"></div></article>
<?php elseif($groupName==='Hero et image principale'): ?>Cette zone est la première impression de la page. Modifiez les textes à gauche et remplacez la photo principale à droite.<?php elseif($groupName==='Vision du tourisme'): ?>Modifiez l’introduction et les trois piliers de la vision MIARADI. L’image et sa légende se trouvent à droite.<?php elseif($groupName==='Navigation'): ?>Modifiez les libellés affichés dans l’en-tête. Gardez-les courts pour préserver la lisibilité sur mobile.<?php else: ?>Les champs correspondent à cette section précise de la page publique. Modifiez les textes associés ensemble, puis enregistrez en bas de page.<?php endif; ?></p><div class="fields">
<?php foreach($keys as $key): $label=field_label($key,$labels); $isLong=in_array($key,$textareas,true)||preg_match('/^faq\d+A$/',$key); ?>
<label class="field <?=($isLong?'wide':'')?>"><?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?><?php if($isLong): ?><textarea name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" rows="3"></textarea><?php else: ?><input name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" maxlength="2000"><?php endif; ?></label>
<?php endforeach; ?>
</div></div><aside class="panel-media">
<?php if($groupName==='Hero et image principale'): ?><div class="media-heading"><h3>Image du hero</h3><p class="helper">Photo affichée derrière le titre de la page À propos.</p></div><article class="media-card"><img data-preview="heroImage" src="" alt=""><div class="media-body"><label class="field">Remplacer la photo<input type="file" data-upload="heroImage" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><label class="field" style="margin-top:12px">Texte alternatif<input name="heroImageAlt" maxlength="250"></label><input type="hidden" name="heroImage"></div></article>
<?php elseif($groupName==='Vision du tourisme'): ?><div class="media-heading"><h3>Image de la vision</h3><p class="helper">Photo illustrative affichée sous les trois piliers, avec sa légende.</p></div><article class="media-card"><img data-preview="visionImage" src="" alt=""><div class="media-body"><label class="field">Remplacer la photo<input type="file" data-upload="visionImage" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WebP — 8 Mo maximum.</small></label><label class="field" style="margin-top:12px">Texte alternatif<input name="visionImageAlt" maxlength="250"></label><input type="hidden" name="visionImage"></div></article>
<?php else: ?><div class="media-heading"><h3>Repère de modification</h3><p class="helper">Ce panneau modifie uniquement les textes de la section « <?=htmlspecialchars($groupName,ENT_QUOTES,'UTF-8')?> ». Les photos ne sont pas concernées par cette partie.</p></div><div class="notice">Repérez les champs par leur intitulé. Les questions et réponses de la FAQ sont présentées ensemble pour éviter les confusions.</div><?php endif; ?>
</aside></div></section>
<?php endforeach; ?>
<div class="sticky"><button class="button" id="save" type="submit">Enregistrer les modifications</button><span class="status" id="status" role="status" aria-live="polite">Chargement du contenu…</span></div>
</form></main>
<script>
const form=document.getElementById('about-form');
const csrf=<?=json_encode($csrf,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const statusNode=document.getElementById('status');
async function api(method='GET',data=null){const response=await fetch('../api/about-settings.php',{method,credentials:'same-origin',headers:{Accept:'application/json',...(data?{'Content-Type':'application/json','X-CSRF-Token':csrf}:{})},body:data?JSON.stringify(data):undefined});const raw=await response.text();let payload;try{payload=JSON.parse(raw);}catch{throw new Error(raw.replace(/<[^>]*>/g,' ').replace(/\s+/g,' ').trim().slice(0,220)||'Réponse serveur invalide.');}if(!response.ok)throw new Error(payload.error?.message||'Une erreur est survenue.');return payload;}
const activeUploads=new Map();const dirtyFields=new Set();async function uploadImage(slot,file){const node=statusNode;node.textContent='Téléversement de l’image…';const body=new FormData();body.append('slot',slot);body.append('image',file);const task=(async()=>{try{const response=await fetch('../api/page-content-image.php',{method:'POST',credentials:'same-origin',headers:{Accept:'application/json','X-CSRF-Token':csrf},body});const raw=await response.text();let payload;try{payload=JSON.parse(raw);}catch{throw new Error('Réponse serveur invalide pendant le téléversement.');}if(!response.ok)throw new Error(payload.error?.message||'Échec du téléversement.');form.elements[slot].value=payload.data.path;document.querySelector('[data-preview="'+slot+'"]').src=payload.data.path;dirtyFields.add(slot);node.textContent='Image téléversée. Enregistrez pour appliquer le changement.';return payload.data.path;}catch(error){node.textContent=error.message;throw error;}finally{activeUploads.delete(slot);}})();activeUploads.set(slot,task);return task;}
document.querySelectorAll('[data-upload]').forEach(input=>input.addEventListener('change',()=>{const file=input.files?.[0];if(file)uploadImage(input.dataset.upload,file).catch(()=>{});}));
(async()=>{try{const payload=await api();for(const [key,value] of Object.entries(payload.data||{})){if(form.elements[key]&&form.elements[key].type!=='file')form.elements[key].value=value;}for(const slot of ['heroImage','visionImage','sofiaImage']){const preview=document.querySelector('[data-preview="'+slot+'"]');if(preview)preview.src=payload.data?.[slot]||'';}statusNode.textContent='Contenu chargé.';}catch(error){statusNode.textContent=error.message;}})();
form.querySelectorAll('[name]').forEach(el=>{if(el.type==='file')return;el.addEventListener('input',()=>dirtyFields.add(el.name));el.addEventListener('change',()=>dirtyFields.add(el.name));});form.addEventListener('submit',async event=>{event.preventDefault();const button=document.getElementById('save');if(!dirtyFields.size&&!activeUploads.size){statusNode.textContent='Aucune modification détectée.';return;}button.disabled=true;try{if(activeUploads.size){statusNode.textContent='Attente de la fin du téléversement…';await Promise.all([...activeUploads.values()]);}if(!dirtyFields.size){statusNode.textContent='Aucune modification détectée.';return;}const data=Object.fromEntries([...dirtyFields].map(key=>[key,form.elements[key]?.value??'']));statusNode.textContent='Enregistrement de '+dirtyFields.size+' champ(s) modifié(s)…';await api('PUT',data);dirtyFields.clear();statusNode.textContent='Modifications enregistrées. Les autres champs ont été conservés.';}catch(error){statusNode.textContent=error.message;}finally{button.disabled=false;}});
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
