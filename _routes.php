<?php
/*
 * File: _routes.php
 * Desc: Defines the routing map for the application, including URIs, GET/POST parameters, and associated components.
 * Deps: none
 * Copyright (c) 2026 Andrés Trujillo [Mateus] byUwUr
 */

// URIs
$ROUTE_ROOT = "/";
$ROUTE_V1 = "v1";
$ROUTE_RESUME = "resume";
$ROUTE_NESTUX = "nestux";
$ROUTE_MARCO = "marco";
$ROUTE_MNM = "mnm.team";
$ROUTE_MNM_PROJECTS_ES = "proyectos";
$ROUTE_MNM_SERVICES_ES = "servicios";
$ROUTE_MNM_CONTACT_ES = "contacto";
$ROUTE_MNM_PROJECTS_EN = "projects";
$ROUTE_MNM_SERVICES_EN = "services";
$ROUTE_MNM_CONTACT_EN = "contact";
$ROUTE_MNM_RESERVELAPP = "reservelapp";
$ROUTE_MNM_LIMONTECH = "limontech";
$ROUTE_MNM_RENN = "renn";
$ROUTE_MNM_REDI = "redi";

$ROUTE_ES = "es";
$ROUTE_EN = "en";
$ROUTE_JA = "ja";
$ROUTE_ERROR = "error";
$ROUTE_LOGIN = "login";
$ROUTE_LOGOUT = "logout";
$ROUTE_DEMO = "demo";
$ROUTE_COOKIES = "cookies";
$ROUTE_PRIVACY = "privacy";
$ROUTE_SITEMAP = "sitemap";

// Default components to include on each route
$COMPONENTS_EMPTY = ["COMPONENT" => ["nav#spa-nav" => "", "footer#spa-foot" => ""]];
$V0_COMPONENTS = ["COMPONENT" => ["nav#spa-nav" => "/v0.mnm/sidebar.php"]];
$V1_COMPONENTS = ["COMPONENT" => ["nav#spa-nav" => "/sidebar.old.php"]];
$V2_COMPONENTS = ["COMPONENT" => ["nav#spa-nav" => "/sidebar.php"]];

// Public policy routes and their notice identifiers.
$policyNotices = [
  "/privacy" => "privacy",
  "/privacy/dotview" => "privacy-view",
  "/privacy/stream.html" => "privacy-stream-html",
  "/privacy/stream.fgc" => "privacy-stream-fgc",
  "/privacy/files.host" => "privacy-files-host",
  "/cookies" => "cookies",
  "/cookies/dotview" => "cookies-view",
  "/cookies/stream.html" => "cookies-stream-html",
  "/cookies/stream.fgc" => "cookies-stream-fgc",
  "/cookies/files.host" => "cookies-files-host",
];

// The archive shares the same English and Spanish fallback as its fragments.
$archiveLanguage = $APP_LANG === "ja"
  ? (str_starts_with($_SERVER["HTTP_ACCEPT_LANGUAGE"] ?? "es", "es") ? "es" : "en")
  : $APP_LANG;

$metadataLocale = match ($APP_LANG) {
  "en" => "en_US",
  "ja" => "ja_JP",
  default => "es_CO",
};

