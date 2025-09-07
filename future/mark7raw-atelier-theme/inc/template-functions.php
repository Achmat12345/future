<?php
/**
 * MaRk7RaW ATELIER Template Functions
 * 
 * Helper functions for theme templates, VIP system utilities,
 * and enhanced WooCommerce functionality.
 * 
 * @package MaRk7RaW_Atelier
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Check if user has access to VIP tier requirements
 * 
 * @param string $user_tier Current user's VIP tier
 * @param string $required_tier Required tier for access
 * @return bool
 */
function mark7raw_check_user_vip_access($user_tier, $required_tier) {
    if (empty($required_tier)) {
        return true; // No restriction
    }
    
    $tier_hierarchy = array(
        'bronze' => 1,
        'silver' => 2, 
        'gold' => 3,
        'platinum' => 4
    );
    
    $user_level = isset($tier_hierarchy[$user_tier]) ? $tier_hierarchy[$user_tier] : 0;
    $required_level = isset($tier_hierarchy[$required_tier]) ? $tier_hierarchy[$required_tier] : 999;
    
    return $user_level >= $required_level;
}

/**
 * Get formatted VIP tier name
 * 
 * @param string $tier VIP tier slug
 * @return string Formatted tier name
 */
function mark7raw_get_vip_tier_name($tier) {
    $names = array(
        'bronze' => __('Bronze Member', 'mark7raw-atelier'),
        'silver' => __('Silver Elite', 'mark7raw-atelier'),
        'gold' => __('Gold Connoisseur', 'mark7raw-atelier'),
        'platinum' => __('Platinum Curator', 'mark7raw-atelier'),
    );
    
    return isset($names[$tier]) ? $names[$tier] : __('Standard Member', 'mark7raw-atelier');
}

/**
 * Get VIP tier benefits
 * 
 * @param string $tier VIP tier slug
 * @return array Array of benefit descriptions
 */
function mark7raw_get_vip_tier_benefits($tier) {
    $benefits = array(
        'bronze' => array(
            __('Early access to drops (2 hours)', 'mark7raw-atelier'),
            __('Exclusive bronze badge', 'mark7raw-atelier'),
            __('5% point bonus on purchases', 'mark7raw-atelier'),
        ),
        'silver' => array(
            __('Early access to drops (6 hours)', 'mark7raw-atelier'),
            __('Silver-exclusive products', 'mark7raw-atelier'),
            __('10% point bonus on purchases', 'mark7raw-atelier'),
            __('Priority customer support', 'mark7raw-atelier'),
        ),
        'gold' => array(
            __('Early access to drops (12 hours)', 'mark7raw-atelier'),
            __('Gold-exclusive limited editions', 'mark7raw-atelier'),
            __('15% point bonus on purchases', 'mark7raw-atelier'),
            __('Personal style consultation', 'mark7raw-atelier'),
            __('Free shipping on all orders', 'mark7raw-atelier'),
        ),
        'platinum' => array(
            __('Early access to drops (24 hours)', 'mark7raw-atelier'),
            __('Platinum-only atelier pieces', 'mark7raw-atelier'),
            __('25% point bonus on purchases', 'mark7raw-atelier'),
            __('Dedicated concierge service', 'mark7raw-atelier'),
            __('Complimentary expedited shipping', 'mark7raw-atelier'),
            __('Exclusive event invitations', 'mark7raw-atelier'),
            __('Custom piece consultation', 'mark7raw-atelier'),
        ),
    );
    
    return isset($benefits[$tier]) ? $benefits[$tier] : array();
}

/**
 * Get next VIP tier for user
 * 
 * @param int $user_id User ID
 * @return array|false Next tier info or false if at max level
 */
function mark7raw_get_next_vip_tier($user_id) {
    $current_tier = mark7raw_get_user_vip_tier($user_id);
    $current_points = get_user_meta($user_id, 'vip_points', true) ?: 0;
    
    $thresholds = array(
        'bronze' => get_theme_mod('mark7raw_bronze_threshold', 1000),
        'silver' => get_theme_mod('mark7raw_silver_threshold', 2500),
        'gold' => get_theme_mod('mark7raw_gold_threshold', 5000),
        'platinum' => get_theme_mod('mark7raw_platinum_threshold', 10000),
    );
    
    foreach ($thresholds as $tier => $required_points) {
        if ($current_points < $required_points) {
            return array(
                'tier' => $tier,
                'name' => mark7raw_get_vip_tier_name($tier),
                'required_points' => $required_points,
                'points_needed' => $required_points - $current_points,
                'progress_percent' => ($current_points / $required_points) * 100,
            );
        }
    }
    
    return false; // Already at max tier
}

