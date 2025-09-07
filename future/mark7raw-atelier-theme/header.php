<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Critical CSS inline -->
    <style>
        /* Critical above-the-fold styles */
        .holographic-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0d0d0d;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        body {
            margin: 0;
            padding: 0;
            background: #0d0d0d;
            color: #ffffff;
            font-family: system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }
        
        .skip-link {
            position: absolute;
            left: -9999px;
            z-index: 999999;
            padding: 8px 16px;
            background: #d4af37;
            color: #0d0d0d;
            text-decoration: none;
        }
        
        .skip-link:focus {
            left: 6px;
            top: 7px;
        }
    </style>
    
    <!-- Schema.org markup for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?php bloginfo('name'); ?>",
        "description": "<?php bloginfo('description'); ?>",
        "url": "<?php echo home_url('/'); ?>",
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": "<?php echo home_url('/'); ?>?s={search_term_string}"
            },
            "query-input": "required name=search_term_string"
        }
    }
    </script>
    
    <?php if (is_product()) : 
        global $product;
        $brand_line = get_post_meta(get_the_ID(), '_brand_line', true);
        $model_url = get_post_meta(get_the_ID(), '_3d_model_url', true);
    ?>
    <!-- Product Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "<?php echo esc_js(get_the_title()); ?>",
        "description": "<?php echo esc_js(wp_strip_all_tags(get_the_excerpt())); ?>",
        "brand": {
            "@type": "Brand",
            "name": "MaRk7RaW <?php echo $brand_line === 'm7r' ? 'M7R' : '7R'; ?>"
        },
        "offers": {
            "@type": "Offer",
            "price": "<?php echo $product->get_price(); ?>",
            "priceCurrency": "<?php echo get_woocommerce_currency(); ?>",
            "availability": "<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>",
            "url": "<?php the_permalink(); ?>"
        }
        <?php if (has_post_thumbnail()) : ?>
        ,"image": [
            "<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(), 'full'); ?>"
        ]
        <?php endif; ?>
    }
    </script>
    <?php endif; ?>
    
    <?php wp_head(); ?>
    
    <!-- Reduced motion detection -->
    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
        
        // Detect reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reduced-motion');
        }
        
        // Detect device capabilities
        if ('ontouchstart' in window) {
            document.documentElement.classList.add('touch');
        }
        
        // Battery API for performance optimization
        if ('getBattery' in navigator) {
            navigator.getBattery().then(function(battery) {
                if (battery.level < 0.2 || battery.charging === false) {
                    document.documentElement.classList.add('low-battery');
                }
            });
        }
    </script>
</head>

<body <?php body_class(); ?>>

<!-- Skip Link for Accessibility -->
<a class="skip-link screen-reader-text" href="#main">
    <?php _e('Skip to content', 'mark7raw-atelier'); ?>
</a>

