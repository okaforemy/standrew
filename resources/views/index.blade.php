<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>St Andrew Catholic Church, Orozo Abuja | The Family of Christ</title>
    <meta name="description" content="Welcome to St Andrew Catholic Church in Orozo, Abuja. Find Mass times, sacraments, ministries, and ways to give.">

    <link rel="icon" type="image/jpeg" href="{{asset('images/mainlogo.jpeg')}}">
    <link rel="stylesheet" href="{{asset('css/simple-styles.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}">
            <div class="nav-logo">
                <img src="{{asset('images/mainlogo.jpeg')}}" alt="St Andrew Catholic Church" class="nav-logo-img">
                <span>St Andrew</span>
               
            </div>
             </a>
            <div class="nav-menu" id="nav-menu">
                <a href="#home" class="nav-link">Home</a>
                <a href="/about" class="nav-link">About Us</a>
                <a href="#homilies-section" class="nav-link">Homilies</a>
                <a href="#merch" class="nav-link">Merch</a>
                <a href="{{ route('appointment.form') }}" class="nav-link">Book Appointment</a>
                <a href="#support" class="nav-link">Support Us</a>
                <a href="#contact" class="nav-link">Contact Us</a>
            </div>
            <div class="nav-toggle" id="nav-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-slider">
            <div class="hero-slide active">
                <img src="{{asset('images/WhatsApp Image 2025-10-09 at 3.07.40 PM.jpeg')}}" alt="St Andrew Catholic Church Community">
                <div class="slide-overlay"></div>
            </div>
            <div class="hero-slide">
                <img src="{{asset('images/20230324_125416.jpg')}}" alt="St Andrew Catholic Church Interior">
                <div class="slide-overlay"></div>
            </div>
            <div class="hero-slide">
                <img src="{{asset('images/WhatsApp Image 2025-10-08 at 9.46.25 PM.jpeg')}}" alt="St Andrew Catholic Church Exterior">
                <div class="slide-overlay"></div>
            </div>
            
            <div class="hero-slide">
                <img src="{{asset('images/20230324_125510.jpg')}}" alt="St Andrew Catholic Church Worship">
                <div class="slide-overlay"></div>
            </div>
        </div>

        <div class="slider-controls">
            <button class="slider-btn prev" id="prevSlide">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="slider-btn next" id="nextSlide">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="slider-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
            <span class="dot" data-slide="3"></span>
        </div>

        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-logo-badge">
                    <img src="{{asset('images/mainlogo.jpeg')}}" alt="St Andrew Catholic Church" class="hero-logo">
                </div>

                <div class="hero-text">
                    <h1 class="hero-title">
                        <span class="title-line">St Andrew</span>
                        <span class="title-line accent">Catholic Church</span>
                    </h1>
                    <p class="hero-subtitle">The Family of Christ in Orozo</p>
                    <p class="hero-description">Join our welcoming community for worship, fellowship, and service in the heart of Orozo, Abuja</p>
                </div>

                <div class="hero-info">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>Mass Schedule</h3>
                            <p>Sun. 6:30 & 9:00 AM</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-text">
                            <h3>Location</h3>
                            <p>Orozo, Abuja FCT</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="info-text">
                            <h3>Community</h3>
                            <p>1500+ Parishioners</p>
                        </div>
                    </div>
                </div>

                <!-- <div class="hero-actions">
                    <a href="#contact" class="btn-hero primary">
                        <i class="fas fa-church"></i>
                        <span>Plan Your Visit</span>
                    </a>
                    <a href="#about" class="btn-hero secondary">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Mass Schedule</span>
                    </a>
                    <a href="#support" class="btn-hero accent">
                        <i class="fas fa-heart"></i>
                        <span>Support Us</span>
                    </a>
                </div> -->
            </div>
        </div>
    </section>

    <!-- About & Worship Section -->
    <section class="about-worship" id="about">
        <div class="container">
            <h2 class="section-title">About Our Community</h2>

            <!-- Parish Story -->
            <div class="story-content">
                <div class="story-text">
                    <h3>Welcome to St Andrew Catholic Church</h3>
                    <p>We are the Family of Christ in Orozo, serving our community with faith, hope, and love. Our parish welcomes everyone to join us in worship, fellowship, and service.</p>
                     <a href="{{ route('about') }}" class="btn btn-primary">About Us</a>
                    <!-- <div class="mission-vision">
                        <div class="mission">
                            <h4>Our Mission</h4>
                            <p>To love God and serve our neighbors through the Word and Eucharist.</p>
                        </div>
                        <div class="vision">
                            <h4>Our Vision</h4>
                            <p>A welcoming parish where everyone encounters Jesus and grows in faith.</p>
                        </div>
                    </div> -->
                </div>
                <div class="story-image">
                    <img src="{{asset('images/st.andrewcloud.jpg')}}" alt="St Andrew Catholic Church" class="story-img">
                </div>
            </div>

            <!-- Homilies Section -->
            <div class="homilies-section" id="homilies-section">
                <div class="homilies-header">
                    <h3>Sunday Homilies</h3>
                    <p class="homilies-subtitle">Weekly reflections on the Sunday Gospel readings</p>
                </div>
                
                <div class="homilies-grid">
                    @foreach ($homilies as $homily)
            
                    <div class="homily-card">
                        <div class="homily-image">
                            <img src="{{asset($homily->cover_image)}}" alt="The Power of Faith" class="homily-img">
                            <!-- <div class="homily-overlay">
                                <span class="homily-badge new">Latest</span>
                            </div> -->
                        </div>
                        <div class="homily-content">
                            <div class="homily-liturgical">
                                <span class="liturgical-season">{{ $homily->season }}</span>
                                <!-- <span class="liturgical-week">{{ $homily->week }}</span> -->
                            </div>
                            <h4 class="homily-title">{{ $homily->title }}</h4>
                            <div class="homily-meta">
                                <span class="homily-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ $homily->date->format('F j, Y') }}
                                </span>
                                <!-- <span class="homily-author">
                                    <i class="fas fa-user-tie"></i>
                                    Rev. Fr. Ben
                                </span> -->
                            </div>
                            <div class="scripture-reference">
                                <i class="fas fa-bible"></i>
                                <span>{{ $homily->reading }}</span>
                            </div>
                            <p class="homily-excerpt">{{ strip_tags(Str::limit($homily->content, 300)) }}</p>
                            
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
                
                <div class="homilies-view-all">
                    <a href="{{ route('homilies.archive') }}" class="btn btn-primary homilies-btn">
                        <i class="fas fa-book"></i> View Homily Archive
                    </a>
                </div>
            </div>

            <div class="ministries-section">
                <h3 class="ministries-title">Parish Ministries</h3>
                <div class="ministries-grid">
                    <div class="ministry-card">
                        <div class="ministry-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <h4>Choir</h4>
                        <p class="italic ministry-text">They uphold the noble tradition of sacred music, lifting the hearts of the faithful toward God.</p>
                        <p class="mt-4" >Weekly rehearsal: Tue, Thur, Sat. 7:00 PM</p>
                    </div>
                    <div class="ministry-card">
                        <div class="ministry-icon">
                            <i class="fas fa-pray"></i>
                        </div>
                        <h4>Altar Servers</h4>
                        <p class="italic ministry-text">They assist at the sacred liturgy, standing near the altar where heaven touches earth.</p>
                        <p>Meetings: Fridays & Saturdays 4:00 PM</p>
                    </div>
                    <div class="ministry-card">
                        <div class="ministry-icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <h4>Lectors</h4>
                        <p class="italic ministry-text">They proclaim the Word of God, illuminating the hearts of the faithful with divine truth.</p>
                        <p>Weekly practice: Saturdays 5:00 PM</p>
                    </div>
                    <div class="ministry-card">
                        <div class="ministry-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h4>Church Wardens</h4>
                        <p class="italic ministry-text">They serve the parish community with dedication and care, ensuring the smooth operation of church activities.</p>
                        <p>Weekly practice: Saturdays 5:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- Leadership -->
            <div class="leadership-section">
                <h3>Pastoral Team</h3>
                <div class="leadership-grid">
                    <div class="leader-card">
                        <div style="height: 300px;">
                            <img src="{{asset('images/most-rev-dr-ignatius-kaigama.jpg')}}" alt="" class="cover-image">
                        </div>
                        <div class="leader-info">
                            <h4>His Grace, Most Rev. Ignatius Ayau Kaigama</h4>
                            <p class="leader-title">Local Ordinary</p>
                        </div>
                    </div>
                    <div class="leader-card">
                        <div style="height: 300px;">
                            <img src="{{asset('images/umorem.jpg')}}" alt="" class="cover-image">
                        </div>
                        <div class="leader-info">
                            <h4>His Lordship, Most Rev. Anselm Umorem (MSP)</h4>
                            <p class="leader-title">Auxiliary Bishop</p>
                        </div>
                    </div>
                    <div class="leader-card">
                         <div style="height: 300px;">
                            <img src="{{asset('images/fr.ben.webp')}}" alt="" class="cover-image">
                        </div>
                        <div class="leader-info">
                            <h4>Rev. Fr. Ben Onyemechalu</h4>
                            <p class="leader-title">Parish Priest</p>
                        </div>
                    </div>
                    <div class="leader-card">
                       <div style="height: 300px;">
                            <img src="{{asset('images/revfruche.jpg')}}" alt="" class="cover-image">
                        </div>
                        <div class="leader-info">
                            <h4>Rev. Fr. Uche Secundus Ogu</h4>
                            <p class="leader-title">Associate Parish Priest</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mass Schedule -->
            <div class="mass-schedule-section" id="mass-schedule">
                <h3>Mass Schedule</h3>
                <p class="schedule-subtitle">Join us for worship and fellowship</p>
                <div class="schedule-grid">
                    <div class="schedule-card sunday-card">
                        <div class="schedule-header">
                            <i class="fas fa-sun"></i>
                            <h4>Sundays</h4>
                        </div>
                        <div class="schedule-content">
                            <div class="schedule-item">
                                <span class="schedule-label">First Mass</span>
                                <span class="schedule-time">6:30 AM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Second Mass</span>
                                <span class="schedule-time">9:00 AM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">FSTC</span>
                                <span class="schedule-time">7:00 AM</span>
                            </div>
                        </div>
                    </div>

                    <div class="schedule-card weekday-card">
                        <div class="schedule-header">
                            <i class="fas fa-calendar-week"></i>
                            <h4>Weekdays</h4>
                        </div>
                        <div class="schedule-content">
                            <div class="schedule-item">
                                <span class="schedule-label">Monday</span>
                                <span class="schedule-time">6:00 PM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Tuesday</span>
                                <span class="schedule-time">6:00 AM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Wednesday</span>
                                <span class="schedule-time">6:00 AM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Thursday</span>
                                <span class="schedule-time">6:00 PM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Friday</span>
                                <span class="schedule-time">6:00 PM</span>
                            </div>
                            <div class="schedule-item">
                                <span class="schedule-label">Saturday</span>
                                <span class="schedule-time">6:30 AM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sacraments -->
            <div class="sacraments-section">
                <h3 class="ministries-title">Sacraments</h3>
                <div class="sacraments-grid">
                    <div class="sacrament-card">
                        <i class="fas fa-cross"></i>
                        <h4>Baptism</h4>
                        <p>Second Saturdays of every month during the 6:30 AM Mass</p>
                    </div>
                    <div class="sacrament-card">
                        <i class="fas fa-heart"></i>
                        <h4>Marriage</h4>
                        <p>Saturdays and Sundays, 4:00 PM</p>
                    </div>
                    <div class="sacrament-card">
                        <i class="fas fa-praying-hands"></i>
                        <h4>Confession</h4>
                        <p>Saturdays after morning Mass</p>
                    </div>
                </div>
            </div>

            <!-- Ministries -->
            
        </div>
    </section>

    <!-- Events Section -->
    <section class="events-section" id="events">
        <div class="container">
            <div class="events-header">
                <h2 class="section-title">Upcoming Events</h2>
                <p class="events-subtitle">Join us in celebrating faith, fellowship, and community</p>
            </div>

            <div class="events-grid">
                <!-- Featured Event -->
                 @if($event1)
                <div class="event-card featured">
                    <div class="event-image">
                        <img src="{{asset($event1->cover_image)}}" alt="Christmas Celebration" class="event-img">
                        <div class="event-badge featured-badge">Featured</div>
                    </div>
                    <div class="event-content">
                        <div class="event-date">
                            <div class="date-box">
                                <span class="date-day">{{ $event1->event_date->format('d') }}</span>
                                <span class="date-month">{{ $event1->event_date->format('M') }}</span>
                            </div>
                            <div class="event-time">
                                <i class="fas fa-clock"></i>
                                <span>{{ $event1->event_time }}</span>
                            </div>
                        </div>
                        <h3 class="event-title">{{ $event1->title }}</h3>
                        <p class="event-description">{{ $event1->description }}</p>
                        <div class="event-footer">
                            <div class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $event1->location }}</span>
                            </div>
                            <a href="#contact" class="btn-event">Contact Us</a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Regular Events -->
                 @if($event2)
                <div class="event-card">
                    <div class="event-image">
                        <img src="{{asset($event2->cover_image)}}" alt="Youth Ministry Meeting" class="event-img">
                        <!-- <div class="event-badge">This Week</div> -->
                    </div>
                    <div class="event-content">
                        <div class="event-date">
                            <div class="date-box">
                                <span class="date-day">{{ $event2->event_date->format('d') }}</span>
                                <span class="date-month">{{ $event2->event_date->format('M') }}</span>
                            </div>
                            <div class="event-time">
                                <i class="fas fa-clock"></i>
                                <span>{{ $event2->event_time }}</span>
                            </div>
                        </div>
                        <h3 class="event-title">{{ $event2->title }}</h3>
                        <p class="event-description">{{ $event2->description }}</p>
                        <div class="event-footer">
                            <div class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $event2->location }}</span>
                            </div>
                            <a href="#contact" class="btn-event">Contact Us</a>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="events-cta">
                <p>For more events, subscribe</p>
                <div class="flex w-full items-center justify-center gap-2">
                   <form action="{{ route('dashboard.listEventSubscribe') }}" method="POST">
                    @if(session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @csrf
                     <input type="email" name="email" required style="padding: 23px;" placeholder="standrew@example.com" id="" class="bg-white text-black border h-10 border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button class="btn  ml-2">
                        <i class="fas fa-envelope"></i> Subscribe
                    </button>
                   </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Merch Section -->
    <section class="merch-section" id="merch">
        <div class="container">
            <h2 class="section-title">St. Andrew Merch</h2>
            <p class="merch-subtitle">Discover our collection of faith-inspired items and support our parish</p>

            <div class="merch-grid">
                @foreach($merch as $item)
                <div class="merch-card">
                    <a href="{{ route('merch.detail', ['id' => $item->id]) }}">
                        <div class="merch-image-wrapper">
                            <img src="{{asset($item->cover_image)}}" alt="{{ $item->title }}" class="merch-img cursor-pointer">
                            @if($item->is_new)
                            <span class="merch-badge bg-green-500 text-white px-2 py-1 rounded text-sm">New</span>
                            @endif
                        </div>
                        <div class="merch-content">
                            <h4 class="merch-name">{{ $item->title }}</h4>
                            <p class="merch-description">{{ Str::limit($item->description, 60) }}</p>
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

            <div class="merch-actions">
                <a href="{{ route('merch.store') }}" class="btn btn-primary merch-btn">
                    <i class="fas fa-store"></i> Browse All Items
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <!-- <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title contact-title">Contact Us</h2>


            <div class="location-section">
                <div class="location-content">
                    <div class="location-info">
                        <h3>Our Location</h3>
                        <div class="address-block">
                            <p class="address">
                                VHWF+R5G, Nyanya‑Karshi Road<br>
                                900107, Orozo, Abuja (FCT)<br>
                                Nigeria
                            </p>
                        </div>

                        <div class="contact-details">
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <span>+234 086 568 922</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <span>standreworozo@gmail.com</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <span>Office: Tuesdays, Wednesdays, Thursdays (9:00 AM - 12:00 PM)</span>
                            </div>
                        </div>

                        <div class="direction-buttons">
                            <a href="https://maps.google.com/?q=VHWF+R5G" target="_blank" class="btn btn-primary">
                                <i class="fas fa-directions"></i> Get Directions
                            </a>
                        </div>
                    </div>
                    <div class="location-image">
                        <img src="20230324_130123_HDR.jpg" alt="Church Location" class="location-img">
                    </div>
                </div>
            </div>

        </div>
    </section> -->

    <!-- Support Us Section -->
    <section class="support-section" id="support">
        <div class="container">
            <h2 class="section-title support-title">Support Our Mission</h2>
            <p style="text-align: center; font-size: 1.1rem; color: var(--text-light); max-width: 700px; margin: 0 auto 50px;">Your generous giving helps us serve God and our community through worship, education, and outreach. Every gift makes a meaningful difference in spreading the Gospel. To support us, kindly make a transfer through any of the account details below.</p>

            <div class="giving-section">
                <div class="giving-content-wrapper">
                    <div class="giving-content text-center">
                        <div class="giving-text w-full">
                            <div class="giving-methods">
                                <div class="method-card">
                                   <div class="flex items-center gap-4">
                                         <div class="method-icon pr-4">
                                            <i class="fas fa-university"></i>
                                        </div>
                                        <h4 class=" items-center align-middle">Bank Transfer</h4>
                                    </div>
                                    <div class="bank-info">
                                        <p><strong>Account Name:</strong> St Andrew Catholic Church Orozo</p>
                                        <p><strong>Account Number:</strong> 1015939066</p>
                                        <p><strong>Bank:</strong> Zenith Bank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="giving-content text-center">
                        <div class="giving-text w-full">
                            <div class="giving-methods">
                                <div class="method-card">
                                   <div class="flex items-center gap-4">
                                         <div class="method-icon pr-4">
                                            <i class="fas fa-university"></i>
                                        </div>
                                        <h4 class=" items-center align-middle">Bank Transfer (USD)</h4>
                                    </div>
                                    <div class="bank-info">
                                        <p><strong>Account Name:</strong> St Andrew Catholic Church Orozo</p>
                                        <p><strong>Account Number:</strong> 0217706761</p>
                                        <p><strong>Bank:</strong> Union Bank</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



    <!-- Contact Form Section -->
    <!-- <section class="contact-form-wrapper"> -->
        <!-- <section class="contact-section" id="contact"></section> -->
        <div class="container" id="contact">
            <div class="contact-form-section">
                <!-- <h3>Contact Us</h3> -->
                 <h2 class="section-title contact-title">Contact Us</h2>

                @if(session('success'))
                    <div class="alert alert-success mb-4" style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-4" style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="contact-form" id="contact-form" method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
<!-- 
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject" name="subject">
                            <option value="">Select a topic</option>
                            <option value="general">General Inquiry</option>
                            <option value="sacraments">Sacraments</option>
                            <option value="ministries">Ministries</option>
                            <option value="pastoral">Pastoral Care</option>
                        </select>
                    </div> -->

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Please share your question or how we can help you..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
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
                                <img src="{{asset('images/mainlogo.jpeg')}}" alt="St Andrew Catholic Church" class="footer-logo-img"> 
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
                    <div class="mt-4 w-full">
                        <a href="#about" class="underline text-white hover:text-[#8B4513]">
                            Book an Appointment
                        </a>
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

    <script src="{{asset('js/simple-script.js')}}"></script>
    <script src="{{asset('js/site-data-integration.js')}}"></script>
</body>
</html>