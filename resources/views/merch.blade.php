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

  @include('Layout.footer')
</body>
</html>
