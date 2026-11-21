(function () {
  "use strict";

  const body = document.body;

  /* Header background + back-to-top visibility on scroll */
  const toTop = document.getElementById("to-top");
  function onScroll() {
    const y = window.scrollY;
    body.classList.toggle("scrolled", y > 60);
    if (toTop) toTop.classList.toggle("show", y > 500);
  }
  document.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* Mobile navigation */
  const toggle = document.querySelector(".nav-toggle");
  function setNav(open) {
    body.classList.toggle("nav-open", open);
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    toggle.querySelector("i").className = open ? "bi bi-x" : "bi bi-list";
  }
  if (toggle) {
    toggle.addEventListener("click", () => setNav(!body.classList.contains("nav-open")));
    document.querySelectorAll("#navmenu a").forEach((a) =>
      a.addEventListener("click", () => setNav(false))
    );
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && body.classList.contains("nav-open")) setNav(false);
    });
  }

  /* Highlight the nav link for the section in view */
  const links = document.querySelectorAll('.nav ul a[href^="#"]');
  if ("IntersectionObserver" in window && links.length) {
    const map = new Map();
    links.forEach((a) => {
      const s = document.querySelector(a.getAttribute("href"));
      if (s) map.set(s, a);
    });
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            links.forEach((l) => l.classList.remove("active"));
            map.get(entry.target).classList.add("active");
          }
        });
      },
      { rootMargin: "-45% 0px -50% 0px" }
    );
    map.forEach((_, section) => io.observe(section));
  }

  /* Client logo strip: slow auto-scroll that people can swipe, drag or scroll themselves */
  document.querySelectorAll("[data-marquee]").forEach((strip) => {
    const track = strip.querySelector(".marquee-track");
    const originals = [...track.children];
    if (!originals.length) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const canHover = window.matchMedia("(hover: hover)").matches;
    const SPEED = 38;        // px per second
    const IDLE_MS = 2200;    // resume auto-scroll this long after the last touch/scroll

    let setWidth = 0;        // width of one full set of logos
    let pos = 0;             // precise scroll position (scrollLeft rounds)
    let lastSet = 0;         // last value we wrote, to tell our scrolling from the visitor's
    let lastUser = 0;
    let hovering = false;
    let pointerDown = false;
    let onScreen = true;

    const cloneOf = (li) => {
      const c = li.cloneNode(true);
      c.dataset.clone = "";
      c.setAttribute("aria-hidden", "true");
      return c;
    };

    const build = () => {
      track.querySelectorAll("[data-clone]").forEach((n) => n.remove());
      // Lock each logo's box to its rendered width so copies never change size after they're added.
      originals.forEach((li) => { li.style.width = ""; });
      originals.forEach((li) => { li.style.width = li.getBoundingClientRect().width + "px"; });
      // One "set" must be at least as wide as the strip...
      let guard = 0;
      while (track.scrollWidth < strip.clientWidth && guard++ < 10) {
        originals.forEach((li) => track.append(cloneOf(li)));
      }
      const set = [...track.children];
      // ...then keep three copies so it can be scrolled either way without reaching an end.
      set.forEach((li) => track.append(cloneOf(li)));
      set.forEach((li) => track.append(cloneOf(li)));
      setWidth = track.children[set.length].offsetLeft - track.children[0].offsetLeft;
      pos = setWidth;
      write();
      watchCenter();
    };

    const write = () => {
      lastSet = Math.round(pos);
      strip.scrollLeft = lastSet;
    };

    // Jump by one set when getting close to either end (invisible because the copies are identical).
    const wrap = () => {
      if (!setWidth || pointerDown) return;
      if (pos < setWidth * 0.5) { pos += setWidth; write(); }
      else if (pos > setWidth * 1.5) { pos -= setWidth; write(); }
    };

    strip.addEventListener("scroll", () => {
      if (Math.abs(strip.scrollLeft - lastSet) > 2) {
        // The visitor moved it (swipe, trackpad, keyboard, drag).
        lastUser = performance.now();
        pos = strip.scrollLeft;
        lastSet = strip.scrollLeft;
        wrap();
      }
    }, { passive: true });

    if (canHover) {
      strip.addEventListener("mouseenter", () => (hovering = true));
      strip.addEventListener("mouseleave", () => { hovering = false; lastUser = performance.now(); });
    }

    // Touch: native swipe with momentum. Just remember that a finger is down.
    strip.addEventListener("touchstart", () => { pointerDown = true; lastUser = performance.now(); }, { passive: true });
    strip.addEventListener("touchend", () => { pointerDown = false; lastUser = performance.now(); }, { passive: true });
    strip.addEventListener("touchcancel", () => { pointerDown = false; }, { passive: true });

    // Mouse: click-and-drag to scroll.
    let dragX = 0, dragStart = 0, moved = false;
    strip.addEventListener("mousedown", (e) => {
      if (e.button !== 0) return;
      pointerDown = true; moved = false;
      dragX = e.clientX; dragStart = strip.scrollLeft;
      e.preventDefault();
    });
    window.addEventListener("mousemove", (e) => {
      if (!pointerDown || e.buttons !== 1) return;
      const dx = e.clientX - dragX;
      if (Math.abs(dx) > 3) { moved = true; strip.classList.add("is-dragging"); }
      pos = dragStart - dx;
      write();
      lastUser = performance.now();
    });
    window.addEventListener("mouseup", () => {
      if (!pointerDown) return;
      pointerDown = false;
      strip.classList.remove("is-dragging");
      lastUser = performance.now();
      wrap();
    });
    strip.addEventListener("click", (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);

    // Only animate while the strip is on screen and the tab is visible.
    if ("IntersectionObserver" in window) {
      new IntersectionObserver((en) => { onScreen = en[0].isIntersecting; }).observe(strip);
    }

    let prev = performance.now();
    const tick = (now) => {
      const dt = Math.min(64, now - prev) / 1000;
      prev = now;
      const idle = now - lastUser > IDLE_MS;
      if (!reduceMotion && onScreen && !document.hidden && idle && !hovering && !pointerDown && setWidth) {
        pos += SPEED * dt;
        write();
        wrap();
      }
      requestAnimationFrame(tick);
    };

    // On touch screens, the logo passing the centre turns to full colour.
    let io;
    const watchCenter = () => {
      if (io) io.disconnect();
      if (canHover || !("IntersectionObserver" in window)) return;
      io = new IntersectionObserver(
        (entries) => entries.forEach((en) => en.target.classList.toggle("is-center", en.isIntersecting)),
        { root: strip, rootMargin: "0px -36% 0px -36%" }
      );
      track.querySelectorAll("img").forEach((img) => io.observe(img));
    };

    let w = window.innerWidth;
    window.addEventListener("resize", () => { if (window.innerWidth !== w) { w = window.innerWidth; build(); } });

    const start = () => { build(); requestAnimationFrame(tick); };
    if (document.readyState === "complete") start(); else window.addEventListener("load", start);
  });

  /* Footer year */
  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();

  /* Third-party widgets */
  window.addEventListener("load", () => {
    if (window.AOS) AOS.init({ duration: 700, easing: "ease-out-cubic", once: true, offset: 60 });
    if (window.PureCounter) new PureCounter();
  });

  /* ---------------- Contact form ---------------- */
  const form = document.getElementById("contact-form");
  if (!form) return;

  const status = document.getElementById("form-status");
  const button = form.querySelector('button[type="submit"]');
  const label = button.querySelector(".btn-label");

  function showStatus(type, message) {
    status.className = "form-status show " + type;
    status.textContent = message;
  }

  function setSending(sending) {
    button.disabled = sending;
    button.classList.toggle("is-sending", sending);
    label.textContent = sending ? "Sending…" : "Send Message";
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    status.className = "form-status";
    form.querySelectorAll(".field.invalid").forEach((f) => f.classList.remove("invalid"));

    if (!form.checkValidity()) {
      form.querySelectorAll(":invalid").forEach((el) => el.closest(".field")?.classList.add("invalid"));
      form.reportValidity();
      return;
    }

    setSending(true);
    try {
      const res = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
      });

      let data = null;
      try { data = await res.json(); } catch (_) { /* non-JSON response, e.g. PHP not running */ }

      if (res.ok && data && data.ok) {
        showStatus("success", data.message || "Thank you, your message has been sent. We will be in touch shortly.");
        form.reset();
      } else {
        if (data && data.field) {
          const el = form.elements[data.field];
          if (el) el.closest(".field")?.classList.add("invalid");
        }
        showStatus(
          "error",
          (data && data.message) ||
            "Sorry, your message could not be sent. Please try again or email us at info@almahfouzlawfirm.com."
        );
      }
    } catch (err) {
      showStatus("error", "Network error. Please check your connection and try again.");
    } finally {
      setSending(false);
    }
  });
})();
