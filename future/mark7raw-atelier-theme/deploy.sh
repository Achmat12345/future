#!/bin/bash

# MaRk7RaW ATELIER Theme - Quick Deploy Script
# Automated deployment and staging environment setup

echo "🔮 MaRk7RaW ATELIER Theme Deployment"
echo "==================================="

# Configuration
THEME_NAME="mark7raw-atelier-theme"
WP_VERSION="latest"
PHP_VERSION="8.0"
MYSQL_VERSION="8.0"

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if Docker is installed
check_docker() {
    if ! command -v docker &> /dev/null; then
        print_error "Docker is not installed. Please install Docker to continue."
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null; then
        print_error "Docker Compose is not installed. Please install Docker Compose to continue."
        exit 1
    fi
    
    print_success "Docker environment detected"
}

# Create Docker Compose configuration
create_docker_compose() {
    print_status "Creating Docker Compose configuration..."
    
    cat > docker-compose.yml << EOF
version: '3.8'

services:
  wordpress:
    image: wordpress:${WP_VERSION}
    container_name: mark7raw_wordpress
    restart: unless-stopped
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db:3306
      WORDPRESS_DB_USER: mark7raw_user
      WORDPRESS_DB_PASSWORD: mark7raw_secure_pass_2024
      WORDPRESS_DB_NAME: mark7raw_atelier
      WORDPRESS_TABLE_PREFIX: m7r_
      WORDPRESS_DEBUG: 1
      WORDPRESS_CONFIG_EXTRA: |
        define('WP_ENVIRONMENT_TYPE', 'development');
        define('MARK7RAW_THEME_VERSION', '1.0.0');
        define('MARK7RAW_DEBUG_MODE', true);
    volumes:
      - wordpress_data:/var/www/html
      - ./${THEME_NAME}:/var/www/html/wp-content/themes/${THEME_NAME}
      - ./plugins:/var/www/html/wp-content/plugins
      - ./uploads:/var/www/html/wp-content/uploads
    depends_on:
      - db
    networks:
      - mark7raw_network

  db:
    image: mysql:${MYSQL_VERSION}
    container_name: mark7raw_mysql
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: mark7raw_atelier
      MYSQL_USER: mark7raw_user
      MYSQL_PASSWORD: mark7raw_secure_pass_2024
      MYSQL_RANDOM_ROOT_PASSWORD: '1'
    volumes:
      - db_data:/var/lib/mysql
    networks:
      - mark7raw_network

  phpmyadmin:
    image: phpmyadmin/phpmyadmin:latest
    container_name: mark7raw_phpmyadmin
    restart: unless-stopped
    ports:
      - "8081:80"
    environment:
      PMA_HOST: db
      PMA_USER: mark7raw_user
      PMA_PASSWORD: mark7raw_secure_pass_2024
    depends_on:
      - db
    networks:
      - mark7raw_network

  redis:
    image: redis:7-alpine
    container_name: mark7raw_redis
    restart: unless-stopped
    ports:
      - "6379:6379"
    volumes:
      - redis_data:/data
    networks:
      - mark7raw_network

  mailhog:
    image: mailhog/mailhog:latest
    container_name: mark7raw_mailhog
    restart: unless-stopped
    ports:
      - "1025:1025"
      - "8025:8025"
    networks:
      - mark7raw_network

volumes:
  wordpress_data:
    driver: local
  db_data:
    driver: local
  redis_data:
    driver: local

networks:
  mark7raw_network:
    driver: bridge
EOF

    print_success "Docker Compose configuration created"
}

