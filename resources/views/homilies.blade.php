<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homily Archive - St Andrew Catholic Church, Orozo Abuja</title>
    <meta name="description" content="Browse our collection of Sunday homilies and reflections on the Gospel readings">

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
                <a href="{{ route('homilies.archive') }}" class="nav-link active">Homilies</a>
                <a href="{{ route('home') }}#merch" class="nav-link">Merch</a>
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
        <img src="{{ asset('images/homily.jpg') }}" alt="Homilies" class="page-header-img">
        <div class="page-header-content">
            <h1 class="page-header-title">Sunday Homilies</h1>
            <p class="page-header-subtitle">Weekly reflections on the Gospel readings</p>
        </div>
    </section>

    <!-- Homilies Archive Section -->
    <section class="homilies-archive-section">
        <div class="container">
            @if($homilies->isEmpty())
                <div class="no-homilies">
                    <i class="fas fa-book-open"></i>
                    <p>No homilies available at the moment. Please check back soon!</p>
                </div>
            @else
                <div class="homilies-grid">
                    @foreach($homilies as $homily)
                    <div class="homily-card">
                        <div class="homily-image">
                            <img src="{{ asset($homily->cover_image) }}" alt="{{ $homily->title }}" class="homily-img">
                            <div class="homily-overlay"></div>
                        </div>
                        <div class="homily-content">
                            <div class="homily-liturgical">
                                @if($homily->season)
                                <span class="liturgical-season">{{ $homily->season }}</span>
                                @endif
                            </div>
                            <h4 class="homily-title">{{ $homily->title }}</h4>
                            <div class="homily-meta">
                                <span class="homily-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ $homily->date->format('F j, Y') }}
                                </span>
                                @if($homily->preacher)
                                <span class="homily-author">
                                    <i class="fas fa-user-tie"></i>
                                    {{ $homily->preacher }}
                                </span>
                                @endif
                            </div>
                            <div class="scripture-reference">
                                <i class="fas fa-bible"></i>
                                <span>{{ $homily->reading }}</span>
                            </div>
                            <p class="homily-excerpt">{{ strip_tags(Str::limit($homily->content, 200)) }}</p>
                            <div class="homily-footer">
                                <a href="{{ route('homily', ['id' => $homily->id]) }}" class="btn-homily">
                                    <i class="fas fa-book-reader"></i>
                                    Read Full Homily
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($homilies->hasPages())
                <div class="pagination-wrapper">
                    {{ $homilies->links() }}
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
