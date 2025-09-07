<?php
/**
 * MaRk7RaW ATELIER Theme Functions
 * 
 * Luxury cinematic e-commerce theme with holographic displays,
 * neural animations, and VIP experiences.
 * 
 * @package MaRk7RaW_Atelier
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('MARK7RAW_VERSION', '1.0.0');
define('MARK7RAW_THEME_DIR', get_template_directory());
define('MARK7RAW_THEME_URI', get_template_directory_uri());
define('MARK7RAW_ASSETS_URI', MARK7RAW_THEME_URI . '/assets');

/**
 * Theme Setup
 */
function mark7raw_setup() {
    // Add theme support
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'mark7raw-atelier'),
        'footer' => __('Footer Menu', 'mark7raw-atelier'),
        'mobile' => __('Mobile Menu', 'mark7raw-atelier'),
    ));
    
    // Add image sizes
    add_image_size('mark7raw-hero', 1920, 1080, true);
    add_image_size('mark7raw-product', 600, 600, true);
    add_image_size('mark7raw-product-large', 800, 800, true);
}
add_action('after_setup_theme', 'mark7raw_setup');

/**
 * Enqueue Scripts and Styles
 */
function mark7raw_scripts() {
    // Enqueue styles
    wp_enqueue_style('mark7raw-style', get_stylesheet_uri(), array(), MARK7RAW_VERSION);
    wp_enqueue_style('mark7raw-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,300;0,400;0,700;1,400&family=Cinzel:wght@400;600&family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap');
    
    // Enqueue scripts
    wp_enqueue_script('mark7raw-main', MARK7RAW_ASSETS_URI . '/js/main.js', array('jquery'), MARK7RAW_VERSION, true);
    wp_enqueue_script('mark7raw-3d', MARK7RAW_ASSETS_URI . '/js/3d-viewer.js', array(), MARK7RAW_VERSION, true);
    wp_enqueue_script('mark7raw-neural', MARK7RAW_ASSETS_URI . '/js/neural-background.js', array(), MARK7RAW_VERSION, true);
    wp_enqueue_script('mark7raw-vip', MARK7RAW_ASSETS_URI . '/js/vip-system.js', array('jquery'), MARK7RAW_VERSION, true);
    
    // External libraries
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true);
    wp_enqueue_script('model-viewer', 'https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js', array(), '3.3.0', true);
    wp_enqueue_script('lottie', 'https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js', array(), '5.12.2', true);
    
    // Localize script
    wp_localize_script('mark7raw-main', 'mark7raw_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mark7raw_nonce'),
        'theme_uri' => MARK7RAW_THEME_URI,
        'assets_uri' => MARK7RAW_ASSETS_URI,
    ));
    
    // Conditional scripts
    if (is_singular('product')) {
        wp_enqueue_script('mark7raw-product', MARK7RAW_ASSETS_URI . '/js/product-3d.js', array('mark7raw-main'), MARK7RAW_VERSION, true);
    }
    
    if (is_shop() || is_product_category() || is_product_tag()) {
        wp_enqueue_script('mark7raw-shop', MARK7RAW_ASSETS_URI . '/js/shop-animations.js', array('mark7raw-main'), MARK7RAW_VERSION, true);
    }
}
add_action('wp_enqueue_scripts', 'mark7raw_scripts');

/**
 * Admin Scripts and Styles
 */
function mark7raw_admin_scripts($hook) {
    if ('post.php' === $hook || 'post-new.php' === $hook) {
        wp_enqueue_script('mark7raw-admin', MARK7RAW_ASSETS_URI . '/js/admin.js', array('jquery'), MARK7RAW_VERSION, true);
        wp_enqueue_style('mark7raw-admin-style', MARK7RAW_ASSETS_URI . '/css/admin.css', array(), MARK7RAW_VERSION);
    }
}
add_action('admin_enqueue_scripts', 'mark7raw_admin_scripts');

/**
 * VIP System - Custom User Roles and Points
 */
