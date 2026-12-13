<?php
/*
 * Textos en español.
 * Usa HTML confiable solo donde la plantilla imprime contenido intencionalmente.
 */
$LANG = [
  // ===== MISC =====
  "years" => "años",
  // ===== RUTAS =====
  "route.root" => $ROUTE_ROOT ?? "/",
  "route.home" => $ROUTE_HOME ?? "inicio",
  "route.v1" => "/{$ROUTE_V1}",
  "route.resume" => "/{$ROUTE_RESUME}",
  "route.mnm" => "/{$ROUTE_MNM}",
  "route.cookies" => "/{$ROUTE_COOKIES}",
  // ===== ESTRUCTURA DE PÁGINA =====
  "title.default" => "Andrés Trujillo [Mateus] @byUwUr = Creo cosas útiles",
  "loader.loading" => /* HTML */ <<<HTML
  <b>Cargando vista estándar...</b><br>¿Sigue cargando? <a href="/{$ROUTE_V1}" style="color:#0ae;">Ir a la vista básica</a>
  HTML,
  // ===== PERFIL Y HERO =====
  "profile.name_top" => /* HTML */ 'Andrés Trujillo <span class="text-primary">Mateus</span>',
  "profile.full_name" => "@byUwUr",
  "hero.im" => "Soy",
  "hero.and_i" => "Creo cosas útiles",
  "hero.in" => "con ",
  "hero.hello_world" => "Hola, mundo",
  // ===== NAVEGACIÓN =====
  "nav.about" => "Hola, mundo",
  "nav.resume" => "Résumé",
  "nav.contact" => "Contáctame",
  "nav.skills" => "Habilidades",
  "nav.portfolio" => "Portafolio",
  "nav.experience" => "Experiencia",
  "nav.education" => "Formación",
  // ===== SIDEBAR =====
  "sidebar.toggle" => "Toggle sidebar menu",
  "sidebar.menu" => "menu",
  "sidebar.logo_alt" => "[Mateus] byUwUr logo",
  // ===== CONTROLES DE IDIOMA Y TEMA =====
  "language.selector" => "Idiomas:",
  "theme.selector" => "Temas:",
  "theme.light" => "Claro",
  "theme.dark" => "Oscuro",
  // ===== VISTA, FOOTER Y ACCIONES =====
  "view.modern" => "cargar HTML no tan básico",
  "view.modern.title" => "cargar HTML no tan básico (v2)",
  "footer.html" =>
  "&copy;" .
    date("Y") .
    /* HTML */ <<<HTML
     Andrés Trujillo [Mateus] byUwUr<br>
        <!-- <a href="/{$ROUTE_V1}">cargar HTML básico</a> | -->
        <a href="/privacy">Privacidad</a> · <a href="/cookies">Cookies</a> | <a href="/sitemap">Mapa de sitio</a>
        <br>Hecho con <i class="fas fa-heart"></i> por <a href="https://byuwur.co" target="_blank">[Mateus] byUwUr</a>
    HTML,
  "action.back" => "Volver",
  "action.ok" => "Entendido",
  "action.close" => "Cerrar",
  // ===== ACERCA DE Y REDES =====
  "about.description" =>
  /* HTML */ <<<HTML
  Actualmente trabajo como Líder de equipo en <a href="https://vehikl.com" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/vehikl.png"/>Vehikl</a>.<br>
      Ingeniero de Sistemas bilingüe con experiencia desarrollando, desplegando y dando soporte a soluciones web y móviles desde 2018, complementada con experiencia en producción audiovisual desde 2014.<br>
      Lo simple ya es suficientemente complicado: construyo herramientas sólidas y confiables que facilitan la operación de flujos de trabajo complejos. Creo cosas útiles.<br>
      Experiencia en desarrollo full-stack, implementación para clientes, soporte en producción y entrega técnica, con trabajo práctico en React, React Native, PHP, MySQL y AWS.<br>
      Desarrollo software con propósito e impacto, respaldado junto a experiencia adicional en producción audiovisual y transmisiones en vivo.
  HTML,
  "social.linkedin.url" => "https://linkedin.com/in/atrujillomateus",
  "social.github.url" => "https://github.com/byuwur",
  "social.youtube.url" => "https://youtube.com/byuwur",
  // ===== PORTAFOLIO =====
  "portfolio.items" => [
    [
      "title" => "stream.HTML",
      "ent" => "byUwUr",
      "desc" => "Overlays configurables para OBS.",
      "year" => "2024",
      "image" => "/img/work/stream.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          // "link" => "https://byuwur.github.io/stream.html/",
          "link" => "https://stream.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/stream.html",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "SPA.php",
      "ent" => "byUwUr",
      "desc" => "Framework PHP para Single Page Applications.",
      "year" => "2024",
      "image" => "/img/work/spa.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          // "link" => "https://byuwur.co/spa.php/",
          "link" => "https://spa.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/spa.php",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "SPA.js",
          "link" => "https://github.com/byuwur/spa.js",
        ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "stream.FGC",
      "ent" => "byUwUr",
      "desc" => "Control de torneos para OBS.",
      "year" => "2026",
      "image" => "/img/work/fgc.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/stream.fgc",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-golang",
          "text" => "GO",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "MD.edit",
      "ent" => "byUwUr",
      "desc" => "Edición visual y vista previa de Markdown.",
      "year" => "2026",
      "image" => "/img/work/md-edit.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          "link" => "https://mdedit.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/md.edit",
        ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "MD.view",
      "ent" => "byUwUr",
      "desc" => "Markdown con tablas y listas de tareas.",
      "year" => "2026",
      "image" => "/img/work/md.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          // "link" => "https://byuwur.github.io/md.view",
          "link" => "https://md.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/md.view",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "JSON.view",
      "ent" => "byUwUr",
      "desc" => "Árboles JSON plegables.",
      "year" => "2024",
      "image" => "/img/work/json.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          // "link" => "https://byuwur.github.io/json.view",
          "link" => "https://json.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/json.view",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "CSV.view",
      "ent" => "byUwUr",
      "desc" => "Tablas CSV y TSV con búsqueda y ordenación.",
      "year" => "2026",
      "image" => "/img/work/csv.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          "link" => "https://csv.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/csv.view",
        ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "CODE.view",
      "ent" => "byUwUr",
      "desc" => "Código resaltado con números de línea.",
      "year" => "2026",
      "image" => "/img/work/code.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          "link" => "https://code.byuwur.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/code.view",
        ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "SDA Espinal",
      "ent" => "Semillas de Alegría",
      "desc" => "Notas e informes académicos.",
      "year" => "Desde 2019",
      "image" => "/img/work/sda.jpg",
      "class" => "web android",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Visítalo",
          "link" => "https://semillasdealegriaespinal.com",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fas fa-database",
          "text" => "MySQL",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
        [
          "icon" => "fab fa-aws",
          "text" => "AWS",
        ],
      ],
    ],
    /* [
      "title" => "Easy HTTP error page",
      "ent" => "byUwUr",
      "desc" => "Página de códigos de error HTTP para tu servidor Apache o nginx.",
      "year" => "2021",
      "image" => "/img/work/error.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          "link" => "https://byuwur.github.io/easy-http-error",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/easy-http-error",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "Easy Sidebar Bootstrap",
      "ent" => "byUwUr",
      "desc" => "Componente Sidebar fácilmente integrable.",
      "year" => "2024",
      "image" => "/img/work/sidebar.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Pruébalo",
          "link" => "https://byuwur.github.io/easy-sidebar-bootstrap",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/easy-sidebar-bootstrap",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "Easy Dropzone PHP",
      "ent" => "byUwUr",
      "desc" => "Implementa fácilmente Dropzone en tu proyecto PHP.",
      "year" => "2020",
      "image" => "/img/work/dz.jpg",
      "class" => "web",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Pruébalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/easy-dropzone-php",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
      ],
    ],
    [
      "title" => "LimonTech - detector de limones",
      "ent" => "Expo - Ganador del Bootcamp: Las TIC para el agro",
      "desc" => "Clasifica la madurez de limones según su intensidad cromática usando visión artificial.",
      "year" => "2017",
      "image" => "/img/work/limontech.jpg",
      "class" => "python",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Pruébalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/limontech.py",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "https://youtu.be/RNQTSueIa-8",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-python",
          "text" => "Python",
        ],
        [
          "icon" => "fas fa-eye",
          "text" => "OpenCV",
        ],
        [
          "icon" => "fas fa-robot",
          "text" => "Arduino",
        ],
      ],
    ],
    [
      "title" => "Online Congress - software para congresos",
      "ent" => "ITFIP - Mención meritoria",
      "desc" => "Plataforma administradora de congresos institucionales y de investigación.",
      "year" => "2019",
      "image" => "/img/work/oc.jpg",
      "class" => "web android",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Visítalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/onlinecongress.com.co",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fas fa-database",
          "text" => "MySQL",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
        [
          "icon" => "fab fa-java",
          "text" => "Java",
        ],
      ],
    ],
    [
      "title" => "Resérvelapp - software para reservas",
      "ent" => "ITFIP - Mención meritoria",
      "desc" => "Plataforma administradora de reservas para canchas sintéticas en Colombia.",
      "year" => "2018",
      "image" => "/img/work/reserv.jpg",
      "class" => "web android",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Visítalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/reservelapp.com",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-php",
          "text" => "PHP",
        ],
        [
          "icon" => "fas fa-database",
          "text" => "MySQL",
        ],
        [
          "icon" => "fab fa-js",
          "text" => "JS",
        ],
        [
          "icon" => "fab fa-css3",
          "text" => "CSS",
        ],
        [
          "icon" => "fab fa-html5",
          "text" => "HTML",
        ],
        [
          "icon" => "fab fa-java",
          "text" => "Java",
        ],
      ],
    ],
    [
      "title" => "REDI - Repo. Digital del ITFIP",
      "ent" => "ITFIP - Mención meritoria",
      "desc" => "Desarrollo de un repositorio digital para la preservación de monografías y trabajos de grado.",
      "year" => "2017",
      "image" => "/img/work/redi.jpg",
      "class" => "web",
      "link" => [
        [
          "icon" => "fas fa-globe",
          "text" => "Visítalo",
          "link" => "https://repositorio.itfip.edu.co/",
        ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/redi.com",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-java",
          "text" => "JSP",
        ],
      ],
    ],
    [
      "title" => "RENN - Repo. Digital de la Normal de Naucalpán",
      "ent" => "ITFIP - Mención meritoria",
      "desc" => "Desarrollo de un repositorio digital para la preservación de trabajos de grado y documentos recepcionales.",
      "year" => "2017",
      "image" => "/img/work/renn.jpg",
      "class" => "web",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Visítalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/renn.com",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fab fa-java",
          "text" => "JSP",
        ],
      ],
    ],
    [
      "title" => "nginx Config",
      "ent" => "byUwUr",
      "desc" => "Mis archivos de configuración de nginx.",
      "year" => "2023",
      "image" => "/img/work/nginx.jpg",
      "class" => "web",
      "link" => [
        // [
        //   "icon" => "fas fa-globe",
        //   "text" => "Pruébalo",
        //   "link" => "",
        // ],
        [
          "icon" => "fas fa-code",
          "text" => "GitHub",
          "link" => "https://github.com/byuwur/nginx-configurations",
        ],
        // [
        //   "icon" => "fab fa-youtube",
        //   "text" => "YouTube",
        //   "link" => "",
        // ],
      ],
      "tech" => [
        [
          "icon" => "fas fa-terminal",
          "text" => "Shell",
        ],
      ],
    ], */
  ],
  // ===== HABILIDADES =====
  "skills.sections" => [
    [
      "icon" => "fas fa-server",
      "title" => "Web y backend",
      "items" => [
        ["icon" => "fab fa-php", "text" => "PHP", ...calculate_skill(2018)],
        ["icon" => "fab fa-golang", "text" => "Go", ...calculate_skill(2025, 75)],
        ["icon" => "fab fa-js", "text" => "JavaScript ++ TypeScript", ...calculate_skill(2018)],
        ["icon" => "fas fa-layer-group", "text" => "Bootstrap ++ Tailwind", ...calculate_skill(2018)],
        ["icon" => "fas fa-code", "text" => "JSON", ...calculate_skill(2019)],
        ["icon" => "fas fa-diagram-project", "text" => "GraphQL", ...calculate_skill(2025, 55)],
        ["icon" => "fas fa-plug", "text" => "RESTful API", ...calculate_skill(2020)],
        ["icon" => "fab fa-html5", "text" => "HTML5 ++ CSS3", ...calculate_skill(2018)],
        ["icon" => "fas fa-database", "text" => "MySQL", ...calculate_skill(2018)],
        ["icon" => "fas fa-table", "text" => "SQL", ...calculate_skill(2018)],
      ],
    ],
    [
      "icon" => "fas fa-display",
      "title" => "Frontend, escritorio y móvil",
      "items" => [
        ["icon" => "fab fa-react", "text" => "React", ...calculate_skill(2022)],
        ["icon" => "fab fa-react", "text" => "React Native", ...calculate_skill(2023)],
        ["icon" => "fas fa-mobile-screen-button", "text" => "Expo", ...calculate_skill(2023)],
        ["icon" => "fab fa-golang", "text" => "Wails (Go)", ...calculate_skill(2025, 75)],
        ["icon" => "fab fa-python", "text" => "Python", ...calculate_skill(2018, 55)],
        ["icon" => "fab fa-java", "text" => "Java", ...calculate_skill(2018, 55)],
        //["icon" => "fab fa-android", "text" => "Desarrollo nativo para Android", ...calculate_skill(2018, 55)],
      ],
    ],
    [
      "icon" => "fas fa-cloud-arrow-up",
      "title" => "Nube y entrega de software",
      "items" => [
        ["icon" => "fab fa-aws", "text" => "AWS", ...calculate_skill(2023)],
        ["icon" => "fas fa-cloud", "text" => "Serverless", ...calculate_skill(2023)],
        ["icon" => "fas fa-arrows-rotate", "text" => "CI/CD", ...calculate_skill(2023)],
        ["icon" => "fab fa-github", "text" => "GitHub Actions", ...calculate_skill(2023)],
        ["icon" => "fab fa-git-alt", "text" => "Git", ...calculate_skill(2019)],
        ["icon" => "fas fa-server", "text" => "Apache", ...calculate_skill(2018)],
        ["icon" => "fas fa-server", "text" => "Nginx", ...calculate_skill(2022)],
      ],
    ],
    /*[
      "icon" => "fas fa-headset",
      "title" => "Implementación y soporte",
      "items" => [
        ["icon" => "fas fa-user-gear", "text" => "Implementación para clientes", ...calculate_skill(2019)],
        ["icon" => "fas fa-headset", "text" => "Soporte de aplicaciones y producción", ...calculate_skill(2020)],
        ["icon" => "fas fa-clipboard-list", "text" => "Análisis de requerimientos", ...calculate_skill(2021)],
        ["icon" => "fas fa-screwdriver-wrench", "text" => "Resolución de problemas", ...calculate_skill(2019)],
        ["icon" => "fas fa-file-lines", "text" => "Documentación técnica", ...calculate_skill(2022)],
        ["icon" => "fas fa-people-group", "text" => "Desarrollo ágil", ...calculate_skill(2019)],
      ],
    ],*/
    [
      "icon" => "fas fa-photo-film",
      "title" => "Audiovisual y medios",
      "items" => [
        ["img" => "{$HOME_PATH}/img/icons/obs.png", "text" => "OBS Studio", ...calculate_skill(2020)],
        ["img" => "{$HOME_PATH}/img/icons/davinci.png", "text" => "DaVinci Resolve", ...calculate_skill(2022)],
        ["img" => "{$HOME_PATH}/img/icons/lightroom.png", "text" => "Lightroom", ...calculate_skill(2021)],
        ["img" => "{$HOME_PATH}/img/icons/affinity.png", "text" => "Affinity by Canva", ...calculate_skill(2025, 80)],
        ["img" => "{$HOME_PATH}/img/icons/vegaspro.png", "text" => "Vegas Pro", ...calculate_skill(2014)],
        ["img" => "{$HOME_PATH}/img/icons/photoshop.png", "text" => "Photoshop", ...calculate_skill(2021)],
        ["img" => "{$HOME_PATH}/img/icons/premiere.png", "text" => "Premiere Pro", ...calculate_skill(2021)],
        //["icon" => "fas fa-scissors", "text" => "Edición de vídeo", ...calculate_skill(2014)],
        //["icon" => "fas fa-video", "text" => "Videografía", ...calculate_skill(2014)],
        //["icon" => "fas fa-camera", "text" => "Fotografía", ...calculate_skill(2021)],
        //["icon" => "fas fa-satellite-dish", "text" => "Transmisión en vivo", ...calculate_skill(2020)],
        //["icon" => "fas fa-tower-broadcast", "text" => "Operaciones de transmisión", ...calculate_skill(2021)],
      ],
    ],
  ],
  // ===== EXPERIENCIA =====
  "experience.items" => [
    [
      "pos" => "LÍDER DE EQUIPO / DESARROLLADOR DE SOFTWARE",
      "ent" => /* HTML */ <<<HTML
      <a href="https://vehikl.com" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/vehikl.png"/>Vehikl</a> (vía <a href="https://magnet360.co" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/magnet360.png"/>Magnet360</a>)
      HTML,
      "desc" => "Promovido de Desarrollador a Líder de Equipo, liderando a 3 desarrolladores y gestionando la entrega al cliente de principio a fin: desde requisitos y diseño de soluciones hasta QA, lanzamientos y soporte en producción; además de desarrollar y optimizar un sistema serverless en TypeScript sobre AWS, equilibrando velocidad de entrega, calidad de código y mejora continua del sistema.",
      "time" => "Octubre 2023 - Presente",
    ],
    [
      "pos" => "DESARROLLO WEB: PLATAFORMA DE GESTIÓN DE CALIFICACIONES",
      "ent" => /* HTML */ '<i class="fas fa-building"></i><a href="https://semillasdealegriaespinal.com/" target="_blank">Semillas de Alegría Espinal</a>',
      "desc" => "Desarrollé y mantengo una plataforma de calificaciones en PHP que automatiza reportes y tareas administrativas para aproximadamente 400 estudiantes al año.",
      "time" => "2019 - Presente",
    ],
    [
      "pos" => "ANALISTA DE DESARROLLO DE SOFTWARE - MÓVIL HÍBRIDO",
      "ent" => /* HTML */ <<<HTML
      <a href="https://iuvity.com" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/iuvity.png"/>Iuvity</a> (vía <a href="https://nxs.com.co" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/nexos.png"/>Nexos</a>)
      HTML,
      "desc" => "Entregué funcionalidades frontend esenciales y correcciones en producción para un cliente del sector bancario utilizando herramientas low-code propietarias, mejorando la claridad de las transacciones, la usabilidad y la confiabilidad en un entorno de cambios constantes.",
      "time" => "Agosto 2022 - Febrero 2024",
    ],
    [
      "pos" => "DESARROLLADOR WEB BACKEND",
      "ent" => /* HTML */ <<<HTML
      <a href="https://orbitinvestments.com/" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/orbit_investments.png"/>Orbit Investments</a> (vía <a href="https://rivka.io" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/rivka.png"/>Rivka</a>)
      HTML,
      "desc" => "Desarrollé un sistema geoespacial de búsqueda de propiedades con consultas por radio, polígono, código postal y condado, mientras ampliaba y daba soporte a la plataforma PHP/MySQL mediante nuevas funcionalidades, resolución de problemas y hotfixes.",
      "time" => "Agosto 2022 - Junio 2023",
    ],
    [
      "pos" => "PRODUCTOR AUDIOVISUAL - COMUNICACIONES INSTITUCIONALES",
      "ent" => /* HTML */ <<<HTML
      <a href="https://uniespinal.edu.co" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/uniespinal.png"/>UniEspinal</a>, anteriormente ITFIP
      HTML,
      "desc" => "Produje más de 100 videos, transmisiones y campañas en videografía, fotografía, edición y producción en vivo para una comunidad universitaria de más de 40.000 personas.",
      "time" => "Marzo 2021 - Junio 2022",
    ],
    [
      "pos" => "PRODUCTOR DE VIDEO Y MASTER DE STREAMING",
      "ent" => /* HTML */ '<a href="javascript:;">Producciones C&N</a>',
      "desc" => "Produje y edité producciones de video en vivo y grabadas para entretenimiento, eventos corporativos y flujos de trabajo de streaming.",
      "time" => "Julio 2020 - Diciembre 2020",
    ],
  ],
  // ===== FORMACIÓN =====
  "education.items" => [
    [
      "inst" => /* HTML */ <<<HTML
      <a href="https://uniespinal.edu.co" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/uniespinal.png"/>UniEspinal</a>, anteriormente ITFIP
      HTML,
      "prof" => /* HTML */ 'GPA: 4.1<small>/5.0</small> | TP: 161122-0596750 TLM',
      "prog" => "Ingeniería de Sistemas",
      "year" => /* HTML */ '<small>Graduado,</small> Marzo 2021',
    ],
    [
      "inst" => /* HTML */ <<<HTML
      <a href="https://platzi.com/p/atrujillomateus/" target="_blank"><img class="inline-logo" src="{$HOME_PATH}/img/icons/platzi.png"/>Platzi</a>
      HTML,
      "prof" => /* HTML */ '<a href="https://platzi.com/p/atrujillomateus/" target="_blank">platzi.com/p/atrujillomateus/</a>',
      "prog" => "540 horas de formación certificada en tecnología y desarrollo profesional",
      "year" => "desde 2021",
    ],
    /* [
      "inst" => "<a href=\"https://profile.edx.org/u/atrujillomateus\" target=\"_blank\"><img class=\"inline-logo\" src=\"{$HOME_PATH}/img/icons/edx.png\"/>EDX</a>",
      "prof" => "<a href=\"https://profile.edx.org/u/atrujillomateus\" target=\"_blank\">profile.edx.org/u/atrujillomateus</a>",
      "prog" => "60 horas de formación certificada en línea",
      "year" => "desde 2021",
    ], */
    /* [
      "inst" => "<a href=\"https://sena.edu.co\" target=\"_blank\"><img class=\"inline-logo\" src=\"{$HOME_PATH}/img/icons/sena.png\"/>SENA</a>",
      "prof" => "<a href=\"https://oferta.senasofiaplus.edu.co/sofia-oferta/\" target=\"_blank\">oferta.senasofiaplus.edu.co/sofia-oferta/</a>",
      "prog" => "240 horas de formación técnica complementaria",
      "year" => "desde 2017",
    ], */
  ],
  // ===== CONTACTO =====
  "contact.subtitle" => "Y construyamos algo increíble juntos.",
  "contact.meeting.cta" => "¿Tienes 30 minutos?",
  "contact.meeting.url" => "https://calendly.com/atrujillomateus/30min",
  "contact.form.name" => "Nombre",
  "contact.form.email" => "Correo electrónico",
  "contact.form.phone" => "[+cód. país] Número teléfonico (Opcional)",
  "contact.form.subject" => "Asunto",
  "contact.form.message" => "Mensaje",
  "contact.form.send" => "VAMOS A PLATICAR",
  "contact.mail" => "mateus@byuwur.co",
  "contact.mail.thanks" => /* HTML */ 'Su mensaje se ha enviado exitosamente.<br>¡Le contactaremos pronto!',
  "contact.mail.error" => /* HTML */ 'Ocurrió un error.<br>Disculpe las molestias, intente nuevamente.',
  // ===== METADATOS =====
  "meta.description" => "Team Lead y desarrollador Full-Stack en Colombia, creando software de producción con TypeScript, AWS, React, PHP/MySQL y Go.",
  "meta.locale" => "es_CO",
  "meta.keywords" => "Andrés Trujillo Mateus, byUwUr, Team Lead, Ingeniero de Software, Desarrollador Full-Stack, TypeScript, AWS, React, PHP, MySQL, Go, Productor Audiovisual",
  "seo.roles" => "Team Lead | Desarrollador Full-Stack | Productor Audiovisual",
  "seo.job_title" => "Team Lead y Desarrollador Full-Stack",
  "seo.summary" => "Lidero la entrega de software y construyo sistemas de producción confiables con TypeScript y AWS, React, PHP y MySQL, y Go.",
  "seo.location" => "Colombia · UTC-5 · Inglés C2",
  "seo.work" => "Trabajo de ingeniería seleccionado:",
  "seo.contact" => "Contacto y perfiles profesionales:",
  "seo.javascript" => "JavaScript está desactivado. Aún puedes explorar mi trabajo de ingeniería seleccionado y contactarme mediante los enlaces anteriores.",
  // ===== AVISOS LEGALES =====
  "sitemap.title" => "Mapa de sitio",
  "sitemap.links" => "Explorar enlaces",
  "sitemap.unavailable" => "El mapa del sitio no está disponible en este momento.",
  "policy.read_source" => "Leer el original",
  "policy.settings" => "Configuración de privacidad",
  "policy.unavailable" => "Este aviso no está disponible en este momento.",
  // ===== ETIQUETAS DE IDIOMA =====
  "language.spanish" => "Español",
  "language.english" => "English",
  "language.japanese" => "日本語",
  // ===== ETIQUETAS DE TEMA =====
  "theme.light.title" => "Usar tema claro",
  "theme.dark.title" => "Usar tema oscuro",
  // ===== ETIQUETAS DE RÉSUMÉ Y TARJETA =====
  "resume.es.title" => "CV en Español",
  "resume.en.title" => "English Résumé",
  "resume.es.alt" => "Bandera de Colombia",
  "resume.en.alt" => "Bandera del Reino Unido",
  "card.title" => "Tarjeta de presentación digital",
  // ===== ETIQUETAS SOCIALES =====
  "social.linkedin" => "Abrir perfil de LinkedIn",
  "social.github" => "Abrir perfil de GitHub",
  "social.youtube" => "Abrir canal de YouTube",
  // ===== ACCESIBILIDAD =====
  "accessibility.open_panel" => "Abrir herramientas de accesibilidad",
  "accessibility.increase_text" => "Aumentar tamaño de texto",
  "accessibility.reset_text" => "Restablecer tamaño de texto",
  "accessibility.decrease_text" => "Disminuir tamaño de texto",
  "accessibility.toggle_motion" => "Alternar animaciones",
  "accessibility.dyslexia" => "Usar fuente apta para dislexia",
  "accessibility.word_spacing" => "Aumentar espacio entre palabras",
  "accessibility.highlight_links" => "Resaltar enlaces",
  "accessibility.high_contrast" => "Alternar alto contraste",
  "accessibility.invert_colors" => "Invertir colores",
  "accessibility.grayscale" => "Usar filtro de escala de grises",
  "accessibility.protanopia" => "Usar filtro de protanopía",
  "accessibility.deuteranopia" => "Usar filtro de deuteranopía",
  "accessibility.tritanopia" => "Usar filtro de tritanopía",
];
