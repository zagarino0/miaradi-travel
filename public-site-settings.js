(() => {
  "use strict";
  const api = "backend/public/api/public-site-settings.php";
  const cleanPhone = value => String(value || "").replace(/[^\d]/g, "");
  const setLink = (selector, value, prefix = "") => {
    const el = document.querySelector(selector);
    if (!el) return;
    if (!value) { el.hidden = true; return; }
    el.hidden = false;
    el.href = prefix + value;
  };
  fetch(api, { headers: { Accept: "application/json" }, cache: "no-store" })
    .then(response => { if (!response.ok) throw new Error("Settings unavailable"); return response.json(); })
    .then(payload => {
      const s = payload.settings || {};
      document.querySelectorAll("[data-site-setting]").forEach(el => {
        const key = el.dataset.siteSetting;
        if (typeof s[key] === "string" && s[key]) el.textContent = s[key];
      });
      const brand = document.querySelector(".site-header .brand");
      if (brand && s.agency_name) brand.setAttribute("aria-label", s.agency_name + ", accueil");
      const footerBrand = document.querySelector(".brand-footer");
      if (footerBrand && s.agency_name) footerBrand.setAttribute("aria-label", s.agency_name);
      const footerBottom = document.querySelector(".site-footer .footer-bottom");
      if (footerBottom && s.footer_text) {
        let label = footerBottom.querySelector("[data-site-footer-text]");
        if (!label) {
          label = document.createElement("span");
          label.dataset.siteFooterText = "";
          footerBottom.prepend(label);
        }
        label.textContent = s.footer_text;
      }
      const footerBrandBlock = document.querySelector(".footer-brand-block");
      if (footerBrandBlock && (s.address || s.city || s.country || s.public_email || s.phone)) {
        let contacts = footerBrandBlock.querySelector(".site-settings-contact");
        if (!contacts) {
          contacts = document.createElement("div");
          contacts.className = "site-settings-contact";
          contacts.style.cssText = "display:grid;gap:5px;margin-top:12px;font-size:13px";
          footerBrandBlock.append(contacts);
        }
        contacts.replaceChildren();
        const location = [s.address, s.city, s.country].filter(Boolean).join(", ");
        if (location) { const p=document.createElement("p"); p.textContent=location; p.style.margin="0"; contacts.append(p); }
        if (s.public_email) { const a=document.createElement("a"); a.href="mailto:"+s.public_email; a.textContent=s.public_email; contacts.append(a); }
        if (s.phone) { const a=document.createElement("a"); a.href="tel:"+s.phone.replace(/[^\d+]/g,""); a.textContent=s.phone; contacts.append(a); }
      }
      const whatsapp = document.querySelector(".miaradi-floating-contact");
      const number = cleanPhone(s.whatsapp);
      if (whatsapp) {
        if (number.length >= 8 && number.length <= 15) {
          whatsapp.href = "https://wa.me/" + number + "?text=" + encodeURIComponent("Bonjour MIARADI-TRAVEL, je souhaite obtenir des informations sur vos voyages à Madagascar.");
          whatsapp.setAttribute("aria-label", "Contacter MIARADI-TRAVEL sur WhatsApp");
        } else {
          whatsapp.href = s.phone ? "tel:" + s.phone.replace(/[^\d+]/g,"") : "#contact";
          whatsapp.setAttribute("aria-label", "Contacter MIARADI-TRAVEL");
        }
      }
      const languages = Array.isArray(s.enabled_languages) ? s.enabled_languages : ["fr","en"];
      const toggle = document.querySelector(".language-toggle");
      if (toggle && languages.length < 2) {
        toggle.hidden = true;
        if (typeof window.setLanguage === "function") window.setLanguage(languages[0] || "fr");
      } else if (typeof window.setLanguage === "function" && s.default_language && languages.includes(s.default_language)) {
        window.setLanguage(s.default_language);
      }
    })
    .catch(() => { /* Keep the public site usable when settings are unavailable. */ });
})();
