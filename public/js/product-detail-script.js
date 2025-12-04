// Product Detail Page JavaScript

// Sample product data
const products = {
    'wooden-cross': {
        id: 'wooden-cross',
        name: 'Handcrafted Wooden Cross',
        price: '₦2,000',
        category: 'Religious Items',
        sku: 'SAC-001',
        badge: 'New',
        description: 'Beautiful handcrafted wooden cross, perfect for home or office. Each piece is carefully crafted by skilled artisans and blessed by our parish priest. The cross features intricate details and a smooth natural wood finish that brings warmth to any space.',
        features: [
            'Handcrafted from quality hardwood',
            'Wall-mounted design with included hardware',
            'Blessed by our parish priest',
            'Natural wood finish with protective coating',
            'Dimensions: 30cm x 18cm',
            'Perfect for home, office, or as a gift'
        ],
        images: ['placeholder.jpg', 'placeholder.jpg', 'placeholder.jpg'],
        details: 'This beautiful wooden cross is handmade with care and attention to detail. Each cross is unique, showcasing the natural beauty of the wood grain. The piece has been blessed and is ready to bring spiritual comfort to your home or office. Comes with mounting hardware for easy installation.',
        hasSize: false,
        hasColor: false
    },
    'prayer-book': {
        id: 'prayer-book',
        name: 'Catholic Prayer Books',
        price: '₦1,500',
        category: 'Books',
        sku: 'SAC-002',
        badge: null,
        description: 'Comprehensive collection of daily prayers, Mass responses, and devotions. Includes traditional and contemporary prayers perfect for personal prayer time and spiritual growth.',
        features: [
            'Complete Mass prayers and responses',
            'Morning and evening prayers',
            'Rosary guide with meditations',
            'Hardcover binding for durability',
            'Over 200 pages of content',
            'Compact size - easy to carry'
        ],
        images: ['placeholder.jpg', 'placeholder.jpg', 'placeholder.jpg'],
        details: 'A comprehensive prayer book containing essential Catholic prayers, Mass responses, devotions, and spiritual readings. Perfect for daily prayer and meditation.',
        hasSize: false,
        hasColor: false
    },
    'rosary': {
        id: 'rosary',
        name: 'Blessed Rosaries',
        price: '₦1,200',
        category: 'Religious Items',
        sku: 'SAC-003',
        badge: null,
        description: 'Beautiful blessed rosaries in various colors. Each rosary is blessed by our parish priest and comes with a prayer guide. Perfect for personal prayer or as a meaningful gift.',
        features: [
            'Blessed by parish priest',
            'Durable glass beads',
            'Metal crucifix',
            'Multiple colors available',
            'Includes prayer guide',
            'Gift box packaging'
        ],
        images: ['placeholder.jpg', 'placeholder.jpg', 'placeholder.jpg'],
        details: 'Traditional Catholic rosary with quality beads and metal crucifix. Each rosary is blessed and ready for prayer. Available in multiple colors to suit your preference.',
        hasSize: false,
        hasColor: true
    },
    'holy-water': {
        id: 'holy-water',
        name: 'Holy Water Bottles',
        price: '₦800',
        category: 'Religious Items',
        sku: 'SAC-004',
        badge: null,
        description: 'Elegant decorative glass bottles for holy water. Features religious imagery and secure screw cap. Perfect for home use or travel.',
        features: [
            'Decorative glass design',
            'Religious imagery engraved',
            'Secure screw cap',
            '100ml capacity',
            'Easy to refill',
            'Portable and travel-friendly'
        ],
        images: ['placeholder.jpg', 'placeholder.jpg', 'placeholder.jpg'],
        details: 'Beautiful glass bottles designed specifically for holy water. Features religious symbols and a secure cap to prevent spills. Ideal for keeping holy water at home or carrying while traveling.',
        hasSize: false,
        hasColor: false
    },
    'scapular': {
        id: 'scapular',
        name: 'Brown Scapulars',
        price: '₦600',
        category: 'Religious Items',
        sku: 'SAC-005',
        badge: null,
        description: 'Traditional Brown Scapular of Our Lady of Mount Carmel. Made from quality fabric with sacred images. Blessed and ready to wear.',
        features: [
            'Traditional Brown Scapular',
            'Quality fabric construction',
            'Sacred images of Our Lady',
            'Blessed by parish priest',
            'Adjustable cord length',
            'Includes enrollment card'
        ],
        images: ['placeholder.jpg', 'placeholder.jpg', 'placeholder.jpg'],
        details: 'The Brown Scapular is a traditional Catholic devotional item. This scapular is made with quality materials and blessed. Comes with information about the devotion and enrollment.',
        hasSize: false,
        hasColor: false
    }
};

// Get product ID from URL parameter
function getProductIdFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('product') || 'wooden-cross';
}

