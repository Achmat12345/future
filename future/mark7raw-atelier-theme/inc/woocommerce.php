<?php
/**
 * WooCommerce Integration & Enhancements
 * 
 * Custom WooCommerce functionality for MaRk7RaW ATELIER theme including
 * VIP pricing, product displays, checkout enhancements, and neural animations.
 * 
 * @package MaRk7RaW_Atelier
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Initialize WooCommerce customizations
 */
function mark7raw_init_woocommerce() {
    // Remove default WooCommerce styles
    add_filter('woocommerce_enqueue_styles', '__return_false');
    
    // Remove default product tabs for custom layout
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
    
    // Remove default related products (we'll show neural-connected ones)
    remove_action('woocommerce_output_related_products_args', 'woocommerce_output_related_products', 20);
    
    // Customize product thumbnails
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);
    add_action('woocommerce_before_single_product_summary', 'mark7raw_custom_product_images', 20);
    
    // Add VIP pricing displays
    add_action('woocommerce_single_product_summary', 'mark7raw_display_vip_pricing', 15);
    add_action('woocommerce_after_shop_loop_item_title', 'mark7raw_display_loop_vip_pricing', 15);
    
    // Custom add to cart button
    add_filter('woocommerce_product_add_to_cart_text', 'mark7raw_custom_add_to_cart_text');
    add_action('woocommerce_after_add_to_cart_button', 'mark7raw_add_neural_cart_effects');
    
    // Customize checkout process
    add_filter('woocommerce_checkout_fields', 'mark7raw_customize_checkout_fields');
    add_action('woocommerce_checkout_order_review', 'mark7raw_checkout_vip_benefits');
    
    // Add VIP early access checks
    add_filter('woocommerce_is_purchasable', 'mark7raw_check_vip_access', 10, 2);
    add_action('woocommerce_single_product_summary', 'mark7raw_display_early_access_notice', 5);
    
    // Custom product loop modifications
    add_action('woocommerce_before_shop_loop_item', 'mark7raw_product_loop_wrapper_start', 5);
    add_action('woocommerce_after_shop_loop_item', 'mark7raw_product_loop_wrapper_end', 25);
    
    // Cart enhancements
    add_filter('woocommerce_add_to_cart_fragments', 'mark7raw_cart_count_fragments');
    add_action('wp_ajax_mark7raw_update_cart_count', 'mark7raw_ajax_cart_count');
    add_action('wp_ajax_nopriv_mark7raw_update_cart_count', 'mark7raw_ajax_cart_count');
    
    // Account page customizations
    add_action('woocommerce_account_dashboard', 'mark7raw_account_vip_dashboard', 5);
    add_filter('woocommerce_account_menu_items', 'mark7raw_custom_account_menu');
}
add_action('init', 'mark7raw_init_woocommerce');

/**
 * Custom product images with 3D viewer integration
 */
