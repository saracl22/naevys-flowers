(function () {
  "use strict";

  var root = document.documentElement;

  function applyTheme(theme) {
    root.setAttribute("data-theme", theme);
    try { localStorage.setItem("nf_theme", theme); } catch (e) {}
  }

  var toggle = document.getElementById("theme-toggle");
  if (toggle) {
    toggle.addEventListener("click", function () {
      var current = root.getAttribute("data-theme") === "dark" ? "dark" : "light";
      applyTheme(current === "dark" ? "light" : "dark");
    });
  }

  document.querySelectorAll("[data-star-picker]").forEach(function (picker) {
    var input = picker.querySelector("#calificacion-input");
    var buttons = Array.prototype.slice.call(picker.querySelectorAll(".star-pick"));
    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var val = parseInt(btn.getAttribute("data-value"), 10);
        if (input) input.value = String(val);
        buttons.forEach(function (b, i) { b.classList.toggle("active", i < val); });
      });
    });
  });

  var searchInput = document.getElementById("q");
  if (searchInput) {
    var grid = document.querySelector(".products-grid");
    var emptyMsg = document.querySelector(".empty");
    var timer = null;
    searchInput.addEventListener("input", function () {
      var term = searchInput.value.trim().toLowerCase();
      clearTimeout(timer);
      timer = setTimeout(function () { liveFilter(term); }, 150);
    });
    function liveFilter(term) {
      if (!grid) return;
      var cards = Array.prototype.slice.call(grid.querySelectorAll(".product-card"));
      var visible = 0;
      cards.forEach(function (card) {
        var hay = (card.textContent || "").toLowerCase();
        var show = term === "" || hay.indexOf(term) !== -1;
        card.hidden = !show;
        if (show) visible++;
      });
      var msg = document.getElementById("live-results");
      if (msg) msg.innerHTML = (term !== "" && visible === 0) ? '<p class="empty">No encontramos productos relacionados con tu búsqueda.</p>' : "";
      if (emptyMsg) emptyMsg.style.display = (cards.length === 0) ? "" : "none";
    }
  }
})();
