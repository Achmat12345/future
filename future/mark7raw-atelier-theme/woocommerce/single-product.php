<?php
/**
 * Single Product Template for MaRk7RaW ATELIER
 * 
 * Displays individual products with 3D holographic viewer,
 * AR try-on capabilities, and cinematic product showcase.
 * 
 * @package MaRk7RaW_Atelier
 */

defined('ABSPATH') || exit;

get_header('shop'); ?>

<?php
global $product;

// Get product meta
$brand_line = get_post_meta(get_the_ID(), '_brand_line', true);
$model_url = get_post_meta(get_the_ID(), '_3d_model_url', true);
$vip_tier_required = get_post_meta(get_the_ID(), '_vip_tier_required', true);
$ar_enabled = get_post_meta(get_the_ID(), '_enable_ar_tryOn', true);

// Check VIP access
$user_vip_tier = '';
if (is_user_logged_in()) {
    $user_vip_tier = mark7raw_get_user_vip_tier(get_current_user_id());
}

$has_access = !$vip_tier_required || mark7raw_check_user_vip_access($user_vip_tier, $vip_tier_required);
?>

<div class="product-page-container">
    
    <!-- VIP Access Gate -->
    <?php if (!$has_access) : ?>
        <div class="vip-gate-overlay">
            <div class="vip-gate-content">
                <div class="vip-gate-visual">
                    <div class="vip-logo shimmer-text">VIP</div>
                    <div class="required-tier vip-badge vip-<?php echo $vip_tier_required; ?>">
                        <?php echo strtoupper($vip_tier_required); ?> <?php _e('REQUIRED', 'mark7raw-atelier'); ?>
                    </div>
                </div>
                
                <h2><?php _e('Exclusive Access Required', 'mark7raw-atelier'); ?></h2>
                <p><?php _e('This piece is reserved for our VIP members. Upgrade your experience to unlock exclusive access.', 'mark7raw-atelier'); ?></p>
                
                <div class="vip-gate-actions">
                    <a href="<?php echo home_url('/vip-upgrade/'); ?>" class="btn btn-primary">
                        <?php _e('Upgrade to VIP', 'mark7raw-atelier'); ?>
                    </a>
                    <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="btn">
                        <?php _e('Browse Available', 'mark7raw-atelier'); ?>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Product Content -->
    <div class="product-content <?php echo !$has_access ? 'access-restricted' : ''; ?>">
        
        <!-- Product Gallery Section -->
        <div class="product-gallery-section">
            
            <!-- Brand Line Indicator -->
            <div class="product-brand-indicator">
                <?php if ($brand_line === 'm7r') : ?>
                    <span class="brand-m7r">M7R</span>
                    <span class="brand-subtitle"><?php _e('Raw Streetwear', 'mark7raw-atelier'); ?></span>
                <?php else : ?>
                    <span class="brand-7r">7R</span>
                    <span class="brand-subtitle"><?php _e('Elegant Atelier', 'mark7raw-atelier'); ?></span>
                <?php endif; ?>
            </div>
            
            <!-- 3D Model Viewer -->
            <?php if ($model_url && $has_access) : ?>
                <div class="product-3d-container">
                    <model-viewer
                        id="productModel"
                        class="product-3d-viewer"
                        src="<?php echo esc_url($model_url); ?>"
                        alt="<?php echo esc_attr(get_the_title()); ?> - 3D model"
                        camera-controls
                        auto-rotate
                        <?php echo $ar_enabled ? 'ar ar-modes="webxr scene-viewer quick-look"' : ''; ?>
                        environment-image="<?php echo MARK7RAW_ASSETS_URI; ?>/images/studio-environment.hdr"
                        shadow-intensity="1"
                        exposure="1.2"
                        camera-orbit="45deg 75deg 2m"
                        min-camera-orbit="auto auto 1.5m"
                        max-camera-orbit="auto auto 3m">
                        
                        <!-- Loading Progress -->
                        <div class="progress-bar" slot="progress-bar">
                            <div class="update-bar"></div>
                        </div>
                        
                        <!-- AR Button -->
                        <?php if ($ar_enabled) : ?>
                            <button class="ar-button" slot="ar-button">
                                <span class="ar-icon">📱</span>
                                <?php _e('Try in AR', 'mark7raw-atelier'); ?>
                            </button>
                        <?php endif; ?>
                        
                        <!-- Hotspots will be added dynamically -->
                        
                    </model-viewer>
                    
                    <!-- 3D Viewer Controls -->
                    <div class="viewer-controls">
                        <button class="control-btn" id="resetView" title="<?php esc_attr_e('Reset view', 'mark7raw-atelier'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="1 4 1 10 7 10"></polyline>
                                <polyline points="23 20 23 14 17 14"></polyline>
                                <path d="m20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15"></path>
                            </svg>
                        </button>
                        
                        <button class="control-btn" id="toggleRotation" title="<?php esc_attr_e('Toggle auto-rotation', 'mark7raw-atelier'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                            </svg>
                        </button>
                        
                        <button class="control-btn" id="viewModeToggle" title="<?php esc_attr_e('Switch view mode', 'mark7raw-atelier'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M12 1v6m0 6v6m11-5h-6m-6 0H1"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- 3D Model Fallback Message -->
                <div class="model-fallback" style="display: none;">
                    <p><?php _e('3D model unavailable. Showing standard product images.', 'mark7raw-atelier'); ?></p>
                </div>
                
            <?php endif; ?>
            
            <!-- Standard Product Gallery -->
            <div class="standard-product-gallery <?php echo $model_url ? 'with-3d' : ''; ?>">
                <?php
                /**
                 * Hook: woocommerce_before_single_product_summary.
                 *
                 * @hooked woocommerce_show_product_sale_flash - 10
                 * @hooked woocommerce_show_product_images - 20
                 */
                do_action('woocommerce_before_single_product_summary');
                ?>
            </div>
            
            <!-- Gallery Enhancement Features -->
            <div class="gallery-enhancements">
                
                <!-- Size Guide Modal Trigger -->
                <button class="enhancement-btn" id="sizeGuideBtn">
                    <span class="btn-icon">📏</span>
                    <span><?php _e('Size Guide', 'mark7raw-atelier'); ?></span>
                </button>
                
                <!-- Care Instructions -->
                <button class="enhancement-btn" id="careInstructionsBtn">
                    <span class="btn-icon">🧼</span>
                    <span><?php _e('Care Instructions', 'mark7raw-atelier'); ?></span>
                </button>
                
                <!-- Share Product -->
                <div class="share-product">
                    <button class="enhancement-btn" id="shareBtn">
                        <span class="btn-icon">📤</span>
                        <span><?php _e('Share', 'mark7raw-atelier'); ?></span>
                    </button>
                    
                    <div class="share-options" style="display: none;">
                        <a href="#" class="share-option" data-network="twitter">Twitter</a>
                        <a href="#" class="share-option" data-network="facebook">Facebook</a>
                        <a href="#" class="share-option" data-network="instagram">Instagram</a>
                        <button class="share-option" id="copyLink"><?php _e('Copy Link', 'mark7raw-atelier'); ?></button>
                    </div>
                </div>
                
            </div>
            
        </div>
        
        <!-- Product Info Section -->
        <div class="product-info-section">
            
            <!-- VIP Tier Badge -->
            <?php if ($vip_tier_required) : ?>
                <div class="product-vip-indicator">
                    <span class="vip-badge vip-<?php echo $vip_tier_required; ?>">
                        <?php echo strtoupper($vip_tier_required); ?> <?php _e('EXCLUSIVE', 'mark7raw-atelier'); ?>
                    </span>
                </div>
            <?php endif; ?>
            
            <!-- Product Summary -->
            <div class="product-summary">
                <?php
                /**
                 * Hook: woocommerce_single_product_summary.
                 *
                 * @hooked woocommerce_template_single_title - 5
                 * @hooked woocommerce_template_single_rating - 10
                 * @hooked woocommerce_template_single_price - 10
                 * @hooked woocommerce_template_single_excerpt - 20
                 * @hooked woocommerce_template_single_add_to_cart - 30
                 * @hooked woocommerce_template_single_meta - 40
                 * @hooked woocommerce_template_single_sharing - 50
                 * @hooked WC_Structured_Data::generate_product_data() - 60
                 */
                do_action('woocommerce_single_product_summary');
                ?>
            </div>
            
            <!-- Enhanced Product Features -->
            <div class="product-enhanced-features">
                
                <!-- AI Styling Suggestions -->
                <div class="ai-styling-section">
                    <h3><?php _e('AI Styling Suggestions', 'mark7raw-atelier'); ?></h3>
                    <div class="ai-suggestions" id="aiSuggestions">
                        <div class="ai-loading">
                            <div class="ai-pulse"></div>
                            <span><?php _e('Analyzing your style...', 'mark7raw-atelier'); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Product Specifications -->
                <div class="product-specifications">
                    <h3><?php _e('Specifications', 'mark7raw-atelier'); ?></h3>
                    
                    <div class="spec-grid">
                        <div class="spec-item">
                            <span class="spec-label"><?php _e('Material:', 'mark7raw-atelier'); ?></span>
                            <span class="spec-value"><?php echo get_post_meta(get_the_ID(), '_material', true) ?: __('Premium Cotton Blend', 'mark7raw-atelier'); ?></span>
                        </div>
                        
                        <div class="spec-item">
                            <span class="spec-label"><?php _e('Weight:', 'mark7raw-atelier'); ?></span>
                            <span class="spec-value"><?php echo get_post_meta(get_the_ID(), '_weight_description', true) ?: __('Heavyweight 450GSM', 'mark7raw-atelier'); ?></span>
                        </div>
                        
                        <div class="spec-item">
                            <span class="spec-label"><?php _e('Origin:', 'mark7raw-atelier'); ?></span>
                            <span class="spec-value"><?php echo get_post_meta(get_the_ID(), '_origin', true) ?: __('Crafted in Portugal', 'mark7raw-atelier'); ?></span>
                        </div>
                        
                        <div class="spec-item">
                            <span class="spec-label"><?php _e('Sustainability:', 'mark7raw-atelier'); ?></span>
                            <span class="spec-value"><?php echo get_post_meta(get_the_ID(), '_sustainability', true) ?: __('Carbon Neutral', 'mark7raw-atelier'); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Authenticity Certificate -->
                <div class="authenticity-section">
                    <h3><?php _e('Authenticity Certificate', 'mark7raw-atelier'); ?></h3>
                    <div class="certificate-preview">
                        <div class="certificate-visual">
                            <div class="holographic-seal"></div>
                            <span class="certificate-id">#MR7-<?php echo str_pad(get_the_ID(), 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                        <p><?php _e('Each piece comes with a blockchain-verified authenticity certificate and holographic seal.', 'mark7raw-atelier'); ?></p>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
    
    <!-- Related Products with Neural Connections -->
    <section class="related-products-section">
        <div class="container">
            <h2 class="section-title shimmer-text">
                <?php _e('Complete the Experience', 'mark7raw-atelier'); ?>
            </h2>
            
            <!-- Neural Connection Visualization -->
            <div class="product-connections">
                <canvas id="productConnectionsCanvas"></canvas>
            </div>
            
            <div class="related-products-grid">
                <?php
                $related_products = wc_get_related_products(get_the_ID(), 4);
                
                foreach ($related_products as $related_id) :
                    $related_product = wc_get_product($related_id);
                    if (!$related_product) continue;
                    
                    $related_brand = get_post_meta($related_id, '_brand_line', true);
                    $related_model = get_post_meta($related_id, '_3d_model_url', true);
                    ?>
                    <div class="related-product-card <?php echo $related_brand; ?>-product">
                        <a href="<?php echo get_permalink($related_id); ?>">
                            
                            <?php if ($related_model) : ?>
                                <model-viewer
                                    class="related-3d-mini"
                                    src="<?php echo esc_url($related_model); ?>"
                                    alt="<?php echo esc_attr(get_the_title($related_id)); ?>"
                                    auto-rotate
                                    loading="lazy">
                                </model-viewer>
                            <?php else : ?>
                                <?php echo get_the_post_thumbnail($related_id, 'mark7raw-product', array('class' => 'related-product-image')); ?>
                            <?php endif; ?>
                            
                            <div class="related-product-info">
                                <div class="related-product-brand">
                                    <?php if ($related_brand === 'm7r') : ?>
                                        <span class="brand-m7r">M7R</span>
                                    <?php else : ?>
                                        <span class="brand-7r">7R</span>
                                    <?php endif; ?>
                                </div>
                                
                                <h3 class="related-product-title"><?php echo get_the_title($related_id); ?></h3>
                                
                                <div class="related-product-price">
                                    <?php echo $related_product->get_price_html(); ?>
                                </div>
                            </div>
                            
                        </a>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
        </div>
    </section>
    