function mark7raw_custom_product_images() {
    global $product;
    
    $product_id = $product->get_id();
    $has_3d_model = mark7raw_product_has_3d_model($product_id);
    $image_ids = $product->get_gallery_image_ids();
    $main_image_id = $product->get_image_id();
    
    echo '<div class="mark7raw-product-media neural-gallery">';
    
    // 3D Model Viewer (if available)
    if ($has_3d_model) {
        $model_url = mark7raw_get_optimized_3d_model($product_id);
        $poster_url = wp_get_attachment_image_url($main_image_id, 'large');
        
        echo '<div class="product-3d-viewer">';
        echo '<model-viewer 
                src="' . esc_url($model_url) . '"
                poster="' . esc_url($poster_url) . '"
                alt="' . esc_attr($product->get_name() . ' 3D Model') . '"
                camera-controls
                auto-rotate
                ar
                ar-modes="webxr scene-viewer quick-look"
                class="neural-3d-model"
                data-neural-id="' . mark7raw_generate_neural_id('model', $product_id) . '"
                loading="lazy">
                <div class="model-loading">
                    <div class="holographic-loader">
                        <div class="loader-ring"></div>
                        <div class="loader-ring"></div>
                        <div class="loader-ring"></div>
                        <div class="loading-text">' . __('Materializing...', 'mark7raw-atelier') . '</div>
                    </div>
                </div>
                <button slot="ar-button" class="ar-button">
                    <span class="ar-icon">📱</span>
                    ' . __('View in AR', 'mark7raw-atelier') . '
                </button>
            </model-viewer>';
        
        // 3D Controls
        echo '<div class="model-controls">
                <button class="control-btn rotate-btn" data-action="rotate">' . __('Auto Rotate', 'mark7raw-atelier') . '</button>
                <button class="control-btn zoom-btn" data-action="zoom">' . __('Zoom', 'mark7raw-atelier') . '</button>
                <button class="control-btn quality-btn" data-action="quality">' . __('Quality', 'mark7raw-atelier') . '</button>
            </div>';
        echo '</div>';
    }
    
    // Traditional Image Gallery with Neural Effects
    echo '<div class="neural-image-gallery">';
    
    // Main image
    if ($main_image_id) {
        $main_image_url = wp_get_attachment_image_url($main_image_id, 'large');
        $main_image_alt = get_post_meta($main_image_id, '_wp_attachment_image_alt', true);
        
        echo '<div class="main-product-image neural-node" data-neural-id="' . mark7raw_generate_neural_id('img', $main_image_id) . '">';
        echo '<img src="' . esc_url($main_image_url) . '" alt="' . esc_attr($main_image_alt) . '" class="primary-image">';
        
        // Neural overlay effects
        echo '<div class="neural-overlay">
                <div class="scan-line"></div>
                <div class="neural-grid"></div>
                <div class="energy-pulse"></div>
            </div>';
        echo '</div>';
    }
    
    // Gallery thumbnails
    if (!empty($image_ids)) {
        echo '<div class="product-thumbnails neural-grid">';
        
        // Add main image as first thumbnail
        if ($main_image_id) {
            $thumb_url = wp_get_attachment_image_url($main_image_id, 'thumbnail');
            echo '<button class="thumbnail-btn active neural-node" data-image-id="' . $main_image_id . '">';
            echo '<img src="' . esc_url($thumb_url) . '" alt="' . esc_attr($main_image_alt) . '">';
            echo '<div class="neural-border"></div>';
            echo '</button>';
        }
        
        foreach ($image_ids as $image_id) {
            $thumb_url = wp_get_attachment_image_url($image_id, 'thumbnail');
            $thumb_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
            
            echo '<button class="thumbnail-btn neural-node" data-image-id="' . $image_id . '">';
            echo '<img src="' . esc_url($thumb_url) . '" alt="' . esc_attr($thumb_alt) . '">';
            echo '<div class="neural-border"></div>';
            echo '</button>';
        }
        echo '</div>';
    }
    
    echo '</div>'; // .neural-image-gallery
    echo '</div>'; // .mark7raw-product-media
}

/**
 * Display VIP pricing for single product
 */
function mark7raw_display_vip_pricing() {
    if (!is_user_logged_in()) return;
    
    global $product;
    $user_id = get_current_user_id();
    $vip_tier = mark7raw_get_user_vip_tier($user_id);
    
    if ($vip_tier === 'none') return;
    
    $regular_price = $product->get_regular_price();
    $vip_discount = mark7raw_get_vip_discount($vip_tier);
    $vip_price = $regular_price * (1 - $vip_discount / 100);
    
    echo '<div class="vip-pricing neural-glow">';
    echo '<div class="vip-badge ' . esc_attr($vip_tier) . '-tier">';
    echo '<span class="vip-label">' . mark7raw_get_vip_tier_name($vip_tier) . '</span>';
    echo '<span class="vip-discount">-' . $vip_discount . '%</span>';
    echo '</div>';
    
    echo '<div class="vip-price-display">';
    echo '<span class="regular-price">' . wc_price($regular_price) . '</span>';
    echo '<span class="vip-price">' . wc_price($vip_price) . '</span>';
    echo '</div>';
    
    echo '<div class="vip-savings">' . 
         sprintf(__('You save %s with %s access', 'mark7raw-atelier'), 
                 wc_price($regular_price - $vip_price),
                 mark7raw_get_vip_tier_name($vip_tier)) . 
         '</div>';
    echo '</div>';
}

