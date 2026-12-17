/* ==========================================================================
   Sheikh Sadman portfolio — shared behaviour
   Dependency-free. Every page works with this file missing: the menu stays
   visible, all items stay visible, and lightbox links open the image itself.
   Modules: menu, header border, reveal, filter, lightbox.
   ========================================================================== */

(function () {
  "use strict";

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

  /* --- Header gains a bottom border once the page scrolls ---------------- */
  function initHeader() {
    var header = document.querySelector(".site-header");
    if (!header) return;

    var queued = false;
    function update() {
      header.classList.toggle("is-scrolled", window.scrollY > 4);
      queued = false;
    }

    window.addEventListener(
      "scroll",
      function () {
        if (!queued) {
          queued = true;
          window.requestAnimationFrame(update);
        }
      },
      { passive: true }
    );
    update();
  }

  /* --- Reveal: fade + 8px rise, once, skipped under reduced motion ------- */
  function initReveal() {
    var items = document.querySelectorAll(".reveal");
    if (!items.length) return;

    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduce || !("IntersectionObserver" in window)) {
      items.forEach(function (el) {
        el.classList.add("is-visible");
      });
      return;
    }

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
          empty: document.querySelector("[data-filter-empty]")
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

    var order = ["completed", "in-progress", "planned"];
    var labels = {
      completed: "completed",
      "in-progress": "in progress",
      planned: "planned"
    };
    var counts = {};
    items.forEach(function (item) {
      var status = item.getAttribute("data-status");
      counts[status] = (counts[status] || 0) + 1;
    });
    var parts = order
      .filter(function (status) { return counts[status]; })
      .map(function (status) { return counts[status] + " " + labels[status]; });
    if (!parts.length) return;
    el.textContent = parts.join(", ");
    el.hidden = false;
  }

  /* --- Contact form: validate, trap honeypots, POST without leaving ------ */
  function initContactForm() {
    var form = document.querySelector("[data-contact-form]");
    if (!form) return;

    var status = form.querySelector("[data-form-status]");
    var honeypot = form.querySelector("[data-honeypot]");
    var endpoint = form.getAttribute("action");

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

    form.addEventListener("submit", function (event) {
      event.preventDefault();

      // Honeypot: real people leave this empty. Pretend success, send nothing.
      if (honeypot && honeypot.value) {
        show("ok", "Thanks — your message has been sent.", false);
        form.reset();
        return;
      }

      show("", "Sending…", false);
      fetch(endpoint, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" }
      })
        .then(function (response) {
          if (!response.ok) throw new Error("bad status");
          show("ok", "Thanks — your message has been sent. I usually reply within 24 hours.", false);
          form.reset();
        })
        .catch(function () {
          show(
            "error",
            "That didn’t go through — the form endpoint isn’t set up yet. Email me instead:",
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
    initMenu();
    initHeader();
    initReveal();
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