function mark7raw_init_vip_system() {
    // Add VIP roles
    $vip_roles = array(
        'vip_bronze' => array(
            'display_name' => 'VIP Bronze',
            'capabilities' => array(
                'read' => true,
                'vip_bronze_access' => true,
            ),
        ),
        'vip_silver' => array(
            'display_name' => 'VIP Silver', 
            'capabilities' => array(
                'read' => true,
                'vip_bronze_access' => true,
                'vip_silver_access' => true,
            ),
        ),
        'vip_gold' => array(
            'display_name' => 'VIP Gold',
            'capabilities' => array(
                'read' => true,
                'vip_bronze_access' => true,
                'vip_silver_access' => true,
                'vip_gold_access' => true,
            ),
        ),
        'vip_platinum' => array(
            'display_name' => 'VIP Platinum',
            'capabilities' => array(
                'read' => true,
                'vip_bronze_access' => true,
                'vip_silver_access' => true,
                'vip_gold_access' => true,
                'vip_platinum_access' => true,
            ),
        ),
    );
    
    foreach ($vip_roles as $role_name => $role_data) {
        if (!get_role($role_name)) {
            add_role($role_name, $role_data['display_name'], $role_data['capabilities']);
        }
    }
}
add_action('init', 'mark7raw_init_vip_system');

/**
 * VIP Points System
 */
function mark7raw_add_vip_points($user_id, $points, $reason = '') {
    $current_points = get_user_meta($user_id, 'vip_points', true) ?: 0;
    $new_points = $current_points + $points;
    
    update_user_meta($user_id, 'vip_points', $new_points);
    
    // Log the transaction
    $transactions = get_user_meta($user_id, 'vip_transactions', true) ?: array();
    $transactions[] = array(
        'points' => $points,
        'reason' => $reason,
        'date' => current_time('mysql'),
        'total' => $new_points,
    );
    
    update_user_meta($user_id, 'vip_transactions', $transactions);
    
    // Check for tier upgrades
    mark7raw_check_vip_upgrade($user_id, $new_points);
    
    return $new_points;
}

/**
 * Check and handle VIP tier upgrades
 */
function mark7raw_check_vip_upgrade($user_id, $points) {
    $user = get_user_by('id', $user_id);
    $current_role = $user->roles[0] ?? 'customer';
    
    $tiers = array(
        'vip_platinum' => 10000,
        'vip_gold' => 5000,
        'vip_silver' => 2500,
        'vip_bronze' => 1000,
    );
    
    foreach ($tiers as $role => $required_points) {
        if ($points >= $required_points && $current_role !== $role) {
            // Remove old role
            $user->remove_role($current_role);
            // Add new role
            $user->add_role($role);
            
            // Trigger upgrade event
            do_action('mark7raw_vip_upgrade', $user_id, $role, $current_role);
            break;
        }
    }
}

/**
 * Award points on purchase
 */
function mark7raw_award_purchase_points($order_id) {
    $order = wc_get_order($order_id);
    $user_id = $order->get_user_id();
    
    if (!$user_id) return;
    
    $total = $order->get_total();
    $points = floor($total); // 1 point per dollar spent
    
    mark7raw_add_vip_points($user_id, $points, "Purchase #$order_id");
}
add_action('woocommerce_order_status_completed', 'mark7raw_award_purchase_points');

/**
 * Custom Product Meta Fields
 */
