"use strict";
/*
 * File: js/v2.js
 * Desc: Initializes interactions for the v2 portfolio layout.
 * Deps: jQuery.
 * Copyright (c) 2026 Andrés Trujillo [Mateus] byUwUr
 */

$(() => {
  // Typing text
  if ($("#typed").length) {
    let strings = [];
    try {
      strings = JSON.parse($("#typed").attr("data-strings") || "[]");
      if (!Array.isArray(strings) || !strings.length) strings = [];
    } catch {}
    const typed = new Typed("#typed", {
      typeSpeed: 25,
      backSpeed: 10,
      loop: true,
      strings
    });
    $(document).one("bySPA:before-unload", () => typed.destroy());
  }
});