# Create WordPress configuration
create_wp_config() {
    print_status "Creating WordPress configuration..."
    
    mkdir -p config
    cat > config/wp-config-extra.php << 'EOF'
<?php
/**
 * MaRk7RaW ATELIER Theme - Development Configuration
 */

// Enable debug logging
if (defined('WP_DEBUG') && WP_DEBUG) {
    define('WP_DEBUG_LOG', true);
    define('WP_DEBUG_DISPLAY', false);
    define('SCRIPT_DEBUG', true);
}

// Redis cache configuration
define('WP_REDIS_HOST', 'redis');
define('WP_REDIS_PORT', 6379);
define('WP_REDIS_DATABASE', 0);

// Mail configuration (MailHog for development)
define('SMTP_HOST', 'mailhog');
define('SMTP_PORT', 1025);
define('SMTP_SECURE', false);
define('SMTP_AUTH', false);

// Theme-specific constants
define('MARK7RAW_NEURAL_PERFORMANCE', 'development'); // development, production
define('MARK7RAW_3D_QUALITY_DEFAULT', 'high');
define('MARK7RAW_VIP_DEBUG', true);

// Security headers for development
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
}
EOF

    print_success "WordPress configuration created"
}

# Download and prepare plugins
setup_plugins() {
    print_status "Setting up required plugins..."
    
    mkdir -p plugins
    cd plugins
    
    # WooCommerce (latest version)
    if [ ! -d "woocommerce" ]; then
        print_status "Downloading WooCommerce..."
        wget -q https://downloads.wordpress.org/plugin/woocommerce.latest-stable.zip
        unzip -q woocommerce.latest-stable.zip
        rm woocommerce.latest-stable.zip
        print_success "WooCommerce downloaded"
    fi
    
    # Redis Object Cache
    if [ ! -d "redis-cache" ]; then
        print_status "Downloading Redis Cache plugin..."
        wget -q https://downloads.wordpress.org/plugin/redis-cache.latest-stable.zip
        unzip -q redis-cache.latest-stable.zip
        rm redis-cache.latest-stable.zip
        print_success "Redis Cache downloaded"
    fi
    
    # WP Mail SMTP
    if [ ! -d "wp-mail-smtp" ]; then
        print_status "Downloading WP Mail SMTP..."
        wget -q https://downloads.wordpress.org/plugin/wp-mail-smtp.latest-stable.zip
        unzip -q wp-mail-smtp.latest-stable.zip
        rm wp-mail-smtp.latest-stable.zip
        print_success "WP Mail SMTP downloaded"
    fi
    
    cd ..
}

# Create sample content and 3D models
setup_sample_content() {
    print_status "Creating sample content structure..."
    
    mkdir -p uploads/3d-models/{m7r,7r}
    mkdir -p uploads/product-images/{m7r,7r}
    mkdir -p uploads/neural-textures
    
    # Create sample 3D model placeholders
    cat > uploads/3d-models/README.md << 'EOF'
# 3D Model Assets

Place your .glb model files here:

## M7R Raw Streetwear Models
- uploads/3d-models/m7r/hoodie-raw-001.glb
- uploads/3d-models/m7r/tee-street-001.glb

## 7R Elegant Atelier Models  
- uploads/3d-models/7r/hoodie-elegant-001.glb
- uploads/3d-models/7r/tee-atelier-001.glb

## Quality Variants
For each model, create quality variants:
- model-name-low.glb (< 2MB, mobile-optimized)
- model-name-medium.glb (2-5MB, standard quality)
- model-name-high.glb (> 5MB, desktop quality)
- model-name.glb (auto-quality, recommended)

## Model Requirements
- Format: GLB (preferred) or GLTF
- Textures: Embedded or external
- Animations: Supported for interactive elements
- AR Compatibility: Ensure models work with AR viewers
EOF

    # Create sample data import script
    cat > sample-data-import.sql << 'EOF'
-- MaRk7RaW ATELIER Sample Data
-- Run this after WordPress installation

-- Insert sample products
INSERT INTO m7r_posts (post_title, post_content, post_status, post_type, post_author) VALUES
('M7R Raw Hoodie - Neural Black', 'Experience raw streetwear luxury with our signature Neural Black hoodie. Featuring holographic accents and premium materials.', 'publish', 'product', 1),
('M7R Street Tee - Gold Rush', 'Urban elegance meets cutting-edge design in this limited edition Gold Rush tee.', 'publish', 'product', 1),
('7R Atelier Hoodie - Platinum', 'Exclusive atelier piece crafted for the discerning connoisseur. Available only to Platinum VIP members.', 'publish', 'product', 1),
('7R Elegant Tee - Midnight', 'Refined sophistication in premium cotton with subtle metallic threading.', 'publish', 'product', 1);

-- Insert sample users with VIP status
INSERT INTO m7r_users (user_login, user_email, user_pass, display_name, user_registered) VALUES
('vip_bronze_demo', 'bronze@mark7raw.com', MD5('demo123'), 'Bronze Member', NOW()),
('vip_silver_demo', 'silver@mark7raw.com', MD5('demo123'), 'Silver Elite', NOW()),
('vip_gold_demo', 'gold@mark7raw.com', MD5('demo123'), 'Gold Connoisseur', NOW()),
('vip_platinum_demo', 'platinum@mark7raw.com', MD5('demo123'), 'Platinum Curator', NOW());

-- Set up VIP meta data
INSERT INTO m7r_usermeta (user_id, meta_key, meta_value) VALUES
(2, 'vip_tier', 'bronze'),
(2, 'vip_points', '1500'),
(3, 'vip_tier', 'silver'),
(3, 'vip_points', '3000'),
(4, 'vip_tier', 'gold'),
(4, 'vip_points', '6000'),
(5, 'vip_tier', 'platinum'),
(5, 'vip_points', '12000');
EOF

    print_success "Sample content structure created"
}

