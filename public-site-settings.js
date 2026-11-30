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
      const footer = document.querySelector(".site-footer");
      if (footer) {
        let details = footer.querySelector(".site-settings-footer");
        if (!details) {
          details = document.createElement("div");
          details.className = "container site-settings-footer";
          details.style.cssText = "display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px;padding-top:18px;padding-bottom:18px;border-top:1px solid #e8ded6;font-size:13px";
          const bottom = footer.querySelector(".footer-bottom");
          if (bottom) footer.insertBefore(details, bottom);
          else footer.append(details);
        }
        details.replaceChildren();
        const info = document.createElement("div");
        info.style.cssText = "display:grid;gap:5px";
        const agency = s.agency_name || "MIARADI-TRAVEL";
        const title = document.createElement("strong");
        title.textContent = agency;
        info.append(title);
        const location = [s.address, s.city, s.country].filter(Boolean).join(", ");
        if (location) { const p=document.createElement("p"); p.textContent=location; p.style.margin="0"; info.append(p); }
        if (s.phone) { const p=document.createElement("p"); p.style.margin="0"; const a=document.createElement("a"); a.href="tel:"+s.phone.replace(/[^\\d+]/g,""); a.textContent=s.phone; p.append(a); info.append(p); }
        const languages = Array.isArray(s.enabled_languages) ? s.enabled_languages : ["fr","en"];
        if (languages.length) {
          const p=document.createElement("p"); p.style.margin="0";
          p.textContent="Langues : "+languages.map(code => ({fr:"Français",en:"English",mg:"Malagasy"}[String(code).toLowerCase()] || String(code).toUpperCase()).join(" · "));
          info.append(p);
        }
        details.append(info);
        const socials = document.createElement("div");
        socials.style.cssText = "display:flex;flex-wrap:wrap;gap:12px";
        [["Facebook",s.facebook_url],["Instagram",s.instagram_url],["LinkedIn",s.linkedin_url]].forEach(([label,url]) => {
          if (!url) return;
          try { const parsed=new URL(url); if (!["https:","http:"].includes(parsed.protocol)) return; } catch (_) { return; }
          const a=document.createElement("a"); a.href=url; a.textContent=label; a.target="_blank"; a.rel="noopener noreferrer"; socials.append(a);
        });
        if (socials.childElementCount) details.append(socials);
      }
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
