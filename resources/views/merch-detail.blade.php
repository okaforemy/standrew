<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $merch->title }} | St Andrew Catholic Church Merch</title>
    <meta name="description" content="{{ Str::limit($merch->description, 160) }}">

    <link rel="icon" type="image/jpeg" href="{{ asset('mainlogo.jpeg') }}">
    <link rel="stylesheet" href="{{ asset('css/simple-styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="{{ asset('images/mainlogo.jpeg') }}" alt="St Andrew Catholic Church" class="nav-logo-img">
                <span>St Andrew</span>
            </div>
            <div class="nav-menu" id="nav-menu">
                <a href="/" class="nav-link">Home</a>
                <a href="/about" class="nav-link">About Us</a>
                <a href="/#homilies-section" class="nav-link">Homilies</a>
                <a href="/merch" class="nav-link">Merch</a>
                <a href="{{ route('appointment.form') }}" class="nav-link">Book Appointment</a>
                <a href="/#support" class="nav-link">Support Us</a>
                <a href="/#contact" class="nav-link">Contact Us</a>
            </div>
            <div class="nav-toggle" id="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Product Detail Section -->
    <section class="merch-detail-section">
        <div class="container">
            <div class="product-detail-wrapper">
                <!-- Product Image -->
                <div class="product-image-section">
                    <div class="main-product-image">
                        <img src="{{ asset($merch->cover_image) }}" alt="{{ $merch->title }}" class="product-img">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="product-info-section">
                    <h2 class="product-title">{{ $merch->title }}</h2>
                    
                    <div class="product-price">
                        <span class="price-amount">₦{{ number_format($merch->price, 0) }}</span>
                    </div>

                    @if($merch->size || $merch->color)
                    <div class="product-specs">
                        @if($merch->size)
                        <div class="spec-item">
                            <i class="fas fa-ruler-combined"></i>
                            <span><strong>Size:</strong> {{ $merch->size }}</span>
                        </div>
                        @endif
                        @if($merch->color)
                        <div class="spec-item">
                            <i class="fas fa-palette"></i>
                            <span><strong>Color:</strong> {{ $merch->color }}</span>
                        </div>
                        @endif
                    </div>
                    @endif

                    <div class="product-description">
                        <h3>Description</h3>
                        <p>{{ $merch->description }}</p>
                    </div>

                    @if($merch->features)
                    <div class="product-features">
                        <h3>Features</h3>
                        <ul class="features-list">
                            @foreach(explode(',', $merch->features) as $feature)
                            <li><i class="fas fa-check-circle"></i> {{ trim($feature) }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Order Buttons -->
                    <div class="product-actions">
                        <a href="https://wa.me/2347033144337?text=Hello, I would like to order {{ $merch->title }} (₦{{ number_format($merch->price, 0) }})" 
                           target="_blank" 
                           class="btn-order whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            Order via WhatsApp
                        </a>
                        <a href="tel:+2347033144337" class="btn-order phone">
                            <i class="fas fa-phone"></i>
                            Call to Order
                        </a>
                    </div>

                    <div class="product-note">
                        <i class="fas fa-info-circle"></i>
                        <p>Contact us via WhatsApp or phone to place your order. We'll confirm availability and arrange delivery or pickup.</p>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedMerch->count() > 0)
            <div class="related-products-section">
                <h3 class="section-subtitle">You May Also Like</h3>
                <div class="related-products-grid">
                    @foreach($relatedMerch as $related)
                    <div class="related-product-card">
                        <a href="{{ route('merch.detail', ['id' => $related->id]) }}">
                            <div class="related-product-image">
                                <img src="{{ asset($related->cover_image) }}" alt="{{ $related->title }}">
                                @if($related->is_new)
                                <span class="product-badge">NEW</span>
                                @endif
                            </div>
                            <div class="related-product-info">
                                <h4>{{ $related->title }}</h4>
                                <p class="related-price">₦{{ number_format($related->price, 0) }}</p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <div class="relative w-full">
                            <div class="flex w-full gap-2">
                                <img src="{{ asset('images/mainlogo.jpeg') }}" alt="St Andrew Catholic Church" class="footer-logo-img"> 
                                <h4 class="block">St Andrew Catholic Church</h4>
                            </div>
                            <div class="absolute top-8 left-14">
                                <p>The Family of Christ in Orozo</p>
                                <div class="social-links" style="margin-top:20px;">
                                    <a href="https://Facebook.com/standreworozo" target="_blank" class="social-link"><i class="fab fa-facebook"></i></a>
                                    <a href="https://www.instagram.com/standreworozo" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Office Hours</h4>
                    <div class="mass-times">
                        <p><strong>Tuesdays:</strong> 9:00 AM to 12:00 NOON</p>
                        <p><strong>Wednesdays:</strong> 9:00 AM to 12:00 NOON</p>
                        <p><strong>Thursdays:</strong> 9:00 AM to 12:00 NOON</p>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Mass Times</h4>
                    <div class="mass-times">
                        <p><strong>Sunday:</strong> 6:30 AM, 9:00 AM</p>
                        <p><strong>Monday:</strong> 6:00 PM</p>
                        <p><strong>Tuesday:</strong> 6:00 AM</p>
                        <p><strong>Wednesday:</strong> 6:00 AM</p>
                        <p><strong>Thursday:</strong> 6:00 PM</p>
                        <p><strong>Friday:</strong> 6:00 PM</p>
                        <p><strong>Saturday:</strong> 6:30 AM</p>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Contact</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> VHWF+R5G, Nyanya‑Karshi Road<br>900107, Orozo, Abuja (FCT)</p>
                        <a href="tel:+2347033144337"><i class="fas fa-phone"></i> +234 703 314 4337</a>
                        <a href="tel:+2348065689222"><i class="fas fa-phone"></i> +234 806 568 9222</a>
                        <a href="mailto:standreworozo@gmail.com"><i class="fas fa-envelope"></i> standreworozo@gmail.com</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 St Andrew Catholic Church, Orozo Abuja. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/simple-script.js') }}"></script>
</body>
</html>