function mark7raw_add_product_meta_fields() {
    global $post;
    
    echo '<div class="product_custom_field">';
    
    // 3D Model Upload
    woocommerce_wp_text_input(array(
        'id' => '_3d_model_url',
        'label' => __('3D Model URL (.glb/.gltf)', 'mark7raw-atelier'),
        'placeholder' => 'https://example.com/model.glb',
        'desc_tip' => true,
        'description' => __('URL to the 3D model file for holographic display', 'mark7raw-atelier'),
    ));
    
    // Brand Line
    woocommerce_wp_select(array(
        'id' => '_brand_line',
        'label' => __('Brand Line', 'mark7raw-atelier'),
        'options' => array(
            'm7r' => __('M7R - Raw Streetwear', 'mark7raw-atelier'),
            '7r' => __('7R - Elegant Atelier', 'mark7raw-atelier'),
        ),
    ));
    
    // VIP Tier Requirement
    woocommerce_wp_select(array(
        'id' => '_vip_tier_required',
        'label' => __('VIP Tier Required', 'mark7raw-atelier'),
        'options' => array(
            '' => __('No restriction', 'mark7raw-atelier'),
            'bronze' => __('Bronze and above', 'mark7raw-atelier'),
            'silver' => __('Silver and above', 'mark7raw-atelier'),
            'gold' => __('Gold and above', 'mark7raw-atelier'),
            'platinum' => __('Platinum only', 'mark7raw-atelier'),
        ),
    ));
    
    // Holographic Settings
    woocommerce_wp_checkbox(array(
        'id' => '_enable_ar_tryOn',
        'label' => __('Enable AR Try-On', 'mark7raw-atelier'),
        'description' => __('Allow customers to try on this product in AR', 'mark7raw-atelier'),
    ));
    
    echo '</div>';
}
add_action('woocommerce_product_options_general_product_data', 'mark7raw_add_product_meta_fields');

/**
 * Save Product Meta Fields
 */
function mark7raw_save_product_meta_fields($post_id) {
    $fields = array('_3d_model_url', '_brand_line', '_vip_tier_required', '_enable_ar_tryOn');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('woocommerce_process_product_meta', 'mark7raw_save_product_meta_fields');

/**
 * VIP Product Access Control
 */
function mark7raw_check_vip_product_access() {
    if (!is_product()) return;
    
    global $post;
    $required_tier = get_post_meta($post->ID, '_vip_tier_required', true);
    
    if (!$required_tier) return;
    
    $user = wp_get_current_user();
    $user_tier = mark7raw_get_user_vip_tier($user->ID);
    
    $tier_hierarchy = array('bronze' => 1, 'silver' => 2, 'gold' => 3, 'platinum' => 4);
    
    if ($tier_hierarchy[$user_tier] < $tier_hierarchy[$required_tier]) {
        // Redirect to VIP upgrade page
        wp_redirect(home_url('/vip-upgrade/?required=' . $required_tier));
        exit;
    }
}
add_action('template_redirect', 'mark7raw_check_vip_product_access');

/**
 * Get User VIP Tier
 */
function mark7raw_get_user_vip_tier($user_id) {
    $user = get_user_by('id', $user_id);
    
    if (!$user) return '';
    
    $roles = $user->roles;
    
    if (in_array('vip_platinum', $roles)) return 'platinum';
    if (in_array('vip_gold', $roles)) return 'gold';
    if (in_array('vip_silver', $roles)) return 'silver';
    if (in_array('vip_bronze', $roles)) return 'bronze';
    
    return '';
}

/**
 * AJAX Handlers
 */

// Add to cart with cinematic feedback
function mark7raw_ajax_add_to_cart() {
    check_ajax_referer('mark7raw_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']) ?: 1;
    
    $result = WC()->cart->add_to_cart($product_id, $quantity);
    
    if ($result) {
        wp_send_json_success(array(
            'message' => __('Experience Added — Welcome to the Drop', 'mark7raw-atelier'),
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
        ));
    } else {
        wp_send_json_error(array(
            'message' => __('Unable to add to experience', 'mark7raw-atelier'),
        ));
    }
}
add_action('wp_ajax_mark7raw_add_to_cart', 'mark7raw_ajax_add_to_cart');
add_action('wp_ajax_nopriv_mark7raw_add_to_cart', 'mark7raw_ajax_add_to_cart');