/**
 * Display VIP pricing in product loops
 */
function mark7raw_display_loop_vip_pricing() {
    if (!is_user_logged_in()) return;
    
    global $product;
    $user_id = get_current_user_id();
    $vip_tier = mark7raw_get_user_vip_tier($user_id);
    
    if ($vip_tier === 'none') return;
    
    $vip_discount = mark7raw_get_vip_discount($vip_tier);
    
    echo '<div class="loop-vip-badge ' . esc_attr($vip_tier) . '-tier">';
    echo '<span class="vip-discount">-' . $vip_discount . '%</span>';
    echo '<span class="vip-tier">' . strtoupper($vip_tier) . '</span>';
    echo '</div>';
}

/**
 * Get VIP discount percentage by tier
 */
function mark7raw_get_vip_discount($tier) {
    $discounts = array(
        'bronze' => 5,
        'silver' => 10,
        'gold' => 15,
        'platinum' => 20,
    );
    
    return isset($discounts[$tier]) ? $discounts[$tier] : 0;
}

/**
 * Custom add to cart button text
 */
function mark7raw_custom_add_to_cart_text($text) {
    global $product;
    
    if (!$product) return $text;
    
    $brand_line = get_post_meta($product->get_id(), '_brand_line', true);
    
    switch ($brand_line) {
        case 'm7r':
            return __('ADD TO COLLECTION', 'mark7raw-atelier');
        case '7r':
            return __('ACQUIRE PIECE', 'mark7raw-atelier');
        default:
            return __('ADD TO CART', 'mark7raw-atelier');
    }
}

/**
 * Add neural effects to add to cart button
 */
function mark7raw_add_neural_cart_effects() {
    echo '<div class="neural-cart-effects">
            <div class="neural-pulse"></div>
            <div class="energy-field"></div>
            <div class="quantum-particles"></div>
        </div>';
}

/**
 * Customize checkout fields
 */
function mark7raw_customize_checkout_fields($fields) {
    // Add VIP concierge service option for high-tier members
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $vip_tier = mark7raw_get_user_vip_tier($user_id);
        
        if (in_array($vip_tier, array('gold', 'platinum'))) {
            $fields['order']['vip_concierge'] = array(
                'type' => 'checkbox',
                'label' => __('Request VIP Concierge Service', 'mark7raw-atelier'),
                'description' => __('Our style consultant will reach out within 24 hours.', 'mark7raw-atelier'),
                'class' => array('vip-service-field'),
            );
        }
        
        if ($vip_tier === 'platinum') {
            $fields['order']['custom_message'] = array(
                'type' => 'textarea',
                'label' => __('Special Instructions', 'mark7raw-atelier'),
                'description' => __('Any special requests for your Platinum experience.', 'mark7raw-atelier'),
                'class' => array('platinum-field'),
            );
        }
    }
    
    // Style enhancements for form fields
    foreach ($fields as $fieldset_key => $fieldset) {
        foreach ($fieldset as $key => $field) {
            $fields[$fieldset_key][$key]['input_class'][] = 'neural-input';
        }
    }
    
    return $fields;
}

/**
 * Display VIP benefits during checkout
 */
