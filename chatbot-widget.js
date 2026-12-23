(() => {
  "use strict";
  if (window.MiaradiChatbot) return;

  const style = document.createElement("style");
  style.textContent = `
    .miaradi-chat-panel{position:fixed;z-index:1300;right:22px;bottom:88px;width:min(390px,calc(100vw - 28px));height:min(590px,calc(100dvh - 120px));display:none;flex-direction:column;background:#fff;color:#211d1a;border:1px solid #e8e0d8;border-radius:18px;box-shadow:0 18px 55px rgba(33,29,26,.24);overflow:hidden;font:14px/1.45 "DM Sans",Arial,sans-serif}
    .miaradi-chat-panel.is-open{display:flex}
    .miaradi-chat-head{display:flex;align-items:center;justify-content:space-between;gap:12px;background:#922D20;color:#fff;padding:16px 18px}
    .miaradi-chat-head strong{font-size:15px}.miaradi-chat-head small{display:block;opacity:.85;font-size:12px;margin-top:3px}
    .miaradi-chat-close{border:0;background:transparent;color:#fff;font-size:25px;cursor:pointer;padding:2px 7px}
    .miaradi-chat-consent{padding:18px;display:flex;flex-direction:column;gap:12px}
    .miaradi-chat-consent p{margin:0;color:#5f5852}
    .miaradi-chat-consent label{display:flex;gap:9px;align-items:flex-start;font-size:12px}\n    .miaradi-chat-lead-consent{grid-column:1/-1;display:flex;gap:8px;align-items:flex-start;font-size:12px;color:#5f5852}\n    .miaradi-chat-lead-consent input{width:auto;flex:0 0 auto;margin-top:3px}
    .miaradi-chat-consent button,.miaradi-chat-send{border:0;border-radius:10px;background:#922D20;color:white;font-weight:700;padding:11px 14px;cursor:pointer}
    .miaradi-chat-consent button:disabled{opacity:.45;cursor:not-allowed}
    .miaradi-chat-messages{flex:1;overflow:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:#faf8f6}
    .miaradi-chat-bubble{max-width:88%;padding:10px 12px;border-radius:13px;white-space:pre-wrap;overflow-wrap:anywhere}
    .miaradi-chat-bubble.user{align-self:flex-end;background:#922D20;color:#fff;border-bottom-right-radius:4px}
    .miaradi-chat-bubble.assistant{align-self:flex-start;background:#fff;border:1px solid #ece5df;border-bottom-left-radius:4px}
    .miaradi-chat-compose{display:flex;gap:8px;padding:12px;border-top:1px solid #eee6df}
    .miaradi-chat-compose textarea{flex:1;min-width:0;resize:none;max-height:100px;border:1px solid #d8cec5;border-radius:10px;padding:10px;font:inherit}
    .miaradi-chat-compose button{border:0;border-radius:10px;background:#922D20;color:#fff;padding:0 14px;font-weight:700}
    .miaradi-chat-compose button:disabled{opacity:.5}
    .miaradi-chat-status{font-size:12px;color:#746b64;padding:0 14px 9px}\n    .miaradi-chat-lead{padding:10px 12px;border-top:1px solid #eee6df;background:#fff}\n    .miaradi-chat-lead summary{cursor:pointer;font-weight:700;color:#922D20}\n    .miaradi-chat-lead-fields{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:10px}\n    .miaradi-chat-lead-fields input,.miaradi-chat-lead-fields select{width:100%;min-width:0;border:1px solid #d8cec5;border-radius:8px;padding:9px;font:inherit}\n    .miaradi-chat-lead-fields button{grid-column:1/-1;border:0;border-radius:8px;background:#922D20;color:#fff;padding:10px;font-weight:700}\n    @media(max-width:420px){.miaradi-chat-lead-fields{grid-template-columns:1fr}}
    @media(max-width:520px){.miaradi-chat-panel{right:14px;bottom:76px;height:min(650px,calc(100dvh - 100px))}}
  `;
  document.head.append(style);

  const panel = document.createElement("section");
  panel.className = "miaradi-chat-panel";
  panel.setAttribute("role", "dialog");
  panel.setAttribute("aria-label", "Conseiller virtuel MIARADI-TRAVEL");
  panel.setAttribute("aria-modal", "false");
  panel.innerHTML = `
    <header class="miaradi-chat-head"><div><strong>Conseiller MIARADI</strong><small>Informations sur nos voyages à Madagascar</small></div><button type="button" class="miaradi-chat-close" aria-label="Fermer le chat">×</button></header>
    <div class="miaradi-chat-consent">
      <p>Posez vos questions sur nos circuits à Madagascar. Vos messages servent à répondre à vos questions et ne sont pas enregistrés dans l’historique MIARADI-TRAVEL. N’envoyez pas d’informations sensibles.</p>
      <button type="button" class="miaradi-chat-start">Commencer la conversation</button>
      <small>Vous pouvez aussi utiliser le <a href="contact.html#contact-form">formulaire de contact</a>.</small>
    </div>
    <div class="miaradi-chat-messages" aria-live="polite" hidden></div>
    <div class="miaradi-chat-status" aria-live="polite" hidden></div>
    <details class="miaradi-chat-lead" hidden>
      <summary>Préparer une demande de devis (facultatif)</summary>
      <form class="miaradi-chat-lead-fields">
        <input name="name" autocomplete="name" maxlength="180" placeholder="Nom complet" aria-label="Nom complet">
        <input name="email" type="email" autocomplete="email" maxlength="254" placeholder="Adresse e-mail" aria-label="Adresse e-mail">
        <input name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="Téléphone" aria-label="Téléphone">
        <select name="circuitId" aria-label="Circuit souhaité"><option value="">Circuit souhaité</option></select>
        <input name="departureDate" type="date" aria-label="Date de départ">
        <input name="returnDate" type="date" aria-label="Date de retour">
        <input name="travelerCount" type="number" min="1" max="100" step="1" placeholder="Nombre de voyageurs" aria-label="Nombre de voyageurs">
        <label class="miaradi-chat-lead-consent"><input name="leadConsent" type="checkbox" required><span>J’accepte la transmission et l’enregistrement de ces informations par MIARADI-TRAVEL pour traiter ma demande de devis.</span></label>
        <button type="submit">Transmettre ma demande de devis</button>
      </form>
    </details>
    <form class="miaradi-chat-compose" hidden><textarea rows="1" maxlength="2000" aria-label="Votre message" placeholder="Écrivez votre question…"></textarea><button type="submit">Envoyer</button></form>
  `;
  document.body.append(panel);

  const consentView = panel.querySelector(".miaradi-chat-consent");
  const startButton = panel.querySelector(".miaradi-chat-start");
  const messages = panel.querySelector(".miaradi-chat-messages");
  const status = panel.querySelector(".miaradi-chat-status");
  const form = panel.querySelector(".miaradi-chat-compose");
  const leadPanel = panel.querySelector(".miaradi-chat-lead");
  const leadForm = panel.querySelector(".miaradi-chat-lead-fields");
  const textarea = form.querySelector("textarea");
  const sendButton = form.querySelector("button");
  let chatStarted = false;
  const chatHistory = [];
  let circuitsLoaded = false;
  let visitorKey = "";
  try {
    visitorKey = sessionStorage.getItem("miaradi-chat-visitor") || "";
    if (!/^[a-f0-9]{64}$/.test(visitorKey)) {
      const bytes = new Uint8Array(32);
      crypto.getRandomValues(bytes);
      visitorKey = [...bytes].map(b => b.toString(16).padStart(2, "0")).join("");
      sessionStorage.setItem("miaradi-chat-visitor", visitorKey);
    }
  } catch (_) {
    const bytes = new Uint8Array(32);
    crypto.getRandomValues(bytes);
    visitorKey = [...bytes].map(b => b.toString(16).padStart(2, "0")).join("");
  }

  const addMessage = (text, role) => {
    const bubble = document.createElement("div");
    bubble.className = "miaradi-chat-bubble " + role;
    bubble.textContent = text;
    messages.append(bubble);
    messages.scrollTop = messages.scrollHeight;
  };
  const setStatus = (text) => { status.textContent = text; status.hidden = !text; };

  const loadCircuits = () => {
    if (circuitsLoaded) return;
    circuitsLoaded = true;
    fetch("backend/public/api/circuits.php?lang=fr", {headers:{Accept:"application/json"}}).then(r => r.ok ? r.json() : null).then(data => { const select = leadForm.elements.circuitId; (data?.data || []).forEach(item => { const option = document.createElement("option"); option.value = String(item.id); option.textContent = item.title; select.append(option); }); }).catch(() => { circuitsLoaded = false; });
  };
  const showQuoteForm = () => { leadPanel.hidden = false; leadPanel.open = true; loadCircuits(); };
  const isQuoteRequest = (text) => /\b(devis|demande de prix|prix personnalisé|tarif personnalisé|quote|quotation|estimate|réserver|réservation|booking|mangataka devis)\b/i.test(text);
  startButton.addEventListener("click", () => {
    chatStarted = true;
    consentView.hidden = true;
    messages.hidden = false;
    form.hidden = false;
    addMessage("Bonjour, je suis le conseiller virtuel de MIARADI-TRAVEL. Quelle information recherchez-vous sur nos circuits à Madagascar ?", "assistant");
    textarea.focus();
  });
  panel.querySelector(".miaradi-chat-close").addEventListener("click", () => panel.classList.remove("is-open"));
  leadForm.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!chatStarted || !leadForm.elements.leadConsent.checked) return;
    const values = new FormData(leadForm);
    const payload = {visitorKey, consent:true};
    for (const field of ["name","email","phone","departureDate","returnDate","travelerCount","circuitId"]) {
      const value = String(values.get(field) || "").trim();
      if (value) payload[field] = field === "travelerCount" || field === "circuitId" ? Number(value) : value;
    }
    const submit = leadForm.querySelector("button");
    submit.disabled = true;
    setStatus("Transmission de vos informations…");
    try {
      const response = await fetch("backend/public/api/chatbot-lead.php", {method:"POST",headers:{"Content-Type":"application/json","Accept":"application/json"},body:JSON.stringify(payload)});
      const data = await response.json().catch(()=>({}));
      if (!response.ok) throw new Error(data?.error?.message || "Impossible de transmettre vos informations.");
      setStatus(data.message || "Vos informations ont été transmises.");
    } catch(error) {
      setStatus(error.message || "Une erreur est survenue.");
    } finally { submit.disabled = false; }
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const message = textarea.value.trim();
    if (!message || !chatStarted || sendButton.disabled) return;
    addMessage(message, "user");
    chatHistory.push({role:"user", content:message});
    textarea.value = "";
    sendButton.disabled = true;
    setStatus("Le conseiller prépare une réponse…");
    try {
      const response = await fetch("backend/public/api/chatbot.php", {
        method: "POST",
        headers: {"Content-Type":"application/json","Accept":"application/json"},
        body: JSON.stringify({message, visitorKey, history:chatHistory})
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(data?.error?.message || "Le service est momentanément indisponible.");
      addMessage(data.reply, "assistant");
      chatHistory.push({role:"assistant", content:data.reply});
      if (data.showQuoteForm || isQuoteRequest(message) || isQuoteRequest(data.reply)) showQuoteForm();
      setStatus("");
    } catch (error) {
      setStatus(error.message || "Impossible d’envoyer le message. Réessayez.");
    } finally {
      sendButton.disabled = false;
      textarea.focus();
    }
  });
  window.MiaradiChatbot = {
    open() {
      panel.classList.add("is-open");
      if (!chatStarted) startButton.focus(); else textarea.focus();
    },
    close() { panel.classList.remove("is-open"); }
  };
})();