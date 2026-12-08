(() => {
  "use strict";
  const api = new URL("backend/public/api/public-site-settings.php", document.baseURI).toString();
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
      const closing = document.querySelector(".about-closing");
      if (closing && typeof s.about_closing_background_image === "string" && s.about_closing_background_image.trim()) {
        const imageUrl = s.about_closing_background_image.trim().replace(/["\\\\\n\r]/g, "");
        closing.style.backgroundImage = "linear-gradient(rgba(251,248,245,.84), rgba(251,248,245,.84)), url(\"" + imageUrl + "\")";
        closing.classList.add("has-custom-background");
      }
      document.querySelectorAll("[data-site-setting]").forEach(el => {
        const key = el.dataset.siteSetting;
        if (typeof s[key] === "string" && s[key]) el.textContent = s[key];
      });
      const brand = document.querySelector(".site-header .brand");
      if (brand && s.agency_name) brand.setAttribute("aria-label", s.agency_name + ", accueil");
      const footerBrand = document.querySelector(".brand-footer");
      if (footerBrand && s.agency_name) footerBrand.setAttribute("aria-label", s.agency_name);
      // Le texte de pied de page n'est plus ajouté séparément : le copyright unique est conservé dans le HTML.
      const footer = document.querySelector(".site-footer");
      if (footer) {
        const editorial = footer.querySelector(".footer-editorial");
        if (editorial) {
          let details = editorial.querySelector(".site-settings-footer");
          if (!details) {
            details = document.createElement("div");
            details.className = "site-settings-footer footer-agency-info";
            editorial.append(details);
          }
          details.replaceChildren();
          const agency = document.createElement("strong");
          agency.textContent = s.agency_name || "MIARADI-TRAVEL";
          details.append(agency);
          const location = [s.address, s.city, s.country].filter(Boolean).join(", ");
          if (location) {
            const p = document.createElement("p");
            p.textContent = location;
            details.append(p);
          }
          if (s.public_email) {
            const p = document.createElement("p");
            const link = document.createElement("a");
            link.href = "mailto:" + s.public_email;
            link.textContent = s.public_email;
            link.setAttribute("aria-label", "Envoyer un e-mail à MIARADI-TRAVEL");
            p.append(link);
            details.append(p);
          }
          if (s.phone) {
            const p = document.createElement("p");
            const link = document.createElement("a");
            link.href = "tel:" + String(s.phone).replace(/[^\\d+]/g, "");
            link.textContent = s.phone;
            link.setAttribute("aria-label", "Appeler MIARADI-TRAVEL");
            p.append(link);
            details.append(p);
          }
          const languages = Array.isArray(s.enabled_languages) ? s.enabled_languages : ["fr","en"];
          if (languages.length) {
            const p = document.createElement("p");
            p.textContent = "Langues : " + languages.map(code => {
              const key = String(code).toLowerCase();
              return ({fr:"Français",en:"English",mg:"Malagasy"}[key] || String(code).toUpperCase());
            }).join(" · ");
            details.append(p);
          }
          const socials = document.createElement("div");
          socials.className = "footer-agency-socials";
          socials.setAttribute("aria-label", "Réseaux sociaux");
          const socialItems = [
            { label:"Facebook", url:s.facebook_url, path:"M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1V10H7.7v3h2.7v8h3.1Z" },
            { label:"Instagram", url:s.instagram_url, path:"M7 2.8h10A4.2 4.2 0 0 1 21.2 7v10a4.2 4.2 0 0 1-4.2 4.2H7A4.2 4.2 0 0 1 2.8 17V7A4.2 4.2 0 0 1 7 2.8Zm0 2A2.2 2.2 0 0 0 4.8 7v10A2.2 2.2 0 0 0 7 19.2h10a2.2 2.2 0 0 0 2.2-2.2V7A2.2 2.2 0 0 0 17 4.8H7Zm5 2.4a4.8 4.8 0 1 1 0 9.6 4.8 4.8 0 0 1 0-9.6Zm0 2a2.8 2.8 0 1 0 0 5.6 2.8 2.8 0 0 0 0-5.6Zm5.1-3.1a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2Z" },
            { label:"LinkedIn", url:s.linkedin_url, path:"M5.2 3.5a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6ZM3.6 8.5h3.2V20H3.6V8.5Zm5.2 0h3.1v1.6h.1a3.4 3.4 0 0 1 3.1-1.8c3.3 0 3.9 2.2 3.9 5V20h-3.2v-5.9c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V20H8.8V8.5Z" }
          ];
          socialItems.forEach(({label,url,path}) => {
            if (!url) return;
            try { const parsed = new URL(url); if (!["https:","http:"].includes(parsed.protocol)) return; } catch (_) { return; }
            const a = document.createElement("a");
            a.href = url;
            a.setAttribute("aria-label", label);
            a.title = label;
            a.target = "_blank";
            a.rel = "noopener noreferrer";
            const svg = document.createElementNS("http://www.w3.org/2000/svg","svg");
            svg.setAttribute("viewBox","0 0 24 24");
            svg.setAttribute("width","18");
            svg.setAttribute("height","18");
            svg.setAttribute("aria-hidden","true");
            const shape = document.createElementNS("http://www.w3.org/2000/svg","path");
            shape.setAttribute("d",path);
            shape.setAttribute("fill","currentColor");
            svg.append(shape);
            a.append(svg);
            socials.append(a);
          });
          if (socials.childElementCount) details.append(socials);
        }
      }
      const whatsapp = document.querySelector(".miaradi-floating-contact");
      if (whatsapp) {
        // Le numéro reste privé côté API ; le point de redirection lit le numéro enregistré en administration.
        whatsapp.href = new URL("backend/public/api/whatsapp.php", document.baseURI).toString();
        whatsapp.setAttribute("aria-label", "Contacter MIARADI-TRAVEL sur WhatsApp");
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