function mark7raw_checkout_vip_benefits() {
    if (!is_user_logged_in()) return;
    
    $user_id = get_current_user_id();
    $vip_tier = mark7raw_get_user_vip_tier($user_id);
    
    if ($vip_tier === 'none') return;
    
    $benefits = mark7raw_get_vip_tier_benefits($vip_tier);
    
    echo '<div class="checkout-vip-benefits neural-panel">';
    echo '<h3 class="vip-benefits-title">';
    echo '<span class="neural-icon">✦</span>';
    echo mark7raw_get_vip_tier_name($vip_tier) . ' ' . __('Benefits Applied', 'mark7raw-atelier');
    echo '</h3>';
    
    echo '<ul class="vip-benefits-list">';
    foreach ($benefits as $benefit) {
        echo '<li class="benefit-item">';
        echo '<span class="benefit-check">✓</span>';
        echo esc_html($benefit);
        echo '</li>';
    }
    echo '</ul>';
    echo '</div>';
}

/**
 * Check VIP access for early access products
 */
function mark7raw_check_vip_access($purchasable, $product) {
    if (!$purchasable) return false;
    
    $product_id = $product->get_id();
    $required_tier = get_post_meta($product_id, '_vip_tier_required', true);
    
    if (!$required_tier) return $purchasable;
    
    // Check if in early access period
    if (!mark7raw_is_vip_early_access_active($product_id)) {
        return $purchasable; // Early access period ended, open to all
    }
    
    if (!is_user_logged_in()) return false;
    
    $user_tier = mark7raw_get_user_vip_tier(get_current_user_id());
    return mark7raw_check_user_vip_access($user_tier, $required_tier);
}

/**
 * Display early access notice
 */
function mark7raw_display_early_access_notice() {
    global $product;
    $product_id = $product->get_id();
    $required_tier = get_post_meta($product_id, '_vip_tier_required', true);
    
    if (!$required_tier || !mark7raw_is_vip_early_access_active($product_id)) {
        return;
    }
    
    $launch_date = get_post_meta($product_id, '_launch_date', true);
    $user_has_access = false;
    
    if (is_user_logged_in()) {
        $user_tier = mark7raw_get_user_vip_tier(get_current_user_id());
        $user_has_access = mark7raw_check_user_vip_access($user_tier, $required_tier);
    }
    
    echo '<div class="early-access-notice neural-alert ' . ($user_has_access ? 'has-access' : 'no-access') . '">';
    
    if ($user_has_access) {
        echo '<div class="access-granted">';
        echo '<span class="access-icon">🔓</span>';
        echo '<div class="access-content">';
        echo '<h4>' . __('VIP Early Access Active', 'mark7raw-atelier') . '</h4>';
        echo '<p>' . sprintf(__('Exclusive access until %s', 'mark7raw-atelier'), date_i18n(get_option('date_format'), strtotime($launch_date))) . '</p>';
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="access-denied">';
        echo '<span class="access-icon">🔒</span>';
        echo '<div class="access-content">';
        echo '<h4>' . __('VIP Early Access Required', 'mark7raw-atelier') . '</h4>';
        echo '<p>' . sprintf(__('%s tier or higher required for early access', 'mark7raw-atelier'), 
                           mark7raw_get_vip_tier_name($required_tier)) . '</p>';
        echo '<p class="public-launch">' . sprintf(__('Public launch: %s', 'mark7raw-atelier'), 
                                                   date_i18n(get_option('date_format'), strtotime($launch_date))) . '</p>';
        
        if (!is_user_logged_in()) {
            echo '<a href="' . wp_login_url() . '" class="vip-login-btn neural-btn">' . __('Login for VIP Access', 'mark7raw-atelier') . '</a>';
        } else {
            echo '<a href="' . wc_get_account_endpoint_url('vip-status') . '" class="upgrade-vip-btn neural-btn">' . __('Upgrade VIP Status', 'mark7raw-atelier') . '</a>';
        }
        echo '</div>';
        echo '</div>';
    }
    
    echo '</div>';
}

/**
 * Product loop wrapper start
 */
function mark7raw_product_loop_wrapper_start() {
    global $product;
    
    $brand_class = mark7raw_get_product_brand_class($product->get_id());
    $has_3d = mark7raw_product_has_3d_model($product->get_id()) ? 'has-3d-model' : '';
    $neural_id = mark7raw_generate_neural_id('product', $product->get_id());
    
    echo '<div class="product-neural-wrapper ' . esc_attr($brand_class . ' ' . $has_3d) . '" data-neural-id="' . esc_attr($neural_id) . '">';
    echo '<div class="neural-field">';
    echo '<div class="product-aura"></div>';
}

