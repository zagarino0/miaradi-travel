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
  'Questions et réponses' => [
    'faq1Q'=>'Question 1 — intitulé','faq1A'=>'Question 1 — réponse',
    'faq2Q'=>'Question 2 — intitulé','faq2A'=>'Question 2 — réponse',
    'faq3Q'=>'Question 3 — intitulé','faq3A'=>'Question 3 — réponse',
    'faq4Q'=>'Question 4 — intitulé','faq4A'=>'Question 4 — réponse',
    'faq5Q'=>'Question 5 — intitulé','faq5A'=>'Question 5 — réponse',
    'faq6Q'=>'Question 6 — intitulé','faq6A'=>'Question 6 — réponse',
    'faq7Q'=>'Question 7 — intitulé','faq7A'=>'Question 7 — réponse',
    'faq8Q'=>'Question 8 — intitulé','faq8A'=>'Question 8 — réponse',
    'faq8Value1'=>'Valeur 1','faq8Value2'=>'Valeur 2','faq8Value3'=>'Valeur 3','faq8Value4'=>'Valeur 4','faq8Value5'=>'Valeur 5',
    'faq9Q'=>'Question 9 — intitulé','faq9A'=>'Question 9 — réponse',
    'faq10Q'=>'Question 10 — intitulé','faq10A'=>'Question 10 — réponse',
    'faq11Q'=>'Question 11 — intitulé','faq11A'=>'Question 11 — réponse',
    'faq12Q'=>'Question 12 — intitulé','faq12A'=>'Question 12 — réponse'
  ]
];
$longFields = ['faqIntro','faq1A','faq2A','faq3A','faq4A','faq5A','faq6A','faq7A','faq8A','faq9A','faq10A','faq11A','faq12A'];
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestion de la FAQ — MIARADI</title>
<style>
:root{--ink:#172238;--red:#922d20;--muted:#64748b;--line:#e8ded8}*{box-sizing:border-box}body{margin:0;background:#f6f3f0;color:var(--ink);font:15px/1.6 Inter,system-ui,-apple-system,sans-serif}.shell{max-width:1440px;margin:auto;padding:36px 28px 100px}.top{display:flex;justify-content:space-between;align-items:end;gap:24px;margin-bottom:28px}.eyebrow{font-size:11px;letter-spacing:.16em;font-weight:800;color:var(--red);text-transform:uppercase}h1{font-size:clamp(28px,4vw,42px);line-height:1.1;margin:8px 0}h2{font-size:24px;line-height:1.2;margin:0 0 10px}.muted,.instructions,.status,.helper{color:var(--muted)}.muted{max-width:780px}.top a{color:var(--red);text-decoration:none}.notice,.panel{background:#fff;border:1px solid var(--line);border-radius:16px}.notice{padding:14px 18px;margin:20px 0}.panel{margin:18px 0;overflow:hidden;box-shadow:0 8px 30px #17223808}.panel-copy{padding:28px}.instructions{margin:0 0 22px}.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.field{display:flex;flex-direction:column;gap:7px;font-size:13px;font-weight:700}.field.wide{grid-column:1/-1}input,textarea{width:100%;border:1px solid #d8cec8;border-radius:9px;padding:12px 13px;background:#fff;color:var(--ink);font:inherit;font-weight:500;min-width:0}textarea{min-height:95px;resize:vertical}.sticky{position:fixed;bottom:0;left:0;right:0;background:#fffffff2;border-top:1px solid var(--line);backdrop-filter:blur(12px);padding:14px max(24px,calc((100vw - 1384px)/2));display:flex;align-items:center;gap:18px;z-index:10}.button{border:0;border-radius:999px;background:var(--red);color:#fff;font-weight:750;padding:13px 22px;cursor:pointer}.button:disabled{opacity:.6;cursor:wait}@media(max-width:850px){.shell{padding:22px 14px 110px}.top{align-items:start;flex-direction:column}.panel-copy{padding:18px}.fields{grid-template-columns:1fr}.field.wide{grid-column:auto}.sticky{padding:12px 14px;align-items:flex-start;flex-direction:column;gap:6px}}
</style></head><body>
<?php require_once __DIR__ . '/_navbar.php'; ?>
<main class="shell"><header class="top"><div><div class="eyebrow">Administration MIARADI · Pages du site</div><h1>Gestion de la FAQ</h1><p class="muted">Modifiez ici l’introduction, les 12 questions et leurs réponses affichées sur la page publique FAQ. Les numéros et la mise en page restent automatiques.</p></div><a href="index.php">← Retour au tableau de bord</a></header>
<div class="notice"><strong>À savoir :</strong> cette page gère uniquement le contenu de la FAQ. Les modifications sont enregistrées dans les paramètres de contenu existants et apparaissent sur la page FAQ après actualisation.</div>
<form id="faq-form">
<?php foreach($fields as $groupName=>$items): ?><section class="panel"><div class="panel-copy"><div class="eyebrow">Modification du contenu</div><h2><?=htmlspecialchars($groupName,ENT_QUOTES,'UTF-8')?></h2><p class="instructions">Modifiez les champs nécessaires, puis enregistrez en bas de page.</p><div class="fields">
<?php foreach($items as $key=>$label): $long=in_array($key,$longFields,true); ?><label class="field <?=($long?'wide':'')?>"><?=htmlspecialchars($label,ENT_QUOTES,'UTF-8')?><?php if($long): ?><textarea name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" rows="3"></textarea><?php else: ?><input name="<?=htmlspecialchars($key,ENT_QUOTES,'UTF-8')?>" maxlength="2000"><?php endif; ?></label><?php endforeach; ?>
</div></div></section><?php endforeach; ?>
<section class="panel"><div class="panel-copy"><div class="eyebrow">Questions supplémentaires</div><h2>Ajouter des questions et réponses</h2><p class="instructions">Ajoutez autant de questions que nécessaire (100 maximum). Elles seront affichées après les 12 questions existantes sur la page publique FAQ.</p><input type="hidden" name="faqExtraItems" value="[]"><div id="extra-items" class="fields"></div><button class="button" type="button" id="add-question" style="margin-top:18px">＋ Ajouter une question</button></div></section>
<div class="sticky"><button class="button" id="save" type="submit">Enregistrer les modifications</button><span class="status" id="status" role="status" aria-live="polite">Chargement du contenu…</span></div></form></main>
<script>
const form=document.getElementById('faq-form'), statusNode=document.getElementById('status'), saveButton=document.getElementById('save');
const csrf=<?=json_encode($csrf,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const dirty=new Set();let extraItems=[];
const extraHost=document.getElementById('extra-items'),extraInput=form.elements.faqExtraItems;
function renderExtraItems(){extraHost.replaceChildren();extraItems.forEach((item,index)=>{const wrap=document.createElement('div');wrap.className='field wide';wrap.style.cssText='border:1px solid var(--line);border-radius:12px;padding:16px;gap:10px';
const heading=document.createElement('strong');heading.textContent='Question supplémentaire '+(index+1);wrap.append(heading);
const qLabel=document.createElement('label');qLabel.className='field';qLabel.textContent='Intitulé de la question';const q=document.createElement('input');q.maxLength=500;q.value=item.question||'';q.addEventListener('input',()=>{extraItems[index].question=q.value;syncExtra()});qLabel.append(q);
const aLabel=document.createElement('label');aLabel.className='field';aLabel.textContent='Réponse';const a=document.createElement('textarea');a.rows=3;a.maxLength=5000;a.value=item.answer||'';a.addEventListener('input',()=>{extraItems[index].answer=a.value;syncExtra()});aLabel.append(a);
const remove=document.createElement('button');remove.type='button';remove.className='button';remove.textContent='Supprimer cette question';remove.style.cssText='background:#6b7280;justify-self:start;align-self:flex-start';remove.addEventListener('click',()=>{extraItems.splice(index,1);syncExtra();renderExtraItems()});wrap.append(qLabel,aLabel,remove);extraHost.append(wrap)});}
function syncExtra(){extraInput.value=JSON.stringify(extraItems);dirty.add('faqExtraItems');}
document.getElementById('add-question').addEventListener('click',()=>{if(extraItems.length>=100){statusNode.textContent='Limite de 100 questions supplémentaires atteinte.';return}extraItems.push({question:'',answer:''});syncExtra();renderExtraItems();});

async function api(method='GET',data=null){const response=await fetch('../api/about-settings.php',{method,credentials:'same-origin',headers:{Accept:'application/json',...(data?{'Content-Type':'application/json','X-CSRF-Token':csrf}:{})},body:data?JSON.stringify(data):undefined});const raw=await response.text();let payload;try{payload=JSON.parse(raw)}catch{throw new Error('Réponse serveur invalide.')}if(!response.ok)throw new Error(payload.error?.message||'Une erreur est survenue.');return payload}
form.querySelectorAll('[name]').forEach(el=>{el.addEventListener('input',()=>dirty.add(el.name));el.addEventListener('change',()=>dirty.add(el.name))});
(async()=>{try{const payload=await api();for(const [key,value] of Object.entries(payload.data||{})){if(key==='faqExtraItems'){try{const parsed=JSON.parse(value||'[]');extraItems=Array.isArray(parsed)?parsed:[]}catch{extraItems=[]}extraInput.value=JSON.stringify(extraItems);renderExtraItems();continue}if(form.elements[key])form.elements[key].value=value}statusNode.textContent='Contenu FAQ chargé.'}catch(error){statusNode.textContent=error.message}})();
form.addEventListener('submit',async event=>{event.preventDefault();if(!dirty.size){statusNode.textContent='Aucune modification détectée.';return}saveButton.disabled=true;try{const data=Object.fromEntries([...dirty].map(key=>[key,form.elements[key]?.value??'']));if(dirty.has('faqExtraItems')){if(extraItems.some(item=>!item.question.trim()||!item.answer.trim())){statusNode.textContent='Complétez chaque question et chaque réponse avant l’enregistrement.';return}}statusNode.textContent='Enregistrement…';await api('PUT',data);dirty.clear();statusNode.textContent='Modifications enregistrées.'}catch(error){statusNode.textContent=error.message}finally{saveButton.disabled=false}});
</script></body></html>
