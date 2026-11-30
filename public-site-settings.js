(() => {
  "use strict";
  const api = new URL("backend/public/api/public-site-settings.php", document.baseURI).toString();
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
        socials.setAttribute("aria-label", "Réseaux sociaux");
        socials.style.cssText = "display:flex;flex-wrap:wrap;align-items:center;gap:12px";
        const socialItems = [
          { label:"Facebook", url:s.facebook_url, path:"M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1V10H7.7v3h2.7v8h3.1Z" },
          { label:"Instagram", url:s.instagram_url, path:"M7 2.8h10A4.2 4.2 0 0 1 21.2 7v10a4.2 4.2 0 0 1-4.2 4.2H7A4.2 4.2 0 0 1 2.8 17V7A4.2 4.2 0 0 1 7 2.8Zm0 2A2.2 2.2 0 0 0 4.8 7v10A2.2 2.2 0 0 0 7 19.2h10a2.2 2.2 0 0 0 2.2-2.2V7A2.2 2.2 0 0 0 17 4.8H7Zm5 2.4a4.8 4.8 0 1 1 0 9.6 4.8 4.8 0 0 1 0-9.6Zm0 2a2.8 2.8 0 1 0 0 5.6 2.8 2.8 0 0 0 0-5.6Zm5.1-3.1a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2Z" },
          { label:"LinkedIn", url:s.linkedin_url, path:"M5.2 3.5a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6ZM3.6 8.5h3.2V20H3.6V8.5Zm5.2 0h3.1v1.6h.1a3.4 3.4 0 0 1 3.1-1.8c3.3 0 3.9 2.2 3.9 5V20h-3.2v-5.9c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V20H8.8V8.5Z" }
        ];
        socialItems.forEach(({label,url,path}) => {
          if (!url) return;
          try { const parsed=new URL(url); if (!["https:","http:"].includes(parsed.protocol)) return; } catch (_) { return; }
          const a=document.createElement("a");
          a.href=url; a.setAttribute("aria-label",label); a.title=label;
          a.target="_blank"; a.rel="noopener noreferrer";
          a.style.cssText="display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border:1px solid #e8ded6;border-radius:50%;color:#922d20;background:#fff;transition:background .2s,color .2s";
          const svg=document.createElementNS("http://www.w3.org/2000/svg","svg");
          svg.setAttribute("viewBox","0 0 24 24"); svg.setAttribute("width","19"); svg.setAttribute("height","19"); svg.setAttribute("aria-hidden","true");
          const shape=document.createElementNS("http://www.w3.org/2000/svg","path"); shape.setAttribute("d",path); shape.setAttribute("fill","currentColor"); svg.append(shape); a.append(svg);
          a.addEventListener("mouseenter",()=>{a.style.background="#922d20";a.style.color="#fff";});
          a.addEventListener("mouseleave",()=>{a.style.background="#fff";a.style.color="#922d20";});
          socials.append(a);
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
    .catch(error => { console.warn("[MIARADI-TRAVEL] Impossible de charger les paramètres du pied de page :", error); });
})();