</div>

<!-- Modals -->

<!-- Size Guide Modal -->
<div id="sizeGuideModal" class="modal size-guide-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3><?php _e('Size Guide', 'mark7raw-atelier'); ?></h3>
            <button class="modal-close" aria-label="<?php esc_attr_e('Close modal', 'mark7raw-atelier'); ?>">×</button>
        </div>
        
        <div class="modal-body">
            <div class="size-guide-content">
                <!-- Size guide content would be loaded here -->
                <div class="size-chart">
                    <table>
                        <thead>
                            <tr>
                                <th><?php _e('Size', 'mark7raw-atelier'); ?></th>
                                <th><?php _e('Chest (cm)', 'mark7raw-atelier'); ?></th>
                                <th><?php _e('Length (cm)', 'mark7raw-atelier'); ?></th>
                                <th><?php _e('Shoulder (cm)', 'mark7raw-atelier'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>XS</td><td>48</td><td>66</td><td>42</td></tr>
                            <tr><td>S</td><td>52</td><td>69</td><td>44</td></tr>
                            <tr><td>M</td><td>56</td><td>72</td><td>46</td></tr>
                            <tr><td>L</td><td>60</td><td>75</td><td>48</td></tr>
                            <tr><td>XL</td><td>64</td><td>78</td><td>50</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="fit-recommendations">
                    <h4><?php _e('Fit Recommendations', 'mark7raw-atelier'); ?></h4>
                    <ul>
                        <li><?php _e('Regular fit - order your usual size', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Pre-shrunk fabric - no size adjustment needed', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Model is 185cm wearing size M', 'mark7raw-atelier'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Care Instructions Modal -->
<div id="careModal" class="modal care-modal">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3><?php _e('Care Instructions', 'mark7raw-atelier'); ?></h3>
            <button class="modal-close" aria-label="<?php esc_attr_e('Close modal', 'mark7raw-atelier'); ?>">×</button>
        </div>
        
        <div class="modal-body">
            <div class="care-instructions">
                <div class="care-icons">
                    <div class="care-icon">
                        <span class="icon">🌡️</span>
                        <span class="label"><?php _e('30°C Max', 'mark7raw-atelier'); ?></span>
                    </div>
                    <div class="care-icon">
                        <span class="icon">🚫</span>
                        <span class="label"><?php _e('No Bleach', 'mark7raw-atelier'); ?></span>
                    </div>
                    <div class="care-icon">
                        <span class="icon">🌬️</span>
                        <span class="label"><?php _e('Air Dry', 'mark7raw-atelier'); ?></span>
                    </div>
                    <div class="care-icon">
                        <span class="icon">🔥</span>
                        <span class="label"><?php _e('Low Heat Iron', 'mark7raw-atelier'); ?></span>
                    </div>
                </div>
                
                <div class="care-details">
                    <h4><?php _e('Detailed Instructions', 'mark7raw-atelier'); ?></h4>
                    <ul>
                        <li><?php _e('Wash inside out in cold water', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Use gentle, eco-friendly detergent', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Do not wring or twist when wet', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Reshape while damp and lay flat to dry', 'mark7raw-atelier'); ?></li>
                        <li><?php _e('Iron on reverse side if needed', 'mark7raw-atelier'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Product-specific JavaScript initialization
jQuery(document).ready(function($) {
    // Initialize product 3D viewer
    initProductViewer();
    
    // Initialize modal handlers
    initProductModals();
    
    // Initialize AI styling suggestions
    if (<?php echo is_user_logged_in() ? 'true' : 'false'; ?>) {
        loadAISuggestions();
    }
    
    // Initialize product connections visualization
    initProductConnections();
});

function initProductViewer() {
    const model = document.getElementById('productModel');
    if (!model) return;
    
    // Model load handlers
    model.addEventListener('load', function() {
        console.log('Product 3D model loaded');
        this.classList.add('loaded');
    });
    
    model.addEventListener('error', function() {
        console.error('Product 3D model failed to load');
        document.querySelector('.model-fallback').style.display = 'block';
        this.style.display = 'none';
    });
    
    // Control handlers
    document.getElementById('resetView')?.addEventListener('click', function() {
        model.cameraOrbit = '45deg 75deg 2m';
    });
    
    document.getElementById('toggleRotation')?.addEventListener('click', function() {
        model.autoRotate = !model.autoRotate;
        this.classList.toggle('active', model.autoRotate);
    });
}

function initProductModals() {
    // Size guide modal
    const sizeGuideBtn = document.getElementById('sizeGuideBtn');
    const sizeGuideModal = document.getElementById('sizeGuideModal');
    
    if (sizeGuideBtn && sizeGuideModal) {
        sizeGuideBtn.addEventListener('click', () => openModal(sizeGuideModal));
    }
    
    // Care instructions modal
    const careBtn = document.getElementById('careInstructionsBtn');
    const careModal = document.getElementById('careModal');
    
    if (careBtn && careModal) {
        careBtn.addEventListener('click', () => openModal(careModal));
    }
    
    // Modal close handlers
    document.querySelectorAll('.modal-close, .modal-overlay').forEach(element => {
        element.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) closeModal(modal);
        });
    });
}

function openModal(modal) {
    modal.style.display = 'flex';
    
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.gsap) {
        gsap.fromTo(modal.querySelector('.modal-content'), 
            { scale: 0.8, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.3, ease: "back.out(1.7)" }
        );
    }
}