/**
 * Product loop wrapper end
 */
function mark7raw_product_loop_wrapper_end() {
    global $product;
    
    // Add 3D indicator if available
    if (mark7raw_product_has_3d_model($product->get_id())) {
        echo '<div class="has-3d-indicator">
                <span class="3d-icon">🔮</span>
                <span class="3d-text">' . __('3D View', 'mark7raw-atelier') . '</span>
            </div>';
    }
    
    // Neural connection points for hover effects
    echo '<div class="neural-connections">
            <div class="connection-point top"></div>
            <div class="connection-point right"></div>
            <div class="connection-point bottom"></div>
            <div class="connection-point left"></div>
        </div>';
    
    echo '</div>'; // .neural-field
    echo '</div>'; // .product-neural-wrapper
}

/**
 * Cart count fragments for AJAX updates
 */
function mark7raw_cart_count_fragments($fragments) {
    $count = WC()->cart->get_cart_contents_count();
    
    $fragments['.cart-count'] = '<span class="cart-count neural-count">' . $count . '</span>';
    $fragments['.mini-cart-count'] = '<span class="mini-cart-count">' . $count . '</span>';
    
    return $fragments;
}

/**
 * AJAX cart count update
 */
function mark7raw_ajax_cart_count() {
    wp_send_json_success(array(
        'count' => WC()->cart->get_cart_contents_count(),
        'total' => WC()->cart->get_cart_total(),
    ));
}

/**
 * VIP dashboard for account page
 */
function mark7raw_account_vip_dashboard() {
    if (!is_user_logged_in()) return;
    
    $user_id = get_current_user_id();
    $vip_tier = mark7raw_get_user_vip_tier($user_id);
    $vip_points = get_user_meta($user_id, 'vip_points', true) ?: 0;
    $next_tier = mark7raw_get_next_vip_tier($user_id);
    
    echo '<div class="vip-dashboard neural-panel">';
    echo '<h2 class="dashboard-title">' . __('VIP Status', 'mark7raw-atelier') . '</h2>';
    
    echo '<div class="vip-status-display">';
    echo '<div class="current-tier ' . esc_attr($vip_tier) . '-tier">';
    echo '<div class="tier-badge">';
    echo '<span class="tier-icon">✦</span>';
    echo '<span class="tier-name">' . mark7raw_get_vip_tier_name($vip_tier) . '</span>';
    echo '</div>';
    echo '<div class="points-display">';
    echo '<span class="points-count">' . mark7raw_format_points($vip_points) . '</span>';
    echo '</div>';
    echo '</div>';
    
    if ($next_tier) {
        echo '<div class="tier-progress">';
        echo '<h4>' . sprintf(__('Progress to %s', 'mark7raw-atelier'), $next_tier['name']) . '</h4>';
        echo '<div class="progress-bar neural-progress">';
        echo '<div class="progress-fill" style="width: ' . min($next_tier['progress_percent'], 100) . '%"></div>';
        echo '<div class="progress-spark"></div>';
        echo '</div>';
        echo '<p class="points-needed">' . 
             sprintf(__('%s more points needed', 'mark7raw-atelier'), 
                     mark7raw_format_points($next_tier['points_needed'])) . 
             '</p>';
        echo '</div>';
    } else {
        echo '<div class="max-tier-reached">';
        echo '<p class="congratulations">' . __('🎉 Maximum VIP tier achieved!', 'mark7raw-atelier') . '</p>';
        echo '</div>';
    }
    
    // Recent VIP activity
    echo '<div class="vip-activity">';
    echo '<h4>' . __('Recent VIP Activity', 'mark7raw-atelier') . '</h4>';
    echo '<div class="activity-log neural-list">';
    
    $recent_orders = wc_get_orders(array(
        'customer_id' => $user_id,
        'limit' => 3,
        'status' => 'completed',
    ));
    
    foreach ($recent_orders as $order) {
        $order_points = get_post_meta($order->get_id(), '_vip_points_earned', true) ?: 0;
        echo '<div class="activity-item">';
        echo '<span class="activity-date">' . $order->get_date_created()->format('M j') . '</span>';
        echo '<span class="activity-desc">' . sprintf(__('Order #%s', 'mark7raw-atelier'), $order->get_order_number()) . '</span>';
        echo '<span class="activity-points">+' . mark7raw_format_points($order_points) . '</span>';
        echo '</div>';
    }
    
    if (empty($recent_orders)) {
        echo '<p class="no-activity">' . __('No recent VIP activity', 'mark7raw-atelier') . '</p>';
    }
    
    echo '</div>';
    echo '</div>';
    
    echo '</div>';
    echo '</div>';
}