<header id="masthead" class="site-header">
    <nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Main navigation', 'mark7raw-atelier'); ?>">
        <div class="nav-container">
            
            <!-- Logo -->
            <div class="site-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="custom-logo-link" rel="home">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <div class="logo-text">
                            <span class="brand-main shimmer-text">MaRk7RaW</span>
                            <span class="logo-subtitle"><?php _e('ATELIER', 'mark7raw-atelier'); ?></span>
                        </div>
                    <?php endif; ?>
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="nav-menu-container">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'primary-menu',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => 'mark7raw_fallback_menu',
                ));
                ?>
            </div>
            
            <!-- Navigation Actions -->
            <div class="nav-actions">
                
                <!-- Search Toggle -->
                <button class="search-toggle" aria-expanded="false" aria-controls="search-form">
                    <span class="search-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21L16.65 16.65"></path>
                        </svg>
                    </span>
                    <span class="sr-only"><?php _e('Search', 'mark7raw-atelier'); ?></span>
                </button>
                
                <!-- VIP Status -->
                <?php if (is_user_logged_in()) : 
                    $user_id = get_current_user_id();
                    $vip_tier = mark7raw_get_user_vip_tier($user_id);
                    $vip_points = get_user_meta($user_id, 'vip_points', true) ?: 0;
                ?>
                <div class="vip-status" id="vipStatus">
                    <?php if ($vip_tier) : ?>
                        <span class="vip-badge vip-<?php echo $vip_tier; ?>">
                            <?php echo strtoupper($vip_tier); ?>
                        </span>
                    <?php endif; ?>
                    <span class="vip-points"><?php echo number_format($vip_points); ?></span>
                </div>
                <?php endif; ?>
                
                <!-- Cart Icon -->
                <button class="cart-toggle" aria-expanded="false" aria-controls="cartOverlay">
                    <span class="cart-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.39.39-.39 1.02 0 1.414L7 19h10M17 17v5a2 2 0 01-2 2H9a2 2 0 01-2-2v-5"></path>
                        </svg>
                    </span>
                    <span class="cart-count" id="cartCount">
                        <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
                    </span>
                    <span class="sr-only"><?php _e('View cart', 'mark7raw-atelier'); ?></span>
                </button>
                
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-navigation">
                    <span class="menu-bar"></span>
                    <span class="menu-bar"></span>
                    <span class="menu-bar"></span>
                    <span class="sr-only"><?php _e('Toggle navigation menu', 'mark7raw-atelier'); ?></span>
                </button>
                
            </div>
        </div>
        
        <!-- Search Form Overlay -->
        <div class="search-overlay" id="searchOverlay">
            <div class="search-container">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" 
                           class="search-field" 
                           placeholder="<?php esc_attr_e('Search the atelier...', 'mark7raw-atelier'); ?>" 
                           value="<?php echo get_search_query(); ?>" 
                           name="s" 
                           required>
                    <button type="submit" class="search-submit">
                        <span class="sr-only"><?php _e('Search', 'mark7raw-atelier'); ?></span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21L16.65 16.65"></path>
                        </svg>
                    </button>
                </form>
                
                <!-- Search suggestions will be populated here -->
                <div class="search-suggestions" id="searchSuggestions"></div>
                
                <button class="search-close" aria-label="<?php esc_attr_e('Close search', 'mark7raw-atelier'); ?>">
                    ×
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div class="mobile-navigation" id="mobileNavigation">
            <div class="mobile-nav-content">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'mobile',
                    'menu_id' => 'mobile-menu',
                    'menu_class' => 'mobile-nav-menu',
                    'container' => false,
                    'fallback_cb' => 'mark7raw_mobile_fallback_menu',
                ));
                ?>
                
                <div class="mobile-nav-footer">
                    <?php if (is_user_logged_in()) : ?>
                        <a href="<?php echo wc_get_account_endpoint_url('dashboard'); ?>" class="mobile-nav-link">
                            <?php _e('My Account', 'mark7raw-atelier'); ?>
                        </a>
                    <?php else : ?>
                        <a href="<?php echo wc_get_account_endpoint_url('dashboard'); ?>" class="mobile-nav-link">
                            <?php _e('Sign In', 'mark7raw-atelier'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </nav>
    
    <!-- Ambient Background -->
    <div class="ambient-background" id="ambientBackground">
        <canvas id="ambientCanvas"></canvas>
    </div>
    
</header>

<?php
/**
 * Fallback menu for primary navigation
 */
function mark7raw_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Home', 'mark7raw-atelier') . '</a></li>';
    echo '<li><a href="' . esc_url(wc_get_page_permalink('shop')) . '">' . __('Shop', 'mark7raw-atelier') . '</a></li>';
    
    // Brand line menus
    echo '<li><a href="' . esc_url(add_query_arg('brand_line', 'm7r', wc_get_page_permalink('shop'))) . '">M7R</a></li>';
    echo '<li><a href="' . esc_url(add_query_arg('brand_line', '7r', wc_get_page_permalink('shop'))) . '">7R</a></li>';
    
    echo '<li><a href="' . esc_url(home_url('/vip-dashboard/')) . '">' . __('VIP', 'mark7raw-atelier') . '</a></li>';
    echo '</ul>';
}

/**
 * Fallback menu for mobile navigation
 */
function mark7raw_mobile_fallback_menu() {
    echo '<ul class="mobile-nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '" class="mobile-nav-link">' . __('Home', 'mark7raw-atelier') . '</a></li>';
    echo '<li><a href="' . esc_url(wc_get_page_permalink('shop')) . '" class="mobile-nav-link">' . __('Shop All', 'mark7raw-atelier') . '</a></li>';
    echo '<li><a href="' . esc_url(add_query_arg('brand_line', 'm7r', wc_get_page_permalink('shop'))) . '" class="mobile-nav-link">M7R Raw</a></li>';
    echo '<li><a href="' . esc_url(add_query_arg('brand_line', '7r', wc_get_page_permalink('shop'))) . '" class="mobile-nav-link">7R Atelier</a></li>';
    echo '<li><a href="' . esc_url(home_url('/vip-dashboard/')) . '" class="mobile-nav-link">' . __('VIP Experience', 'mark7raw-atelier') . '</a></li>';
    echo '</ul>';
}
?>