// Route definitions
$routes = [
  // Format: "/uri" => ["URI" => "/file.php", "GET" => [...], "POST" => [...], "COMPONENT" => [...]]

  // "/"
  "{$ROUTE_ROOT}" => ["URI" => "/main.php", ...$V2_COMPONENTS, "METADATA" => [
    "canonical" => "https://byuwur.co/",
  ]],
  "/{$ROUTE_ES}" => ["URI" => "", "GET" => ["lang" => "es"], ...$V2_COMPONENTS],
  "/{$ROUTE_EN}" => ["URI" => "", "GET" => ["lang" => "en"], ...$V2_COMPONENTS],
  "/{$ROUTE_JA}" => ["URI" => "", "GET" => ["lang" => "ja"], ...$V2_COMPONENTS],
  "/{$ROUTE_SITEMAP}" => ["URI" => "/sitemap.php", ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "Sitemap",
      "ja" => "サイトマップ",
      default => "Mapa de sitio",
    },
    "description" => match ($APP_LANG) {
      "en" => "Browse the pages, projects, and resources on byUwUr.",
      "ja" => "byUwUrのページ、プロジェクト、リソースの一覧です。",
      default => "Explora las páginas, proyectos y recursos de byUwUr.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/sitemap",
  ]],
  "/{$ROUTE_V1}" => ["URI" => "/main.old.php", ...$V1_COMPONENTS, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "Andrés Trujillo [Mateus] @byUwUr = I create useful things [v1]",
      "ja" => "Andrés Trujillo [Mateus] @byUwUr = 私は役に立つものを作る [v1]",
      default => "Andrés Trujillo [Mateus] @byUwUr = Creo cosas útiles [v1]",
    },
    "description" => match ($APP_LANG) {
      "en" => "The previous edition of Andrés Trujillo Mateus’s portfolio, featuring his projects and experience.",
      "ja" => "アンドレス・トルヒーヨ・マテウスの旧ポートフォリオ。プロジェクトや職務経歴を紹介します。",
      default => "Versión anterior del portafolio de Andrés Trujillo Mateus, con sus proyectos y experiencia.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/v1",
  ]],
  "/{$ROUTE_V1}/{$ROUTE_ES}" => ["URI" => "/main.old.php", "GET" => ["lang" => "es"], ...$V1_COMPONENTS, "METADATA" => [
    "title" => "Andrés Trujillo [Mateus] @byUwUr = Creo cosas útiles [v1]",
    "description" => "Versión anterior del portafolio de Andrés Trujillo Mateus, con sus proyectos y experiencia.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/v1/es",
  ]],
  "/{$ROUTE_V1}/{$ROUTE_EN}" => ["URI" => "/main.old.php", "GET" => ["lang" => "en"], ...$V1_COMPONENTS, "METADATA" => [
    "title" => "Andrés Trujillo [Mateus] @byUwUr = I create useful things [v1]",
    "description" => "The previous edition of Andrés Trujillo Mateus’s portfolio, featuring his projects and experience.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/v1/en",
  ]],
  "/{$ROUTE_V1}/{$ROUTE_JA}" => ["URI" => "/main.old.php", "GET" => ["lang" => "ja"], ...$V1_COMPONENTS, "METADATA" => [
    "title" => "Andrés Trujillo [Mateus] @byUwUr = 私は役に立つものを作る [v1]",
    "description" => "アンドレス・トルヒーヨ・マテウスの旧ポートフォリオ。プロジェクトや職務経歴を紹介します。",
    "og:locale" => "ja_JP",
    "canonical" => "https://byuwur.co/v1/ja",
  ]],
  // files
  "/dotview" => ["FILE" => "/dotview.html"],
  "/{$ROUTE_RESUME}" => ["FILE" => "/Andres-Trujillo-Mateus-Resume.ES.pdf"],
  "/{$ROUTE_RESUME}.{$ROUTE_ES}" => ["FILE" => "/Andres-Trujillo-Mateus-Resume.ES.pdf"],
  "/{$ROUTE_RESUME}.{$ROUTE_EN}" => ["FILE" => "/Andres-Trujillo-Mateus-Resume.EN.pdf"],
  // "v1"
  "/{$ROUTE_NESTUX}" => ["URI" => "/v1.nestux/home.php", ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Nestux Portela",
    "description" => match ($archiveLanguage) {
      "en" => "I am a computer management technologist and I am currently finishing systems engineering. I have 10 years of experience in the world of computer science and I have been working in the education sector for 9 years with a private institution. I have knowledge in free software (GNU/Linux), GNU/Linux servers, Cloud with AWS, implementation of wired and wireless networks, CSS3, HTML5, Javascript, PHP, SQL databases, E-learning platforms, E-commerce and CMS. I am a responsible and dedicated person who seeks to deliver the best of himself in life.   If you have any project at hand, do not hesitate to tell us, you will receive all the necessary help to make it happen.",
      default => "Soy tecnólogo en gestión informática y actualmente termino la ingeniería de sistemas. Tengo 10 años de experiencia en el mundo de la informática y trabajo desde hace 9 años en el sector educativo junto a una institución privada. Tengo conocimientos en software libre (GNU/Linux), Servidores GNU/Linux, Soluciones Cloud con AWS, implementación de redes cableadas e inalámbricas, CSS3, HTML5, Javascript, PHP, bases de datos SQL, plataformas E-learning, E-commerce y CMS. Soy una persona responsable y dedicada que busca entregar lo mejor de sí en la vida. Si tienes algún proyecto entre manos no dudes en decirnos y recibirás toda la ayuda necesaria para hacerlo realidad.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/nestux",
    "image" => "https://byuwur.co/img/v1/nestux.jpg",
    "og:image:alt" => "Nestux Portela",
    "twitter:image:alt" => "Nestux Portela",
  ]],
  "/{$ROUTE_NESTUX}/{$ROUTE_ES}" => ["URI" => "/v1.nestux/home.php", "GET" => ["lang" => "es"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Nestux Portela",
    "description" => "Soy tecnólogo en gestión informática y actualmente termino la ingeniería de sistemas. Tengo 10 años de experiencia en el mundo de la informática y trabajo desde hace 9 años en el sector educativo junto a una institución privada. Tengo conocimientos en software libre (GNU/Linux), Servidores GNU/Linux, Soluciones Cloud con AWS, implementación de redes cableadas e inalámbricas, CSS3, HTML5, Javascript, PHP, bases de datos SQL, plataformas E-learning, E-commerce y CMS. Soy una persona responsable y dedicada que busca entregar lo mejor de sí en la vida. Si tienes algún proyecto entre manos no dudes en decirnos y recibirás toda la ayuda necesaria para hacerlo realidad.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/nestux/es",
    "image" => "https://byuwur.co/img/v1/nestux.jpg",
    "og:image:alt" => "Nestux Portela",
    "twitter:image:alt" => "Nestux Portela",
  ]],
  "/{$ROUTE_NESTUX}/{$ROUTE_EN}" => ["URI" => "/v1.nestux/home.php", "GET" => ["lang" => "en"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Nestux Portela",
    "description" => "I am a computer management technologist and I am currently finishing systems engineering. I have 10 years of experience in the world of computer science and I have been working in the education sector for 9 years with a private institution. I have knowledge in free software (GNU/Linux), GNU/Linux servers, Cloud with AWS, implementation of wired and wireless networks, CSS3, HTML5, Javascript, PHP, SQL databases, E-learning platforms, E-commerce and CMS. I am a responsible and dedicated person who seeks to deliver the best of himself in life.   If you have any project at hand, do not hesitate to tell us, you will receive all the necessary help to make it happen.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/nestux/en",
    "image" => "https://byuwur.co/img/v1/nestux.jpg",
    "og:image:alt" => "Nestux Portela",
    "twitter:image:alt" => "Nestux Portela",
  ]],

  "/{$ROUTE_MARCO}" => ["URI" => "/v1.marco/home.php", ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Marco Cortés",
    "description" => match ($archiveLanguage) {
      "en" => "Knowledgeable in programming languages such as Java, Python, PHP, JSF, JSP, frameworks such as Spring Boot, Spring MVC, Angular, knowledge in PostgreSQL and MySQL databases. Determined and dedicated, always willing to learn new things. I'm here for what you require me to.",
      default => "Conocedor en los lenguajes de programación como Java, Python, PHP, JSF, JSP, frameworks como Spring Boot, Spring MVC, Angular, conocimientos en base de datos PostgreSQL y MySQL. Determinado y dedicado, siempre dispuesto a aprender cosas nuevas. Preparado para lo que me requieran.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/marco",
    "image" => "https://byuwur.co/img/v1/marco.jpg",
    "og:image:alt" => "Marco Cortés",
    "twitter:image:alt" => "Marco Cortés",
  ]],
  "/{$ROUTE_MARCO}/{$ROUTE_ES}" => ["URI" => "/v1.marco/home.php", "GET" => ["lang" => "es"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Marco Cortés",
    "description" => "Conocedor en los lenguajes de programación como Java, Python, PHP, JSF, JSP, frameworks como Spring Boot, Spring MVC, Angular, conocimientos en base de datos PostgreSQL y MySQL. Determinado y dedicado, siempre dispuesto a aprender cosas nuevas. Preparado para lo que me requieran.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/marco/es",
    "image" => "https://byuwur.co/img/v1/marco.jpg",
    "og:image:alt" => "Marco Cortés",
    "twitter:image:alt" => "Marco Cortés",
  ]],
  "/{$ROUTE_MARCO}/{$ROUTE_EN}" => ["URI" => "/v1.marco/home.php", "GET" => ["lang" => "en"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => "Marco Cortés",
    "description" => "Knowledgeable in programming languages such as Java, Python, PHP, JSF, JSP, frameworks such as Spring Boot, Spring MVC, Angular, knowledge in PostgreSQL and MySQL databases. Determined and dedicated, always willing to learn new things. I'm here for what you require me to.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/marco/en",
    "image" => "https://byuwur.co/img/v1/marco.jpg",
    "og:image:alt" => "Marco Cortés",
    "twitter:image:alt" => "Marco Cortés",
  ]],
  // "mnm.team/"
  "/{$ROUTE_MNM}" => ["URI" => "/v0.mnm/about.php", ...$V0_COMPONENTS, "METADATA" => [
    "title" => match ($archiveLanguage) {
      "en" => "Hola! We are MNM | MNM.team();",
      default => "¡Hola! Somos MNM | MNM.team();",
    },
    "description" => match ($archiveLanguage) {
      "en" => "MNM starts its activities in 2017 as a software development team, with the purpose of providing individuals and companies with secure, reliable and stable computer services and solutions at a fair price.",
      default => "MNM inicia sus actividades en 2017 como un equipo de desarrollo de software, con el propósito de brindar a particulares y empresas soluciones y servicios seguros, confiables, estables y a un precio justo.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/mnm.team",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_ES}" => ["URI" => "/v0.mnm/about.php", "GET" => ["lang" => "es"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "¡Hola! Somos MNM | MNM.team();",
    "description" => "MNM inicia sus actividades en 2017 como un equipo de desarrollo de software, con el propósito de brindar a particulares y empresas soluciones y servicios seguros, confiables, estables y a un precio justo.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/es",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_EN}" => ["URI" => "/v0.mnm/about.php", "GET" => ["lang" => "en"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Hola! We are MNM | MNM.team();",
    "description" => "MNM starts its activities in 2017 as a software development team, with the purpose of providing individuals and companies with secure, reliable and stable computer services and solutions at a fair price.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/mnm.team/en",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_PROJECTS_ES}" => ["URI" => "/v0.mnm/work.php", "GET" => ["lang" => "es"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Nuestros trabajos y participaciones | MNM.team();",
    "description" => "Explora los proyectos de software y las participaciones del equipo de MNM.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/proyectos",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_SERVICES_ES}" => ["URI" => "/v0.mnm/services.php", "GET" => ["lang" => "es"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Nuestras habilidades | MNM.team();",
    "description" => "Desarrollo web y móvil, soluciones en la nube y consultoría TIC de MNM.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/servicios",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_CONTACT_ES}" => ["URI" => "/v0.mnm/contact.php", "GET" => ["lang" => "es"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "HÁBLENOS | MNM.team();",
    "description" => "Ponte en contacto con el equipo de desarrollo de MNM.",
    "og:locale" => "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/contacto",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_PROJECTS_EN}" => ["URI" => "/v0.mnm/work.php", "GET" => ["lang" => "en"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Our work and entries | MNM.team();",
    "description" => "Explore software projects and contributions by the MNM team.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/mnm.team/projects",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_SERVICES_EN}" => ["URI" => "/v0.mnm/services.php", "GET" => ["lang" => "en"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Our expertise | MNM.team();",
    "description" => "Web and mobile development, cloud solutions, and IT consulting from MNM.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/mnm.team/services",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_CONTACT_EN}" => ["URI" => "/v0.mnm/contact.php", "GET" => ["lang" => "en"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "TALK TO US | MNM.team();",
    "description" => "Get in touch with the MNM software development team.",
    "og:locale" => "en_US",
    "canonical" => "https://byuwur.co/mnm.team/contact",
    "image" => "https://byuwur.co/img/v0/logo.png",
    "og:image:alt" => "MNM.team();",
    "twitter:image:alt" => "MNM.team();",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_RESERVELAPP}" => ["URI" => "/v0.mnm/work_single.php", "GET" => ["work" => "3"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "Resérvelapp | MNM.team();",
    "description" => match ($archiveLanguage) {
      "en" => "Resérvelapp is the early version of a web platform and application for Android that optimizes the process in the establishments which provide the service of reserves for synthetic soccer fields in Colombia with the aim of facilitating and simplifying the reservation from anywhere.",
      default => "Resérvelapp es la versión temprana de una plataforma web y aplicación para Android que optimiza el proceso que se lleva a cabo en los establecimientos que prestan el servicio de reservas para canchas sintéticas en Colombia con el objetivo de facilitar y simplificar la reserva desde cualquier lugar.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/reservelapp",
    "image" => "https://byuwur.co/img/v0/work-3/0.jpg",
    "og:image:alt" => "Resérvelapp",
    "twitter:image:alt" => "Resérvelapp",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_LIMONTECH}" => ["URI" => "/v0.mnm/work_single.php", "GET" => ["work" => "2"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "LiMONTeCH | MNM.team();",
    "description" => match ($archiveLanguage) {
      "en" => "LiMONTeCH is a software recognizer of lemons developed for Microsoft Windows, which classifies the maturity of them according to their chromatic intensity. It is complemented with a webcam and an Arduino board, making diagnostics with the possibility of saving them.",
      default => "LiMONTeCH es un software reconocedor de limones desarrollado para Microsoft Windows, que clasifica la madurez de los mismos según su intensidad cromática. Se complementa con una cámara web y una placa Arduino, realizando diagnósticos con la posibilidad guardarlos.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/limontech",
    "image" => "https://byuwur.co/img/v0/work-2/0.jpg",
    "og:image:alt" => "LiMONTeCH",
    "twitter:image:alt" => "LiMONTeCH",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_RENN}" => ["URI" => "/v0.mnm/work_single.php", "GET" => ["work" => "1"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "RENN | MNM.team();",
    "description" => match ($archiveLanguage) {
      "en" => "RENN (Repositorio de la Escuela Normal de Naucalpán) was developed with the purpose of the preservation and publication of the documents of the institution. Based on the e-government initiative, a feasible project was designed to store and manage the documents.",
      default => "RENN (Repositorio de la Escuela Normal de Naucalpán) se desarrolló con el fin de la preservación y la publicación de los documentos de la institución. Basados en la iniciativa del gobierno electrónico, se diseñó un proyecto factible para almacenar y administrar los documentos.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/renn",
    "image" => "https://byuwur.co/img/v0/work-1/0.jpg",
    "og:image:alt" => "RENN",
    "twitter:image:alt" => "RENN",
  ]],
  "/{$ROUTE_MNM}/{$ROUTE_MNM_REDI}" => ["URI" => "/v0.mnm/work_single.php", "GET" => ["work" => "0"], ...$V0_COMPONENTS, "METADATA" => [
    "title" => "ReDI | MNM.team();",
    "description" => match ($archiveLanguage) {
      "en" => "ReDI (Repositorio Digital del ITFIP) was developed with the purpose of the preservation and publication of the grade works of the institution. Based on Decree 2573 of 2014, a feasible project was designed to store and manage the documents.",
      default => "ReDI (Repositorio Digital del ITFIP) se desarrolló con el fin de la preservación y la publicación de los trabajos de grado de la institución. Basados en el Decreto 2573 de 2014, se diseñó un proyecto factible para almacenar y administrar los documentos.",
    },
    "og:locale" => $archiveLanguage === "en" ? "en_US" : "es_CO",
    "canonical" => "https://byuwur.co/mnm.team/redi",
    "image" => "https://byuwur.co/img/v0/work-0/0.jpg",
    "og:image:alt" => "ReDI",
    "twitter:image:alt" => "ReDI",
  ]],

  // Policy pages and their localized Markdown sources
  "/privacy" => ["URI" => "/privacy.php", "GET" => ["notice" => "privacy"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "byUwUr · Privacy",
      "ja" => "byUwUr · プライバシー",
      default => "byUwUr · Privacidad",
    },
    "description" => match ($APP_LANG) {
      "en" => "byUwUr · Privacy. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "byUwUr · プライバシー. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "byUwUr · Privacidad. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/privacy",
  ]],
  "/privacy/dotview" => ["URI" => "/privacy.php", "GET" => ["notice" => "privacy-view"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => ".view & .edit · Privacy",
      "ja" => ".view & .edit · プライバシー",
      default => ".view & .edit · Privacidad",
    },
    "description" => match ($APP_LANG) {
      "en" => ".view & .edit · Privacy. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => ".view & .edit · プライバシー. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => ".view & .edit · Privacidad. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/privacy/dotview",
  ]],
  "/privacy/stream.html" => ["URI" => "/privacy.php", "GET" => ["notice" => "privacy-stream-html"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "stream.HTML · Privacy",
      "ja" => "stream.HTML · プライバシー",
      default => "stream.HTML · Privacidad",
    },
    "description" => match ($APP_LANG) {
      "en" => "stream.HTML · Privacy. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "stream.HTML · プライバシー. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "stream.HTML · Privacidad. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/privacy/stream.html",
  ]],
  "/privacy/stream.fgc" => ["URI" => "/privacy.php", "GET" => ["notice" => "privacy-stream-fgc"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "stream.FGC · Privacy",
      "ja" => "stream.FGC · プライバシー",
      default => "stream.FGC · Privacidad",
    },
    "description" => match ($APP_LANG) {
      "en" => "stream.FGC · Privacy. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "stream.FGC · プライバシー. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "stream.FGC · Privacidad. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/privacy/stream.fgc",
  ]],
  "/privacy/files.host" => ["URI" => "/privacy.php", "GET" => ["notice" => "privacy-files-host"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "en" => "files.host · Privacy",
      "ja" => "files.host · プライバシー",
      default => "files.host · Privacidad",
    },
    "description" => match ($APP_LANG) {
      "en" => "files.host · Privacy. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "files.host · プライバシー. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "files.host · Privacidad. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/privacy/files.host",
  ]],
  "/cookies" => ["URI" => "/privacy.php", "GET" => ["notice" => "cookies"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "ja" => "byUwUr · Cookie",
      default => "byUwUr · Cookies",
    },
    "description" => match ($APP_LANG) {
      "en" => "byUwUr · Cookies. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "byUwUr · Cookie. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "byUwUr · Cookies. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/cookies",
  ]],
  "/cookies/dotview" => ["URI" => "/privacy.php", "GET" => ["notice" => "cookies-view"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "ja" => ".view & .edit · Cookie",
      default => ".view & .edit · Cookies",
    },
    "description" => match ($APP_LANG) {
      "en" => ".view & .edit · Cookies. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => ".view & .edit · Cookie. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => ".view & .edit · Cookies. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/cookies/dotview",
  ]],
  "/cookies/stream.html" => ["URI" => "/privacy.php", "GET" => ["notice" => "cookies-stream-html"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "ja" => "stream.HTML · Cookie",
      default => "stream.HTML · Cookies",
    },
    "description" => match ($APP_LANG) {
      "en" => "stream.HTML · Cookies. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "stream.HTML · Cookie. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "stream.HTML · Cookies. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/cookies/stream.html",
  ]],
  "/cookies/stream.fgc" => ["URI" => "/privacy.php", "GET" => ["notice" => "cookies-stream-fgc"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "ja" => "stream.FGC · Cookie",
      default => "stream.FGC · Cookies",
    },
    "description" => match ($APP_LANG) {
      "en" => "stream.FGC · Cookies. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "stream.FGC · Cookie. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "stream.FGC · Cookies. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/cookies/stream.fgc",
  ]],
  "/cookies/files.host" => ["URI" => "/privacy.php", "GET" => ["notice" => "cookies-files-host"], ...$COMPONENTS_EMPTY, "METADATA" => [
    "title" => match ($APP_LANG) {
      "ja" => "files.host · Cookie",
      default => "files.host · Cookies",
    },
    "description" => match ($APP_LANG) {
      "en" => "files.host · Cookies. Read this byUwUr notice about site use and your privacy choices.",
      "ja" => "files.host · Cookie. サイトの利用とプライバシー設定に関するbyUwUrの通知です。",
      default => "files.host · Cookies. Consulta este aviso de byUwUr sobre el uso del sitio y tus opciones de privacidad.",
    },
    "og:locale" => $metadataLocale,
    "canonical" => "https://byuwur.co/cookies/files.host",
  ]],
  "/legal/privacy/en" => ["FILE" => "/legal/privacy.portfolio.en.md"],
  "/legal/privacy/es" => ["FILE" => "/legal/privacy.portfolio.es.md"],
  "/legal/privacy/ja" => ["FILE" => "/legal/privacy.portfolio.ja.md"],
  "/legal/privacy-view/en" => ["FILE" => "/legal/privacy.view.en.md"],
  "/legal/privacy-view/es" => ["FILE" => "/legal/privacy.view.es.md"],
  "/legal/privacy-view/ja" => ["FILE" => "/legal/privacy.view.ja.md"],
  "/legal/privacy-stream-html/en" => ["FILE" => "/legal/privacy.stream-html.en.md"],
  "/legal/privacy-stream-html/es" => ["FILE" => "/legal/privacy.stream-html.es.md"],
  "/legal/privacy-stream-html/ja" => ["FILE" => "/legal/privacy.stream-html.ja.md"],
  "/legal/privacy-stream-fgc/en" => ["FILE" => "/legal/privacy.stream-fgc.en.md"],
  "/legal/privacy-stream-fgc/es" => ["FILE" => "/legal/privacy.stream-fgc.es.md"],
  "/legal/privacy-stream-fgc/ja" => ["FILE" => "/legal/privacy.stream-fgc.ja.md"],
  "/legal/privacy-files-host/en" => ["FILE" => "/legal/privacy.files-host.en.md"],
  "/legal/privacy-files-host/es" => ["FILE" => "/legal/privacy.files-host.es.md"],
  "/legal/privacy-files-host/ja" => ["FILE" => "/legal/privacy.files-host.ja.md"],
  "/legal/cookies/en" => ["FILE" => "/legal/cookies.portfolio.en.md"],
  "/legal/cookies/es" => ["FILE" => "/legal/cookies.portfolio.es.md"],
  "/legal/cookies/ja" => ["FILE" => "/legal/cookies.portfolio.ja.md"],
  "/legal/cookies-view/en" => ["FILE" => "/legal/cookies.view.en.md"],
  "/legal/cookies-view/es" => ["FILE" => "/legal/cookies.view.es.md"],
  "/legal/cookies-view/ja" => ["FILE" => "/legal/cookies.view.ja.md"],
  "/legal/cookies-stream-html/en" => ["FILE" => "/legal/cookies.stream-html.en.md"],
  "/legal/cookies-stream-html/es" => ["FILE" => "/legal/cookies.stream-html.es.md"],
  "/legal/cookies-stream-html/ja" => ["FILE" => "/legal/cookies.stream-html.ja.md"],
  "/legal/cookies-stream-fgc/en" => ["FILE" => "/legal/cookies.stream-fgc.en.md"],
  "/legal/cookies-stream-fgc/es" => ["FILE" => "/legal/cookies.stream-fgc.es.md"],
  "/legal/cookies-stream-fgc/ja" => ["FILE" => "/legal/cookies.stream-fgc.ja.md"],
  "/legal/cookies-files-host/en" => ["FILE" => "/legal/cookies.files-host.en.md"],
  "/legal/cookies-files-host/es" => ["FILE" => "/legal/cookies.files-host.es.md"],
  "/legal/cookies-files-host/ja" => ["FILE" => "/legal/cookies.files-host.ja.md"],
];

// Link aliases | <a> href prints
switch ($APP_LANG) {
  case "ja":
    $ROUTE_HOME = "home";
    $ROUTE_MNM_PROJECTS = "projects";
    $ROUTE_MNM_SERVICES = "services";
    $ROUTE_MNM_CONTACT = "contact";
    break;
  case "es":
  default:
    $ROUTE_HOME = "inicio";
    $ROUTE_MNM_PROJECTS = "proyectos";
    $ROUTE_MNM_SERVICES = "servicios";
    $ROUTE_MNM_CONTACT = "contacto";
    break;
  case "en":
    $ROUTE_HOME = "home";
    $ROUTE_MNM_PROJECTS = "projects";
    $ROUTE_MNM_SERVICES = "services";
    $ROUTE_MNM_CONTACT = "contact";
    break;
}
