<?php
$mnmLanguage = $APP_LANG;
if (!in_array($mnmLanguage, ["en", "es"], true)) {
  $preferredLanguage = substr($_SERVER["HTTP_ACCEPT_LANGUAGE"] ?? "es", 0, 2);
  $mnmLanguage = $preferredLanguage === "es" ? "es" : "en";
}
require "{$TO_HOME}/v0.mnm/lang/{$mnmLanguage}.php";
?>
<link rel="stylesheet" href="<?= "{$HOME_PATH}/css/v0.css" ?>" />
<script src="<?= "{$HOME_PATH}/js/v0.js" ?>" defer></script>
<script>
  $("#page-icon, #shortcut-icon").attr("href", bySPA.buildRequestURL("/img/v0/favicon.png"));
</script>