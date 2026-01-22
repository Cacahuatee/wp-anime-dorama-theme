<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="//ajax.googleapis.com">

    <?php
    $seo_desc  = '';
    $seo_title = '';
    $seo_url   = '';
    $seo_image = '';

    if (is_front_page() || is_home()) {
        $seo_desc  = 'Mira anime online en HD, ultimos episodios y animes recien agregados.';
        $seo_title = get_bloginfo('name');
        $seo_url   = home_url('/');
        $seo_image = get_site_icon_url(512);
    } elseif (is_singular('anime')) {
        $seo_desc  = wp_trim_words(strip_tags(get_the_excerpt()), 25, '...');
        if (!$seo_desc) {
            $seo_desc = wp_trim_words(strip_tags(get_the_content()), 25, '...');
        }
        $seo_title = get_the_title() . ' | ' . get_bloginfo('name');
        $seo_url   = get_permalink();
        if (has_post_thumbnail()) {
            $seo_image = get_the_post_thumbnail_url(null, 'large');
        }
    } elseif (is_singular('episodio')) {
        $episodio_id = get_the_ID();
        $numero      = get_post_meta($episodio_id, '_episodio_numero', true);
        $temporada_id = get_post_meta($episodio_id, '_episodio_temporada_id', true);
        $anime_id    = $temporada_id ? get_post_meta($temporada_id, '_temporada_anime_id', true) : 0;
        $anime_title = $anime_id ? get_the_title($anime_id) : '';

        $seo_title = 'Episodio ' . ($numero ? $numero : '') . ($anime_title ? ' - ' . $anime_title : '') . ' | ' . get_bloginfo('name');
        if ($anime_title && $numero) {
            $seo_desc = 'Mira ' . $anime_title . ' episodio ' . $numero . ' online en HD.';
        } else {
            $seo_desc = wp_trim_words(strip_tags(get_the_excerpt()), 25, '...');
            if (!$seo_desc) {
                $seo_desc = wp_trim_words(strip_tags(get_the_content()), 25, '...');
            }
        }

        $seo_url = get_permalink();
        if (has_post_thumbnail()) {
            $seo_image = get_the_post_thumbnail_url(null, 'large');
        } elseif ($anime_id && has_post_thumbnail($anime_id)) {
            $seo_image = get_the_post_thumbnail_url($anime_id, 'large');
        }
    } else {
        $seo_desc  = get_bloginfo('description');
        $seo_title = get_bloginfo('name');
        $seo_url   = home_url('/');
    }
    ?>

    <?php if ($seo_desc) : ?>
        <meta name="description" content="<?php echo esc_attr($seo_desc); ?>">
    <?php endif; ?>

    <meta name="robots" content="index,follow">

    <?php if (function_exists('the_seo_framework') || function_exists('rank_math')) : ?>
    <?php else : ?>
        <meta property="og:site_name" content="<?php bloginfo('name'); ?>">
        <meta property="og:locale" content="<?php echo esc_attr(get_locale()); ?>">
        <meta property="og:type" content="<?php echo is_singular() ? 'article' : 'website'; ?>">
        <meta property="og:title" content="<?php echo esc_attr($seo_title ? $seo_title : wp_title('|', false, 'right')); ?>">
        <meta property="og:url" content="<?php echo esc_url($seo_url ? $seo_url : home_url('/')); ?>">
        <?php if ($seo_desc) : ?>
            <meta property="og:description" content="<?php echo esc_attr($seo_desc); ?>">
        <?php endif; ?>
        <?php if ($seo_image) : ?>
            <meta property="og:image" content="<?php echo esc_url($seo_image); ?>">
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($seo_url) : ?>
        <link rel="canonical" href="<?php echo esc_url($seo_url); ?>">
    <?php endif; ?>

    <title><?php echo esc_html($seo_title ? $seo_title : wp_title('|', false, 'right')); ?></title>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="container">
            <div class="header-wrapper">

                <div class="header-left">
                    <div class="site-logo">
                        <?php if (has_custom_logo()) : 
                            $custom_logo_id = get_theme_mod('custom_logo');
                            $logo_url       = wp_get_attachment_image_url($custom_logo_id, 'full');
                            $logo_alt       = get_bloginfo('name');
                        ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($logo_alt); ?>">
                                <img src="<?php echo esc_url($logo_url); ?>" 
                                     alt="<?php echo esc_attr($logo_alt); ?>"
                                     width="150" 
                                     height="50"
                                     fetchpriority="high"
                                     decoding="async">
                            </a>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <h1><?php bloginfo('name'); ?></h1>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="header-search">
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                            <span class="search-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-4.2-4.2"></path>
                                </svg>
                            </span>
                            <input type="search" 
                                   class="search-field" 
                                   placeholder="Buscar anime..." 
                                   value="<?php echo get_search_query(); ?>" 
                                   name="s"
                                   aria-label="Buscar anime">
                        </form>
                    </div>
                </div>

                <nav class="main-navigation" id="mainNav" aria-label="Navegación principal">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'menu_class'     => 'nav-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ]);
                    ?>
                </nav>

                <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú de navegación" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>

            </div>
        </div>
    </header>
