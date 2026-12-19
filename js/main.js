/* ==========================================================================
   Sheikh Sadman portfolio — shared behaviour
   Dependency-free. Every page works with this file missing: the menu stays
   visible, all items stay visible, lightbox links open the image itself,
   the loader never appears, the cursor and progress bar are never injected,
   counters show the values written in the HTML, and the role line keeps its
   first word.
   Modules: shared rAF loop, scroll progress, custom cursor, reveal
   (staggered), typewriter, counters, menu, header, filter, status summary,
   lightbox, contact form, print.
   Guardrails: one requestAnimationFrame loop for everything that frames;
   it stops while the tab is hidden; reduced motion skips loader, cursor,
   typewriter and count-up.
   ========================================================================== */

(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* --- Shared requestAnimationFrame loop ---------------------------------
     Participants are functions called once per frame; they return true to
     keep running and false to be removed. The loop pauses entirely while
     the tab is hidden and resumes on return. Exposed as window.__ssRaf so
     the 404 canvas can join this same loop. ----------------------------- */
  var participants = [];
  var frameId = null;
  var running = false;

  function frame(ts) {
    frameId = null;
    var list = participants.slice();
    for (var i = 0; i < list.length; i++) {
      var fn = list[i];
      if (participants.indexOf(fn) === -1) continue;
      var keep = fn(ts);
      if (!keep) {
        var at = participants.indexOf(fn);
        if (at > -1) participants.splice(at, 1);
      }
    }
    if (participants.length && !document.hidden) {
      frameId = window.requestAnimationFrame(frame);
    } else {
      running = false;
    }
  }

  function startFrames() {
    if (running || document.hidden || !participants.length) return;
    running = true;
    frameId = window.requestAnimationFrame(frame);
  }

  function stopFrames() {
    if (frameId) window.cancelAnimationFrame(frameId);
    frameId = null;
    running = false;
  }

  function addFrame(fn) {
    if (participants.indexOf(fn) === -1) participants.push(fn);
    startFrames();
  }

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) stopFrames();
    else startFrames();
  });

  window.__ssRaf = { add: addFrame };

  /* --- Easing (ported from the old theme's main.js) ---------------------- */
  function easeOutQuad(t, b, c, d) {
    return -c * (t /= d) * (t - 2) + b;
  }

  /* --- Scroll progress bar (old #scroll-progress; scaleX, transform) ----- */
  function initProgress() {
    var track = document.createElement("div");
    track.id = "scroll-progress-track";
    track.setAttribute("aria-hidden", "true");
    var bar = document.createElement("div");
    bar.id = "scroll-progress";
    bar.setAttribute("aria-hidden", "true");
    document.body.appendChild(track);
    document.body.appendChild(bar);

    var dirty = true;
    function step() {
      if (dirty) {
        dirty = false;
        var doc = document.documentElement;
        var max = doc.scrollHeight - window.innerHeight;
        var progress = 0;
        if (max > 0) {
          progress = window.scrollY / max;
          if (progress > 1) progress = 1;
          if (progress < 0) progress = 0;
        }
        bar.style.transform = "scaleX(" + progress + ")";
      }
      return dirty;
    }

    window.addEventListener(
      "scroll",
      function () {
        dirty = true;
        addFrame(step);
      },
      { passive: true }
    );
    addFrame(step);
  }

  
  /* --- Reveal: fade + 28px rise, 0.65s old easing, staggered 0.08s ------
     Skipped entirely under reduced motion (CSS pins everything visible). -- */
  function initReveal() {
    var items = document.querySelectorAll(".reveal");
    if (!items.length) return;

    if (reduceMotion || !("IntersectionObserver" in window)) {
      items.forEach(function (el) {
        el.classList.add("is-visible");
      });
      return;
    }

    // Stagger: each reveal waits 0.08s more than the reveal before it
    // among its siblings (ported from the old initReveals).
    items.forEach(function (el) {
      var siblings = Array.prototype.filter.call(el.parentNode.children, function (child) {
        return child.classList && child.classList.contains("reveal");
      });
      var index = siblings.indexOf(el);
      el.style.transitionDelay = index * 0.08 + "s";
    });

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: "0px 0px -40px 0px" }
    );

    items.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* --- Typewriter on the role line --------------------------------------
     Markup contract:
       <p class="hero__role" data-typewriter data-roles="A,B,C">
         <span class="bracket" data-bracket>[</span>
         <span class="typed">A</span>
         <span class="bracket" data-bracket>]</span>
         <span class="caret" aria-hidden="true">▌</span>
       </p>
     The list lives only in data-roles. Roles that already start with "["
     (e.g. [NEW_FOCUS]) hide the outer brackets. Reduced motion: the static
     first word stays. Pauses while the tab is hidden. ------------------- */
  function initTypewriter() {
    var host = document.querySelector("[data-typewriter]");
    if (!host || reduceMotion) return;
    var typed = host.querySelector(".typed");
    var brackets = host.querySelectorAll("[data-bracket]");
    if (!typed) return;

    function getRoles() {
      return (host.getAttribute("data-roles") || "Student,Developer,[NEW_FOCUS]")
        .split(",")
        .map(function (role) { return role.trim(); })
        .filter(function (role) { return role.length > 0; });
    }
    var roles = getRoles();
    if (roles.length < 2) return;
    document.addEventListener("ss:langchange", function () {
      var next = getRoles();
      if (next.length >= 2) {
        roles = next;
        roleIndex = 0;
        charIndex = 0;
        deleting = false;
      }
    });

    var roleIndex = 0;
    var charIndex = 0;
    var deleting = false;
    var timer = null;
    var paused = false;

    function showBrackets(word) {
      var own = word.charAt(0) === "[";
      Array.prototype.forEach.call(brackets, function (bracket) {
        bracket.hidden = own;
      });
    }

    function tick() {
      if (paused) return;
      var word = roles[roleIndex];
      if (!deleting) {
        if (charIndex === 0) showBrackets(word);
        charIndex += 1;
        typed.textContent = word.slice(0, charIndex);
        if (charIndex === word.length) {
          deleting = true;
          timer = window.setTimeout(tick, 1800);
          return;
        }
        timer = window.setTimeout(tick, 65);
      } else {
        charIndex -= 1;
        typed.textContent = word.slice(0, charIndex);
        if (charIndex === 0) {
          deleting = false;
          roleIndex = (roleIndex + 1) % roles.length;
          timer = window.setTimeout(tick, 280);
          return;
        }
        timer = window.setTimeout(tick, 35);
      }
    }

    document.addEventListener("visibilitychange", function () {
      if (document.visibilityState === "hidden") {
        paused = true;
        if (timer) {
          window.clearTimeout(timer);
          timer = null;
        }
      } else if (paused) {
        paused = false;
        tick();
      }
    });

    tick();
  }

  /* --- Count-up numbers ---------------------------------------------------
     Values live in the HTML (final numbers), so JS-off and reduced motion
     show them as written. With JS they reset to 0 on screen and count up
     through the shared rAF loop. data-decimals for 5.0-style values. ----- */
  function initCounters() {
    var els = document.querySelectorAll(".count[data-target]");
    if (!els.length || reduceMotion) return;

    function startCount(el) {
      var target = parseFloat(el.getAttribute("data-target"));
      if (isNaN(target)) return;
      var decimals = parseInt(el.getAttribute("data-decimals") || "0", 10);
      if (target === 0) return; // nothing to count
      var duration = 2000;
      var startTime = null;
      el.textContent = (0).toFixed(decimals);

      function step(ts) {
        if (startTime === null) startTime = ts;
        var elapsed = ts - startTime;
        if (elapsed > duration) elapsed = duration;
        var value = easeOutQuad(elapsed, 0, target, duration);
        el.textContent = value.toFixed(decimals);
        if (elapsed < duration) return true;
        el.textContent = target.toFixed(decimals);
        return false;
      }
      addFrame(step);
    }

    if (!("IntersectionObserver" in window)) {
      els.forEach(function (el) { startCount(el); });
      return;
    }
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            observer.unobserve(entry.target);
            startCount(entry.target);
          }
        });
      },
      { threshold: 0.3 }
    );
    els.forEach(function (el) { observer.observe(el); });
  }

