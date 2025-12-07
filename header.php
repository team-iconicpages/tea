<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
    <header class="fixed w-full z-50 top-4 left-0 px-4 md:px-8">
        <nav id="navbar" class="glass rounded-2xl shadow-lg mx-auto max-w-7xl transition-all duration-300 ease-out">
            <div class="max-w-7xl mx-auto px-4 py-3 md:py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <img src="<?php echo esc_url(iconicpages_get_logo()); ?>" alt="<?php bloginfo('name'); ?>" class="h-10">
                    </a>
                </div>

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'hidden md:flex items-center gap-6 text-sm font-medium',
                    'fallback_cb' => 'iconicpages_fallback_menu',
                    'walker' => new Iconicpages_Walker_Nav_Menu(),
                ));
                ?>

                <div class="flex items-center gap-3">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hidden md:inline-flex items-center px-5 py-2 rounded-full glass-strong text-white text-sm font-semibold hover:shadow-lg transition duration-300">Get Started</a>

                    <button id="hamburger" class="md:hidden p-2 rounded-lg glass text-gray-700" aria-label="Toggle menu">
                        <svg id="hamburger-svg" width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path class="hamburger-line" d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path class="hamburger-line" d="M4 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path class="hamburger-line" d="M4 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="hidden md:hidden">
                <div class="px-4 pb-6">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'flex flex-col gap-4 pt-2 text-base font-medium text-gray-700',
                        'fallback_cb' => 'iconicpages_fallback_menu',
                    ));
                    ?>
                    <div class="mt-4">
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="inline-flex w-full justify-center items-center px-4 py-2 rounded-full glass-strong text-white text-sm font-semibold hover:shadow-lg transition duration-300">Get Started</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>