function closeModal(modal) {
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && window.gsap) {
        gsap.to(modal.querySelector('.modal-content'), {
            scale: 0.8,
            opacity: 0,
            duration: 0.2,
            ease: "power2.out",
            onComplete: () => modal.style.display = 'none'
        });
    } else {
        modal.style.display = 'none';
    }
}

function loadAISuggestions() {
    // Simulate AI loading and suggestions
    setTimeout(() => {
        const aiSuggestions = document.getElementById('aiSuggestions');
        if (aiSuggestions) {
            aiSuggestions.innerHTML = `
                <div class="ai-suggestion-item">
                    <div class="suggestion-image"></div>
                    <div class="suggestion-text">
                        <h4><?php _e('Complete the Look', 'mark7raw-atelier'); ?></h4>
                        <p><?php _e('Pair with our signature denim for the perfect street-luxury aesthetic.', 'mark7raw-atelier'); ?></p>
                    </div>
                </div>
            `;
        }
    }, 2000);
}

function initProductConnections() {
    const canvas = document.getElementById('productConnectionsCanvas');
    if (!canvas) return;
    
    // Implement neural connection visualization between related products
    const ctx = canvas.getContext('2d');
    // Implementation would go here...
}
</script>

<?php
/**
 * Hook: woocommerce_after_single_product_summary.
 *
 * @hooked woocommerce_output_product_data_tabs - 10
 * @hooked woocommerce_upsell_display - 15
 * @hooked woocommerce_output_related_products - 20
 */
// We're handling related products custom, so remove the default
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

do_action('woocommerce_after_single_product_summary');
?>

<?php get_footer('shop'); ?>
