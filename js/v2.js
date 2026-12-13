"use strict";
/*
 * File: js/v2.js
 * Desc: Initializes interactions for the v2 portfolio layout.
 * Deps: jQuery, Typed, byCommon, spa.php/_functions.js.
 * Copyright (c) 2026 Andrés Trujillo [Mateus] byUwUr
 */

$(() => {
  const $nav = $("#spa-nav");
  $nav.on("click.portfolio", "[data-theme-choice]", function () {
    const theme = byCommon.toggleTheme("#spa-content .app-container", { theme: this.dataset.themeChoice, stylesheet: "#themesheet" });
    set_cookie("theme", theme);
    $nav.find("[data-theme-choice]").attr("aria-pressed", "false");
    $(this).attr("aria-pressed", "true");
  });
  $(document).one("bySPA:before-unload", () => $nav.off(".portfolio"));

  // Typing text
  if ($("#typed").length) {
    const strings = parse_json($("#typed").attr("data-strings"));
    const typed = new Typed("#typed", {
      typeSpeed: 25,
      backSpeed: 10,
      loop: true,
      strings: Array.isArray(strings) ? strings : []
    });
    $(document).one("bySPA:before-unload", () => typed.destroy());
  }
});