# Create development scripts
create_dev_scripts() {
    print_status "Creating development helper scripts..."
    
    # Theme development watcher
    cat > watch-theme.sh << 'EOF'
#!/bin/bash
# Theme file watcher for development

echo "🔮 Watching MaRk7RaW ATELIER theme files..."

# Install fswatch if not available (macOS: brew install fswatch, Linux: apt install fswatch)
if command -v fswatch &> /dev/null; then
    fswatch -o ./mark7raw-atelier-theme/ | while read num; do
        echo "Theme files changed, reloading..."
        # Trigger browser reload or other development tasks
        touch ./mark7raw-atelier-theme/.reload-trigger
    done
else
    echo "fswatch not found. Install it to enable file watching."
    echo "macOS: brew install fswatch"
    echo "Linux: sudo apt install fswatch"
fi
EOF

    # Quick backup script
    cat > backup-theme.sh << 'EOF'
#!/bin/bash
# Quick theme backup script

BACKUP_DIR="backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
THEME_DIR="mark7raw-atelier-theme"

mkdir -p $BACKUP_DIR

echo "🔮 Creating theme backup..."
tar -czf "${BACKUP_DIR}/${THEME_DIR}_${TIMESTAMP}.tar.gz" $THEME_DIR
echo "✅ Backup created: ${BACKUP_DIR}/${THEME_DIR}_${TIMESTAMP}.tar.gz"
EOF

    # Performance testing script
    cat > test-performance.sh << 'EOF'
#!/bin/bash
# Performance testing script

echo "🔮 Running performance tests..."

# Test site load time
echo "Testing site load time..."
curl -w "@curl-format.txt" -o /dev/null -s "http://localhost:8080"

# Test 3D model loading
echo "Testing 3D model assets..."
curl -w "%{http_code} %{time_total}s" -o /dev/null -s "http://localhost:8080/wp-content/uploads/3d-models/sample-model.glb"

echo "Performance test completed."
EOF

    # Create curl format file for performance testing
    cat > curl-format.txt << 'EOF'
     time_namelookup:  %{time_namelookup}s\n
        time_connect:  %{time_connect}s\n
     time_appconnect:  %{time_appconnect}s\n
    time_pretransfer:  %{time_pretransfer}s\n
       time_redirect:  %{time_redirect}s\n
  time_starttransfer:  %{time_starttransfer}s\n
                     ----------\n
          time_total:  %{time_total}s\n
EOF

    chmod +x *.sh
    print_success "Development scripts created"
}

