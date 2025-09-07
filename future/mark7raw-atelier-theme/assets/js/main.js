/**
 * MaRk7RaW ATELIER - Main JavaScript
 * 
 * Handles cinematic animations, holographic effects, neural backgrounds,
 * VIP system interactions, and immersive user experience features.
 * 
 * @package MaRk7RaW_Atelier
 * @version 1.0.0
 */

(function($) {
    'use strict';
    
    // Global variables
    let isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let isLowBattery = false;
    let audioContext = null;
    let neuralNodes = [];
    let customCursor = null;
    let heroModel = null;
    
    // Configuration
    const CONFIG = {
        neuralNodes: {
            count: isReducedMotion ? 20 : 100,
            maxConnections: 3,
            connectionDistance: 150,
            animationSpeed: isReducedMotion ? 0.5 : 1,
        },
        audio: {
            enabled: false, // Default off
            volume: 0.1,
            spatialAudio: true,
        },
        performance: {
            maxFPS: 60,
            enableRAF: true,
            enableGPU: true,
        }
    };
    
    /**
     * Initialize the application
     */
    function init() {
        console.log('MaRk7RaW ATELIER - Initializing luxury experience...');
        
        // Feature detection
        detectCapabilities();
        
        // Load user preferences
        loadUserPreferences();
        
        // Initialize core features
        initHolographicLoader();
        initCustomCursor();
        initNeuralBackground();
        initCinematicTransitions();
        initAudioSystem();
        init3DViewer();
        initVIPSystem();
        initShopFeatures();
        initAccessibility();
        
        // Performance monitoring
        if (window.mark7raw_ajax.debug) {
            initPerformanceMonitoring();
        }
        
        console.log('MaRk7RaW ATELIER - Experience initialized successfully');
    }
    
    /**
     * Detect device capabilities and set appropriate configurations
     */
    function detectCapabilities() {
        // Battery API
        if ('getBattery' in navigator) {
            navigator.getBattery().then(function(battery) {
                isLowBattery = battery.level < 0.2 || !battery.charging;
                
                if (isLowBattery) {
                    document.documentElement.classList.add('low-battery');
                    CONFIG.neuralNodes.count = Math.min(CONFIG.neuralNodes.count, 50);
                    CONFIG.performance.maxFPS = 30;
                }
                
                battery.addEventListener('levelchange', function() {
                    isLowBattery = battery.level < 0.2;
                    updatePerformanceSettings();
                });
            });
        }
        
        // Device memory
        if ('deviceMemory' in navigator) {
            const memoryGB = navigator.deviceMemory;
            if (memoryGB < 4) {
                CONFIG.neuralNodes.count = Math.min(CONFIG.neuralNodes.count, 30);
                CONFIG.performance.enableGPU = false;
            }
        }
        
        // Connection type
        if ('connection' in navigator) {
            const connection = navigator.connection;
            if (connection.effectiveType === 'slow-2g' || connection.effectiveType === '2g') {
                document.documentElement.classList.add('slow-connection');
            }
        }
    }
    
    /**
     * Load user preferences from localStorage
     */
    function loadUserPreferences() {
        const preferences = JSON.parse(localStorage.getItem('mark7raw_preferences') || '{}');
        
        if (preferences.audioEnabled !== undefined) {
            CONFIG.audio.enabled = preferences.audioEnabled;
        }
        
        if (preferences.reducedMotion) {
            isReducedMotion = true;
            document.documentElement.classList.add('reduced-motion');
        }
        
        if (preferences.neuralNodesCount) {
            CONFIG.neuralNodes.count = preferences.neuralNodesCount;
        }
    }
    
    /**
     * Save user preferences to localStorage
     */
    function saveUserPreferences() {
        const preferences = {
            audioEnabled: CONFIG.audio.enabled,
            reducedMotion: isReducedMotion,
            neuralNodesCount: CONFIG.neuralNodes.count,
            lastVisit: Date.now()
        };
        
        localStorage.setItem('mark7raw_preferences', JSON.stringify(preferences));
    }
    
    /**
     * Initialize holographic loader with cinematic entrance
     */
    function initHolographicLoader() {
        const loader = document.getElementById('holographicLoader');
        const skipButton = loader.querySelector('.skip-loader');
        
        if (!loader) return;
        
        // Skip button handler
        if (skipButton) {
            skipButton.addEventListener('click', function() {
                completeLoading();
            });
        }
        
        // Auto-complete after 4 seconds or when assets are loaded
        let assetsLoaded = false;
        let autoCompleteTimer = setTimeout(completeLoading, 4000);
        
        // Monitor critical resource loading
        const criticalResources = ['model-viewer', 'gsap'];
        let loadedResources = 0;
        
        function checkResourceLoading() {
            if (window.customElements && window.customElements.get('model-viewer')) {
                loadedResources++;
            }
            
            if (window.gsap) {
                loadedResources++;
            }
            
            if (loadedResources >= criticalResources.length) {
                assetsLoaded = true;
                // Wait a bit more for visual effect
                setTimeout(completeLoading, 1500);
            }
        }
        
        // Check resources periodically
        const checkInterval = setInterval(checkResourceLoading, 500);
        
        function completeLoading() {
            clearTimeout(autoCompleteTimer);
            clearInterval(checkInterval);
            
            // Cinematic fade out
            if (!isReducedMotion) {
                gsap.to(loader, {
                    opacity: 0,
                    duration: 1,
                    ease: "power2.out",
                    onComplete: function() {
                        loader.classList.add('loaded');
                        document.body.classList.add('loaded');
                        
                        // Trigger entrance animations
                        animateHeroEntrance();
                    }
                });
            } else {
                loader.classList.add('loaded');
                document.body.classList.add('loaded');
                animateHeroEntrance();
            }
        }
    }
    
    /**
     * Initialize custom cursor with contextual states
     */
    function initCustomCursor() {
        if ('ontouchstart' in window || isReducedMotion) return;
        
        customCursor = document.getElementById('customCursor');
        if (!customCursor) return;
        
        let mouseX = 0, mouseY = 0;
        let cursorX = 0, cursorY = 0;
        
        document.addEventListener('mousemove', function(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });
        
        // Smooth cursor following
        function updateCursor() {
            cursorX += (mouseX - cursorX) * 0.1;
            cursorY += (mouseY - cursorY) * 0.1;
            
            customCursor.style.transform = `translate(${cursorX}px, ${cursorY}px)`;
            
            if (CONFIG.performance.enableRAF) {
                requestAnimationFrame(updateCursor);
            }
        }
        
        if (CONFIG.performance.enableRAF) {
            updateCursor();
        }
        
        // Cursor state changes
        const hoverElements = document.querySelectorAll('a, button, .product-card, .btn');
        
        hoverElements.forEach(element => {
            element.addEventListener('mouseenter', function() {
                customCursor.classList.add('hover');
                
                // Add glow effect for VIP elements
                if (this.classList.contains('vip-badge') || this.classList.contains('btn-primary')) {
                    customCursor.classList.add('vip-glow');
                }
            });
            
            element.addEventListener('mouseleave', function() {
                customCursor.classList.remove('hover', 'vip-glow');
            });
        });
    }
    
    /**
     * Initialize neural background network
     */
    function initNeuralBackground() {
        const container = document.getElementById('neuralBackground');
        if (!container || isReducedMotion) return;
        
        // Create neural nodes
        for (let i = 0; i < CONFIG.neuralNodes.count; i++) {
            const node = document.createElement('div');
            node.className = 'neural-node';
            
            const x = Math.random() * window.innerWidth;
            const y = Math.random() * window.innerHeight;
            
            node.style.left = x + 'px';
            node.style.top = y + 'px';
            
            // Animation delay
            node.style.animationDelay = Math.random() * 3 + 's';
            
            container.appendChild(node);
            
            neuralNodes.push({
                element: node,
                x: x,
                y: y,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
            });
        }
        
        // Animate neural network
        if (CONFIG.performance.enableRAF && !isLowBattery) {
            animateNeuralNetwork();
        }
        
        // Resize handler
        window.addEventListener('resize', debounce(function() {
            updateNeuralPositions();
        }, 250));
    }
    
    /**
     * Animate neural network connections
     */
    function animateNeuralNetwork() {
        neuralNodes.forEach((node, index) => {
            // Update position
            node.x += node.vx * CONFIG.neuralNodes.animationSpeed;
            node.y += node.vy * CONFIG.neuralNodes.animationSpeed;
            
            // Boundary collision
            if (node.x <= 0 || node.x >= window.innerWidth) {
                node.vx *= -1;
            }
            if (node.y <= 0 || node.y >= window.innerHeight) {
                node.vy *= -1;
            }
            
            // Update DOM position
            node.element.style.left = node.x + 'px';
            node.element.style.top = node.y + 'px';
            
            // Mouse interaction
            if (customCursor) {
                const dx = node.x - cursorX;
                const dy = node.y - cursorY;
                const distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < 100) {
                    const force = (100 - distance) / 100;
                    node.element.style.opacity = Math.min(1, 0.6 + force * 0.4);
                    node.element.style.transform = `scale(${1 + force * 0.5})`;
                } else {
                    node.element.style.opacity = '';
                    node.element.style.transform = '';
                }
            }
        });
        
        if (CONFIG.performance.enableRAF && !isLowBattery) {
            requestAnimationFrame(animateNeuralNetwork);
        }
    }
    
    /**
     * Initialize cinematic page transitions
     */
    function initCinematicTransitions() {
        if (isReducedMotion || !window.gsap) return;
        
        // Intercept navigation clicks
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            
            if (!link || link.hostname !== window.location.hostname) return;
            if (link.hasAttribute('download')) return;
            if (link.hash && link.pathname === window.location.pathname) return;
            
            // Don't transition for external links or special cases
            if (link.classList.contains('no-transition')) return;
            
            e.preventDefault();
            
            // Cinematic transition out
            const overlay = document.createElement('div');
            overlay.className = 'page-transition-overlay';
            document.body.appendChild(overlay);
            
            gsap.fromTo(overlay, 
                { scaleX: 0 },
                { 
                    scaleX: 1, 
                    duration: 0.6,
                    ease: "power2.inOut",
                    transformOrigin: "left center",
                    onComplete: function() {
                        window.location.href = link.href;
                    }
                }
            );
        });
    }
    
    /**
     * Initialize spatial audio system
     */
    function initAudioSystem() {
        const audioToggle = document.getElementById('audioToggle');
        
        if (!audioToggle) return;
        
        // Audio toggle handler
        audioToggle.addEventListener('click', function() {
            CONFIG.audio.enabled = !CONFIG.audio.enabled;
            
            this.classList.toggle('active', CONFIG.audio.enabled);
            this.querySelector('.sr-only').textContent = CONFIG.audio.enabled ? 'Audio On' : 'Audio Off';
            
            if (CONFIG.audio.enabled) {
                initWebAudio();
            } else {
                if (audioContext) {
                    audioContext.suspend();
                }
            }
            
            saveUserPreferences();
        });
        
        // Set initial state
        audioToggle.classList.toggle('active', CONFIG.audio.enabled);
        
        if (CONFIG.audio.enabled) {
            // Wait for user interaction before initializing audio
            document.addEventListener('click', function initAudioOnFirstClick() {
                initWebAudio();
                document.removeEventListener('click', initAudioOnFirstClick);
            }, { once: true });
        }
    }
    
    /**
     * Initialize Web Audio API for spatial effects
     */
    function initWebAudio() {
        if (!CONFIG.audio.enabled || audioContext) return;
        
        try {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            
            // Create spatial audio nodes
            const panner = audioContext.createPanner();
            panner.panningModel = 'HRTF';
            panner.distanceModel = 'inverse';
            panner.refDistance = 1;
            panner.maxDistance = 10000;
            panner.rolloffFactor = 1;
            panner.coneInnerAngle = 360;
            panner.coneOuterAngle = 0;
            panner.coneOuterGain = 0;
            
            // Connect to destination
            panner.connect(audioContext.destination);
            
            // Add hover sounds
            addHoverSounds(panner);
            
        } catch (error) {
            console.log('Web Audio API not supported:', error);
        }
    }
    
    /**
     * Add subtle hover sounds to interactive elements
     */
    function addHoverSounds(panner) {
        const hoverElements = document.querySelectorAll('a, button, .product-card');
        
        hoverElements.forEach(element => {
            element.addEventListener('mouseenter', function() {
                if (!CONFIG.audio.enabled || !audioContext) return;
                
                // Create subtle hover tone
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(panner);
                
                oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                gainNode.gain.setValueAtTime(0, audioContext.currentTime);
                gainNode.gain.linearRampToValueAtTime(CONFIG.audio.volume * 0.1, audioContext.currentTime + 0.1);
                gainNode.gain.linearRampToValueAtTime(0, audioContext.currentTime + 0.2);
                
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 0.2);
            });
        });
    }
    
    /**
     * Initialize 3D viewer and holographic displays
     */
    function init3DViewer() {
        // Hero 3D model
        heroModel = document.getElementById('heroModel');
        
        if (heroModel) {
            heroModel.addEventListener('load', function() {
                console.log('Hero 3D model loaded successfully');
                this.classList.add('loaded');
                
                // Add interactive hotspots
                addModelHotspots(this);
            });
            
            heroModel.addEventListener('error', function(e) {
                console.error('Hero 3D model failed to load:', e);
                this.style.display = 'none';
                
                // Fallback to 2D image
                const fallbackImg = document.createElement('img');
                fallbackImg.src = window.mark7raw_ajax.assets_uri + '/images/hero-fallback.jpg';
                fallbackImg.alt = 'MaRk7RaW signature hoodie';
                fallbackImg.className = 'hero-fallback-image';
                this.parentNode.appendChild(fallbackImg);
            });
        }
        
        // Product 3D viewers
        const productViewers = document.querySelectorAll('model-viewer.product-3d-mini');
        
        productViewers.forEach((viewer, index) => {
            // Lazy load with intersection observer
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        loadProduct3D(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                rootMargin: '50px'
            });
            
            observer.observe(viewer);
        });
    }
    
    /**
     * Load product 3D model with performance considerations
     */
    function loadProduct3D(viewer) {
        const src = viewer.getAttribute('src');
        
        if (!src) return;
        
        viewer.addEventListener('progress', function(e) {
            const progress = e.detail.totalProgress;
            
            // Show loading progress
            const progressBar = viewer.querySelector('.loading-progress');
            if (progressBar) {
                progressBar.style.width = (progress * 100) + '%';
            }
        });
        
        viewer.addEventListener('load', function() {
            this.classList.add('loaded');
            
            // Add particle effects on load
            if (!isReducedMotion) {
                addProductLoadEffect(this);
            }
        });
    }
    
    /**
     * Add model interaction hotspots
     */
    function addModelHotspots(model) {
        const hotspots = [
            { 
                position: "0 0.5 0", 
                normal: "0 1 0",
                title: "Premium Fabric",
                description: "Luxury cotton blend with gold threading"
            },
            { 
                position: "0.3 0 0", 
                normal: "1 0 0",
                title: "Signature Logo",
                description: "Embossed MaRk7RaW insignia"
            }
        ];
        
        hotspots.forEach((hotspot, index) => {
            const hotspotElement = document.createElement('div');
            hotspotElement.className = 'model-hotspot';
            hotspotElement.setAttribute('slot', `hotspot-${index + 1}`);
            hotspotElement.setAttribute('data-position', hotspot.position);
            hotspotElement.setAttribute('data-normal', hotspot.normal);
            
            hotspotElement.innerHTML = `
                <div class="hotspot-indicator">
                    <span class="hotspot-pulse"></span>
                </div>
                <div class="hotspot-tooltip">
                    <h4>${hotspot.title}</h4>
                    <p>${hotspot.description}</p>
                </div>
            `;
            
            model.appendChild(hotspotElement);
        });
    }
    
    /**
     * Initialize VIP system interactions
     */
    function initVIPSystem() {
        const vipModal = document.getElementById('vipModal');
        const openVipButtons = document.querySelectorAll('#openVipModal, .vip-status');
        
        // VIP modal handlers
        openVipButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                openVIPModal();
            });
        });
        
        // VIP upgrade animations
        initVIPUpgradeEffects();
    }
    
    /**
     * Open VIP modal with cinematic effect
     */
    function openVIPModal() {
        const modal = document.getElementById('vipModal');
        if (!modal) return;
        
        // Load VIP data via AJAX
        $.ajax({
            url: window.mark7raw_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'mark7raw_vip_modal',
                nonce: window.mark7raw_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    modal.querySelector('.vip-modal-content').innerHTML = response.data.content;
                    
                    // Show modal with animation
                    modal.style.display = 'flex';
                    
                    if (!isReducedMotion && window.gsap) {
                        gsap.fromTo(modal, 
                            { opacity: 0 },
                            { 
                                opacity: 1, 
                                duration: 0.4,
                                ease: "power2.out"
                            }
                        );
                        
                        gsap.fromTo(modal.querySelector('.vip-modal-content'), 
                            { scale: 0.8, y: 50 },
                            { 
                                scale: 1, 
                                y: 0, 
                                duration: 0.6,
                                ease: "back.out(1.7)"
                            }
                        );
                    }
                    
                    // Initialize VIP interactions within modal
                    initModalVIPFeatures(modal);
                }
            },
            error: function() {
                console.error('Failed to load VIP modal content');
            }
        });
        
        // Modal close handlers
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeVIPModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeVIPModal();
            }
        });
    }
    
    /**
     * Close VIP modal
     */
    function closeVIPModal() {
        const modal = document.getElementById('vipModal');
        
        if (!isReducedMotion && window.gsap) {
            gsap.to(modal, {
                opacity: 0,
                duration: 0.3,
                ease: "power2.out",
                onComplete: function() {
                    modal.style.display = 'none';
                }
            });
        } else {
            modal.style.display = 'none';
        }
    }
    
    /**
     * Initialize VIP upgrade effects
     */
    function initVIPUpgradeEffects() {
        // Listen for VIP upgrade events
        document.addEventListener('vip-upgrade', function(e) {
            const { newTier, oldTier } = e.detail;
            
            // Trigger celebration animation
            if (!isReducedMotion) {
                triggerVIPCelebration(newTier);
            }
            
            // Update UI elements
            updateVIPBadges(newTier);
            
            // Show upgrade notification
            showVIPUpgradeNotification(newTier, oldTier);
        });
    }
    
    /**
     * Trigger VIP celebration effects
     */
    function triggerVIPCelebration(tier) {
        // Particle explosion effect
        const celebrationContainer = document.createElement('div');
        celebrationContainer.className = 'vip-celebration';
        document.body.appendChild(celebrationContainer);
        
        // Create golden particles
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'celebration-particle';
            
            const x = Math.random() * window.innerWidth;
            const y = Math.random() * window.innerHeight;
            
            particle.style.left = x + 'px';
            particle.style.top = y + 'px';
            
            celebrationContainer.appendChild(particle);
            
            // Animate particle
            if (window.gsap) {
                gsap.to(particle, {
                    x: (Math.random() - 0.5) * 500,
                    y: (Math.random() - 0.5) * 500,
                    scale: 0,
                    opacity: 0,
                    duration: 2,
                    ease: "power2.out",
                    delay: Math.random() * 0.5
                });
            }
        }
        
        // Remove celebration container after animation
        setTimeout(() => {
            if (celebrationContainer.parentNode) {
                celebrationContainer.parentNode.removeChild(celebrationContainer);
            }
        }, 3000);
        
        // Play upgrade sound
        if (CONFIG.audio.enabled && audioContext) {
            playVIPUpgradeSound(tier);
        }
    }
    
    /**
     * Initialize shop-specific features
     */
    function initShopFeatures() {
        // Add to cart with cinematic feedback
        const addToCartButtons = document.querySelectorAll('.add-to-experience');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productId = this.getAttribute('data-product-id');
                addToCart(productId, this);
            });
        });
        
        // Cart overlay
        initCartOverlay();
        
        // Product quick view
        initProductQuickView();
        
        // Search functionality
        initSearchFeatures();
    }
    
    /**
     * Add product to cart with cinematic effect
     */
    function addToCart(productId, button) {
        // Disable button during request
        button.disabled = true;
        button.classList.add('loading');
        
        $.ajax({
            url: window.mark7raw_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'mark7raw_add_to_cart',
                product_id: productId,
                quantity: 1,
                nonce: window.mark7raw_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    updateCartCount(response.data.cart_count);
                    
                    // Success animation
                    if (!isReducedMotion && window.gsap) {
                        // Particle burst from button
                        createAddToCartEffect(button);
                    }
                    
                    // Show success message
                    showNotification(response.data.message, 'success');
                    
                } else {
                    showNotification(response.data.message || 'Failed to add to experience', 'error');
                }
            },
            error: function() {
                showNotification('Network error. Please try again.', 'error');
            },
            complete: function() {
                button.disabled = false;
                button.classList.remove('loading');
            }
        });
    }
    
    /**
     * Create add to cart visual effect
     */
    function createAddToCartEffect(button) {
        const productCard = button.closest('.product-card');
        const cartIcon = document.querySelector('.cart-toggle');
        
        if (!productCard || !cartIcon) return;
        
        // Get product image
        const productImage = productCard.querySelector('.product-image, model-viewer');
        
        if (productImage) {
            const flyingImage = productImage.cloneNode(true);
            flyingImage.className = 'flying-product';
            
            // Position flying image
            const rect = productImage.getBoundingClientRect();
            flyingImage.style.position = 'fixed';
            flyingImage.style.left = rect.left + 'px';
            flyingImage.style.top = rect.top + 'px';
            flyingImage.style.width = rect.width + 'px';
            flyingImage.style.height = rect.height + 'px';
            flyingImage.style.zIndex = '9998';
            flyingImage.style.pointerEvents = 'none';
            
            document.body.appendChild(flyingImage);
            
            // Animate to cart
            const cartRect = cartIcon.getBoundingClientRect();
            
            gsap.to(flyingImage, {
                x: cartRect.left - rect.left,
                y: cartRect.top - rect.top,
                scale: 0.2,
                opacity: 0,
                duration: 1.2,
                ease: "power2.out",
                onComplete: function() {
                    document.body.removeChild(flyingImage);
                    
                    // Cart icon bounce
                    gsap.to(cartIcon, {
                        scale: 1.2,
                        duration: 0.2,
                        yoyo: true,
                        repeat: 1,
                        ease: "power2.out"
                    });
                }
            });
        }
        
        // Button success state
        const originalText = button.textContent;
        button.textContent = 'Added to Experience!';
        button.classList.add('success');
        
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove('success');
        }, 2000);
    }
    
    /**
     * Initialize cart overlay
     */
    function initCartOverlay() {
        const cartToggle = document.querySelector('.cart-toggle');
        const cartOverlay = document.getElementById('cartOverlay');
        const cartClose = cartOverlay.querySelector('.cart-close');
        
        if (!cartToggle || !cartOverlay) return;
        
        cartToggle.addEventListener('click', function() {
            openCartOverlay();
        });
        
        cartClose.addEventListener('click', function() {
            closeCartOverlay();
        });
        
        // Close on outside click
        cartOverlay.addEventListener('click', function(e) {
            if (e.target === cartOverlay) {
                closeCartOverlay();
            }
        });
    }
    
    /**
     * Open cart overlay
     */
    function openCartOverlay() {
        const cartOverlay = document.getElementById('cartOverlay');
        cartOverlay.classList.add('open');
        
        // Load cart content
        loadCartContent();
    }
    
    /**
     * Close cart overlay
     */
    function closeCartOverlay() {
        const cartOverlay = document.getElementById('cartOverlay');
        cartOverlay.classList.remove('open');
    }
    
    /**
     * Load cart content dynamically
     */
    function loadCartContent() {
        const cartContent = document.querySelector('#cartOverlay .cart-content');
        
        // Show loading state
        cartContent.innerHTML = '<div class="cart-loading">Loading your experience...</div>';
        
        // In a real implementation, this would load via AJAX
        // For now, we'll simulate with a timeout
        setTimeout(() => {
            cartContent.innerHTML = `
                <div class="cart-items">
                    <p>Cart functionality would be loaded here via WooCommerce integration</p>
                </div>
            `;
        }, 500);
    }
    
    /**
     * Update cart count in UI
     */
    function updateCartCount(count) {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            cartCount.textContent = count;
            
            // Pulse animation
            if (!isReducedMotion && window.gsap) {
                gsap.fromTo(cartCount, 
                    { scale: 1 },
                    { 
                        scale: 1.3, 
                        duration: 0.2,
                        yoyo: true,
                        repeat: 1,
                        ease: "power2.out"
                    }
                );
            }
        }
    }
    
    /**
     * Initialize accessibility features
     */
    function initAccessibility() {
        const accessibilityPanel = document.getElementById('accessibilityPanel');
        const toggle = accessibilityPanel?.querySelector('.accessibility-toggle');
        
        if (!toggle) return;
        
        toggle.addEventListener('click', function() {
            const panel = this.parentElement;
            const options = panel.querySelector('.accessibility-options');
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            this.setAttribute('aria-expanded', !isExpanded);
            options.style.display = isExpanded ? 'none' : 'block';
        });
        
        // Accessibility option handlers
        const reduceMotionCheckbox = document.getElementById('reduceMotion');
        const highContrastCheckbox = document.getElementById('highContrast');
        const disableAudioCheckbox = document.getElementById('disableAudio');
        const simplifyInterfaceCheckbox = document.getElementById('simplifyInterface');
        
        reduceMotionCheckbox?.addEventListener('change', function() {
            isReducedMotion = this.checked;
            document.documentElement.classList.toggle('reduced-motion', this.checked);
            saveAccessibilitySettings();
        });
        
        highContrastCheckbox?.addEventListener('change', function() {
            document.documentElement.classList.toggle('high-contrast', this.checked);
            saveAccessibilitySettings();
        });
        
        disableAudioCheckbox?.addEventListener('change', function() {
            CONFIG.audio.enabled = !this.checked;
            document.documentElement.classList.toggle('no-audio', this.checked);
            
            if (this.checked && audioContext) {
                audioContext.suspend();
            }
            
            saveAccessibilitySettings();
        });
        
        simplifyInterfaceCheckbox?.addEventListener('change', function() {
            document.documentElement.classList.toggle('simplified', this.checked);
            saveAccessibilitySettings();
        });
        
        // Load saved accessibility settings
        loadAccessibilitySettings();
    }
    
    /**
     * Load accessibility settings
     */
    function loadAccessibilitySettings() {
        const settings = JSON.parse(localStorage.getItem('mark7raw_accessibility') || '{}');
        
        if (settings.reduceMotion) {
            document.getElementById('reduceMotion').checked = true;
        }
        
        if (settings.highContrast) {
            document.getElementById('highContrast').checked = true;
        }
        
        if (settings.disableAudio) {
            document.getElementById('disableAudio').checked = true;
        }
        
        if (settings.simplifyInterface) {
            document.getElementById('simplifyInterface').checked = true;
        }
    }
    
    /**
     * Save accessibility settings
     */
    function saveAccessibilitySettings() {
        const settings = {
            reduceMotion: document.getElementById('reduceMotion')?.checked || false,
            highContrast: document.getElementById('highContrast')?.checked || false,
            disableAudio: document.getElementById('disableAudio')?.checked || false,
            simplifyInterface: document.getElementById('simplifyInterface')?.checked || false,
        };
        
        localStorage.setItem('mark7raw_accessibility', JSON.stringify(settings));
    }
    
    /**
     * Show notification message
     */
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-message">${message}</span>
                <button class="notification-close" aria-label="Close notification">×</button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
        
        // Manual close
        notification.querySelector('.notification-close').addEventListener('click', () => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        });
        
        // Entrance animation
        if (!isReducedMotion && window.gsap) {
            gsap.fromTo(notification, 
                { x: 300, opacity: 0 },
                { 
                    x: 0, 
                    opacity: 1, 
                    duration: 0.4,
                    ease: "back.out(1.7)"
                }
            );
        }
    }
    
    /**
     * Animate hero entrance after loading
     */
    function animateHeroEntrance() {
        if (isReducedMotion || !window.gsap) return;
        
        const heroContent = document.querySelector('.hero-content');
        const hero3D = document.querySelector('.product-3d-viewer');
        
        if (heroContent) {
            gsap.fromTo(heroContent.children, 
                { opacity: 0, y: 50 },
                { 
                    opacity: 1, 
                    y: 0, 
                    duration: 1,
                    stagger: 0.2,
                    ease: "power2.out",
                    delay: 0.5
                }
            );
        }
        
        if (hero3D) {
            gsap.fromTo(hero3D, 
                { opacity: 0, scale: 0.8 },
                { 
                    opacity: 1, 
                    scale: 1, 
                    duration: 1.5,
                    ease: "power2.out",
                    delay: 0.3
                }
            );
        }
    }
    
    /**
     * Utility function: Debounce
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    /**
     * Update performance settings based on device state
     */
    function updatePerformanceSettings() {
        if (isLowBattery) {
            CONFIG.neuralNodes.count = Math.min(CONFIG.neuralNodes.count, 30);
            CONFIG.performance.maxFPS = 30;
            CONFIG.performance.enableRAF = false;
        }
    }
    
    // Initialize when DOM is ready
    $(document).ready(function() {
        init();
    });
    
    // Window load event for additional setup
    $(window).on('load', function() {
        // Remove any remaining loading states
        document.body.classList.add('fully-loaded');
        
        // Initialize performance monitoring
        if (window.mark7raw_ajax && window.mark7raw_ajax.debug) {
            console.log('MaRk7RaW ATELIER - Performance monitoring enabled');
        }
    });
    
})(jQuery);
