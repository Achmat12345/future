# MaRk7RaW ATELIER - Luxury E-commerce WordPress Theme

A production-ready, cinematic luxury e-commerce WordPress theme featuring holographic 3D displays, neural network animations, VIP loyalty system, and immersive user experiences for the future of luxury fashion retail.

## 🎯 Overview

MaRk7RaW ATELIER is a revolutionary WordPress theme designed for luxury fashion brands that want to offer their customers an experience that's 10 years ahead of the industry. Built for the dual-brand identity of MaRk7RaW (M7R streetwear and 7R atelier luxury), this theme transforms e-commerce into an immersive luxury portal.

## ✨ Key Features

### 🎬 Cinematic Experience
- **Holographic Loader**: Neural interface calibration with skip option and reduced-motion support
- **3D Product Displays**: WebGL-powered holographic product viewer using Google's model-viewer
- **AR Try-On**: WebXR/ARKit/ARCore integration for augmented reality product trials
- **Cinematic Transitions**: GSAP-powered movie-like page transitions with fallbacks
- **Custom Cursor**: Contextual glow effects that respond to interactive elements

### 🧠 Neural Technology
- **Neural Background**: Adaptive particle network (50-150 nodes) that responds to user interaction
- **AI Personal Stylist**: Machine learning-powered outfit recommendations
- **Dynamic Ambient**: Background adapts to time of day and weather conditions
- **Performance Optimization**: Automatic LOD (Level of Detail) adjustment based on device capabilities

### 👑 VIP Loyalty System
- **Four-Tier System**: Bronze, Silver, Gold, and Platinum membership levels
- **Points-Based Rewards**: Customers earn points with every purchase
- **Exclusive Product Access**: VIP-only products with tier-based restrictions
- **Progress Animations**: Animated tier upgrades with Lottie celebrations
- **Referral System**: Social sharing with preview animations

### 🛍️ Advanced E-commerce
- **WooCommerce Integration**: Full compatibility with custom single-product layouts
- **Dual Brand System**: Separate styling for M7R (streetwear) and 7R (atelier) lines
- **Smart Cart**: "Add to Experience" instead of "Add to Cart" with cinematic feedback
- **Real-time Inventory**: Animated stock updates and urgency indicators
- **Multi-step Checkout**: Golden progress bars with Stripe, PayPal, and Yoco support

### 🔊 Immersive Audio
- **Spatial Audio**: Web Audio API with 3D positioning (optional, off by default)
- **Tactile Feedback**: Subtle hover sounds with volume controls
- **Accessibility**: Complete audio disable option with screen reader support

### ♿ Accessibility & Performance
- **WCAG AA+ Compliance**: Full keyboard navigation and screen reader support
- **Reduced Motion**: Respects `prefers-reduced-motion` with graceful fallbacks
- **Battery Optimization**: Automatically reduces animations on low battery
- **Progressive Enhancement**: Works without JavaScript, enhanced with it
- **Semantic HTML**: Proper markup with ARIA labels throughout

### 📱 Responsive & Cross-Platform
- **Mobile-First Design**: Touch-optimized interactions
- **Cross-Browser Support**: Chrome, Safari, Firefox, Edge, iOS Safari, Android Chrome
- **PWA Ready**: Service worker integration for offline capabilities
- **Device Memory Awareness**: Automatically adjusts performance based on available RAM

## 🚀 Installation

### Prerequisites
- WordPress 6.0+
- PHP 8.0+
- WooCommerce 7.0+
- Modern browser with WebGL support (for 3D features)

### Quick Install

1. **Upload Theme**
   ```bash
   # Extract the theme zip file to your WordPress themes directory
   wp-content/themes/mark7raw-atelier-theme/
   ```

2. **Activate Theme**
   - Go to WordPress Admin → Appearance → Themes
   - Find "MaRk7RaW ATELIER" and click "Activate"

3. **Install Required Plugins**
   - WooCommerce (required)
   - The theme will prompt you to install additional recommended plugins

4. **Import Demo Content**
   - Navigate to Appearance → Theme Options → Demo Import
   - Click "Import Demo Data" to set up sample products and pages

### Manual Setup

1. **Configure WooCommerce**
   ```bash
   # Set up your store pages, currency, and shipping
   # The theme includes custom WooCommerce templates
   ```

2. **Upload 3D Models**
   - Place your .glb/.gltf model files in `wp-content/uploads/3d-models/`
   - Set model URLs in Products → Edit Product → 3D Model URL field

3. **Configure VIP System**
   - VIP roles are automatically created on theme activation
   - Customize point values in Theme Options → VIP Settings

## 🎨 Customization

### Theme Options

Access comprehensive theme customization via **Appearance → Customize → MaRk7RaW ATELIER Options**:

#### Brand Identity
- **Logo Upload**: Custom logo with animated SVG support
- **Brand Colors**: Deep Black, Gold, and accent color customization
- **Typography**: Google Fonts integration with luxury font pairings
- **Brand Line Settings**: M7R vs 7R styling customization

