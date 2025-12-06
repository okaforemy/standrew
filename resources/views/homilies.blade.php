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

    @include('Layout.footer')
</body>
</html>