// Load product data
function loadProductData() {
    const productId = getProductIdFromURL();
    const product = products[productId];

    if (!product) {
        // Redirect to shop if product not found
        window.location.href = 'index.html#merch';
        return;
    }

    // Update page title
    document.title = `${product.name} | St Andrew Catholic Church Shop`;

    // Update breadcrumb
    document.getElementById('breadcrumb-product').textContent = product.name;

    // Update product info
    document.getElementById('productTitle').textContent = product.name;
    document.getElementById('productPrice').textContent = product.price;
    document.getElementById('productDescription').textContent = product.description;
    document.getElementById('productCategory').textContent = product.category;
    document.getElementById('productSKU').textContent = product.sku;
    document.getElementById('detailsContent').textContent = product.details;

    // Update badge
    const badge = document.getElementById('productBadge');
    if (product.badge) {
        badge.textContent = product.badge;
        badge.style.display = 'block';
    } else {
        badge.style.display = 'none';
    }

    // Update features
    const featuresList = document.getElementById('productFeatures');
    featuresList.innerHTML = '';
    product.features.forEach(feature => {
        const li = document.createElement('li');
        li.textContent = feature;
        featuresList.appendChild(li);
    });

    // Update images
    document.getElementById('mainProductImage').src = product.images[0];
    document.getElementById('mainProductImage').alt = product.name;

    // Show/hide options
    if (product.hasSize) {
        document.getElementById('sizeGroup').style.display = 'block';
    }
    if (product.hasColor) {
        document.getElementById('colorGroup').style.display = 'block';
    }

    // Load related products
    loadRelatedProducts(productId);
}

// Load related products
function loadRelatedProducts(currentProductId) {
    const relatedContainer = document.getElementById('relatedProducts');
    relatedContainer.innerHTML = '';

    let count = 0;
    for (const [id, product] of Object.entries(products)) {
        if (id !== currentProductId && count < 3) {
            const card = document.createElement('div');
            card.className = 'related-product-card';
            card.onclick = () => {
                window.location.href = `product-detail.html?product=${id}`;
            };

            card.innerHTML = `
                <img src="${product.images[0]}" alt="${product.name}">
                <div class="related-product-info">
                    <h4>${product.name}</h4>
                    <p>${product.description.substring(0, 60)}...</p>
                    <span class="related-product-price">${product.price}</span>
                </div>
            `;

            relatedContainer.appendChild(card);
            count++;
        }
    }
}

// Quantity selector
function setupQuantitySelector() {
    const minusBtn = document.querySelector('.qty-btn.minus');
    const plusBtn = document.querySelector('.qty-btn.plus');
    const quantityInput = document.getElementById('quantity');

    minusBtn.addEventListener('click', () => {
        const currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
        }
    });

    plusBtn.addEventListener('click', () => {
        const currentValue = parseInt(quantityInput.value);
        if (currentValue < 99) {
            quantityInput.value = currentValue + 1;
        }
    });
}

// Tab functionality
function setupTabs() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab');

            // Remove active class from all
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Add active class to clicked
            btn.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
}

// Thumbnail images
function setupThumbnails() {
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.getElementById('mainProductImage');

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', () => {
            // Remove active class from all
            thumbnails.forEach(t => t.classList.remove('active'));
            
            // Add active to clicked
            thumb.classList.add('active');
            
            // Update main image
            mainImage.src = thumb.getAttribute('data-image');
        });
    });
}

// Order button
function setupOrderButton() {
    const orderBtn = document.getElementById('orderNowBtn');
    const productId = getProductIdFromURL();
    const product = products[productId];

    orderBtn.addEventListener('click', () => {
        const quantity = document.getElementById('quantity').value;
        const size = document.getElementById('size').value;
        const color = document.getElementById('color').value;

        let message = `I would like to order: ${product.name} (${product.price})\nQuantity: ${quantity}`;
        
        if (size) message += `\nSize: ${size}`;
        if (color) message += `\nColor: ${color}`;
        
        message += '\n\nPlease let me know how to proceed with the order.';

        const whatsappUrl = `https://wa.me/2348065689922?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank');
    });
}

// Contact button
function setupContactButton() {
    const contactBtn = document.querySelector('.btn-contact');
    
    contactBtn.addEventListener('click', () => {
        window.location.href = 'index.html#contact';
    });
}

// Share button
function setupShareButton() {
    const shareBtn = document.getElementById('shareBtn');
    
    shareBtn.addEventListener('click', () => {
        if (navigator.share) {
            navigator.share({
                title: document.getElementById('productTitle').textContent,
                text: document.getElementById('productDescription').textContent,
                url: window.location.href
            }).catch(err => console.log('Error sharing:', err));
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(window.location.href);
            alert('Link copied to clipboard!');
        }
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    loadProductData();
    setupQuantitySelector();
    setupTabs();
    setupThumbnails();
    setupOrderButton();
    setupContactButton();
    setupShareButton();
});
