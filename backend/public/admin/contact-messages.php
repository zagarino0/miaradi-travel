<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
$csrf=(string)$_SESSION['csrf_token'];
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Messages de contact — MIARADI-TRAVEL</title><style>
:root{font-family:Inter,system-ui,sans-serif;color:#202a3c;background:#f7f5f3}*{box-sizing:border-box}body{margin:0}.wrap{max-width:1240px;margin:32px auto;padding:0 20px}h1{font-size:30px;margin:8px 0}p{color:#77716c}.panel{background:white;border:1px solid #e9e3de;border-radius:16px;padding:22px;margin-top:22px;overflow:auto}table{border-collapse:collapse;width:100%;min-width:900px;font-size:13px}th,td{text-align:left;padding:13px 10px;border-bottom:1px solid #eee8e3;vertical-align:top}th{font-size:11px;color:#77716c;text-transform:uppercase}.muted{color:#77716c;font-size:12px}.message{white-space:pre-wrap;max-width:430px;overflow-wrap:anywhere}.pill{display:inline-block;border-radius:99px;padding:5px 9px;background:#f2eeea;font-size:11px}.pill.new{background:#fff0d8;color:#85520b}.pill.replied{background:#e5f5eb;color:#17643a}button,select{border:1px solid #ddd3cc;background:white;border-radius:8px;padding:8px 10px;cursor:pointer}button.delete{color:#922d20}.state{margin:12px 0;color:#922d20}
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
</head><body><?php require __DIR__.'/_navbar.php'; ?><main class="wrap"><small style="color:#922d20;font-weight:800;letter-spacing:.14em">MESSAGES ENTRANTS</small><h1>Gestion des messages de contact</h1><p>Les messages envoyés depuis le formulaire « Écrivez-nous » sont centralisés ici. Le formulaire d’avis clients reste séparé.</p><div class="panel"><div id="state" class="state" role="status">Chargement des messages…</div><table><thead><tr><th>Expéditeur</th><th>Message</th><th>Reçu le</th><th>Statut</th><th>Actions</th></tr></thead><tbody id="rows"><tr><td colspan="5">Chargement…</td></tr></tbody></table></div></main><dialog id="message-modal" aria-labelledby="modal-title"><form method="dialog" class="modal-head"><div><small class="muted">MESSAGE ENTRANT</small><h2 id="modal-title">Détail du message</h2></div><button aria-label="Fermer">Fermer ✕</button></form><div class="modal-body"><div class="detail-grid"><div><strong>Expéditeur</strong><p id="detail-name"></p></div><div><strong>E-mail</strong><p id="detail-email"></p></div><div><strong>Reçu le</strong><p id="detail-date"></p></div><div><strong>Statut</strong><p id="detail-status"></p></div></div><h3>Contenu du message</h3><div id="detail-message" class="message full-message"></div><form id="reply-form"><label for="reply-text"><strong>Votre réponse</strong></label><textarea id="reply-text" rows="6" maxlength="10000" placeholder="Rédigez votre réponse au client…" required></textarea><p class="muted">L’envoi de la réponse par e-mail fait passer le statut à « Répondu ».</p><div class="modal-actions"><span id="reply-state" role="status"></span><button type="submit" id="send-reply">Envoyer la réponse</button></div></form></div></dialog>
<style>
dialog{width:min(760px,calc(100% - 28px));max-height:90vh;padding:0;border:1px solid #e9e3de;border-radius:16px;color:#202a3c;box-shadow:0 24px 90px #171d2b40}dialog::backdrop{background:#151b28a8;backdrop-filter:blur(3px)}.modal-head{display:flex;justify-content:space-between;align-items:center;padding:20px 24px;border-bottom:1px solid #eee8e3}.modal-head h2{margin:4px 0;font-size:23px}.modal-body{padding:24px}.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 24px}.detail-grid p{margin:5px 0 12px;overflow-wrap:anywhere}.full-message{background:#f8f6f4;border-radius:10px;padding:16px;max-width:none;min-height:90px;margin:12px 0 22px}textarea{display:block;width:100%;resize:vertical;border:1px solid #ddd3cc;border-radius:9px;padding:12px;font:inherit;margin-top:9px}label{display:block}.modal-actions{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:14px}.modal-actions button{background:#922d20;color:white;border-color:#922d20}#reply-state{font-size:13px;color:#922d20}@media(max-width:600px){.detail-grid{grid-template-columns:1fr}.modal-body{padding:16px}}
</style>
<script>
const API='../api/admin/contact-messages.php',CSRF=<?=json_encode($csrf)?>,rows=document.querySelector('#rows'),state=document.querySelector('#state'),modal=document.querySelector('#message-modal');let data=[],activeMessage=null;
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const labels={new:'Nouveau',read:'Lu',replied:'Répondu',archived:'Archivé'};
async function req(url,opt={}){const r=await fetch(url,{credentials:'same-origin',...opt});const d=await r.json().catch(()=>({}));if(!r.ok)throw Error(d?.error?.message||'Erreur serveur');return d}
function render(){state.textContent=data.length+' message(s)';rows.innerHTML=data.length?data.map(x=>'<tr><td><strong>'+esc(x.full_name)+'</strong><br><a href="mailto:'+esc(x.email)+'">'+esc(x.email)+'</a></td><td><div class="message">'+esc(x.message.length>100?x.message.slice(0,100)+'…':x.message)+'</div></td><td>'+esc(x.created_at)+'</td><td><span class="pill '+esc(x.status)+'">'+esc(labels[x.status]||x.status)+'</span></td><td><button data-open="'+x.id+'">Ouvrir</button> <button data-delete="'+x.id+'" class="delete">Supprimer</button></td></tr>').join(''):'<tr><td colspan="5">Aucun message pour le moment.</td></tr>'}
async function load(){try{const d=await req(API,{headers:{Accept:'application/json'}});data=d.data?.messages||[];render()}catch(e){state.textContent=e.message;rows.innerHTML=''}}
async function setStatus(id,status){const fd=new FormData();fd.set('action','status');fd.set('id',id);fd.set('status',status);await req(API,{method:'POST',headers:{'X-CSRF-Token':CSRF},body:fd})}
async function openMessage(id){activeMessage=data.find(v=>String(v.id)===String(id));if(!activeMessage)return;document.querySelector('#detail-name').textContent=activeMessage.full_name||'—';document.querySelector('#detail-email').textContent=activeMessage.email||'—';document.querySelector('#detail-date').textContent=activeMessage.created_at||'—';document.querySelector('#detail-status').textContent=labels[activeMessage.status]||activeMessage.status;document.querySelector('#detail-message').textContent=activeMessage.message||'';document.querySelector('#reply-text').value='';document.querySelector('#reply-state').textContent='';document.querySelector('#send-reply').disabled=false;modal.showModal();if(activeMessage.status==='new'){try{await setStatus(id,'read');activeMessage.status='read';document.querySelector('#detail-status').textContent=labels.read;await load()}catch(e){document.querySelector('#reply-state').textContent='Message ouvert, mais statut non mis à jour : '+e.message}}}
rows.addEventListener('click',async e=>{const open=e.target.dataset.open;if(open){openMessage(open);return}const id=e.target.dataset.delete;if(!id)return;const x=data.find(v=>String(v.id)===id);if(!confirm('Supprimer le message de '+(x?.full_name||'ce contact')+' ?'))return;const fd=new FormData();fd.set('action','delete');fd.set('id',id);try{await req(API,{method:'POST',headers:{'X-CSRF-Token':CSRF},body:fd});await load()}catch(err){state.textContent=err.message}});
document.querySelector('#reply-form').addEventListener('submit',async e=>{e.preventDefault();if(!activeMessage)return;const button=document.querySelector('#send-reply'),replyState=document.querySelector('#reply-state');button.disabled=true;replyState.textContent='Envoi en cours…';const fd=new FormData();fd.set('action','reply');fd.set('id',activeMessage.id);fd.set('reply',document.querySelector('#reply-text').value);try{await req(API,{method:'POST',headers:{'X-CSRF-Token':CSRF},body:fd});replyState.textContent='Réponse envoyée.';activeMessage.status='replied';await load();setTimeout(()=>{if(modal.open)modal.close()},650)}catch(err){replyState.textContent=err.message;button.disabled=false}});
load();
</script></body></html>