/**
 * Format points with thousand separators
 * 
 * @param int $points Number of points
 * @return string Formatted points string
 */
function mark7raw_format_points($points) {
    return number_format($points) . ' ' . _n('point', 'points', $points, 'mark7raw-atelier');
}

/**
 * Get product brand line class
 * 
 * @param int $product_id Product ID
 * @return string Brand line CSS class
 */
function mark7raw_get_product_brand_class($product_id) {
    $brand_line = get_post_meta($product_id, '_brand_line', true);
    
    switch ($brand_line) {
        case 'm7r':
            return 'm7r-product streetwear-line';
        case '7r':
            return 'sevr-product atelier-line';
        default:
            return 'standard-product';
    }
}

/**
 * Get product brand display name
 * 
 * @param int $product_id Product ID
 * @return string Brand display name
 */
function mark7raw_get_product_brand_name($product_id) {
    $brand_line = get_post_meta($product_id, '_brand_line', true);
    
    switch ($brand_line) {
        case 'm7r':
            return __('M7R Raw Streetwear', 'mark7raw-atelier');
        case '7r':
            return __('7R Elegant Atelier', 'mark7raw-atelier');
        default:
            return __('MaRk7RaW Collection', 'mark7raw-atelier');
    }
}

/**
 * Check if product has 3D model
 * 
 * @param int $product_id Product ID
 * @return bool
 */
function mark7raw_product_has_3d_model($product_id) {
    $model_url = get_post_meta($product_id, '_3d_model_url', true);
    return !empty($model_url) && filter_var($model_url, FILTER_VALIDATE_URL);
}

/**
 * Get optimized 3D model URL based on device capabilities
 * 
 * @param int $product_id Product ID
 * @param string $quality Quality level (low, medium, high, auto)
 * @return string|false Model URL or false if none available
 */
function mark7raw_get_optimized_3d_model($product_id, $quality = 'auto') {
    $base_url = get_post_meta($product_id, '_3d_model_url', true);
    
    if (empty($base_url)) {
        return false;
    }
    
    // If auto quality, detect device capabilities
    if ($quality === 'auto') {
        $quality = mark7raw_detect_device_3d_capability();
    }
    
    // Attempt to load quality-specific model
    $path_info = pathinfo($base_url);
    $quality_url = $path_info['dirname'] . '/' . $path_info['filename'] . '-' . $quality . '.' . $path_info['extension'];
    
    // Check if quality-specific model exists (you'd implement this check)
    // For now, return base URL
    return $base_url;
}

/**
 * Detect device 3D rendering capability
 * 
 * @return string Quality level (low, medium, high)
 */
function mark7raw_detect_device_3d_capability() {
    // This would typically be done on the frontend with JavaScript
    // For server-side detection, we use user agent analysis
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Mobile devices get medium quality
    if (wp_is_mobile()) {
        // iOS devices generally have better 3D performance
        if (strpos($user_agent, 'iPhone') !== false || strpos($user_agent, 'iPad') !== false) {
            return 'medium';
        }
        return 'low';
    }
    
    // Desktop gets high quality by default
    return 'high';
}

/**
 * Generate product schema markup
 * 
 * @param int $product_id Product ID
 * @return string JSON-LD schema markup
 */
