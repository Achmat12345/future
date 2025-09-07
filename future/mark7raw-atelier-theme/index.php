<?php
/**
 * The main template file for MaRk7RaW ATELIER
 * 
 * This is the most generic template file and is used to display
 * a page when nothing more specific matches a query.
 * 
 * @package MaRk7RaW_Atelier
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <?php if (is_front_page()) : ?>
        
        <!-- Holographic Loader -->
        <div class="holographic-loader" id="holographicLoader">
            <div class="loader-logo shimmer-text">MaRk7RaW</div>
            <div class="loader-progress"></div>
            <div class="loader-subtitle">Calibrating Neural Interface...</div>
            <button class="skip-loader" aria-label="<?php esc_attr_e('Skip loading animation', 'mark7raw-atelier'); ?>">
                <?php _e('Skip', 'mark7raw-atelier'); ?>
            </button>
        </div>
        
        <!-- Hero Section -->
        <section class="hero-section" id="heroSection">
            <div class="product-3d-viewer" id="hero3DViewer">
                <!-- 3D Model will be injected here -->
                <model-viewer
                    id="heroModel"
                    src="<?php echo MARK7RAW_ASSETS_URI; ?>/models/hero-hoodie.glb"
                    alt="<?php esc_attr_e('MaRk7RaW signature hoodie in holographic display', 'mark7raw-atelier'); ?>"
                    camera-controls
                    auto-rotate
                    ar
                    ar-modes="webxr scene-viewer quick-look"
                    environment-image="<?php echo MARK7RAW_ASSETS_URI; ?>/images/studio-environment.hdr"
                    shadow-intensity="1"
                    exposure="1.2">
                    
                    <div class="progress-bar" slot="progress-bar">
                        <div class="update-bar"></div>
                    </div>
                    
                    <div class="ar-button" slot="ar-button">
                        <?php _e('Try in AR', 'mark7raw-atelier'); ?>
                    </div>
                </model-viewer>
            </div>
            
            <div class="hero-content">
                <div class="hero-subtitle">
                    <?php _e('Where Quiet Power Meets Craft', 'mark7raw-atelier'); ?>
                </div>
                
                <h1 class="hero-title">
                    <span class="brand-7r">7R</span> by <span class="shimmer-text">MaRk7RaW</span>
                </h1>
                
                <p class="hero-description">
                    <?php _e('Experience the future of luxury streetwear through our holographic atelier. Each piece crafted for those who understand that true power whispers.', 'mark7raw-atelier'); ?>
                </p>
                
                <div class="hero-actions">
                    <a href="<?php echo wc_get_page_permalink('shop'); ?>" class="btn btn-primary">
                        <?php _e('Enter the Atelier', 'mark7raw-atelier'); ?>
                    </a>
                    <a href="#brandLines" class="btn">
                        <?php _e('Explore Collections', 'mark7raw-atelier'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Scroll indicator -->
            <div class="scroll-indicator">
                <div class="scroll-line"></div>
                <span><?php _e('Scroll to explore', 'mark7raw-atelier'); ?></span>
            </div>
        </section>
        
        <!-- Brand Lines Section -->
        <section id="brandLines" class="brand-lines-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title shimmer-text">
                        <?php _e('Dual Identity', 'mark7raw-atelier'); ?>
                    </h2>
                    <p class="section-description">
                        <?php _e('Two distinct expressions of the MaRk7RaW vision', 'mark7raw-atelier'); ?>
                    </p>
                </div>
                
                <div class="brand-grid">
                    <!-- M7R - Raw Streetwear -->
                    <div class="brand-card m7r-card">
                        <div class="brand-visual">
                            <div class="brand-logo brand-m7r">M7R</div>
                            <div class="brand-particles"></div>
                        </div>
                        <div class="brand-content">
                            <h3 class="brand-name">Raw Streetwear</h3>
                            <p class="brand-description">
                                <?php _e('Bold. Unfiltered. Gold-touched rebellion for those who make their own rules.', 'mark7raw-atelier'); ?>
                            </p>
                            <a href="<?php echo add_query_arg('brand_line', 'm7r', wc_get_page_permalink('shop')); ?>" class="btn">
                                <?php _e('Explore M7R', 'mark7raw-atelier'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <!-- 7R - Elegant Atelier -->
                    <div class="brand-card sevr-card">
                        <div class="brand-visual">
                            <div class="brand-logo brand-7r">7R</div>
                            <div class="brand-particles"></div>
                        </div>
                        <div class="brand-content">
                            <h3 class="brand-name">Elegant Atelier</h3>
                            <p class="brand-description">
                                <?php _e('Refined. Exclusive. Where understated luxury meets uncompromising craft.', 'mark7raw-atelier'); ?>
                            </p>
                            <a href="<?php echo add_query_arg('brand_line', '7r', wc_get_page_permalink('shop')); ?>" class="btn">
                                <?php _e('Enter 7R Atelier', 'mark7raw-atelier'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Featured Products -->
        <section class="featured-products-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title shimmer-text">
                        <?php _e('Latest Drops', 'mark7raw-atelier'); ?>
                    </h2>
                </div>
                
                <div class="products-grid" id="featuredProducts">
                    <?php
                    // Get featured products
                    $featured_query = new WP_Query(array(
                        'post_type' => 'product',
                        'meta_query' => array(
                            array(
                                'key' => '_featured',
                                'value' => 'yes',
                            ),
                        ),
                        'posts_per_page' => 6,
                    ));
                    
                    if ($featured_query->have_posts()) :
                        while ($featured_query->have_posts()) : $featured_query->the_post();
                            global $product;
                            
                            $brand_line = get_post_meta(get_the_ID(), '_brand_line', true);
                            $vip_tier = get_post_meta(get_the_ID(), '_vip_tier_required', true);
                            $model_url = get_post_meta(get_the_ID(), '_3d_model_url', true);
                            ?>
                            <div class="product-card <?php echo $brand_line; ?>-product" 
                                 data-product-id="<?php the_ID(); ?>"
                                 data-brand-line="<?php echo esc_attr($brand_line); ?>"
                                 data-vip-tier="<?php echo esc_attr($vip_tier); ?>">
                                
                                <?php if ($vip_tier) : ?>
                                    <div class="vip-badge vip-<?php echo $vip_tier; ?>">
                                        <?php echo strtoupper($vip_tier); ?> <?php _e('ONLY', 'mark7raw-atelier'); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="product-image-container">
                                    <?php if ($model_url) : ?>
                                        <model-viewer
                                            class="product-3d-mini"
                                            src="<?php echo esc_url($model_url); ?>"
                                            alt="<?php echo esc_attr(get_the_title()); ?>"
                                            camera-controls
                                            auto-rotate
                                            loading="lazy">
                                        </model-viewer>
                                    <?php else : ?>
                                        <?php the_post_thumbnail('mark7raw-product', array('class' => 'product-image')); ?>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="product-info">
                                    <div class="product-brand">
                                        <?php if ($brand_line === 'm7r') : ?>
                                            <span class="brand-m7r">M7R</span>
                                        <?php else : ?>
                                            <span class="brand-7r">7R</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h3 class="product-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <div class="product-price">
                                        <?php echo $product->get_price_html(); ?>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <button class="btn btn-primary add-to-experience" 
                                                data-product-id="<?php the_ID(); ?>">
                                            <?php _e('Add to Experience', 'mark7raw-atelier'); ?>
                                        </button>
                                        
                                        <a href="<?php the_permalink(); ?>" class="btn">
                                            <?php _e('View Details', 'mark7raw-atelier'); ?>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Particle effects -->
                                <div class="product-particles"></div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </section>
        
        <!-- VIP Experience Section -->
        <section class="vip-experience-section">
            <div class="container">
                <div class="vip-content">
                    <div class="vip-visual">
                        <div class="vip-logo shimmer-text">VIP</div>
                        <div class="vip-neural-network"></div>
                    </div>
                    
                    <div class="vip-info">
                        <h2 class="vip-title">
                            <?php _e('Elevate Your Experience', 'mark7raw-atelier'); ?>
                        </h2>
                        
                        <p class="vip-description">
                            <?php _e('Join the inner circle. Unlock exclusive drops, early access, and personalized experiences crafted for discerning individuals.', 'mark7raw-atelier'); ?>
                        </p>
                        
                        <div class="vip-benefits">
                            <div class="benefit-item">
                                <span class="benefit-icon">🎯</span>
                                <span><?php _e('Exclusive Product Access', 'mark7raw-atelier'); ?></span>
                            </div>
                            <div class="benefit-item">
                                <span class="benefit-icon">⚡</span>
                                <span><?php _e('Early Drop Notifications', 'mark7raw-atelier'); ?></span>
                            </div>
                            <div class="benefit-item">
                                <span class="benefit-icon">🎨</span>
                                <span><?php _e('Personal Style Concierge', 'mark7raw-atelier'); ?></span>
                            </div>
                        </div>
                        
                        <div class="vip-actions">
                            <button class="btn btn-primary" id="openVipModal">
                                <?php _e('Reserve VIP Access', 'mark7raw-atelier'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
    <?php else : ?>
        
        <!-- Standard content for other pages -->
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                        </header>
                        
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="no-content">
                    <h1><?php _e('Nothing found', 'mark7raw-atelier'); ?></h1>
                    <p><?php _e('It seems we can\'t find what you\'re looking for.', 'mark7raw-atelier'); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
    <?php endif; ?>
    
</main>

<!-- Neural Background -->
<div class="neural-background" id="neuralBackground"></div>

<!-- Custom Cursor -->
<div class="custom-cursor" id="customCursor"></div>

<!-- VIP Modal -->
<div id="vipModal" class="vip-modal" style="display: none;">
    <div class="vip-modal-overlay"></div>
    <div class="vip-modal-content">
        <!-- Content loaded via AJAX -->
    </div>
</div>

<!-- Cart Overlay -->
<div id="cartOverlay" class="cart-overlay">
    <div class="cart-header">
        <h3><?php _e('Your Experience', 'mark7raw-atelier'); ?></h3>
        <button class="cart-close" aria-label="<?php esc_attr_e('Close cart', 'mark7raw-atelier'); ?>">
            ×
        </button>
    </div>
    
    <div class="cart-content">
        <!-- Cart content loaded dynamically -->
    </div>
</div>

<!-- Audio Toggle -->
<button id="audioToggle" class="audio-toggle" aria-label="<?php esc_attr_e('Toggle spatial audio', 'mark7raw-atelier'); ?>">
    <span class="audio-icon">🔊</span>
    <span class="sr-only"><?php _e('Audio Off', 'mark7raw-atelier'); ?></span>
</button>

<?php get_footer(); ?>
