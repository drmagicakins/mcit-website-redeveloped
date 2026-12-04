/* ==========================================================================
   MCIT CLIENT AREA — APPLICATION JS
   Progressive enhancement only: every feature degrades to a working
   server-rendered page when JavaScript is unavailable.
   ========================================================================== */

(function () {
  "use strict";

  var MCIT = window.MCIT || {};
  // Server-injected config arrives as a non-executable JSON block so the
  // Content-Security-Policy can stay strict (no inline scripts).
  (function loadConfig() {
    var el = document.getElementById("mcit-config");
    if (!el) return;
    try {
      var cfg = JSON.parse(el.textContent || "{}");
      MCIT = Object.assign({}, cfg, MCIT);
      window.MCIT = MCIT;
    } catch (e) {
      /* ignore malformed config */
    }
  })();
  var csrf =
    MCIT.csrf ||
    (document.querySelector('meta[name="csrf-token"]') || {}).content ||
    "";

  /* ---------------- Toasts ---------------- */
  var toastStack = document.querySelector("[data-toast-stack]");

  function showToast(type, message, timeout) {
    if (!toastStack || !message) return;
    var el = document.createElement("div");
    el.className = "toast toast--" + (type || "info");
    el.setAttribute("role", type === "error" ? "alert" : "status");
    var icons = { success: "✓", error: "!", warning: "!", info: "i" };
    el.innerHTML =
      '<span class="toast__icon" aria-hidden="true">' +
      (icons[type] || "i") +
      "</span>" +
      '<div class="toast__body"></div>' +
      '<button type="button" class="toast__close" aria-label="Dismiss notification">×</button>';
    el.querySelector(".toast__body").textContent = message;
    el.querySelector(".toast__close").addEventListener("click", function () {
      el.remove();
    });
    toastStack.appendChild(el);
    setTimeout(function () {
      el.remove();
    }, timeout || 5200);
  }

  window.MCITToast = showToast;

  (MCIT.toasts || []).forEach(function (t) {
    showToast(t.type, t.message);
  });

  /* ---------------- Sidebar drawer (mobile) ---------------- */
  var sidebar = document.getElementById("sidebar");
  var backdrop = document.querySelector("[data-menu-backdrop]");
  var menuBtn = document.querySelector("[data-menu-open]");

  function openMenu() {
    if (!sidebar) return;
    sidebar.classList.add("is-open");
    if (backdrop) backdrop.classList.add("is-open");
    document.body.classList.add("menu-open");
    if (menuBtn) menuBtn.setAttribute("aria-expanded", "true");
    var first = sidebar.querySelector("a, button");
    if (first) first.focus();
  }

  function closeMenu() {
    if (!sidebar) return;
    sidebar.classList.remove("is-open");
    if (backdrop) backdrop.classList.remove("is-open");
    document.body.classList.remove("menu-open");
    document.querySelectorAll("[data-menu-open]").forEach(function (b) {
      b.setAttribute("aria-expanded", "false");
    });
  }

  document.querySelectorAll("[data-menu-open]").forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      openMenu();
    });
  });
  document.querySelectorAll("[data-menu-close]").forEach(function (btn) {
    btn.addEventListener("click", closeMenu);
  });
  if (backdrop) backdrop.addEventListener("click", closeMenu);
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      closeMenu();
      closeAllDropdowns();
    }
  });

  /* ---------------- Dropdowns (user menu) ---------------- */
  var dropdowns = Array.prototype.slice.call(
    document.querySelectorAll("[data-dropdown]"),
  );

  function closeAllDropdowns(except) {
    dropdowns.forEach(function (d) {
      if (d === except) return;
      var panel = d.querySelector("[data-dropdown-panel]");
      var trigger = d.querySelector("[data-dropdown-trigger]");
      if (panel) panel.hidden = true;
      if (trigger) trigger.setAttribute("aria-expanded", "false");
    });
  }

  dropdowns.forEach(function (d) {
    var trigger = d.querySelector("[data-dropdown-trigger]");
    var panel = d.querySelector("[data-dropdown-panel]");
    if (!trigger || !panel) return;
    trigger.addEventListener("click", function (e) {
      e.stopPropagation();
      var open = panel.hidden;
      closeAllDropdowns(d);
      panel.hidden = !open;
      trigger.setAttribute("aria-expanded", String(open));
      if (open) {
        var first = panel.querySelector("a, button");
        if (first) first.focus();
      }
    });
  });
  document.addEventListener("click", function () {
    closeAllDropdowns();
  });

  /* ---------------- Password visibility + strength ---------------- */
  document.querySelectorAll("[data-password-toggle]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var target = document.getElementById(
        btn.getAttribute("data-password-toggle"),
      );
      if (!target) return;
      var show = target.type === "password";
      target.type = show ? "text" : "password";
      btn.textContent = show ? "Hide" : "Show";
      btn.setAttribute("aria-pressed", String(show));
      target.focus();
    });
  });

  document.querySelectorAll("[data-password-input]").forEach(function (input) {
    var meter = document.querySelector("[data-password-meter]");
    if (!meter) return;
    var bars = meter.querySelectorAll(".password-meter__bar");
    input.addEventListener("input", function () {
      var val = input.value;
      var score = 0;
      if (val.length >= 10) score++;
      if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      if (val.length >= 14) score++;
      var level = score <= 2 ? "is-weak" : score <= 3 ? "is-fair" : "is-strong";
      bars.forEach(function (bar, i) {
        bar.className =
          "password-meter__bar" + (i < Math.max(score, 1) ? " " + level : "");
      });
    });
  });

  document.querySelectorAll("[data-password-rules]").forEach(function (list) {
    var input = document.getElementById(
      list.getAttribute("data-password-rules"),
    );
    if (!input) return;
    var rules = {
      length: function (v) {
        return v.length >= 10;
      },
      letter: function (v) {
        return /[A-Za-z]/.test(v);
      },
      number: function (v) {
        return /[0-9]/.test(v);
      },
    };
    input.addEventListener("input", function () {
      list.querySelectorAll("[data-rule]").forEach(function (item) {
        var fn = rules[item.getAttribute("data-rule")];
        if (fn) item.classList.toggle("is-met", fn(input.value));
      });
    });
  });

  /* ---------------- OTP inputs ---------------- */
  document.querySelectorAll("[data-otp-group]").forEach(function (group) {
    var inputs = group.querySelectorAll("input");
    inputs.forEach(function (input, idx) {
      input.addEventListener("input", function () {
        input.value = input.value.replace(/\D/g, "").slice(0, 1);
        if (input.value && inputs[idx + 1]) inputs[idx + 1].focus();
      });
      input.addEventListener("keydown", function (e) {
        if (e.key === "Backspace" && !input.value && inputs[idx - 1])
          inputs[idx - 1].focus();
      });
      input.addEventListener("paste", function (e) {
        var text = (e.clipboardData || window.clipboardData)
          .getData("text")
          .replace(/\D/g, "");
        if (text.length > 1) {
          e.preventDefault();
          inputs.forEach(function (box, i) {
            box.value = text[i] || "";
          });
          inputs[Math.min(text.length, inputs.length) - 1].focus();
        }
      });
    });
  });

  /* ---------------- Form submit state ---------------- */
  document.querySelectorAll("form[data-loading]").forEach(function (form) {
    form.addEventListener("submit", function () {
      var btn = form.querySelector('[type="submit"]');
      if (btn && !btn.classList.contains("is-loading")) {
        var text = btn.textContent;
        btn.dataset.originalText = text;
        btn.classList.add("is-loading");
        btn.innerHTML =
          '<span class="spinner" aria-hidden="true"></span><span>Saving…</span>';
        setTimeout(function () {
          // Never leave a dead button if the server renders an error page.
          btn.classList.remove("is-loading");
          btn.textContent = btn.dataset.originalText || "Save";
        }, 12000);
      }
    });
  });

  /* ---------------- File drop zone ---------------- */
  document.querySelectorAll("[data-file-drop]").forEach(function (zone) {
    var input = zone.querySelector('input[type="file"]');
    var list = zone.querySelector("[data-file-list]");
    if (!input) return;
    zone.addEventListener("click", function (e) {
      if (e.target !== input) input.click();
    });
    zone.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        input.click();
      }
    });
    ["dragover", "dragenter"].forEach(function (evt) {
      zone.addEventListener(evt, function (e) {
        e.preventDefault();
        zone.classList.add("is-dragover");
      });
    });
    ["dragleave", "drop"].forEach(function (evt) {
      zone.addEventListener(evt, function (e) {
        e.preventDefault();
        zone.classList.remove("is-dragover");
      });
    });
    zone.addEventListener("drop", function (e) {
      if (e.dataTransfer && e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        renderList();
      }
    });
    input.addEventListener("change", renderList);

    function renderList() {
      if (!list) return;
      list.innerHTML = "";
      Array.prototype.forEach.call(input.files, function (f) {
        var item = document.createElement("div");
        item.className = "file-drop__list";
        item.textContent = f.name + " — " + (f.size / 1024).toFixed(0) + " KB";
        list.appendChild(item);
      });
    }
  });

  /* ---------------- Copy to clipboard ---------------- */
  document.querySelectorAll("[data-copy]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var text = btn.getAttribute("data-copy");
      if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function () {
          showToast("success", "Copied to clipboard.");
        });
      }
    });
  });

  /* ---------------- Reusable modal ---------------- */
  window.MCITModal = {
    open: function (id) {
      var modal = document.getElementById(id);
      if (!modal) return;
      modal.hidden = false;
      var focusable = modal.querySelector(
        "button, [href], input, select, textarea",
      );
      if (focusable) focusable.focus();
    },
    close: function (id) {
      var modal = document.getElementById(id);
      if (modal) modal.hidden = true;
    },
  };
  document.querySelectorAll("[data-modal-open]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      window.MCITModal.open(btn.getAttribute("data-modal-open"));
    });
  });
  document.querySelectorAll("[data-modal-close]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var backdrop = btn.closest(".modal-backdrop");
      if (backdrop) backdrop.hidden = true;
    });
  });
  document.querySelectorAll(".modal-backdrop").forEach(function (backdrop) {
    backdrop.addEventListener("click", function (e) {
      if (e.target === backdrop) backdrop.hidden = true;
    });
  });

  /* ---------------- Print buttons & print-on-load ---------------- */
  document.querySelectorAll("[data-print]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      window.print();
    });
  });
  if (document.body.getAttribute("data-print-on-load") !== null) {
    window.addEventListener("load", function () {
      setTimeout(function () {
        window.print();
      }, 300);
    });
  }

  /* ---------------- Danger confirmation ---------------- */
  document.querySelectorAll("form[data-confirm]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      if (!window.confirm(form.getAttribute("data-confirm"))) {
        e.preventDefault();
      }
    });
  });

  /* ---------------- Fetch helper (JSON, CSRF-aware) ---------------- */
  window.MCITFetch = function (url, options) {
    options = options || {};
    options.headers = Object.assign(
      {
        "X-Requested-With": "XMLHttpRequest",
        Accept: "application/json",
        "X-CSRF-Token": csrf,
      },
      options.headers || {},
    );
    return fetch(url, options).then(function (res) {
      return res
        .json()
        .then(function (data) {
          return { ok: res.ok, status: res.status, data: data };
        })
        .catch(function () {
          return { ok: res.ok, status: res.status, data: {} };
        });
    });
  };

  /* ---------------- Session expiry warning ---------------- */
  if (MCIT.sessionTimeout && document.body.dataset.page !== "login") {
    var idle = 0;
    var warned = false;
    var limit = MCIT.sessionTimeout * 1000;
    ["mousemove", "keydown", "click", "scroll", "touchstart"].forEach(
      function (evt) {
        document.addEventListener(
          evt,
          function () {
            idle = 0;
            warned = false;
          },
          { passive: true },
        );
      },
    );
    setInterval(function () {
      idle += 30000;
      if (!warned && idle >= limit - 120000) {
        warned = true;
        showToast(
          "warning",
          "You have been inactive. You will be signed out for security soon.",
          12000,
        );
      }
    }, 30000);
  }
})();