/* --- Custom cursor: ring lerps, dot is instant, native pointer stays ---
     Fine pointers only; injected, so coarse pointers and JS-off visitors
     never see it. The native cursor is never hidden. --------------------- */
  function initCursor() {
    if (reduceMotion) return;
    if (!window.matchMedia("(pointer: fine)").matches) return;

    var ring = document.createElement("div");
    ring.id = "cursor-ring";
    ring.setAttribute("aria-hidden", "true");
    var dot = document.createElement("div");
    dot.id = "cursor-dot";
    dot.setAttribute("aria-hidden", "true");
    document.body.appendChild(ring);
    document.body.appendChild(dot);
    document.documentElement.classList.add("ss-cursor");

    var mouseX = window.innerWidth / 2;
    var mouseY = window.innerHeight / 2;
    var ringX = mouseX;
    var ringY = mouseY;
    var seen = false;

    function ringStep() {
      ringX += (mouseX - ringX) * 0.1;
      ringY += (mouseY - ringY) * 0.1;
      ring.style.transform =
        "translate(" + ringX + "px," + ringY + "px) translate(-50%,-50%)";
      return true; // persistent while the page is visible
    }

    document.addEventListener(
      "mousemove",
      function (event) {
        mouseX = event.clientX;
        mouseY = event.clientY;
        dot.style.transform =
          "translate(" + mouseX + "px," + mouseY + "px) translate(-50%,-50%)";
        if (!seen) {
          seen = true;
          ring.classList.add("is-on");
          dot.classList.add("is-on");
        }
        addFrame(ringStep);
      },
      { passive: true }
    );

    document.addEventListener("mouseleave", function () {
      ring.classList.add("cursor-hidden");
      dot.classList.add("cursor-hidden");
    });
    document.addEventListener("mouseenter", function () {
      ring.classList.remove("cursor-hidden");
      dot.classList.remove("cursor-hidden");
    });

    var growSelector =
      "a, button, .card, .btn, .filter-btn, input, textarea, select, summary, .shot, .cert-frame, .contact-link";
    var textSelector = "p, h1, h2, h3, h4, h5, h6, li, span, td, dd, dt";
    document.addEventListener("mouseover", function (event) {
      var target = event.target;
      if (!target || typeof target.closest !== "function") return;
      if (target.closest(growSelector)) {
        ring.classList.add("grow");
        ring.classList.remove("shrink");
      } else if (target.closest(textSelector)) {
        ring.classList.add("shrink");
        ring.classList.remove("grow");
      } else {
        ring.classList.remove("grow");
        ring.classList.remove("shrink");
      }
    });
  }

  /* --- Mobile menu: button[aria-expanded] toggles nav visibility --------- */
  function initMenu() {
    var toggle = document.querySelector("[data-menu-toggle]");
    var nav = document.getElementById("site-nav");
    if (!toggle || !nav) return;

    function isOpen() {
      return toggle.getAttribute("aria-expanded") === "true";
    }

    function setOpen(open) {
      toggle.setAttribute("aria-expanded", String(open));
      nav.classList.toggle("is-open", open);
    }

    toggle.addEventListener("click", function () {
      setOpen(!isOpen());
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && isOpen()) {
        setOpen(false);
        toggle.focus();
      }
    });

    // Follow a nav link -> close the panel (the page is changing anyway).
    nav.addEventListener("click", function (event) {
      if (event.target.closest("a")) setOpen(false);
    });

    // Click or tap outside the header -> close.
    document.addEventListener("click", function (event) {
      if (isOpen() && !event.target.closest(".site-header")) setOpen(false);
    });
  }

  /* --- Header gains a bottom border once the page scrolls ----------------
     Toggled directly in the scroll listener (cheap class flip) so the
     shared rAF loop stays the only frame loop on the page. ------------- */
  function initHeader() {
    var header = document.querySelector(".site-header");
    if (!header) return;

    function update() {
      header.classList.toggle("is-scrolled", window.scrollY > 4);
    }

    window.addEventListener("scroll", update, { passive: true });
    update();
  }

  /* --- Generic filter -----------------------------------------------------
     Markup contract (groups and search compose over the same items):
       <div data-filter-group data-filter-key="status"
            data-filter-items="#list .course">    <- selector for the items
         <button data-filter-value="all" aria-pressed="true">All</button>
         ...
       </div>
       <input data-search data-filter-items="#list .course">
       <p data-filter-empty hidden>...</p>        <- shown when zero items match
     Items carry data-<key> (e.g. data-status). "all" shows everything.
     Several groups sharing a selector combine (status AND topic, etc.).
     Without JS no filtering runs, so every item stays visible. --------- */
  function initFilters() {
    var groups = Array.prototype.slice.call(document.querySelectorAll("[data-filter-group]"));
    var searches = Array.prototype.slice.call(document.querySelectorAll("[data-search]"));
    if (!groups.length && !searches.length) return;

    var sets = {};

    function setFor(selector) {
      if (!sets[selector]) {
        sets[selector] = {
          items: document.querySelectorAll(selector),
          groups: [],
          search: null,
          empty: null
        };
      }
      return sets[selector];
    }

    function apply(set) {
      var term =
        set.search && set.search.value ? set.search.value.trim().toLowerCase() : "";
      var visible = 0;
      set.items.forEach(function (item) {
        var show = set.groups.every(function (group) {
          var value = group.get();
          return value === "all" || item.getAttribute(group.attribute) === value;
        });
        if (show && term) {
          show = item.textContent.toLowerCase().indexOf(term) !== -1;
        }
        item.hidden = !show;
        if (show) visible += 1;
      });
      set.groups.forEach(function (group) {
        group.buttons.forEach(function (button) {
          button.setAttribute(
            "aria-pressed",
            String(group.get() === button.getAttribute("data-filter-value"))
          );
        });
      });
      if (set.empty) set.empty.hidden = visible > 0;
    }

    groups.forEach(function (group) {
      var key = group.getAttribute("data-filter-key");
      var selector = group.getAttribute("data-filter-items");
      if (!key || !selector) return;
      var buttons = group.querySelectorAll("[data-filter-value]");
      if (!buttons.length) return;
      var set = setFor(selector);
      if (!set.items.length) return;
      if (!set.empty) {
        set.empty = (group.closest("section") || document).querySelector("[data-filter-empty]");
      }

      var current = "all";
      buttons.forEach(function (button) {
        if (button.getAttribute("aria-pressed") === "true") {
          current = button.getAttribute("data-filter-value");
        }
      });
      buttons.forEach(function (button) {
        button.addEventListener("click", function () {
          current = button.getAttribute("data-filter-value");
          apply(set);
        });
      });
      set.groups.push({
        attribute: "data-" + key,
        buttons: buttons,
        get: function () { return current; }
      });
    });

    searches.forEach(function (input) {
      var selector = input.getAttribute("data-filter-items");
      if (!selector) return;
      var set = setFor(selector);
      if (!set.items.length) return;
      if (!set.empty) {
        set.empty = (input.closest("section") || document).querySelector("[data-filter-empty]");
      }
      set.search = input;
      input.addEventListener("input", function () { apply(set); });
    });
  }

  /* --- Status summary: "3 completed, 2 in progress, 1 planned" -------------
     Markup: <p data-status-summary data-status-items="#list [data-status]" hidden>
     Filled from the data-status attributes; stays hidden without JS. ----- */
  function initStatusSummary() {
    var el = document.querySelector("[data-status-summary]");
    if (!el) return;
    var selector = el.getAttribute("data-status-items") || "[data-status]";
    var items = document.querySelectorAll(selector);
    if (!items.length) return;

    var T = window.SS_T || function (s) { return s; };
    function render() {
      var order = ["completed", "in-progress", "planned"];
      var labels = {
        completed: "{n} completed",
        "in-progress": "{n} in progress",
        planned: "{n} coming soon"
      };
      var counts = {};
      items.forEach(function (item) {
        var status = item.getAttribute("data-status");
        counts[status] = (counts[status] || 0) + 1;
      });
      var parts = order
        .filter(function (status) { return counts[status]; })
        .map(function (status) { return T(labels[status]).replace("{n}", counts[status]); });
      if (!parts.length) return;
      el.textContent = parts.join(", ");
      el.hidden = false;
    }
    render();
    document.addEventListener("ss:langchange", render);
  }

  /* --- Contact form: validate, trap honeypots, POST without leaving ------ */
  function initContactForm() {
    var form = document.querySelector("[data-contact-form]");
    if (!form) return;

    var status = form.querySelector("[data-form-status]");
    var honeypot = form.querySelector("[data-honeypot]");
    var endpoint = form.getAttribute("action");
    var T = window.SS_T || function (s) { return s; };

    // JS-off submits natively and Web3Forms redirects back with ?sent=1.
    if (/[?&]sent=1\b/.test(window.location.search)) {
      show("ok", T("Thanks, your message has been sent."), false);
      window.history.replaceState({}, "", window.location.pathname);
    }

    function show(kind, message, withMailto) {
      if (!status) return;
      status.hidden = false;
      status.className = "form-status" + (kind ? " form-status--" + kind : "");
      status.textContent = "";
      var dot = document.createElement("span");
      dot.className = "tag-dot";
      dot.setAttribute("aria-hidden", "true");
      status.appendChild(dot);
      status.appendChild(document.createTextNode(" " + message + " "));
      if (withMailto) {
        var link = document.createElement("a");
        link.href = "mailto:hello@sadman.dev";
        link.textContent = "hello@sadman.dev";
        status.appendChild(link);
      }
    }

    function hide() {
      if (status) status.hidden = true;
    }

    // Clear a stale message once the visitor edits again.
    form.addEventListener("input", hide);

    var lastSentAt = 0;

    form.addEventListener("submit", function (event) {
      event.preventDefault();

      // Throttle: one attempt per 5s — blunt guard against spam floods
      // and double-clicks. Server-side spam filtering still happens at
      // Web3Forms (honeypot _honey + their own filters).
      var now = Date.now();
      if (now - lastSentAt < 5000) return;
      lastSentAt = now;

      // Honeypot: real people leave this empty. Pretend success, send nothing.
      if (honeypot && honeypot.value) {
        show("ok", T("Thanks, your message has been sent."), false);
        form.reset();
        return;
      }

      show("", T("Sending…"), false);
      fetch(endpoint, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" }
      })
        .then(function (response) {
          if (!response.ok) throw new Error("bad status");
          show("ok", T("Thanks, your message has been sent."), false);
          form.reset();
        })
        .catch(function () {
          show(
            "error",
            T("That didn’t go through — email me instead:"),
            true
          );
        });
    });
  }

  /* --- Print button: visible only when JS can run window.print() --------- */
  function initPrint() {
    var button = document.querySelector("[data-print]");
    if (!button) return;
    button.hidden = false;
    button.addEventListener("click", function () {
      window.print();
    });
  }

  /* --- Lightbox: a[data-lightbox] opens its image in a native <dialog> ----
     Markup contract:
       <a data-lightbox href="full-image.jpg" data-lightbox-pdf="cert.pdf">
         <img src="thumb.jpg" alt="...">
       </a>
       <dialog class="lightbox" data-lightbox-dialog> ... </dialog>
     Without dialog support (or without JS) the link simply opens the file.
     On close, focus returns to the trigger link. ------------------------- */
  function initLightbox() {
    var dialog = document.querySelector("[data-lightbox-dialog]");
    var links = document.querySelectorAll("a[data-lightbox]");
    if (!dialog || !links.length) return;
    if (typeof dialog.showModal !== "function") return; // fall back to the link

    var image = dialog.querySelector(".lightbox__img");
    var textSlot = dialog.querySelector("[data-lightbox-text]");
    var pdfLink = dialog.querySelector("[data-lightbox-pdf-link]");
    var closeButton = dialog.querySelector("[data-lightbox-close]");
    var trigger = null;

    links.forEach(function (link) {
      link.addEventListener("click", function (event) {
        event.preventDefault();
        trigger = link;

        var thumb = link.querySelector("img");
        image.src = link.getAttribute("href");
        image.alt = thumb ? thumb.alt : "";

        if (textSlot) {
          textSlot.textContent =
            link.getAttribute("data-lightbox-caption") ||
            (thumb ? thumb.alt : "");
        }

        var pdf = link.getAttribute("data-lightbox-pdf");
        if (pdf && pdfLink) {
          pdfLink.href = pdf;
          pdfLink.hidden = false;
        } else if (pdfLink) {
          pdfLink.hidden = true;
        }

        dialog.showModal();
      });
    });

    if (closeButton) {
      closeButton.addEventListener("click", function () {
        dialog.close();
      });
    }

    // Click on the backdrop (the dialog element itself) closes it.
    dialog.addEventListener("click", function (event) {
      if (event.target === dialog) dialog.close();
    });

    // Esc already closes natively; return focus to the link that opened it.
    dialog.addEventListener("close", function () {
      if (trigger) trigger.focus();
    });
  }

  /* --- Boot --------------------------------------------------------------- */
  function init() {
    initProgress();
    initCursor();
    initMenu();
    initHeader();
    initReveal();
    initTypewriter();
    initCounters();
    initFilters();
    initStatusSummary();
    initLightbox();
    initContactForm();
    initPrint();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