# Create nginx configuration for production
create_nginx_config() {
    print_status "Creating Nginx configuration template..."
    
    mkdir -p nginx
    cat > nginx/mark7raw-atelier.conf << 'EOF'
# MaRk7RaW ATELIER Production Nginx Configuration

server {
    listen 80;
    listen 443 ssl http2;
    server_name mark7raw-atelier.com www.mark7raw-atelier.com;
    
    root /var/www/mark7raw-atelier;
    index index.php index.html;
    
    # SSL Configuration (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/mark7raw-atelier.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/mark7raw-atelier.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;
    
    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubdomains" always;
    
    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/json application/xml+rss;
    
    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|glb|gltf)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
        access_log off;
    }
    
    # Special handling for 3D models
    location ~* \.(glb|gltf)$ {
        expires 1M;
        add_header Access-Control-Allow-Origin "*";
        add_header Access-Control-Allow-Methods "GET, POST, OPTIONS";
        add_header Access-Control-Allow-Headers "Origin, Authorization, Accept";
        add_header Cache-Control "public, max-age=2592000";
    }
    
    # WordPress permalinks
    location / {
        try_files $uri $uri/ /index.php?$args;
    }
    
    # PHP processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
        
        # Cache PHP responses
        fastcgi_cache_valid 200 60m;
        fastcgi_cache_use_stale error timeout invalid_header http_500;
    }
    
    # Block access to sensitive files
    location ~* \.(htaccess|htpasswd|ini|log|sh|sql)$ {
        deny all;
    }
    
    # Deny access to wp-config.php
    location ~* wp-config\.php {
        deny all;
    }
}

# Redirect HTTP to HTTPS
server {
    listen 80;
    server_name mark7raw-atelier.com www.mark7raw-atelier.com;
    return 301 https://$server_name$request_uri;
}
EOF

    print_success "Nginx configuration template created"
}

# Main deployment function
deploy_staging() {
    print_status "Starting staging deployment..."
    
    # Check prerequisites
    check_docker
    
    # Create configurations
    create_docker_compose
    create_wp_config
    setup_plugins
    setup_sample_content
    create_dev_scripts
    create_nginx_config
    
    # Start services
    print_status "Starting Docker services..."
    docker-compose up -d
    
    # Wait for services to be ready
    print_status "Waiting for services to initialize..."
    sleep 30
    
    # Check service status
    print_status "Checking service status..."
    docker-compose ps
    
    print_success "Staging environment deployed successfully!"
    echo ""
    echo "🔮 MaRk7RaW ATELIER Staging Environment Ready"
    echo "============================================"
    echo "WordPress Site: http://localhost:8080"
    echo "Database Admin: http://localhost:8081"
    echo "Mail Catcher: http://localhost:8025"
    echo "Redis: localhost:6379"
    echo ""
    echo "Database Connection:"
    echo "  Host: localhost:3306"
    echo "  Database: mark7raw_atelier"
    echo "  Username: mark7raw_user"
    echo "  Password: mark7raw_secure_pass_2024"
    echo ""
    echo "Next Steps:"
    echo "1. Complete WordPress installation at http://localhost:8080"
    echo "2. Activate the MaRk7RaW ATELIER theme"
    echo "3. Install and activate WooCommerce"
    echo "4. Import sample data (sample-data-import.sql)"
    echo "5. Configure theme settings in Customizer"
    echo "6. Upload 3D models to uploads/3d-models/"
    echo ""
    print_warning "Remember to configure your 3D model assets and VIP system settings!"
}

