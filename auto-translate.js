(() => {
  "use strict";

  const script = document.currentScript;
  const endpoint = script?.dataset.endpoint || "backend/public/api/translate.php";
  const STORAGE_KEY = "miaradi-auto-language";
  const originalText = new WeakMap();
  const originalAttributes = new WeakMap();
  const cache = new Map();
  let selectedLanguage = "fr";
  let observer;
  let translating = false;
  let scheduled = false;

  const ignoredTags = new Set([
    "SCRIPT", "STYLE", "NOSCRIPT", "TEXTAREA", "INPUT", "SELECT",
    "OPTION", "CODE", "PRE", "SVG", "PATH", "IFRAME", "KBD"
  ]);
  const translatableAttributes = ["placeholder", "title", "alt", "aria-label"];

  function shouldIgnore(node) {
    const parent = node.nodeType === Node.TEXT_NODE ? node.parentElement : node;
    if (!parent || ignoredTags.has(parent.tagName)) return true;
    return Boolean(parent.closest(
      "[data-no-auto-translate], [contenteditable='true'], [translate='no'], .notranslate"
    ));
  }

  function textNodes(root = document.body) {
    const nodes = [];
    if (!root) return nodes;
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        return node.nodeValue.trim() && !shouldIgnore(node)
          ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      }
    });
    while (walker.nextNode()) nodes.push(walker.currentNode);
    return nodes;
  }

  function rememberAttributes(element) {
    if (!originalAttributes.has(element)) {
      const values = {};
      translatableAttributes.forEach(name => {
        if (element.hasAttribute(name)) values[name] = element.getAttribute(name);
      });
      originalAttributes.set(element, values);
    }
  }

  async function requestTranslations(texts, target) {
    const output = new Array(texts.length);
    const pending = [];
    const pendingIndexes = [];

    texts.forEach((text, index) => {
      const key = target + "\u0000" + text;
      if (cache.has(key)) {
        output[index] = cache.get(key);
      } else {
        pending.push(text);
        pendingIndexes.push(index);
      }
    });

    for (let start = 0; start < pending.length; start += 25) {
      const batch = pending.slice(start, start + 25);
      const indexes = pendingIndexes.slice(start, start + 25);
      try {
        const response = await fetch(endpoint, {
          method: "POST",
          headers: { "Content-Type": "application/json", "Accept": "application/json" },
          credentials: "same-origin",
          body: JSON.stringify({ source: "auto", target, texts: batch })
        });
        if (!response.ok) throw new Error("Translation request failed.");
        const payload = await response.json();
        if (!Array.isArray(payload.translations) || payload.translations.length !== batch.length) {
          throw new Error("Invalid translation response.");
        }
        payload.translations.forEach((translated, index) => {
          const key = target + "\u0000" + batch[index];
          const value = typeof translated === "string" ? translated : batch[index];
          cache.set(key, value);
          output[indexes[index]] = value;
        });
      } catch (error) {
        console.warn("[MIARADI translation] Translation unavailable.", error);
        batch.forEach((text, index) => { output[indexes[index]] = text; });
      }
    }
    return output;
  }

  async function translatePage(target = selectedLanguage, root = document.body) {
    if (!root || translating) return;
    translating = true;
    const version = target;
    try {
      const nodes = textNodes(root);
      const originals = nodes.map(node => {
        if (!originalText.has(node)) originalText.set(node, node.nodeValue);
        return originalText.get(node);
      });
      const attributeItems = [];
      const elements = root.querySelectorAll ? [root, ...root.querySelectorAll("*")] : [root];
      elements.forEach(element => {
        if (!element || element.nodeType !== Node.ELEMENT_NODE || shouldIgnore(element)) return;
        rememberAttributes(element);
        const attrs = originalAttributes.get(element) || {};
        Object.entries(attrs).forEach(([name, value]) => {
          if (value && value.trim()) attributeItems.push({ element, name, value });
        });
      });

      if (target === "fr") {
        nodes.forEach((node, index) => { node.nodeValue = originals[index]; });
        attributeItems.forEach(item => item.element.setAttribute(item.name, item.value));
        return;
      }

      const values = originals.concat(attributeItems.map(item => item.value));
      const translated = await requestTranslations(values, target);
      if (version !== selectedLanguage) return;
      nodes.forEach((node, index) => { node.nodeValue = translated[index] ?? originals[index]; });
      attributeItems.forEach((item, index) => {
        const value = translated[originals.length + index];
        if (typeof value === "string") item.element.setAttribute(item.name, value);
      });
      document.documentElement.lang = target;
    } finally {
      translating = false;
    }
  }

  async function loadLanguages() {
    try {
      const response = await fetch(endpoint, { headers: { Accept: "application/json" }, credentials: "same-origin" });
      if (!response.ok) throw new Error("Could not load supported languages.");
      const payload = await response.json();
      return Array.isArray(payload.languages) ? payload.languages : [];
    } catch (error) {
      console.warn("[MIARADI translation] Supported languages unavailable.", error);
      return [{ code: "fr", name: "French" }, { code: "en", name: "English" }];
    }
  }

  function installSelectorStyles() {
    if (document.getElementById("miaradi-translation-styles")) return;
    const style = document.createElement("style");
    style.id = "miaradi-translation-styles";
    style.textContent = `
      .miaradi-language-selector {
        appearance: auto;
        display: inline-block;
        max-width: 190px;
        min-height: 36px;
        margin: 4px 8px;
        padding: 7px 28px 7px 11px;
        border: 1px solid #e6ded7;
        border-radius: 999px;
        background: #fffdfb;
        color: #272333;
        font: inherit;
        font-size: 13px;
        line-height: 1.2;
        cursor: pointer;
      }
      .miaradi-language-selector:focus-visible {
        outline: 2px solid #8f3021;
        outline-offset: 2px;
      }
      @media (max-width: 760px) {
        .miaradi-language-selector { max-width: 145px; margin: 4px 2px; font-size: 12px; }
      }
    `;
    document.head.appendChild(style);
  }

  function makeSelector(languages) {
    installSelectorStyles();
    const oldToggle = document.querySelector(".language-toggle");
    const selector = document.createElement("select");
    selector.className = "miaradi-language-selector";
    selector.id = "miaradi-language-selector";
    selector.setAttribute("aria-label", "Select website language");
    selector.setAttribute("data-no-auto-translate", "");
    selector.title = "Translate website";

    const labels = { fr: "Français", en: "English", mg: "Malagasy", es: "Español", de: "Deutsch", it: "Italiano", pt: "Português", sw: "Kiswahili", ar: "العربية", zh: "中文", ja: "日本語" };
    const unique = new Map();
    languages.forEach(item => {
      if (item && typeof item.code === "string") unique.set(item.code.toLowerCase(), item.name || item.code.toUpperCase());
    });
    if (!unique.has("fr")) unique.set("fr", "French");
    if (!unique.has("en")) unique.set("en", "English");

    [...unique.entries()]
      .sort(([a], [b]) => a === "fr" ? -1 : b === "fr" ? 1 : a.localeCompare(b))
      .forEach(([code, name]) => {
        const option = document.createElement("option");
        option.value = code;
        option.textContent = labels[code] || name + " (" + code + ")";
        selector.appendChild(option);
      });

    if (oldToggle) oldToggle.replaceWith(selector);
    else {
      const nav = document.querySelector(".primary-nav, header nav, header");
      if (nav) nav.appendChild(selector);
      else document.body.appendChild(selector);
    }

    selector.value = unique.has(selectedLanguage) ? selectedLanguage : "fr";
    selector.addEventListener("change", async () => {
      selectedLanguage = selector.value;
      localStorage.setItem(STORAGE_KEY, selectedLanguage);
      document.documentElement.lang = selectedLanguage;
      await translatePage(selectedLanguage);
    });
    return selector;
  }

  function scheduleNewContent() {
    if (scheduled) return;
    scheduled = true;
    queueMicrotask(async () => {
      scheduled = false;
      if (!translating && selectedLanguage !== "fr") await translatePage(selectedLanguage);
    });
  }

  document.addEventListener("DOMContentLoaded", async () => {
    selectedLanguage = (localStorage.getItem(STORAGE_KEY) || "fr").toLowerCase();
    const languages = await loadLanguages();
    const codes = new Set(languages.map(item => String(item.code || "").toLowerCase()));
    if (!codes.has(selectedLanguage)) selectedLanguage = "fr";
    const selector = makeSelector(languages);
    selector.value = selectedLanguage;

    if (selectedLanguage !== "fr") await translatePage(selectedLanguage);
    observer = new MutationObserver(records => {
      const added = records.some(record => [...record.addedNodes].some(node =>
        node.nodeType === Node.ELEMENT_NODE || (node.nodeType === Node.TEXT_NODE && node.nodeValue.trim())
      ));
      if (added) scheduleNewContent();
    });
    observer.observe(document.body, { childList: true, subtree: true });
  });
})();
