(() => {
  "use strict";

  const apiUrl = new URL("backend/public/api/about-settings.php", document.baseURI).toString();
  const list = document.querySelector(".faq-list");
  if (!list) return;

  const isPublished = value => !["false", "0", "off", "no"].includes(String(value ?? "true").toLowerCase());
  const text = (selector, value) => {
    const el = document.querySelector(selector);
    if (el && typeof value === "string" && value.trim()) el.textContent = value;
  };

  function makeFaqItem(question, answer, number) {
    const details = document.createElement("details");
    details.className = "faq-item";
    const summary = document.createElement("summary");
    const num = document.createElement("span");
    num.className = "faq-number";
    num.textContent = String(number).padStart(2, "0");
    const title = document.createElement("span");
    title.textContent = question;
    const toggle = document.createElement("span");
    toggle.className = "faq-toggle";
    toggle.setAttribute("aria-hidden", "true");
    summary.append(num, title, toggle);
    const answerBox = document.createElement("div");
    answerBox.className = "faq-answer";
    const paragraph = document.createElement("p");
    paragraph.textContent = answer;
    answerBox.append(paragraph);
    details.append(summary, answerBox);
    return details;
  }

  fetch(apiUrl, { headers: { Accept: "application/json" }, cache: "no-store" })
    .then(response => {
      if (!response.ok) throw new Error("FAQ API unavailable");
      return response.json();
    })
    .then(payload => {
      const data = payload.data || {};
      text('[data-about-key="faqEyebrow"]', data.faqEyebrow);
      text('[data-about-key="faqTitle"]', data.faqTitle);
      text('[data-about-key="faqAccent"]', data.faqAccent);
      text('[data-about-key="faqIntro"]', data.faqIntro);
      text('[data-about-key="faqLink"]', data.faqLink);

      const entries = [];
      for (let i = 1; i <= 12; i++) {
        if (!isPublished(data["faqPublished" + i])) continue;
        const question = String(data["faq" + i + "Q"] || "").trim();
        const answer = String(data["faq" + i + "A"] || "").trim();
        if (question && answer) entries.push({ question, answer });
      }

      let extras = data.faqExtraItems || [];
      if (typeof extras === "string") {
        try { extras = JSON.parse(extras); } catch (_) { extras = []; }
      }
      if (Array.isArray(extras)) {
        extras.forEach(item => {
          if (!item || !isPublished(item.published)) return;
          const question = String(item.question || "").trim();
          const answer = String(item.answer || "").trim();
          if (question && answer) entries.push({ question, answer });
        });
      }

      list.replaceChildren();
      entries.forEach((entry, index) => {
        const item = makeFaqItem(entry.question, entry.answer, index + 1);
        if (index === 0) item.open = true;
        list.append(item);
      });
      if (!entries.length) {
        const empty = document.createElement("p");
        empty.className = "faq-empty";
        empty.textContent = "Aucune question publiée pour le moment.";
        list.append(empty);
      }
    })
    .catch(error => {
      console.warn("[MIARADI] Impossible de synchroniser la FAQ avec l’administration :", error);
    });
})();
