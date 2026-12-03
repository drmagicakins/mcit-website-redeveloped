/*
 * MCIT homepage hero — rotating typewriter headline.
 *
 * Progressive enhancement, nothing more:
 *  - PHP renders the first statement, a reserved-height ghost stack and a
 *    screen-reader copy of all five statements. With JavaScript disabled (or
 *    when the script errors) the first statement simply stays on screen.
 *  - This file reads the statements from the ghost spans, so the copy has a
 *    single source of truth in index.php, then types/deletes between them.
 *
 * Layout safety: a fixed-height wrapper (see .hero-type__frame in
 * saas-refresh.css) is sized to the tallest statement, so switching text
 * never shifts the rest of the hero.
 *
 * Accessibility: the animated line is aria-hidden and a visually-hidden copy
 * of all statements is exposed, so screen readers read the message once
 * instead of hearing every keystroke. prefers-reduced-motion opts out
 * entirely — no timer runs and the static first statement remains.
 */
(function () {
  "use strict";

  var root = document.querySelector("[data-typewriter]");
  if (!root) {
    return;
  }

  var ghost = root.querySelector(".hero-type__ghost");
  var leadEl = root.querySelector("[data-tw-lead]");
  var accentEl = root.querySelector("[data-tw-accent]");
  if (!ghost || !leadEl || !accentEl) {
    return;
  }

  // ---- Collect statements from the ghost stack -------------------------
  // Each ghost child is <span>lead<span class="gradient-text">accent</span></span>.
  var statements = [];
  ghost.querySelectorAll(":scope > span").forEach(function (node) {
    var accentNode = node.querySelector(".gradient-text");
    var accent = accentNode ? accentNode.textContent : "";
    var lead = accentNode
      ? node.textContent.slice(0, node.textContent.length - accent.length)
      : node.textContent;
    statements.push({ lead: lead, accent: accent, full: lead + accent });
  });
  if (statements.length < 2) {
    return;
  }

  var motionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  if (motionQuery.matches) {
    return;
  }

  // ---- Timing ----------------------------------------------------------
  var TYPE_MIN = 26; // ms per character, fastest
  var TYPE_MAX = 62; // ms per character, slowest
  var DELETE_MIN = 14; // deletion is quicker than typing
  var DELETE_MAX = 30;
  var HOLD_MS = 2100; // pause on a completed statement
  var GAP_MS = 320; // beat between a deletion finishing and typing starting
  var PAUSE_CHARS = " ,.";

  // Spread the whole statement over an even, readable duration so long
  // strings do not crawl and short ones do not flash past.
  function typeDelay(text, index) {
    var total = Math.min(Math.max(text.length * 34, 700), 2200);
    var base = total / Math.max(text.length, 1);
    // A beat longer after punctuation reads as natural phrasing.
    var extra = PAUSE_CHARS.indexOf(text.charAt(index - 1)) !== -1 ? 55 : 0;
    // A little jitter keeps it from feeling metronomic, but never enough to
    // look broken.
    var jitter = (Math.random() - 0.5) * 14;
    return Math.min(Math.max(base + extra + jitter, TYPE_MIN), TYPE_MAX);
  }

  function deleteDelay() {
    return DELETE_MIN + Math.random() * (DELETE_MAX - DELETE_MIN);
  }

  // ---- Render ----------------------------------------------------------
  var typed = 0; // characters currently shown of the active statement
  var current = 0; // index of the active statement
  var timer = null;
  var running = false;

  function render(index, count) {
    var s = statements[index];
    var leadLen = s.lead.length;
    var leadCount = Math.min(count, leadLen);
    leadEl.textContent = s.lead.slice(0, leadCount);
    accentEl.textContent =
      count > leadLen ? s.accent.slice(0, count - leadLen) : "";
  }

  function setTyping(on) {
    root.classList.toggle("is-typing", on);
  }

  function schedule(fn, delay) {
    timer = window.setTimeout(fn, delay);
  }

  function typeStep() {
    var s = statements[current];
    if (typed >= s.full.length) {
      setTyping(false);
      schedule(function () {
        deleteStep(s.full);
      }, HOLD_MS);
      return;
    }
    typed += 1;
    render(current, typed);
    schedule(typeStep, typeDelay(s.full, typed));
  }

  function deleteStep(text) {
    if (typed <= 0) {
      setTyping(false);
      current = (current + 1) % statements.length;
      schedule(typeStep, GAP_MS);
      return;
    }
    // Deleting two characters per tick keeps the exit brisk without the
    // strobe of clearing the whole line at once.
    typed = Math.max(0, typed - 2);
    render(current, typed);
    schedule(function () {
      deleteStep(text);
    }, deleteDelay());
  }

  function stop() {
    running = false;
    if (timer) {
      window.clearTimeout(timer);
      timer = null;
    }
    setTyping(false);
  }

  // Only animate while the hero is actually on screen — no background work
  // once the visitor has scrolled away.
  function start() {
    if (running) {
      return;
    }
    running = true;
    setTyping(true);
    schedule(function () {
      // Begin with the first statement already complete (it is the static
      // HTML), hold it briefly, then start the loop.
      typed = statements[0].full.length;
      render(0, typed);
      deleteStep(statements[0].full);
    }, HOLD_MS);
  }

  // Put the first statement back so the visible line matches the static HTML.
  current = 0;
  typed = statements[0].full.length;
  render(0, typed);

  if ("IntersectionObserver" in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            start();
          } else {
            stop();
          }
        });
      },
      { threshold: 0.1 },
    );
    observer.observe(root);
  } else {
    start();
  }

  // Follow a user who turns reduced motion on mid-session.
  var onMotionChange = function (event) {
    if (event.matches) {
      stop();
      typed = statements[0].full.length;
      render(0, typed);
    } else {
      start();
    }
  };
  if (typeof motionQuery.addEventListener === "function") {
    motionQuery.addEventListener("change", onMotionChange);
  } else if (typeof motionQuery.addListener === "function") {
    motionQuery.addListener(onMotionChange);
  }
})();