function mark7raw_get_product_schema($product_id) {
    $product = wc_get_product($product_id);
    
    if (!$product) {
        return '';
    }
    
    $brand_line = get_post_meta($product_id, '_brand_line', true);
    $brand_name = $brand_line === 'm7r' ? 'MaRk7RaW M7R' : 'MaRk7RaW 7R';
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->get_name(),
        'description' => wp_strip_all_tags($product->get_short_description()),
        'brand' => array(
            '@type' => 'Brand',
            'name' => $brand_name
        ),
        'offers' => array(
            '@type' => 'Offer',
            'price' => $product->get_price(),
            'priceCurrency' => get_woocommerce_currency(),
            'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url' => get_permalink($product_id)
        )
    );
    
    // Add images
    $image_ids = $product->get_gallery_image_ids();
    if ($thumbnail_id = $product->get_image_id()) {
        array_unshift($image_ids, $thumbnail_id);
    }
    
    $images = array();
    foreach ($image_ids as $image_id) {
        $image_url = wp_get_attachment_image_url($image_id, 'full');
        if ($image_url) {
            $images[] = $image_url;
        }
    }
    
    if (!empty($images)) {
        $schema['image'] = $images;
    }
    
    // Add 3D model if available
    if ($model_url = get_post_meta($product_id, '_3d_model_url', true)) {
        $schema['hasAdditionalProperty'] = array(
            '@type' => 'PropertyValue',
            'name' => '3D Model',
            'value' => $model_url
        );
    }
    
    return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
}

/**
 * Get related products with neural connection data
 * 
 * @param int $product_id Product ID
 * @param int $limit Number of products to return
 * @return array Array of related products with connection strength
 */
function mark7raw_get_neural_related_products($product_id, $limit = 4) {
    $related_ids = wc_get_related_products($product_id, $limit);
    $related_products = array();
    
    $current_brand = get_post_meta($product_id, '_brand_line', true);
    $current_categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
    $current_tags = wp_get_post_terms($product_id, 'product_tag', array('fields' => 'ids'));
    
    foreach ($related_ids as $related_id) {
        $product = wc_get_product($related_id);
        if (!$product) continue;
        
        // Calculate neural connection strength based on similarities
        $connection_strength = 0.3; // Base connection
        
        // Same brand line = stronger connection
        $related_brand = get_post_meta($related_id, '_brand_line', true);
        if ($related_brand === $current_brand) {
            $connection_strength += 0.4;
        }
        
        // Shared categories = medium connection boost
        $related_categories = wp_get_post_terms($related_id, 'product_cat', array('fields' => 'ids'));
        $shared_categories = array_intersect($current_categories, $related_categories);
        $connection_strength += (count($shared_categories) / max(count($current_categories), 1)) * 0.2;
        
        // Shared tags = small connection boost
        $related_tags = wp_get_post_terms($related_id, 'product_tag', array('fields' => 'ids'));
        $shared_tags = array_intersect($current_tags, $related_tags);
        $connection_strength += (count($shared_tags) / max(count($current_tags), 1)) * 0.1;
        
        // Price similarity = subtle connection
        $current_price = get_post_meta($product_id, '_price', true);
        $related_price = get_post_meta($related_id, '_price', true);
        if ($current_price && $related_price) {
            $price_diff = abs($current_price - $related_price) / max($current_price, $related_price);
            $connection_strength += (1 - $price_diff) * 0.1;
        }
        
        $related_products[] = array(
            'product' => $product,
            'connection_strength' => min($connection_strength, 1.0), // Cap at 1.0
            'brand_line' => $related_brand,
            'has_3d_model' => mark7raw_product_has_3d_model($related_id),
        );
    }
    
    // Sort by connection strength
    usort($related_products, function($a, $b) {
        return $b['connection_strength'] <=> $a['connection_strength'];
    });
    
    return $related_products;
}

/**
 * Generate social sharing URLs
 * 
 * @param int $product_id Product ID
 * @return array Social sharing URLs
 */
function mark7raw_get_social_share_urls($product_id) {
    $product = wc_get_product($product_id);
    $url = get_permalink($product_id);
    $title = $product->get_name();
    $image = wp_get_attachment_image_url($product->get_image_id(), 'large');
    
    $brand_line = get_post_meta($product_id, '_brand_line', true);
    $hashtags = $brand_line === 'm7r' ? '#M7R #RawStreetwear' : '#7R #ElegantAtelier';
    $hashtags .= ' #MaRk7RaWAtelier #LuxuryFashion';
    
    return array(
        'facebook' => 'https://www.facebook.com/sharer/sharer.php?' . http_build_query(array(
            'u' => $url,
        )),
        'twitter' => 'https://twitter.com/intent/tweet?' . http_build_query(array(
            'text' => $title,
            'url' => $url,
            'hashtags' => str_replace('#', '', $hashtags),
        )),
        'pinterest' => 'https://pinterest.com/pin/create/button/?' . http_build_query(array(
            'url' => $url,
            'description' => $title,
            'media' => $image,
        )),
        'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?' . http_build_query(array(
            'url' => $url,
        )),
        'whatsapp' => 'https://wa.me/?' . http_build_query(array(
            'text' => $title . ' - ' . $url,
        )),
    );
}

