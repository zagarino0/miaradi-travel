<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
$csrf = (string)($_SESSION['csrf_token'] ?? '');
$fields = [
  'Introduction de la FAQ' => [
    'faqEyebrow' => 'Petit titre', 'faqTitle' => 'Titre principal', 'faqAccent' => 'Titre en italique',
    'faqIntro' => 'Texte d’introduction', 'faqLink' => 'Texte du lien de contact'
  ],
  'Questions et réponses' => []
];
$longFields = ['faqIntro','faq1A','faq2A','faq3A','faq4A','faq5A','faq6A','faq7A','faq8A','faq9A','faq10A','faq11A','faq12A'];
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestion de la FAQ — MIARADI</title>
<style>
:root{color-scheme:light;--ink:#202a3b;--red:#922d20;--red-dark:#762319;--muted:#6d7786;--line:#e7ddd5;--paper:#fbf8f5;--soft:#f4eee8;--focus:rgba(146,45,32,.16)}
*{box-sizing:border-box}
body{margin:0;background:#f4f5f7;color:var(--ink);font:15px/1.65 "DM Sans",Inter,system-ui,-apple-system,sans-serif;-webkit-font-smoothing:antialiased}
.shell{max-width:1320px;margin:auto;padding:38px 30px 120px}
.top{display:flex;justify-content:space-between;align-items:flex-end;gap:28px;margin-bottom:26px;padding:8px 2px}
.top>div{max-width:850px}.eyebrow{font-size:10px;letter-spacing:.16em;font-weight:800;color:var(--red);text-transform:uppercase}
h1{font-size:clamp(30px,3.5vw,44px);line-height:1.08;letter-spacing:-.045em;margin:8px 0 12px}
h2{font-size:clamp(21px,2vw,26px);letter-spacing:-.025em;line-height:1.2;margin:5px 0 10px}
.muted,.instructions,.status,.helper{color:var(--muted)}.muted{max-width:760px;margin:0}
.top a{display:inline-flex;align-items:center;gap:8px;color:var(--red);font-weight:750;text-decoration:none;white-space:nowrap;padding:10px 0;border-bottom:1px solid #d8b7ae}
.notice{padding:16px 20px;margin:22px 0;background:#fff;border:1px solid var(--line);border-left:4px solid var(--red);border-radius:12px;color:#586273}
.panel{margin:20px 0;background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden;box-shadow:0 8px 28px rgba(32,42,59,.045)}
.panel-copy{padding:clamp(22px,3vw,34px)}
.panel-copy>.eyebrow{margin-bottom:7px}.instructions{margin:0 0 24px;font-size:13px;line-height:1.75;max-width:850px}
.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
.field{display:flex;flex-direction:column;gap:8px;min-width:0;font-size:12px;font-weight:750;color:#354052}
.field.wide{grid-column:1/-1}
input,textarea{width:100%;border:1px solid #d8dce2;border-radius:10px;padding:12px 14px;background:#fff;color:var(--ink);font:500 14px/1.55 inherit;min-width:0;transition:border-color .18s,box-shadow .18s}
input{min-height:44px}textarea{min-height:108px;resize:vertical}
input:hover,textarea:hover{border-color:#b9a49a}
input:focus,textarea:focus{outline:0;border-color:var(--red);box-shadow:0 0 0 3px var(--focus)}
.faq-items-list{display:flex;flex-direction:column;gap:10px;margin:22px 0}.faq-row{display:grid;grid-template-columns:40px minmax(0,1fr) auto;gap:12px;align-items:start;padding:15px;border:1px solid var(--line);border-radius:13px;background:#fff}.faq-row-number{display:grid;place-items:center;width:34px;height:34px;border-radius:9px;background:var(--soft);color:var(--red);font-weight:800;font-size:13px}.faq-row-main{min-width:0}.faq-row-question{font-weight:800;font-size:14px;line-height:1.5;margin:2px 0 7px}.faq-row-answer{font-size:13px;line-height:1.7;color:var(--muted);white-space:pre-wrap;overflow-wrap:anywhere}.faq-row-actions{display:flex;gap:6px;align-items:center;flex-wrap:wrap;justify-content:flex-end}.icon-button{display:inline-flex;align-items:center;justify-content:center;gap:5px;min-height:34px;padding:7px 9px;border:1px solid var(--line);border-radius:9px;background:#fff;color:var(--ink);font-size:12px;font-weight:750;cursor:pointer}.icon-button:hover{border-color:#c99b8f;color:var(--red)}.icon-button.danger{color:#a12b2b}.icon-button.published{background:#e8f5eb;border-color:#b9dec2;color:#216b37}.icon-button.unpublished{background:#f4eee8;color:#80594c}.faq-edit-fields{display:grid;grid-template-columns:1fr;gap:10px;margin-top:12px}.faq-edit-fields label{display:flex;flex-direction:column;gap:5px;font-size:12px;font-weight:750}.faq-edit-fields textarea{min-height:90px}.faq-row.is-unpublished{background:#faf8f6;opacity:.82}@media(max-width:760px){.faq-row{grid-template-columns:32px minmax(0,1fr);gap:9px;padding:12px}.faq-row-number{width:30px;height:30px}.faq-row-actions{grid-column:1/-1;justify-content:flex-start}.icon-button{flex:1}.faq-row-question{font-size:14px}}\nbody.admin-page main button.button,
body main .faq-list-footer button#add-built-in-question,
body main .sticky button#save,
body main button#add-built-in-question,
body main button#save,
body main button.button {
  appearance:none!important;-webkit-appearance:none!important;
  display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;
  border:1px solid var(--red)!important;border-radius:999px!important;
  background-color:#922d20!important;background-image:none!important;color:#fff!important;
  font-family:inherit!important;font-size:13px!important;font-weight:750!important;line-height:1.2!important;
  padding:12px 21px!important;min-height:44px!important;height:auto!important;
  cursor:pointer!important;text-decoration:none!important;box-shadow:0 3px 8px rgba(146,45,32,.12)!important;
  transition:background-color .18s,transform .18s!important;
}
body main button.button:hover{background-color:#742218!important;border-color:#742218!important;color:#fff!important;transform:translateY(-1px)}
body main button.button:focus-visible{outline:3px solid var(--focus)!important;outline-offset:3px!important}
body main button.button:disabled{opacity:.6!important;cursor:wait!important;transform:none!important}
#add-question{margin-top:20px!important}.faq-list-footer{display:flex;justify-content:flex-end;align-items:center;margin-top:20px}.faq-list-footer .button{margin:0!important}
.sticky{position:fixed;bottom:0;left:0;right:0;background:rgba(255,255,255,.94);border-top:1px solid var(--line);backdrop-filter:blur(14px);padding:14px max(30px,calc((100vw - 1260px)/2));display:flex;align-items:center;gap:18px;z-index:10;box-shadow:0 -8px 24px rgba(32,42,59,.04)}
.status{font-size:13px}.sticky .button{flex-shrink:0}
@media(max-width:760px){.shell{padding:24px 14px 130px}.top{align-items:flex-start;flex-direction:column;gap:12px;margin-bottom:20px}.top a{white-space:normal}.panel{margin:14px 0;border-radius:14px}.panel-copy{padding:20px 16px}.fields{grid-template-columns:1fr;gap:15px}.field.wide{grid-column:auto}.notice{padding:14px 15px}.sticky{padding:12px 14px;align-items:stretch;flex-direction:column;gap:5px}.sticky .button{width:100%}.status{font-size:12px}}
</style><style id="miaradi-admin-global-button-system">
/* Système commun : mêmes dimensions, typographie, couleurs et états pour tous les boutons admin. */
button, .button, .btn, .upload-button, .action-button, input[type="button"], input[type="submit"], input[type="reset"], [role="button"] {
  box-sizing:border-box;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  min-height:40px;
  padding:10px 15px;
  border:1px solid #922d20 !important;
  border-radius:6px !important;
  background:#922d20 !important;
  color:#fff !important;
  font:inherit;
  font-weight:650;
  line-height:1.25;
  text-decoration:none;
  box-shadow:none !important;
  transform:none !important;
  cursor:pointer;
  transition:background-color .16s ease,border-color .16s ease,color .16s ease,box-shadow .16s ease !important;
}
button:not(:disabled):not([aria-disabled="true"]):hover,
.button:not(:disabled):not([aria-disabled="true"]):hover,
.btn:not(:disabled):not([aria-disabled="true"]):hover,
.upload-button:not(:disabled):hover,
.action-button:not(:disabled):hover,
input[type="button"]:not(:disabled):hover,
input[type="submit"]:not(:disabled):hover,
input[type="reset"]:not(:disabled):hover,
[role="button"]:not([aria-disabled="true"]):hover {
  background:#762319 !important;
  border-color:#762319 !important;
  color:#fff !important;
  box-shadow:0 3px 9px rgba(118,35,25,.16) !important;
  transform:none !important;
}
button:disabled,.button:disabled,.btn:disabled,.upload-button:disabled,
input[type="button"]:disabled,input[type="submit"]:disabled,input[type="reset"]:disabled {
  opacity:.55;
  cursor:not-allowed !important;
  box-shadow:none !important;
  transform:none !important;
}
button:focus-visible,.button:focus-visible,.btn:focus-visible,.upload-button:focus-visible,
input[type="button"]:focus-visible,input[type="submit"]:focus-visible,input[type="reset"]:focus-visible,
[role="button"]:focus-visible {
  outline:3px solid rgba(146,45,32,.3) !important;
  outline-offset:2px !important;
}
@media(prefers-reduced-motion:reduce) {
  button,.button,.btn,.upload-button,.action-button,input[type="button"],input[type="submit"],input[type="reset"],[role="button"] {transition:none !important}
}
</style>
<link rel="stylesheet" href="admin-buttons.css?v=1">
</head><body>
<?php require_once __DIR__ . '/_navbar.php'; ?>
<main class="shell"><header class="top"><div><div class="eyebrow">Administration MIARADI · Pages du site</div><h1>Gestion de la FAQ</h1><p class="muted">Modifiez ici l’introduction, les 12 questions et leurs réponses affichées sur la page publique FAQ. Les numéros et la mise en page restent automatiques.</p></div><a href="index.php">← Retour au tableau de bord</a></header>
<div class="notice"><strong>À savoir :</strong> cette page gère uniquement le contenu de la FAQ. Les modifications sont enregistrées dans les paramètres de contenu existants et apparaissent sur la page FAQ après actualisation.</div>
<form id="faq-form"><div hidden><input name="faq1Q"><textarea name="faq1A"></textarea><input name="faqPublished1" value="true"><input name="faq2Q"><textarea name="faq2A"></textarea><input name="faqPublished2" value="true"><input name="faq3Q"><textarea name="faq3A"></textarea><input name="faqPublished3" value="true"><input name="faq4Q"><textarea name="faq4A"></textarea><input name="faqPublished4" value="true"><input name="faq5Q"><textarea name="faq5A"></textarea><input name="faqPublished5" value="true"><input name="faq6Q"><textarea name="faq6A"></textarea><input name="faqPublished6" value="true"><input name="faq7Q"><textarea name="faq7A"></textarea><input name="faqPublished7" value="true"><input name="faq8Q"><textarea name="faq8A"></textarea><input name="faqPublished8" value="true"><input name="faq9Q"><textarea name="faq9A"></textarea><input name="faqPublished9" value="true"><input name="faq10Q"><textarea name="faq10A"></textarea><input name="faqPublished10" value="true"><input name="faq11Q"><textarea name="faq11A"></textarea><input name="faqPublished11" value="true"><input name="faq12Q"><textarea name="faq12A"></textarea><input name="faqPublished12" value="true"></div>
<?php foreach($fields as $groupName=>$items): ?><section class="panel"><div class="panel-copy"><div class="eyebrow">Modification du contenu</div><h2><?=htmlspecialchars($groupName,ENT_QUOTES,'UTF-8')?></h2><p class="instructions">Modifiez les champs nécessaires, puis enregistrez en bas de page.</p><div class="fields">
<?php foreach($items as $key=>$label): $long=in_array($key,$longFields,true); ?><label class="field <?=($long?'wide':'')?>"><?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?><?php if($long): ?><textarea name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" rows="3"></textarea><?php else: ?><input name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" maxlength="2000"><?php endif; ?></label><?php endforeach; ?>
</div></div></section><?php endforeach; ?>
<section class="panel"><div class="panel-copy"><div class="eyebrow">Gestion des questions</div><h2>Questions et réponses</h2><p class="instructions">Chaque ligne regroupe une question et sa réponse. Modifiez, supprimez ou publiez les entrées individuellement.</p><div id="faq-items-list" class="faq-items-list" aria-live="polite"></div><div class="faq-list-footer"><button class="button" type="button" id="add-built-in-question">＋ Ajouter une question</button></div></div></section>
<input type="hidden" name="faqExtraItems" value="[]">
<div class="sticky"><button class="button" id="save" type="submit">Enregistrer les modifications</button><span class="status" id="status" role="status" aria-live="polite">Chargement du contenu…</span></div></form></main>
<script>
const form=document.getElementById('faq-form'), statusNode=document.getElementById('status'), saveButton=document.getElementById('save');
const csrf=<?=json_encode($csrf,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const dirty=new Set();let extraItems=[];
const extraInput=form.elements.faqExtraItems;
const faqListHost=document.getElementById('faq-items-list');let faqEntries=[];
function renderFaqEntries(){faqListHost.replaceChildren();faqEntries.forEach((entry,index)=>{const row=document.createElement('article');row.className='faq-row'+(entry.published?'':' is-unpublished');const num=document.createElement('div');num.className='faq-row-number';num.textContent=String(index+1).padStart(2,'0');const main=document.createElement('div');main.className='faq-row-main';const question=document.createElement('div');question.className='faq-row-question';question.textContent=entry.question||'Question sans intitulé';const answer=document.createElement('div');answer.className='faq-row-answer';answer.textContent=entry.answer||'Réponse non renseignée';main.append(question,answer);const actions=document.createElement('div');actions.className='faq-row-actions';
const edit=document.createElement('button');edit.type='button';edit.className='icon-button';edit.textContent='✎ Modifier';edit.addEventListener('click',()=>{if(row.querySelector('.faq-edit-fields'))return;const fields=document.createElement('div');fields.className='faq-edit-fields';const ql=document.createElement('label');ql.textContent='Question';const q=document.createElement('input');q.maxLength=500;q.value=entry.question;ql.append(q);const al=document.createElement('label');al.textContent='Réponse';const ans=document.createElement('textarea');ans.maxLength=5000;ans.value=entry.answer;al.append(ans);const save=document.createElement('button');save.type='button';save.className='button';save.textContent='Valider la modification';save.addEventListener('click',()=>{if(!q.value.trim()||!ans.value.trim()){statusNode.textContent='La question et la réponse sont obligatoires.';return}entry.question=q.value.trim();entry.answer=ans.value.trim();syncFaqEntries();renderFaqEntries();statusNode.textContent='Modification prête. Cliquez sur « Enregistrer les modifications ».'});fields.append(ql,al,save);main.append(fields);q.focus()});
const pub=document.createElement('button');pub.type='button';pub.className='icon-button '+(entry.published?'published':'unpublished');pub.textContent=entry.published?'✓ Publiée · Dépublier':'○ Publier';pub.addEventListener('click',()=>{entry.published=!entry.published;syncFaqEntries();renderFaqEntries();statusNode.textContent='Publication modifiée. Cliquez sur « Enregistrer les modifications ».'});
const del=document.createElement('button');del.type='button';del.className='icon-button danger';del.textContent='⌫ Supprimer';del.addEventListener('click',()=>{if(!confirm('Supprimer cette question et sa réponse ?'))return;if(entry.base){entry.question='';entry.answer='';entry.published=false}else{faqEntries=faqEntries.filter(x=>x!==entry)}syncFaqEntries();renderFaqEntries();statusNode.textContent='Suppression prête. Cliquez sur « Enregistrer les modifications ». ';});
actions.append(edit,pub,del);row.append(num,main,actions);faqListHost.append(row)});}
function syncFaqEntries(){faqEntries.forEach(entry=>{if(entry.base){form.elements['faq'+entry.base+'Q'].value=entry.question;form.elements['faq'+entry.base+'A'].value=entry.answer;form.elements['faqPublished'+entry.base].value=entry.published?'true':'false';dirty.add('faq'+entry.base+'Q');dirty.add('faq'+entry.base+'A');dirty.add('faqPublished'+entry.base)}});extraItems=faqEntries.filter(x=>!x.base).map(x=>({question:x.question,answer:x.answer,published:x.published}));extraInput.value=JSON.stringify(extraItems);dirty.add('faqExtraItems');}
document.getElementById('add-built-in-question').addEventListener('click',()=>{faqEntries.push({id:'extra-new-'+Date.now(),question:'',answer:'',published:false});syncFaqEntries();renderFaqEntries();faqListHost.lastElementChild?.querySelector('.icon-button')?.click()});


async function api(method='GET',data=null){const response=await fetch('../api/about-settings.php',{method,credentials:'same-origin',headers:{Accept:'application/json',...(data?{'Content-Type':'application/json','X-CSRF-Token':csrf}:{})},body:data?JSON.stringify(data):undefined});const raw=await response.text();let payload;try{payload=JSON.parse(raw)}catch{throw new Error('Réponse serveur invalide.')}if(!response.ok)throw new Error(payload.error?.message||'Une erreur est survenue.');return payload}
form.querySelectorAll('[name]').forEach(el=>{el.addEventListener('input',()=>dirty.add(el.name));el.addEventListener('change',()=>dirty.add(el.name))});
(async()=>{try{const payload=await api();if(payload.warning==='migration_required')throw new Error('La base de données n’a pas pu être lue. Les valeurs affichées ne sont pas confirmées : vérifiez la connexion et la table miaradi_page_content.');const data=payload.data||{};for(const [key,value] of Object.entries(data)){if(key==='faqExtraItems')continue;if(form.elements[key])form.elements[key].value=value}faqEntries=[];for(let i=1;i<=12;i++)faqEntries.push({id:'base-'+i,base:i,question:data['faq'+i+'Q']||'',answer:data['faq'+i+'A']||'',published:!['false','0','off','no'].includes(String(data['faqPublished'+i]??'true').toLowerCase())});let extras=[];try{extras=Array.isArray(data.faqExtraItems)?data.faqExtraItems:JSON.parse(data.faqExtraItems||'[]')}catch{}if(Array.isArray(extras))extras.forEach((item,index)=>faqEntries.push({id:'extra-'+index,question:item.question||'',answer:item.answer||'',published:![false,0,'0','false','off','no'].includes(typeof item.published==='string'?item.published.toLowerCase():item.published)}));extraItems=faqEntries.filter(x=>!x.base).map(x=>({question:x.question,answer:x.answer,published:x.published}));extraInput.value=JSON.stringify(extraItems);renderFaqEntries();statusNode.textContent='Contenu FAQ chargé.'}catch(error){statusNode.textContent=error.message}})();
form.addEventListener('submit',async event=>{event.preventDefault();if(!dirty.size){statusNode.textContent='Aucune modification détectée.';return}saveButton.disabled=true;try{syncFaqEntries();const data=Object.fromEntries([...dirty].map(key=>[key,form.elements[key]?.value??'']));if(dirty.has('faqExtraItems')){if(extraItems.some(item=>!item.question.trim()||!item.answer.trim())){statusNode.textContent='Complétez chaque question et chaque réponse avant l’enregistrement.';return}}statusNode.textContent='Enregistrement…';await api('PUT',data);dirty.clear();statusNode.textContent='Modifications enregistrées.'}catch(error){statusNode.textContent=error.message}finally{saveButton.disabled=false}});
</script></body></html>