/**
 * Custom account menu items
 */
function mark7raw_custom_account_menu($menu_items) {
    // Add VIP status page
    $new_items = array();
    
    foreach ($menu_items as $key => $item) {
        $new_items[$key] = $item;
        
        // Add VIP status after dashboard
        if ($key === 'dashboard') {
            $new_items['vip-status'] = __('VIP Status', 'mark7raw-atelier');
        }
    }
    
    return $new_items;
}

/**
 * Process VIP points after order completion
 */
function mark7raw_award_vip_points($order_id) {
    $order = wc_get_order($order_id);
    $user_id = $order->get_customer_id();
    
    if (!$user_id) return;
    
    $order_total = $order->get_total();
    $base_points = floor($order_total); // 1 point per dollar spent
    
    // VIP tier bonuses
    $vip_tier = mark7raw_get_user_vip_tier($user_id);
    $bonus_multipliers = array(
        'bronze' => 1.05,
        'silver' => 1.10,
        'gold' => 1.15,
        'platinum' => 1.25,
    );
    
    $multiplier = isset($bonus_multipliers[$vip_tier]) ? $bonus_multipliers[$vip_tier] : 1.0;
    $total_points = floor($base_points * $multiplier);
    
    // Award points
    $current_points = get_user_meta($user_id, 'vip_points', true) ?: 0;
    $new_total = $current_points + $total_points;
    
    update_user_meta($user_id, 'vip_points', $new_total);
    update_post_meta($order_id, '_vip_points_earned', $total_points);
    
    // Check for tier upgrades
    mark7raw_check_tier_upgrade($user_id, $new_total);
    
    // Add order note
    $order->add_order_note(
        sprintf(__('VIP points awarded: %s (Total: %s)', 'mark7raw-atelier'),
                mark7raw_format_points($total_points),
                mark7raw_format_points($new_total))
    );
}
add_action('woocommerce_order_status_completed', 'mark7raw_award_vip_points');

/**
 * Check and process tier upgrades
 */
function mark7raw_check_tier_upgrade($user_id, $current_points) {
    $current_tier = mark7raw_get_user_vip_tier($user_id);
    $new_tier = mark7raw_calculate_tier_from_points($current_points);
    
    if ($new_tier !== $current_tier && $new_tier !== 'none') {
        // Upgrade user
        mark7raw_set_user_vip_tier($user_id, $new_tier);
        
        // Send upgrade notification email
        mark7raw_send_tier_upgrade_email($user_id, $new_tier);
        
        // Log the upgrade
        do_action('mark7raw_user_tier_upgraded', $user_id, $current_tier, $new_tier);
    }
}

/**
 * Calculate tier from points
 */
function mark7raw_calculate_tier_from_points($points) {
    $thresholds = array(
        'platinum' => get_theme_mod('mark7raw_platinum_threshold', 10000),
        'gold' => get_theme_mod('mark7raw_gold_threshold', 5000),
        'silver' => get_theme_mod('mark7raw_silver_threshold', 2500),
        'bronze' => get_theme_mod('mark7raw_bronze_threshold', 1000),
    );
    
    foreach ($thresholds as $tier => $threshold) {
        if ($points >= $threshold) {
            return $tier;
        }
    }
    
    return 'none';
}

