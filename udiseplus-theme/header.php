<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Preconnect to external domains for faster loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- DNS Prefetch -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">

    <!-- Preload critical fonts -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" as="style">

    <!-- Load fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Page Loader -->
<div id="page-loader" class="page-loader">
    <div class="loader-content">
        <div class="loader-spinner"></div>
        <p>Loading UDISE+ Portal...</p>
    </div>
</div>

<!-- Skip to content for accessibility -->
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'udiseplus' ); ?></a>

<!-- Header -->
<header class="site-header" id="masthead">
    <div class="header-container">
        <!-- Logo -->
        <div class="site-logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                    <span class="logo-text"><?php bloginfo( 'name' ); ?></span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle mobile menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigation -->
        <nav class="main-navigation" id="site-navigation" aria-label="<?php esc_attr_e( 'Main Navigation', 'udiseplus' ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => 'udiseplus_default_menu',
                )
            );
            ?>

            <!-- Header CTA Button -->
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'login' ) ) ); ?>" class="header-cta">
                <span>Login / Register</span>
            </a>
        </nav>
    </div>
</header>

<!-- Notification Bar (Optional) -->
<?php if ( get_theme_mod( 'show_notification_bar', false ) ) : ?>
<div class="notification-bar">
    <div class="container">
        <p><?php echo wp_kses_post( get_theme_mod( 'notification_text', 'UDISE+ 2025-26 Portal is now live!' ) ); ?></p>
    </div>
</div>
<?php endif; ?>
