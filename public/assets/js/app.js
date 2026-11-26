"use strict";
(() => {
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  function initStage() {
    const stage = document.querySelector("[data-stage]");
    const swap = document.querySelector("[data-swap]");
    if (!stage) return;
    const items = Array.from(stage.querySelectorAll(".stage-item"));
    const tabs = Array.from(stage.querySelectorAll("[data-show]"));
    const pauseBtn = stage.querySelector("[data-pause]");
    if (items.length < 2 || tabs.length !== items.length) return;
    let index = 0;
    let timer;
    let stopped = reducedMotion.matches;
    let inView = true;
    let hovering = false;
    const show = (next) => {
      index = (next + items.length) % items.length;
      items.forEach((item, i) => {
        const active = i === index;
        item.classList.toggle("is-active", active);
        if (active) item.removeAttribute("aria-hidden");
        else item.setAttribute("aria-hidden", "true");
      });
      tabs.forEach((tab, i) => tab.setAttribute("aria-pressed", String(i === index)));
      if (swap) {
        swap.textContent = items[index].dataset.type ?? "";
        swap.classList.remove("is-changing");
        void swap.offsetWidth;
        swap.classList.add("is-changing");
      }
    };
    const tick = () => {
      if (!stopped && inView && !hovering && !document.hidden) show(index + 1);
    };
    const start = () => {
      window.clearInterval(timer);
      if (!stopped) timer = window.setInterval(tick, 4200);
    };
    const setStopped = (value) => {
      stopped = value;
      if (pauseBtn) {
        pauseBtn.setAttribute("aria-label", (stopped ? pauseBtn.dataset.labelPlay : pauseBtn.dataset.labelPause) ?? "");
        const use = pauseBtn.querySelector("use");
        use?.setAttribute("href", stopped ? "#i-play" : "#i-pause");
      }
      start();
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => {
        show(i);
        setStopped(true);
      });
    });
    if (pauseBtn && !reducedMotion.matches) {
      pauseBtn.hidden = false;
      pauseBtn.addEventListener("click", () => setStopped(!stopped));
    }
    stage.addEventListener("pointerenter", () => {
      hovering = true;
    });
    stage.addEventListener("pointerleave", () => {
      hovering = false;
    });
    stage.addEventListener("focusin", () => {
      hovering = true;
    });
    stage.addEventListener("focusout", () => {
      hovering = false;
    });
    if ("IntersectionObserver" in window) {
      new IntersectionObserver((entries) => {
        inView = entries[0].isIntersecting;
      }).observe(stage);
    }
    reducedMotion.addEventListener("change", () => {
      if (reducedMotion.matches) {
        setStopped(true);
        if (pauseBtn) pauseBtn.hidden = true;
      }
    });
    setStopped(stopped);
  }
  function initStickyCta() {
    const bar = document.querySelector("[data-sticky-cta]");
    if (!bar || !("IntersectionObserver" in window)) return;
    const watched = Array.from(document.querySelectorAll(".hero-actions, #contact, .page-actions"));
    const visible = new Set();
    const update = () => {
      const hide = visible.size > 0;
      bar.classList.toggle("is-hidden", hide);
      document.documentElement.classList.toggle("cta-hidden", hide);
    };
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) visible.add(entry.target);
        else visible.delete(entry.target);
      });
      update();
    }, { rootMargin: "0px 0px -10% 0px" });
    watched.forEach((el) => observer.observe(el));
  }
  function initHeader() {
    const update = () => {
      document.body.classList.toggle("is-scrolled", window.scrollY > 8);
    };
    update();
    window.addEventListener("scroll", update, { passive: true });
  }
  function isContactValid(value) {
    const v = value.trim();
    if (v.includes("@")) return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) && v.length <= 254;
    const digits = v.replace(/[\s\-().]/g, "");
    return /^(\+|00)[1-9]\d{7,14}$/.test(digits) || /^0[1-9]\d{8}$/.test(digits);
  }
  function initForm() {
    const form = document.querySelector("[data-contact-form]");
    if (!form) return;
    const messages = {
      name: form.dataset.msgName ?? "",
      contact: form.dataset.msgContact ?? "",
      contactInvalid: form.dataset.msgContactInvalid ?? "",
      message: form.dataset.msgMessage ?? ""
    };
    const summary = form.querySelector("[data-error-summary]");
    if (summary) window.addEventListener("load", () => summary.focus({ preventScroll: true }));
    const fieldError = (input, text) => {
      const id = `${input.id === "contact-way" ? "contact" : input.name}-error`;
      let el = document.getElementById(id);
      const hint = input.id === "message" ? "message-hint" : "";
      if (text) {
        if (!el) {
          el = document.createElement("p");
          el.className = "field-error";
          el.id = id;
          input.closest(".field")?.appendChild(el);
        }
        el.textContent = text;
        input.setAttribute("aria-invalid", "true");
        input.setAttribute("aria-describedby", [hint, id].filter(Boolean).join(" "));
      } else {
        el?.remove();
        input.removeAttribute("aria-invalid");
        if (hint) input.setAttribute("aria-describedby", hint);
        else input.removeAttribute("aria-describedby");
      }
    };
    const check = (input) => {
      const value = input.value.trim();
      if (input.name === "name") return value.length < 2 ? messages.name : null;
      if (input.name === "contact") {
        if (value === "") return messages.contact;
        return isContactValid(value) ? null : messages.contactInvalid;
      }
      if (input.name === "message") return value.length < 10 ? messages.message : null;
      return null;
    };
    const inputs = Array.from(form.querySelectorAll("input[required], textarea[required]"));
    inputs.forEach((input) => {
      input.addEventListener("blur", (event) => {
        const next = event.relatedTarget;
        if (next && next.matches('button[type="submit"]')) return;
        if (input.value.trim() !== "" || input.hasAttribute("aria-invalid")) fieldError(input, check(input));
      });
      input.addEventListener("input", () => {
        if (input.hasAttribute("aria-invalid")) fieldError(input, check(input));
      });
    });
    form.addEventListener("submit", (event) => {
      let first = null;
      inputs.forEach((input) => {
        const error = check(input);
        fieldError(input, error);
        if (error && !first) first = input;
      });
      if (first) {
        event.preventDefault();
        first.focus();
        return;
      }
      const button = form.querySelector('button[type="submit"]');
      if (button) {
        if (form.dataset.sending === "1") {
          event.preventDefault();
          return;
        }
        form.dataset.sending = "1";
        button.setAttribute("aria-disabled", "true");
        button.textContent = form.dataset.msgSending ?? "";
      }
    });
  }
  function initTheme() {
    const button = document.querySelector("[data-theme-toggle]");
    const meta = document.querySelector("[data-theme-color]");
    const root = document.documentElement;
    const system = window.matchMedia("(prefers-color-scheme: dark)");
    if (!button) return;
    const current = () => {
      const set = root.dataset.theme;
      if (set === "dark" || set === "light") return set;
      return system.matches ? "dark" : "light";
    };
    const sync = () => {
      const dark = current() === "dark";
      button.setAttribute("aria-pressed", String(dark));
      meta?.setAttribute("content", dark ? "#121017" : "#f6f5f9");
    };
    button.hidden = false;
    const apply = (next) => {
      root.dataset.theme = next;
      try {
        localStorage.setItem("theme", next);
      } catch {
        root.dataset.theme = next;
      }
      sync();
    };
    button.addEventListener("click", () => {
      const next = current() === "dark" ? "light" : "dark";
      const doc = document;
      if (!doc.startViewTransition || reducedMotion.matches) {
        apply(next);
        return;
      }
      const rect = button.getBoundingClientRect();
      const x = rect.left + rect.width / 2;
      const y = rect.top + rect.height / 2;
      const r = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
      root.style.setProperty("--reveal-x", `${x}px`);
      root.style.setProperty("--reveal-y", `${y}px`);
      root.style.setProperty("--reveal-r", `${r}px`);
      doc.startViewTransition(() => apply(next));
    });
    system.addEventListener("change", sync);
    sync();
  }
  function initLangToggle() {
    const link = document.querySelector("[data-lang-toggle]");
    if (!link) return;
    link.addEventListener("click", (event) => {
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0 || reducedMotion.matches) return;
      event.preventDefault();
      link.classList.add("is-switching");
      window.setTimeout(() => {
        window.location.href = link.href;
      }, 320);
    });
    window.addEventListener("pageshow", () => link.classList.remove("is-switching"));
  }
  document.addEventListener("DOMContentLoaded", () => {
    initTheme();
    initLangToggle();
    initHeader();
    initStage();
    initStickyCta();
    initForm();
  });
  function loadMotion() {
    const src = document.querySelector("script[data-motion]")?.dataset.motion;
    if (!src || reducedMotion.matches) return;
    const inject = () => {
      const script = document.createElement("script");
      script.src = src;
      script.async = true;
      document.body.appendChild(script);
    };
    const idle = window.requestIdleCallback;
    if (idle) idle(inject, { timeout: 1500 });
    else window.setTimeout(inject, 200);
  }
  if (document.readyState === "complete") loadMotion();
  else window.addEventListener("load", loadMotion, { once: true });
})();
