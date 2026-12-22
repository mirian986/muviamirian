/* ==========================================================================
   MUVIA — Interactions & GSAP animations (HTMX-aware)
   ========================================================================== */
(() => {
  "use strict";

  const doc = document;
  const root = doc.documentElement;
  const body = doc.body;
  const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

  root.classList.add("js");

  /* ------------------------------------------------------------------------
     Basic UI (works with or without motion)
     ------------------------------------------------------------------------ */
  const header = doc.getElementById("siteHeader");
  const progressBar = doc.getElementById("scrollProgress");
  const menuToggle = doc.querySelector(".menu-toggle");
  const navPanel = doc.getElementById("navPanel");
  const navClose = doc.querySelector(".nav-panel__close");
  const navPanelLinks = Array.from(doc.querySelectorAll(".nav-panel__link"));
  const yearEl = doc.getElementById("year");

  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  /* Active nav based on the current URL (updates on HTMX swaps and history). */
  const syncNavActive = () => {
    const here = window.location.pathname;
    doc.querySelectorAll(".nav__link").forEach((link) => {
      let path = "";
      try {
        path = new URL(link.href, window.location.baseURI).pathname;
      } catch {
        return;
      }
      const active = path === here;
      link.classList.toggle("is-active", active);
      if (active) link.setAttribute("aria-current", "page");
      else link.removeAttribute("aria-current");
    });
  };
  syncNavActive();

  // Header state + scroll progress
  let lastScroll = 0;
  let ticking = false;

  const updateScrollUI = () => {
    const y = window.scrollY || window.pageYOffset;
    const max = Math.max(1, root.scrollHeight - window.innerHeight);
    const ratio = Math.min(1, Math.max(0, y / max));

    if (progressBar) progressBar.style.transform = `scaleX(${ratio})`;
    if (header) {
      header.classList.toggle("is-scrolled", y > 24);
      const movingDown = y > lastScroll + 2;
      const movingUp = y < lastScroll - 2;
      if (y > 520 && movingDown && !body.classList.contains("menu-open")) {
        header.classList.add("is-hidden");
      } else if (movingUp || y < 120) {
        header.classList.remove("is-hidden");
      }
    }
    lastScroll = y;
    ticking = false;
  };

  window.addEventListener(
    "scroll",
    () => {
      if (!ticking) {
        window.requestAnimationFrame(updateScrollUI);
        ticking = true;
      }
    },
    { passive: true }
  );
  updateScrollUI();

  /* ------------------------------------------------------------------------
     Mobile menu
     ------------------------------------------------------------------------ */
  let menuOpen = false;
  let menuTimeline = null;

  const openMenu = () => {
    if (!navPanel || menuOpen) return;
    menuOpen = true;
    body.classList.add("menu-open");
    body.style.overflow = "hidden";
    navPanel.classList.add("is-open");
    navPanel.setAttribute("aria-hidden", "false");
    menuToggle.setAttribute("aria-expanded", "true");
    menuToggle.setAttribute("aria-label", "Cerrar menú");
    header.classList.remove("is-hidden");

    if (prefersReduced) return;

    if (menuTimeline) menuTimeline.kill();
    menuTimeline = gsap
      .timeline()
      .fromTo(
        navPanel,
        { clipPath: "inset(0 0 100% 0)" },
        { clipPath: "inset(0 0 0% 0)", duration: 0.72, ease: "power4.out" }
      )
      .from(
        navPanelLinks,
        { y: 34, autoAlpha: 0, duration: 0.55, stagger: 0.055, ease: "power3.out" },
        "-=0.42"
      )
      .from(
        ".nav-panel__foot",
        { autoAlpha: 0, y: 14, duration: 0.45, ease: "power2.out" },
        "-=0.24"
      );

    menuTimeline.eventCallback("onComplete", () => {
      if (navClose) navClose.focus({ preventScroll: true });
    });
  };

  const closeMenu = (returnFocus = false) => {
    if (!navPanel || !menuOpen) return;
    menuOpen = false;
    navPanel.setAttribute("aria-hidden", "true");
    menuToggle.setAttribute("aria-expanded", "false");
    menuToggle.setAttribute("aria-label", "Abrir menú");
    body.classList.remove("menu-open");
    body.style.overflow = "";
    header.classList.remove("is-hidden");

    if (prefersReduced || !menuTimeline) {
      navPanel.classList.remove("is-open");
      if (returnFocus) menuToggle.focus({ preventScroll: true });
      return;
    }

    menuTimeline.kill();
    gsap.to(navPanel, {
      clipPath: "inset(0 0 100% 0)",
      duration: 0.48,
      ease: "power3.inOut",
      onComplete: () => {
        navPanel.classList.remove("is-open");
        gsap.set(navPanel, { clearProps: "clipPath" });
        if (returnFocus) menuToggle.focus({ preventScroll: true });
      }
    });
  };

  if (menuToggle) {
    menuToggle.addEventListener("click", () => {
      if (menuOpen) closeMenu(true);
      else openMenu();
    });
  }
  if (navClose) navClose.addEventListener("click", () => closeMenu(true));
  navPanelLinks.forEach((link) => link.addEventListener("click", () => closeMenu(false)));

  doc.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menuOpen) closeMenu(true);
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 980 && menuOpen) closeMenu(false);
  });

  /* ------------------------------------------------------------------------
     Anchor scrolling (delegated: works with content swapped by HTMX)
     ------------------------------------------------------------------------ */
  const headerOffset = () =>
    (doc.querySelector(".site-header")?.offsetHeight || 78) + 12;

  const scrollToTarget = (target, immediate = false) => {
    if (!target) return;
    if (prefersReduced || immediate) {
      const top = target.getBoundingClientRect().top + window.scrollY - headerOffset();
      window.scrollTo({ top, behavior: "auto" });
      return;
    }
    gsap.to(window, {
      duration: 1.05,
      ease: "power3.inOut",
      scrollTo: { y: target, offsetY: headerOffset(), autoKill: true }
    });
  };

  doc.addEventListener("click", (event) => {
    const link = event.target.closest('a[href^="#"]');
    if (!link) return;
    const hash = link.getAttribute("href");
    if (!hash || hash === "#") return;
    const target = doc.querySelector(hash);
    if (!target) return;

    event.preventDefault();
    if (menuOpen) closeMenu(false);

    if (hash === "#contenido" || hash === "#inicio") {
      if (prefersReduced) window.scrollTo({ top: 0, behavior: "auto" });
      else gsap.to(window, { duration: 1, ease: "power3.inOut", scrollTo: { y: 0 } });
    } else {
      scrollToTarget(target);
    }

    if (history.pushState) history.pushState(null, "", hash);
    else window.location.hash = hash;
  });

  window.addEventListener("popstate", () => {
    if (!window.location.hash) return;
    const target = doc.querySelector(window.location.hash);
    if (target) scrollToTarget(target, true);
    syncNavActive();
  });

  /* ------------------------------------------------------------------------
     Motion
     ------------------------------------------------------------------------ */
  if (prefersReduced) return;

  gsap.registerPlugin(ScrollTrigger, SplitText, MotionPathPlugin, ScrollToPlugin);
  ScrollTrigger.config({ ignoreMobileResize: true });

  const canSplit = typeof SplitText !== "undefined";
  let ambient = [];

  /* Kill previous triggers/tweens before re-initializing after an HTMX swap. */
  const cleanMotion = () => {
    ambient.forEach((tween) => tween.kill());
    ambient = [];
    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
  };

  /* ---------- Split headings ---------- */
  const initSplitHeadings = () => {
    if (!canSplit) return;
    doc.querySelectorAll("[data-split]").forEach((heading) => {
      SplitText.create(heading, {
        type: "lines",
        mask: "lines",
        linesClass: "split-line",
        autoSplit: true,
        onSplit(self) {
          return gsap.from(self.lines, {
            yPercent: 112,
            autoAlpha: 0,
            duration: 1.05,
            stagger: 0.075,
            ease: "power4.out",
            scrollTrigger: {
              trigger: heading,
              start: "top 86%",
              once: true
            }
          });
        }
      });
    });
  };

  /* ---------- Generic reveals ---------- */
  const initReveals = () => {
    gsap.utils.toArray("[data-reveal]").forEach((element) => {
      gsap.from(element, {
        y: 36,
        autoAlpha: 0,
        duration: 0.95,
        ease: "power3.out",
        scrollTrigger: {
          trigger: element,
          start: "top 88%",
          once: true
        }
      });
    });

    gsap.utils.toArray("[data-stagger]").forEach((group) => {
      const children = Array.from(group.children);
      if (!children.length) return;
      gsap.from(children, {
        y: 30,
        autoAlpha: 0,
        duration: 0.85,
        stagger: 0.075,
        ease: "power3.out",
        scrollTrigger: {
          trigger: group,
          start: "top 86%",
          once: true
        }
      });
    });
  };

  /* ---------- Header entrance (only on the first page load) ---------- */
  const initHeaderIntro = () => {
    gsap.from(".site-header", { y: -26, autoAlpha: 0, duration: 0.7, ease: "power4.out" });
  };

  /* ---------- Hero de marca (fondo Ayaviri) ---------- */
  const initHeroBrand = () => {
    const letters = doc.querySelectorAll(".hero-hero__word .letter");
    if (!letters.length) return;

    const tl = gsap.timeline({
      defaults: { ease: "power4.out" },
      delay: 0.15
    });

    tl.from(
        letters,
        {
          opacity: 0,
          yPercent: 48,
          filter: "blur(12px)",
          duration: 1.0,
          stagger: 0.085
        }
      )
      .from(
        ".hero-hero__arc",
        { opacity: 0, y: 36, scaleX: 0.9, duration: 1.1 },
        "-=0.6"
      )
      .from(".hero-hero__msg", { opacity: 0, y: 18, duration: 0.7 }, "-=0.7")
      .from(".hero-hero__cta", { opacity: 0, y: 16, duration: 0.6 }, "-=0.5");

    ambient.push(
      gsap.to(".hero-hero__arc", {
        y: 10,
        duration: 5.2,
        ease: "sine.inOut",
        yoyo: true,
        repeat: -1
      })
    );
  };

  /* ---------- Marquee ---------- */
  const initMarquee = () => {
    doc.querySelectorAll("[data-marquee]").forEach((marquee) => {
      const track = marquee.querySelector(".marquee__track");
      if (!track) return;
      const tween = gsap.to(track, {
        xPercent: -50,
        duration: 42,
        ease: "none",
        repeat: -1
      });
      marquee.addEventListener("pointerenter", () => {
        gsap.to(tween, { timeScale: 0.25, duration: 0.5, ease: "power2.out" });
      });
      marquee.addEventListener("pointerleave", () => {
        gsap.to(tween, { timeScale: 1, duration: 0.8, ease: "power2.out" });
      });
    });
  };

  /* ---------- How it works ---------- */
  const initSteps = () => {
    const steps = gsap.utils.toArray(".step");
    const screens = gsap.utils.toArray("[data-screen]");
    const currentEl = doc.getElementById("howCurrent");
    const meter = doc.getElementById("howMeter");
    if (!steps.length) return;

    let current = -1;

    const activate = (index) => {
      if (index === current) return;
      current = index;

      steps.forEach((step, i) => step.classList.toggle("is-active", i === index));
      screens.forEach((screen, i) => {
        const isActive = i === index;
        screen.classList.toggle("is-active", isActive);
        if (!isActive) return;
        gsap.fromTo(
          screen,
          { autoAlpha: 0, y: 14 },
          { autoAlpha: 1, y: 0, duration: 0.48, ease: "power2.out" }
        );
      });

      if (currentEl) currentEl.textContent = String(index + 1).padStart(2, "0");
      if (meter) {
        gsap.to(meter, {
          width: `${((index + 1) / steps.length) * 100}%`,
          duration: 0.55,
          ease: "power2.out"
        });
      }
    };

    steps.forEach((step, index) => {
      ScrollTrigger.create({
        trigger: step,
        start: "top 66%",
        end: "bottom 42%",
        onEnter: () => activate(index),
        onEnterBack: () => activate(index)
      });
    });

    activate(0);
  };

  /* ---------- Ambient section motion ---------- */
  const initSectionMotion = () => {
    ambient.push(
      gsap.to(".bento__orbit", {
        rotation: 360,
        duration: 62,
        ease: "none",
        repeat: -1
      }),
      gsap.to(".wheel", {
        rotation: 360,
        duration: 120,
        ease: "none",
        repeat: -1
      }),
      gsap.to(".map-card__route", {
        y: -6,
        duration: 5,
        ease: "sine.inOut",
        yoyo: true,
        repeat: -1
      })
    );
  };

  /* ---------- Pointer glow on cards ---------- */
  const initGlowCards = () => {
    if (!finePointer) return;
    doc.querySelectorAll(".glow-card").forEach((card) => {
      card.addEventListener(
        "pointermove",
        (event) => {
          const rect = card.getBoundingClientRect();
          card.style.setProperty("--mx", `${event.clientX - rect.left}px`);
          card.style.setProperty("--my", `${event.clientY - rect.top}px`);
        },
        { passive: true }
      );
    });
  };

  /* ---------- Magnetic buttons ---------- */
  const initMagnetic = () => {
    if (!finePointer) return;
    doc.querySelectorAll("[data-magnetic]").forEach((element) => {
      const xTo = gsap.quickTo(element, "x", { duration: 0.45, ease: "power3.out" });
      const yTo = gsap.quickTo(element, "y", { duration: 0.45, ease: "power3.out" });

      element.addEventListener(
        "pointermove",
        (event) => {
          const rect = element.getBoundingClientRect();
          xTo((event.clientX - rect.left - rect.width / 2) * 0.14);
          yTo((event.clientY - rect.top - rect.height / 2) * 0.18);
        },
        { passive: true }
      );

      element.addEventListener("pointerleave", () => {
        xTo(0);
        yTo(0);
      });
    });
  };

  /* ---------- Content boot (runs on load and after each HTMX swap) ---------- */
  const initContentMotion = () => {
    cleanMotion();
    initReveals();
    initSplitHeadings();
    initHeroBrand();
    initMarquee();
    initSteps();
    initSectionMotion();
    initGlowCards();
    initMagnetic();
    ScrollTrigger.refresh();
  };

  let booted = false;
  const bootOnce = () => {
    if (booted) return;
    booted = true;
    initHeaderIntro();
    initContentMotion();
  };

  if (doc.fonts && doc.fonts.ready) {
    doc.fonts.ready.then(bootOnce).catch(bootOnce);
    // Never let a slow font request block the page for long.
    window.setTimeout(bootOnce, 900);
  } else {
    window.addEventListener("load", bootOnce);
  }

  window.addEventListener("load", () => ScrollTrigger.refresh());

  /* ------------------------------------------------------------------------
     HTMX: re-init after swapping a section into #contenido
     ------------------------------------------------------------------------ */
  doc.body.addEventListener("htmx:afterSettle", () => {
    syncNavActive();
    window.scrollTo({ top: 0, behavior: "auto" });
    if (!prefersReduced) initContentMotion();
  });
})();