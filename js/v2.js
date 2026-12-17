"use strict";
/*
 * File: js/v2.js
 * Desc: Initializes interactions for the v2 portfolio layout.
 * Deps: jQuery, Typed, spa.php/_functions.js.
 * Copyright (c) 2026 Andrés Trujillo [Mateus] byUwUr
 */

$(() => {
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