#### Performance Settings
- **Neural Network**: Adjust node count (20-200 nodes)
- **Animation Speed**: Global animation speed multiplier
- **3D Quality**: LOD settings for different device types
- **Battery Optimization**: Auto-disable intensive features on low battery

#### VIP System
- **Point Values**: Customize points earned per dollar spent
- **Tier Requirements**: Set point thresholds for each VIP tier
- **Exclusive Products**: Configure VIP-only product access
- **Upgrade Animations**: Enable/disable tier upgrade celebrations

#### Audio System
- **Default State**: Audio on/off by default
- **Hover Sounds**: Enable subtle interaction feedback
- **Spatial Audio**: 3D positioned audio effects
- **Volume Levels**: Global audio level controls

### Custom CSS

Add custom styles via **Appearance → Customize → Additional CSS**:

```css
/* Example: Custom brand colors */
:root {
    --gold: #your-gold-color;
    --black-deep: #your-black-color;
}

/* Example: Adjust neural network opacity */
.neural-background {
    opacity: 0.05; /* Make more subtle */
}

/* Example: Custom VIP badge styling */
.vip-badge.vip-platinum {
    background: linear-gradient(45deg, #platinum, #silver);
}
```

### Child Theme Development

Create a child theme for custom modifications:

```php
<?php
// child-theme/functions.php

// Enqueue parent theme styles
function mark7raw_child_styles() {
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style'));
}
add_action('wp_enqueue_scripts', 'mark7raw_child_styles');

// Custom VIP point multiplier
function custom_vip_points($points, $user_id, $order_total) {
    // Double points for VIP Gold members
    if (mark7raw_get_user_vip_tier($user_id) === 'gold') {
        return $points * 2;
    }
    return $points;
}
add_filter('mark7raw_award_points', 'custom_vip_points', 10, 3);
?>
```

## 🛠️ Development

### File Structure

```
mark7raw-atelier-theme/
├── style.css                 # Main stylesheet with theme info
├── index.php                 # Main template file
├── functions.php             # Theme functions and hooks
├── header.php               # Header template
├── footer.php               # Footer template
├── assets/
│   ├── css/
│   │   ├── admin.css         # Admin panel styles
│   │   └── critical.css      # Critical above-fold CSS
│   ├── js/
│   │   ├── main.js           # Core JavaScript functionality
│   │   ├── 3d-viewer.js      # 3D model viewer controls
│   │   ├── neural-background.js # Neural network animations
│   │   ├── vip-system.js     # VIP system interactions
│   │   ├── product-3d.js     # Product-specific 3D features
│   │   ├── shop-animations.js # Shop page animations
│   │   └── admin.js          # Admin panel JavaScript
│   ├── models/
│   │   ├── hero-hoodie.glb   # Hero section 3D model
│   │   └── placeholder-model.glb # Fallback 3D model
│   ├── lottie/
│   │   ├── vip-upgrade.json  # VIP upgrade animation
│   │   └── loading.json      # Loading animations
│   ├── audio/
│   │   ├── hover-sound.mp3   # Subtle hover feedback
│   │   └── vip-upgrade.mp3   # VIP upgrade celebration
│   └── images/
│       ├── hero-fallback.jpg # 3D model fallback image
│       └── studio-environment.hdr # 3D lighting environment
├── inc/
│   ├── customizer.php        # WordPress Customizer options
│   ├── template-functions.php # Template helper functions
│   └── admin-panel.php       # Admin dashboard customizations
├── woocommerce/
│   ├── single-product.php    # Custom product page template
│   ├── shop.php              # Shop page template
│   ├── cart/
│   │   └── cart-overlay.php  # Custom cart overlay
│   └── checkout/
│       └── form-checkout.php # Enhanced checkout form
├── template-parts/
│   ├── header-nav.php        # Navigation components
│   └── product-card.php      # Product card templates
└── README.md                 # This file
```

### JavaScript API

The theme provides a JavaScript API for custom development:

```javascript
// Access the main theme object
const Mark7RaW = window.Mark7RaWAtelier;

// Neural network controls
Mark7RaW.neural.setNodeCount(75);
Mark7RaW.neural.setAnimationSpeed(1.5);

// VIP system integration
Mark7RaW.vip.on('tier-upgrade', function(data) {
    console.log('User upgraded to:', data.newTier);
});

// 3D viewer controls
Mark7RaW.viewer.loadModel('path/to/model.glb');
Mark7RaW.viewer.enableAR(true);

// Audio system
Mark7RaW.audio.setVolume(0.2);
Mark7RaW.audio.playHoverSound('button-click');
```

### PHP Hooks & Filters

Customize theme behavior with WordPress hooks:

```php
// Modify VIP point calculation
add_filter('mark7raw_vip_points', function($points, $order_total, $user_id) {
    // Custom logic here
    return $points;
}, 10, 3);

// Add custom product meta fields
add_action('mark7raw_product_meta_fields', function() {
    // Custom fields here
});

// Customize neural network settings
add_filter('mark7raw_neural_config', function($config) {
    $config['maxNodes'] = 150;
    return $config;
});
```

## 🎯 Performance Optimization

### Automatic Optimizations

The theme includes several automatic performance optimizations:

- **Critical CSS**: Above-the-fold styles are inlined
- **Lazy Loading**: 3D models and images load when needed
- **Resource Hints**: Preconnect to external domains
- **Battery API**: Reduces animations on low battery devices
- **Device Memory**: Adjusts quality based on available RAM
- **Connection Speed**: Adapts to slow connections

### Manual Optimizations

For optimal performance:

1. **Image Optimization**
   - Use WebP format for product images
   - Compress 3D models (.glb preferred over .gltf)
   - Implement responsive images

2. **Caching**
   - Use a caching plugin (W3 Total Cache, WP Rocket)
   - Enable browser caching
   - Use CDN for static assets

3. **3D Model Optimization**
   - Keep models under 5MB
   - Use efficient compression
   - Provide multiple LOD versions

## 🔧 Troubleshooting

### Common Issues

#### 3D Models Not Loading
```bash
# Check file permissions
chmod 644 wp-content/uploads/3d-models/*.glb

# Verify MIME types in .htaccess
AddType model/gltf-binary .glb
AddType model/gltf+json .gltf
```

#### Neural Background Performance Issues
- Reduce node count in Customizer → Performance Settings
- Enable "Low Battery Mode" for slower devices
- Check browser WebGL support

#### VIP System Not Working
- Verify user roles were created: Users → All Users → Edit User → Role
- Check VIP points in user profile meta
- Ensure JavaScript is enabled

#### Audio Not Playing
- Check that user has interacted with the page first (browser requirement)
- Verify audio toggle is enabled
- Check browser audio permissions

### Debug Mode

Enable debug mode for detailed logging:

```php
// Add to wp-config.php
define('MARK7RAW_DEBUG', true);

// Check debug log
tail -f wp-content/debug.log | grep "MaRk7RaW"
```

## 🚀 Production Deployment

### Pre-Launch Checklist

- [ ] Test all 3D models load correctly
- [ ] Verify VIP system functionality
- [ ] Check mobile responsiveness
- [ ] Test accessibility features
- [ ] Validate cross-browser compatibility
- [ ] Performance audit with Lighthouse
- [ ] Set up analytics (GA4, Meta Pixel)
- [ ] Configure email capture system
- [ ] Test payment gateways (Stripe, PayPal, Yoco)

### Security Considerations

- Keep WordPress, WooCommerce, and theme updated
- Use strong passwords for admin accounts
- Enable two-factor authentication
- Regular security scans
- Backup 3D model assets
- Monitor for unusual VIP point transactions

### Performance Monitoring

Monitor these metrics in production:

- **Page Load Speed**: < 3 seconds
- **3D Model Load Time**: < 5 seconds
- **Neural Animation FPS**: 30-60 FPS
- **Memory Usage**: < 100MB per session
- **Battery Impact**: Minimal on mobile devices

## 📞 Support

### Documentation
- [WordPress Codex](https://codex.wordpress.org/)
- [WooCommerce Documentation](https://docs.woocommerce.com/)
- [Model-Viewer Documentation](https://modelviewer.dev/)
- [GSAP Documentation](https://greensock.com/docs/)

### Theme Support
For theme-specific issues:

1. Check this README first
2. Search existing issues on GitHub
3. Create detailed bug report with:
   - WordPress version
   - Browser and version
   - Steps to reproduce
   - Error messages or screenshots

### Community
Join our community for tips, customizations, and updates:
- Discord: [MaRk7RaW Developers](https://discord.gg/mark7raw)
- GitHub: [Theme Repository](https://github.com/mark7raw/atelier-theme)

## 📄 License

This theme is licensed under the GPL v2 or later.

- **Commercial Use**: ✅ Allowed
- **Modification**: ✅ Allowed
- **Distribution**: ✅ Allowed with attribution
- **Private Use**: ✅ Allowed

### Third-Party Licenses

- **GSAP**: Commercial license required for commercial use
- **Model-Viewer**: Apache License 2.0
- **Lottie**: MIT License
- **Fonts**: Various (see individual font licenses)

## 🎖️ Credits

**Development Team:**
- Theme Architecture: GitHub Copilot
- 3D Integration: Model-Viewer Team
- Animation Engine: GreenSock (GSAP)
- Neural Networks: Custom WebGL implementation

**Inspiration:**
- Luxury fashion retail experiences
- Sci-fi interface design
- Premium automotive configurators
- High-end jewelry presentations

---

**MaRk7RaW ATELIER** - *Where Quiet Power Meets Craft*

*Crafted for those who understand that true luxury whispers.*