/**
 * Send tier upgrade notification email
 */
function mark7raw_send_tier_upgrade_email($user_id, $new_tier) {
    $user = get_user_by('ID', $user_id);
    $tier_name = mark7raw_get_vip_tier_name($new_tier);
    $benefits = mark7raw_get_vip_tier_benefits($new_tier);
    
    $subject = sprintf(__('🎉 Welcome to %s - VIP Upgrade!', 'mark7raw-atelier'), $tier_name);
    
    $message = sprintf(__('Congratulations %s!', 'mark7raw-atelier'), $user->display_name) . "\n\n";
    $message .= sprintf(__('You have been upgraded to %s status in the MaRk7RaW ATELIER VIP program.', 'mark7raw-atelier'), $tier_name) . "\n\n";
    $message .= __('Your new benefits include:', 'mark7raw-atelier') . "\n";
    
    foreach ($benefits as $benefit) {
        $message .= "✓ " . $benefit . "\n";
    }
    
    $message .= "\n" . __('Thank you for your loyalty to MaRk7RaW ATELIER.', 'mark7raw-atelier') . "\n";
    $message .= __('Experience luxury. Define elegance.', 'mark7raw-atelier');
    
    wp_mail($user->user_email, $subject, $message);
}

/**
 * Add custom WooCommerce admin product fields
 */
function mark7raw_add_product_admin_fields() {
    global $post;
    
    echo '<div class="options_group mark7raw-product-options">';
    
    // Brand Line Selection
    woocommerce_wp_select(array(
        'id' => '_brand_line',
        'label' => __('Brand Line', 'mark7raw-atelier'),
        'options' => array(
            '' => __('Select brand line...', 'mark7raw-atelier'),
            'm7r' => __('M7R - Raw Streetwear', 'mark7raw-atelier'),
            '7r' => __('7R - Elegant Atelier', 'mark7raw-atelier'),
        ),
        'desc_tip' => true,
        'description' => __('Select which brand line this product belongs to.', 'mark7raw-atelier'),
    ));
    
    // 3D Model URL
    woocommerce_wp_text_input(array(
        'id' => '_3d_model_url',
        'label' => __('3D Model URL', 'mark7raw-atelier'),
        'desc_tip' => true,
        'description' => __('URL to the 3D model file (.glb format recommended).', 'mark7raw-atelier'),
        'type' => 'url',
    ));
    
    // VIP Tier Required
    woocommerce_wp_select(array(
        'id' => '_vip_tier_required',
        'label' => __('VIP Access Required', 'mark7raw-atelier'),
        'options' => array(
            '' => __('No restriction', 'mark7raw-atelier'),
            'bronze' => __('Bronze or higher', 'mark7raw-atelier'),
            'silver' => __('Silver or higher', 'mark7raw-atelier'),
            'gold' => __('Gold or higher', 'mark7raw-atelier'),
            'platinum' => __('Platinum only', 'mark7raw-atelier'),
        ),
        'desc_tip' => true,
        'description' => __('Restrict product access to VIP tiers during early access periods.', 'mark7raw-atelier'),
    ));
    
    // Launch Date for Early Access
    woocommerce_wp_text_input(array(
        'id' => '_launch_date',
        'label' => __('Launch Date', 'mark7raw-atelier'),
        'desc_tip' => true,
        'description' => __('When the product becomes available to all users (YYYY-MM-DD HH:MM).', 'mark7raw-atelier'),
        'type' => 'datetime-local',
    ));
    
    echo '</div>';
}
add_action('woocommerce_product_options_general_product_data', 'mark7raw_add_product_admin_fields');

/**
 * Save custom product fields
 */
function mark7raw_save_product_admin_fields($post_id) {
    $fields = array('_brand_line', '_3d_model_url', '_vip_tier_required', '_launch_date');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('woocommerce_process_product_meta', 'mark7raw_save_product_admin_fields');
?>