/**
 * Check if current time is within VIP early access window
 * 
 * @param int $product_id Product ID
 * @return bool
 */
function mark7raw_is_vip_early_access_active($product_id) {
    $launch_date = get_post_meta($product_id, '_launch_date', true);
    
    if (!$launch_date) {
        return false; // No specific launch date set
    }
    
    $early_access_hours = get_theme_mod('mark7raw_vip_early_access_hours', 24);
    $early_access_start = strtotime($launch_date) - ($early_access_hours * 3600);
    $now = current_time('timestamp');
    
    return ($now >= $early_access_start && $now < strtotime($launch_date));
}

/**
 * Get AI styling suggestions for a product
 * 
 * @param int $product_id Product ID
 * @param int $user_id User ID (for personalization)
 * @return array Styling suggestions
 */
function mark7raw_get_ai_styling_suggestions($product_id, $user_id = null) {
    // This would integrate with actual AI service
    // For now, return mock suggestions based on product attributes
    
    $product = wc_get_product($product_id);
    $brand_line = get_post_meta($product_id, '_brand_line', true);
    $categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names'));
    
    $suggestions = array();
    
    // Base suggestions by brand line
    if ($brand_line === 'm7r') {
        $suggestions[] = array(
            'title' => __('Street Edge Complete', 'mark7raw-atelier'),
            'description' => __('Pair with distressed denim and gold chain accessories for the ultimate urban luxury look.', 'mark7raw-atelier'),
            'confidence' => 0.9,
            'products' => array(), // Would contain related product IDs
        );
        
        $suggestions[] = array(
            'title' => __('Raw Minimalist', 'mark7raw-atelier'),
            'description' => __('Keep it clean with black tailored pants and minimal gold jewelry.', 'mark7raw-atelier'),
            'confidence' => 0.7,
            'products' => array(),
        );
    } else {
        $suggestions[] = array(
            'title' => __('Refined Elegance', 'mark7raw-atelier'),
            'description' => __('Elevate with premium trousers and subtle metallic accents for sophisticated luxury.', 'mark7raw-atelier'),
            'confidence' => 0.95,
            'products' => array(),
        );
        
        $suggestions[] = array(
            'title' => __('Contemporary Classic', 'mark7raw-atelier'),
            'description' => __('Modern interpretation of timeless style with clean lines and premium materials.', 'mark7raw-atelier'),
            'confidence' => 0.8,
            'products' => array(),
        );
    }
    
    // User-specific personalization would go here
    if ($user_id) {
        $user_purchase_history = mark7raw_get_user_style_profile($user_id);
        // Adjust suggestions based on user preferences
    }
    
    return $suggestions;
}

/**
 * Get user style profile for AI personalization
 * 
 * @param int $user_id User ID
 * @return array User style profile data
 */
function mark7raw_get_user_style_profile($user_id) {
    $profile = get_user_meta($user_id, 'style_profile', true);
    
    if (!$profile) {
        // Generate profile from purchase history
        $orders = wc_get_orders(array(
            'customer_id' => $user_id,
            'status' => 'completed',
            'limit' => 50,
        ));
        
        $brand_preferences = array('m7r' => 0, '7r' => 0);
        $category_preferences = array();
        $price_range = array('min' => 0, 'max' => 0, 'avg' => 0);
        
        $total_orders = count($orders);
        $total_spent = 0;
        
        foreach ($orders as $order) {
            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $brand_line = get_post_meta($product_id, '_brand_line', true);
                
                if ($brand_line) {
                    $brand_preferences[$brand_line]++;
                }
                
                $categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names'));
                foreach ($categories as $category) {
                    $category_preferences[$category] = ($category_preferences[$category] ?? 0) + 1;
                }
                
                $price = $item->get_total();
                $total_spent += $price;
                
                if ($price_range['min'] === 0 || $price < $price_range['min']) {
                    $price_range['min'] = $price;
                }
                if ($price > $price_range['max']) {
                    $price_range['max'] = $price;
                }
            }
        }
        
        $price_range['avg'] = $total_orders > 0 ? $total_spent / $total_orders : 0;
        
        $profile = array(
            'brand_preferences' => $brand_preferences,
            'category_preferences' => $category_preferences,
            'price_range' => $price_range,
            'total_orders' => $total_orders,
            'total_spent' => $total_spent,
            'last_updated' => time(),
        );
        
        update_user_meta($user_id, 'style_profile', $profile);
    }
    
    return $profile;
}

