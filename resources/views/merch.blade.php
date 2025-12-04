<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merch Store - St Andrew Catholic Church, Orozo Abuja</title>
    <meta name="description" content="Browse our collection of faith-inspired items and support our parish">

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
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                <a href="{{ route('about') }}" class="nav-link">About Us</a>
                <a href="{{ route('homilies.archive') }}" class="nav-link">Homilies</a>
                <a href="{{ route('merch.store') }}" class="nav-link active">Merch</a>
                <a href="{{ route('appointment.form') }}" class="nav-link">Book Appointment</a>
                <a href="{{ route('home') }}#support" class="nav-link">Support Us</a>
                <a href="{{ route('home') }}#contact" class="nav-link">Contact Us</a>
            </div>
            <div class="nav-toggle" id="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-overlay"></div>
         <img src="{{ asset('/images/st.andrewcloud2.jpg') }}" alt="Merch Store" class="page-header-img">
        <div class="page-header-content">
            <h1 class="page-header-title">St. Andrew Merch</h1>
            <p class="page-header-subtitle">Discover our collection of faith-inspired items and support our parish</p>
        </div>
    </section>

    <!-- Merch Store Section -->
    <section class="merch-store-section">
        <div class="container">
            @if($merch->isEmpty())
                <div class="no-merch">
                    <i class="fas fa-shopping-bag"></i>
                    <p>No items available at the moment. Please check back soon!</p>
                </div>
            @else
                <div class="merch-grid">
                    @foreach($merch as $item)
                    <div class="merch-card">
                        <a href="{{ route('merch.detail', ['id' => $item->id]) }}">
                            <div class="merch-image-wrapper">
                                <img 
                                    src="{{ asset($item->cover_image) }}" 
                                    alt="{{ $item->title }}" 
                                    class="merch-img cursor-pointer"
                                />
                                @if($item->is_new)
                                <span class="merch-badge bg-green-500 text-white px-2 py-1 rounded text-sm">New</span>
                                @endif
                            </div>
                            <div class="merch-content">
                                <h4 class="merch-name">{{ $item->title }}</h4>
                                <p class="merch-description">{{ Str::limit($item->description, 60) }}</p>
                                
                                @if($item->size || $item->color)
                                <div class="merch-details">
                                    @if($item->size)
                                    <span class="detail-badge">
                                        <i class="fas fa-ruler"></i> {{ $item->size }}
                                    </span>
                                    @endif
                                    @if($item->color)
                                    <span class="detail-badge">
                                        <i class="fas fa-palette"></i> {{ $item->color }}
                                    </span>
                                    @endif
                                </div>
                                @endif

                                <div class="merch-footer">
                                    <span class="merch-price">₦{{ number_format($item->price, 0) }}</span>
                                    <button class="btn text-sm border merch-view-btn">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($merch->hasPages())
                <div class="pagination-wrapper">
                    {{ $merch->links() }}
                </div>
                @endif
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
                        <a href="mailto:standreworozo@gmail.com"><i class="fas fa-envelope"></i> standrewororozo@gmail.com</a>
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