# Production deployment function
deploy_production() {
    print_status "Preparing production deployment checklist..."
    
    cat > PRODUCTION-DEPLOYMENT.md << 'EOF'
# MaRk7RaW ATELIER - Production Deployment Checklist

## Pre-Deployment Requirements
- [ ] SSL certificate installed and configured
- [ ] CDN configured for static assets (CloudFlare/AWS CloudFront)
- [ ] 3D model files optimized and uploaded
- [ ] Database optimized and backed up
- [ ] Performance testing completed
- [ ] Security audit completed
- [ ] Accessibility testing completed
- [ ] Cross-browser testing completed
- [ ] Mobile responsiveness verified

## Server Requirements
- [ ] PHP 8.0+ with required extensions
- [ ] MySQL 8.0+ or MariaDB 10.6+
- [ ] Nginx or Apache with mod_rewrite
- [ ] Redis for caching (recommended)
- [ ] SSL/TLS encryption
- [ ] Backup system configured

## WordPress Configuration
- [ ] WordPress 6.0+ installed
- [ ] WooCommerce 7.0+ installed and configured
- [ ] MaRk7RaW ATELIER theme activated
- [ ] Required plugins installed:
  - [ ] WooCommerce
  - [ ] Redis Object Cache (optional)
  - [ ] Security plugin (Wordfence/Sucuri)
  - [ ] SEO plugin (Yoast/RankMath)
  - [ ] Backup plugin

## Theme Configuration
- [ ] Brand identity configured (logos, colors)
- [ ] VIP system thresholds set
- [ ] Performance settings optimized
- [ ] Audio preferences configured
- [ ] Accessibility options enabled
- [ ] Product categories created
- [ ] Sample products imported

## Security Configuration
- [ ] Strong passwords for all accounts
- [ ] Two-factor authentication enabled
- [ ] File permissions properly set
- [ ] Security headers configured
- [ ] Firewall rules configured
- [ ] Regular backup schedule set
- [ ] Malware scanning enabled

## Performance Optimization
- [ ] Caching system configured
- [ ] Image optimization enabled
- [ ] 3D model compression applied
- [ ] CDN for global asset delivery
- [ ] Database optimization completed
- [ ] Neural animation performance tuned
- [ ] Mobile optimization verified

## VIP System Setup
- [ ] VIP tier thresholds configured
- [ ] Point calculation system tested
- [ ] Email notifications set up
- [ ] Early access periods configured
- [ ] VIP-only products configured
- [ ] Loyalty program rules defined

## Content Management
- [ ] Product catalog populated
- [ ] Brand line classifications assigned
- [ ] 3D models associated with products
- [ ] Product images optimized
- [ ] SEO metadata configured
- [ ] Legal pages created (Privacy, Terms)

## Testing Checklist
- [ ] Homepage loads correctly
- [ ] Product pages display 3D models
- [ ] Shopping cart functionality works
- [ ] Checkout process completed
- [ ] VIP system calculations accurate
- [ ] Email notifications sending
- [ ] Mobile responsiveness verified
- [ ] Cross-browser compatibility tested
- [ ] Performance benchmarks met
- [ ] Accessibility standards compliance

## Go-Live Process
1. [ ] Final database backup
2. [ ] DNS propagation completed
3. [ ] SSL certificate verified
4. [ ] Search engine indexing enabled
5. [ ] Analytics tracking configured
6. [ ] Error monitoring set up
7. [ ] Performance monitoring configured
8. [ ] Team training completed
9. [ ] Documentation handover
10. [ ] Support procedures established

## Post-Launch Monitoring
- [ ] Site uptime monitoring
- [ ] Performance monitoring
- [ ] Security monitoring
- [ ] Error tracking
- [ ] User analytics
- [ ] VIP system metrics
- [ ] Customer support system
- [ ] Regular backup verification

## Emergency Procedures
- [ ] Rollback plan documented
- [ ] Emergency contacts list
- [ ] Backup restoration process
- [ ] Security incident response
- [ ] Performance degradation response
- [ ] Customer communication plan
EOF

    print_success "Production deployment checklist created"
    
    echo ""
    echo "🚀 Production Deployment Guide Created!"
    echo "======================================"
    echo "Review PRODUCTION-DEPLOYMENT.md for complete checklist"
    echo "Ensure all requirements are met before going live"
}

# Script usage
show_usage() {
    echo "MaRk7RaW ATELIER Theme - Deployment Script"
    echo ""
    echo "Usage: $0 [command]"
    echo ""
    echo "Commands:"
    echo "  staging     Deploy staging environment with Docker"
    echo "  production  Create production deployment checklist"
    echo "  help        Show this help message"
    echo ""
    echo "Examples:"
    echo "  $0 staging          # Set up local development environment"
    echo "  $0 production       # Prepare production deployment"
}

# Main script logic
case "${1:-help}" in
    "staging")
        deploy_staging
        ;;
    "production")
        deploy_production
        ;;
    "help"|"--help"|"-h")
        show_usage
        ;;
    *)
        print_error "Unknown command: $1"
        show_usage
        exit 1
        ;;
esac
