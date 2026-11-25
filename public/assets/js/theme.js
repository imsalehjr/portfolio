"use strict";
(() => {
  try {
    const stored = localStorage.getItem("theme");
    if (stored === "dark" || stored === "light") document.documentElement.dataset.theme = stored;
  } catch {
    document.documentElement.removeAttribute("data-theme");
  }
})();