// VIP upgrade modal
function mark7raw_ajax_vip_modal() {
    check_ajax_referer('mark7raw_nonce', 'nonce');
    
    $user_id = get_current_user_id();
    $points = get_user_meta($user_id, 'vip_points', true) ?: 0;
    $tier = mark7raw_get_user_vip_tier($user_id);
    
    ob_start();
    ?>
    <div class="vip-modal-content">
        <h2>VIP Status</h2>
        <div class="vip-current-tier">
            <span class="vip-badge vip-<?php echo $tier; ?>"><?php echo strtoupper($tier); ?></span>
        </div>
        <div class="vip-points">
            <span class="points-count"><?php echo number_format($points); ?></span>
            <span class="points-label">Points</span>
        </div>
        <div class="vip-progress">
            <!-- VIP progress bars and upgrade options -->
        </div>
    </div>
    <?php
    
    $content = ob_get_clean();
    
    wp_send_json_success(array('content' => $content));
}
add_action('wp_ajax_mark7raw_vip_modal', 'mark7raw_ajax_vip_modal');

/**
 * Custom WooCommerce Text Changes
 */
function mark7raw_woocommerce_text_changes($translated_text, $text, $domain) {
    if ($domain === 'woocommerce') {
        switch ($translated_text) {
            case 'Add to cart':
                return 'Add to Experience';
            case 'View cart':
                return 'View Experience';
            case 'Shopping Cart':
                return 'Your Experience';
            case 'Checkout':
                return 'Complete Experience';
            case 'Cart totals':
                return 'Experience Total';
        }
    }
    
    return $translated_text;
}
add_filter('gettext', 'mark7raw_woocommerce_text_changes', 20, 3);

/**
 * Include Additional Files
 */
require_once MARK7RAW_THEME_DIR . '/inc/customizer.php';
require_once MARK7RAW_THEME_DIR . '/inc/template-functions.php';
require_once MARK7RAW_THEME_DIR . '/inc/admin-panel.php';

/**
 * Theme Activation Hook
 */
function mark7raw_activation_hook() {
    // Create sample VIP pages
    $pages = array(
        'vip-upgrade' => 'VIP Upgrade',
        'vip-dashboard' => 'VIP Dashboard',
        'neural-calibration' => 'Neural Calibration',
    );
    
    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_title' => $title,
                'post_name' => $slug,
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_content' => "<!-- wp:paragraph --><p>This page is part of the MaRk7RaW ATELIER VIP experience.</p><!-- /wp:paragraph -->",
            ));
        }
    }
    
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'mark7raw_activation_hook');

/**
 * Performance Optimizations
 */

// Defer non-critical JavaScript
function mark7raw_defer_scripts($tag, $handle, $src) {
    $defer_scripts = array('mark7raw-neural', 'mark7raw-3d', 'lottie');
    
    if (in_array($handle, $defer_scripts)) {
        return str_replace('<script ', '<script defer ', $tag);
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'mark7raw_defer_scripts', 10, 3);

// Preload critical resources
function mark7raw_preload_resources() {
    echo '<link rel="preload" href="' . MARK7RAW_ASSETS_URI . '/css/critical.css" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
    echo '<link rel="preload" href="' . MARK7RAW_ASSETS_URI . '/js/main.js" as="script">';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action('wp_head', 'mark7raw_preload_resources', 1);

/**
 * Security Headers
 */
function mark7raw_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
add_action('send_headers', 'mark7raw_security_headers');

/**
 * Error Handling
 */
function mark7raw_log_error($message, $context = array()) {
    if (WP_DEBUG && WP_DEBUG_LOG) {
        error_log(sprintf('[MaRk7RaW ATELIER] %s %s', $message, json_encode($context)));
    }
}

// Global error handler for theme-specific errors
function mark7raw_error_handler($errno, $errstr, $errfile, $errline) {
    if (strpos($errfile, 'mark7raw-atelier-theme') !== false) {
        mark7raw_log_error("Error: $errstr in $errfile:$errline", array(
            'errno' => $errno,
            'file' => $errfile,
            'line' => $errline,
        ));
    }
    
    return false; // Let PHP handle other errors normally
}
set_error_handler('mark7raw_error_handler');
?>
