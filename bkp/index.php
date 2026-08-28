<?php
$configFile = __DIR__ . '/config.json';
$config = json_decode(file_get_contents($configFile), true);
$bgColor = $config['bg_color'] ?: '##e53136';
$h1Color = $config['h1_color'] ?: '#e53136';
$siteTitle = $config['site_title'] ?: 'Estojos escolares personalizados - ACBAG';
$siteDescription = $config['site_description'] ?: 'Estojos escolares em Diversas Linhas. Experiência de mais de 14 anos em mais de 14 estados no Brasil. Clique aqui e conheça o nosso catálogo.';
$whatsappNumber = $config['whatsapp_number'] ?: '554396609374';
?>
<!DOCTYPE html>
<html lang="pt-br" itemscope itemtype="https://schema.org/WebSite">

<head>
    <meta charset="UTF-8">
    <meta name="mit" content="2017-09-22T07:18:52-03:00+51057">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1.0,user-scalable=0">

    <title><?= htmlspecialchars($siteTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($siteDescription) ?>" />
    <meta name="robots" content="index, follow" />

    <link rel="base" href="https://acbag.com.br" />
    <link rel="canonical" href="https://acbag.com.br/" />
    <link rel="alternate" type="application/rss+xml" href="https://acbag.com.br/rss.php" />
    <link rel="sitemap" type="application/xml" href="https://acbag.com.br/sitemap.xml" />
    <link rel="author" href="https://plus.google.com/103958419096641225872/posts" />
    <link rel="publisher" href="https://plus.google.com/107305124528362639842" />

    <meta itemprop="name" content="Estojos escolares personalizados - ACBAG" />
    <meta itemprop="description" content="Estojos escolares em Diversas Linhas. Experiência de mais de 14 anos em mais de 14 estados no Brasil. Clique aqui e conheça o nosso catálogo." />
    <meta itemprop="image" content="https://acbag.com.br/themes/wc_acbag/images/default.jpg" />
    <meta itemprop="url" content="https://acbag.com.br/" />

    <meta property="og:type" content="article" />
    <meta property="og:title" content="Estojos escolares personalizados - ACBAG" />
    <meta property="og:description" content="Estojos escolares em Diversas Linhas. Experiência de mais de 14 anos em mais de 14 estados no Brasil. Clique aqui e conheça o nosso catálogo." />
    <meta property="og:image" content="https://acbag.com.br/themes/wc_acbag/images/default.jpg" />
    <meta property="og:url" content="https://acbag.com.br/" />
    <meta property="og:site_name" content="Estojos escolares personalizados" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="article:author" content="https://www.facebook.com/robvleite" />
    <meta property="article:publisher" content="https://www.facebook.com/robsonvleite" />

    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:site" content="@robsonvleite" />
    <meta property="twitter:domain" content="https://acbag.com.br" />
    <meta property="twitter:title" content="Estojos escolares personalizados - ACBAG" />
    <meta property="twitter:description" content="Estojos escolares em Diversas Linhas. Experiência de mais de 14 anos em mais de 14 estados no Brasil. Clique aqui e conheça o nosso catálogo." />
    <meta property="twitter:image" content="https://acbag.com.br/themes/wc_acbag/images/default.jpg" />
    <meta property="twitter:url" content="https://acbag.com.br/" />

    <link rel="shortcut icon" href="https://acbag.com.br/themes/wc_acbag/images/favicon.png" />
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
    <!-- ============== Resources style ============== -->
    <link rel="stylesheet" href="assets/css/style-minimal-flat.css" />

    <!-- Modernizr runs quickly on page load to detect features -->
    <script src="assets/js/modernizr.custom.js"></script>

    <link rel="stylesheet" href="assets/css/reset.css" />
    <link rel="stylesheet" href="assets/css/fonticon.css" />

    <link rel="stylesheet" href="assets/css/wc_ead.css" />

    <style>
        * {
            font-family: 'Open Sans', sans-serif;
        }

        body {
            background-color: <?= $bgColor ?> !important;
        }

        #left-side h1 {
            color: <?= $h1Color ?> !important;
        }
    </style>

    <!--[if lt IE 9]>
                <script src="assets/js/html5shiv.js"></script>
            <![endif]-->

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/workcontrol.js"></script>

