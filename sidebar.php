<?php
require_once "./_init.php";
require_once "{$TO_HOME}/spa.php/_functions.php";
require_once "{$TO_HOME}/spa.php/_common.php";
//require_once "{$TO_HOME}/_functions.php";
//require_once "{$TO_HOME}/spa.php/_plugins.php";
//require_once "{$TO_HOME}/_plugins.php";
//require_once "{$TO_HOME}/_config.php";
require_once "{$TO_HOME}/_routes.php";
//require_once "{$TO_HOME}/spa.php/_router.php";
//require_once "{$TO_HOME}/spa.php/_auth.php";
//require_once "{$TO_HOME}/_auth.php";
require_once "{$TO_HOME}/_common.php";
// === PHP ===
?>
<nav id="bywr-sidebar" class="bywr-sidebar accordion bywr-accordion bg-dark-transparent bg-blurred text-white">
  <div class="overlay-inverted" style="opacity:0.25;"></div>
  <div class="bywr-sidebar-header">
    <div class="navbar-brand has-background-contain" role="img" data-sidebar-logo="[Mateus] byUwUr" style="height:2.75rem;width:2.75rem;background-image:url('<?= "{$HOME_PATH}/img/logo.png" ?>');"></div>
    <span class="ms-2">[Mateus] byUwUr</span>
  </div>
  <div class="bywr-sidebar-content accordion-item bywr-sidebar-options">
    <a class="bywr-sidebar-option" href="#about" title="<?= escape_html($LANG["nav.about"]) ?>" aria-label="<?= escape_html($LANG["nav.about"]) ?>">
      <i class="fas fa-house"></i><span><?= escape_html($LANG["nav.about"]) ?></span><i class="fas fa-angle-right ms-auto"></i>
    </a>
    <a class="bywr-sidebar-option" href="#resume" title="<?= escape_html($LANG["nav.resume"]) ?>" aria-label="<?= escape_html($LANG["nav.resume"]) ?>">
      <i class="fas fa-file-contract"></i><span><?= escape_html($LANG["nav.resume"]) ?></span><i class="fas fa-angle-right ms-auto"></i>
    </a>
    <a class="bywr-sidebar-option" href="#contact" title="<?= escape_html($LANG["nav.contact"]) ?>" aria-label="<?= escape_html($LANG["nav.contact"]) ?>">
      <i class="fas fa-paper-plane"></i><span><?= escape_html($LANG["nav.contact"]) ?></span><i class="fas fa-angle-right ms-auto"></i>
    </a>
  </div>
  <div class="bywr-sidebar-content accordion-item flex-grow-0">
    <div class="d-flex flex-row">
      <a class="bywr-sidebar-option" href="<?= "/{$ROUTE_ES}" ?>" data-sidebar-language="es">
        <img class="inline-logo" src="<?= "{$HOME_PATH}/img/co.svg" ?>" alt="" />
        <?= escape_html($LANG["language.spanish"]) ?><i class="fas fa-angle-right ms-auto"></i>
      </a>
      <a class="bywr-sidebar-option" href="<?= "/{$ROUTE_EN}" ?>" data-sidebar-language="en">
        <img class="inline-logo" src="<?= "{$HOME_PATH}/img/gb.svg" ?>" alt="" />
        <?= escape_html($LANG["language.english"]) ?><i class="fas fa-angle-right ms-auto"></i>
      </a>
    </div>
    <div class="d-flex" role="group" aria-label="<?= escape_html($LANG["theme.selector"]) ?>">
      <?php foreach (["light" => "sun", "dark" => "moon"] as $theme => $icon): ?>
        <button type="button" class="bywr-sidebar-option text-white" data-theme-choice="<?= $theme ?>"
          title="<?= escape_html($LANG["theme.$theme.title"]) ?>" aria-label="<?= escape_html($LANG["theme.$theme.title"]) ?>">
          <i class="fas fa-<?= $icon ?>"></i><?= escape_html($LANG["theme.$theme"]) ?><i class="fas fa-angle-right ms-auto"></i>
        </button>
      <?php endforeach ?>
    </div>
    <p class="m-0 p-2 border-top" style="font-size: 0.75rem;">
      <?= $LANG["footer.html"] ?>
      <small data-sidebar-version></small>
    </p>
  </div>
  <button type="button" id="bywr-sidebar-toggle" class="bywr-sidebar-toggle" data-bs-toggle="tooltip">
    <i class="fas fa-bars" aria-hidden="true"></i><span></span>
  </button>
  <div id="bywr-sidebar-hidden" class="bywr-sidebar-hidden">
    <div class="navbar-brand has-background-contain mt-auto" role="img" data-sidebar-logo="[Mateus] byUwUr" style="height:3rem;width:3rem;background-image:url('<?= "{$HOME_PATH}/img/logo.png" ?>');"></div>
  </div>
</nav>
<?php
while (ob_get_level() > 0)
  ob_end_flush();
?>