/**
 * Generate ambient background configuration based on time/weather
 * 
 * @return array Ambient configuration
 */
function mark7raw_get_ambient_config() {
    $hour = (int) current_time('H');
    $config = array(
        'type' => 'neural',
        'intensity' => 0.1,
        'color_scheme' => 'gold',
        'particles' => true,
    );
    
    // Time-based adjustments
    if ($hour >= 6 && $hour < 12) {
        // Morning: lighter, more energetic
        $config['intensity'] = 0.15;
        $config['color_scheme'] = 'gold-light';
    } elseif ($hour >= 12 && $hour < 18) {
        // Afternoon: balanced
        $config['intensity'] = 0.1;
        $config['color_scheme'] = 'gold';
    } elseif ($hour >= 18 && $hour < 22) {
        // Evening: warmer tones
        $config['intensity'] = 0.12;
        $config['color_scheme'] = 'gold-warm';
    } else {
        // Night: darker, more mysterious
        $config['intensity'] = 0.08;
        $config['color_scheme'] = 'gold-dark';
    }
    
    // Weather API integration would go here
    // For now, we'll add seasonal adjustments
    $month = (int) current_time('n');
    if ($month >= 12 || $month <= 2) {
        // Winter: cooler tones
        $config['color_scheme'] .= '-cool';
    } elseif ($month >= 6 && $month <= 8) {
        // Summer: warmer, more vibrant
        $config['intensity'] += 0.02;
    }
    
    return $config;
}

/**
 * Generate performance recommendations based on device
 * 
 * @return array Performance settings
 */
function mark7raw_get_performance_recommendations() {
    $recommendations = array(
        'neural_nodes' => get_theme_mod('mark7raw_neural_nodes', 100),
        'animation_speed' => get_theme_mod('mark7raw_animation_speed', 1.0),
        'enable_3d' => true,
        'enable_audio' => get_theme_mod('mark7raw_audio_default_state', 'off') === 'on',
        'quality_3d' => get_theme_mod('mark7raw_3d_quality', 'auto'),
    );
    
    // Mobile optimizations
    if (wp_is_mobile()) {
        $recommendations['neural_nodes'] = min($recommendations['neural_nodes'], 50);
        $recommendations['animation_speed'] *= 0.8;
        $recommendations['quality_3d'] = 'medium';
    }
    
    // Slow connection detection (would need JavaScript for accurate detection)
    if (isset($_SERVER['HTTP_SAVE_DATA']) && $_SERVER['HTTP_SAVE_DATA'] === 'on') {
        $recommendations['neural_nodes'] = min($recommendations['neural_nodes'], 30);
        $recommendations['enable_3d'] = false;
        $recommendations['enable_audio'] = false;
    }
    
    return $recommendations;
}

/**
 * Utility function to safely output escaped data attributes
 * 
 * @param array $attributes Attributes array
 * @return string Formatted data attributes
 */
function mark7raw_data_attributes($attributes) {
    $output = '';
    
    foreach ($attributes as $key => $value) {
        $key = 'data-' . sanitize_key($key);
        $value = esc_attr($value);
        $output .= " {$key}=\"{$value}\"";
    }
    
    return $output;
}

/**
 * Generate unique neural node IDs for consistent animations
 * 
 * @param string $prefix ID prefix
 * @param string $context Context for uniqueness
 * @return string Unique ID
 */
function mark7raw_generate_neural_id($prefix = 'node', $context = '') {
    static $counter = 0;
    $counter++;
    
    $hash = substr(md5($context . get_current_user_id() . current_time('timestamp')), 0, 6);
    return $prefix . '-' . $hash . '-' . $counter;
}
?>