</head>

<body>
    <div id="particles-js"></div>

    <!-- Overlay -->
    <div class="global-overlay">
        <div class="overlay skew-part"></div>
    </div>

    <!-- START - Home/Left Part -->
    <section id="left-side" class="minimal-phone">

        <!-- Your logo -->


        <div class="content">
            <img src="assets/images/logo-acbag.png" alt="" class="ACBAG" style="max-width: 300px;" />
            <h1 class="text-intro opacity-0"><?= $siteTitle ?> </h1>

            <h2 class="text-intro opacity-0"><?= $siteDescription ?></h2>

            <nav>
                <ul>
                    <li>
                        <a href="<?= !empty($config['catalog_file']) ? htmlspecialchars($config['catalog_file']) : 'https://acbag.com.br/AC-BAG-2026-CATALOGO.pdf' ?>" target="_blank" class="action-btn" download>BAIXAR CATÁLOGO</a>
                    </li>
                    <li>
                        <a href="https://api.whatsapp.com/send?phone=<?= htmlspecialchars($whatsappNumber) ?>&text=Olá ACBAG" target="_blank" class="whatsapp-btn">WHATSAPP</a>
                    </li>
                </ul>
            </nav>

        </div>

        <!-- Social icons -->
        <div class="social-icons">
            <?php if (!empty($config['facebook_url'])): ?>
                <a href="<?= htmlspecialchars($config['facebook_url']) ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <?php endif; ?>
            <?php if (!empty($config['instagram_url'])): ?>
                <a href="<?= htmlspecialchars($config['instagram_url']) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <?php endif; ?>
        </div>

    </section>
    <!-- END - Home/Left Part -->


    <!-- ///////////////////\\\\\\\\\\\\\\\\\\\ -->
    <!-- ********** Resources jQuery ********** -->
    <!-- \\\\\\\\\\\\\\\\\\\/////////////////// -->

    <!-- * Libraries jQuery, Easing and Bootstrap - Be careful to not remove them * -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/jquery.easings.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Accelerated JavaScript animation JS file -->
    <script src="assets/js/velocity.min.js"></script>

    <!-- Accelerated JavaScript animation UI JS file -->
    <script src="assets/js/velocity.ui.min.js"></script>

    <!-- Newsletter plugin -->
    <script src="assets/js/notifyMe.js"></script>

    <!-- Particles effect plugin on the right -->
    <script src="assets/js/particles.js"></script>

    <!-- Scroll plugin -->
    <script src="assets/js/jquery.mousewheel.js"></script>

    <!-- Custom Scrollbar plugin -->
    <script src="assets/js/jquery.mCustomScrollbar.js"></script>

    <!-- Popup Newsletter Form -->
    <script src="assets/js/classie.js"></script>
    <script src="assets/js/dialogFx.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

    <!-- Particles Init -->
    <script>
        particlesJS('particles-js', {
            particles: {
                number: {
                    value: 80,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: '#ffffff'
                },
                shape: {
                    type: 'circle'
                },
                opacity: {
                    value: 0.5,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 1,
                        opacity_min: 0.1
                    }
                },
                size: {
                    value: 3,
                    random: true,
                    anim: {
                        enable: true,
                        speed: 2,
                        size_min: 0.1
                    }
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: '#ffffff',
                    opacity: 0.2,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 1,
                    direction: 'none',
                    random: true,
                    out_mode: 'out'
                }
            },
            interactivity: {
                detect_on: 'canvas',
                events: {
                    onhover: {
                        enable: true,
                        mode: 'grab'
                    },
                    onclick: {
                        enable: true,
                        mode: 'push'
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 0.5
                        }
                    },
                    push: {
                        particles_nb: 4
                    }
                }
            },
            retina_detect: true
        });
    </script>

    <!--[if lt IE 10]><script type="text/javascript" src="assets/js/placeholder.js"></script><![endif]-->
    <!-- GetButton.io widget -->
</body>

</html>