<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment - St Andrew Catholic Church</title>
    <meta name="description" content="Schedule an appointment with our parish priests">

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
            <div class="nav-logo">
                <img src="{{asset('images/mainlogo.jpeg')}}" alt="St Andrew Catholic Church" class="nav-logo-img">
                <span>St Andrew</span>
            </div>
            <div class="nav-menu" id="nav-menu">
                <a href="{{ route('home') }}" class="nav-link">Home</a>
                <a href="{{ route('about') }}" class="nav-link">About Us</a>
                <a href="{{ route('home') }}#homilies-section" class="nav-link">Homilies</a>
                <a href="{{ route('home') }}#merch" class="nav-link">Merch</a>
                <a href="{{ route('appointment.form') }}" class="nav-link active">Book Appointment</a>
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
        <img src="{{asset('images/st.andrewcloud.jpg')}}" alt="Book Appointment" class="page-header-img">
        <div class="page-header-content">
            <h1 class="page-header-title">Book an Appointment</h1>
            <p class="page-header-subtitle">Schedule a meeting with our parish priests</p>
        </div>
    </section>

    <!-- Appointment Booking Section -->
    <section class="appointment-booking-section">
        <div class="container">
            <div class="appointment-wrapper">
                <div class="appointment-info">
                    <h2>Schedule Your Visit</h2>
                    <p>We're here to serve you. Please book an appointment for:</p>
                    <ul class="appointment-services">
                        <li><i class="fas fa-check-circle"></i> Sacramental guidance</li>
                        <li><i class="fas fa-check-circle"></i> Spiritual counseling</li>
                        <li><i class="fas fa-check-circle"></i> Marriage preparation</li>
                        <li><i class="fas fa-check-circle"></i> Baptism planning</li>
                        <li><i class="fas fa-check-circle"></i> General pastoral care</li>
                    </ul>

                    <div class="office-hours-info">
                        <h3><i class="fas fa-clock"></i> Office Hours</h3>
                        <p><strong>Tuesday, Wednesday, Thursday</strong></p>
                        <p>9:00 AM - 12:00 PM</p>
                    </div>

                    <div class="contact-info-box">
                        <h3><i class="fas fa-phone"></i> Need Urgent Assistance?</h3>
                        <p>Call us directly:</p>
                        <a href="tel:+2347033144337" class="contact-link">+234 703 314 4337</a>
                        <a href="tel:+2348065689222" class="contact-link">+234 806 568 9222</a>
                    </div>
                </div>

                <div class="appointment-form-container">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('appointment.book') }}" method="POST" class="appointment-form">
                        @csrf
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="priest">Select Priest *</label>
                            <select id="priest" name="priest" required>
                                <option value="">Choose a priest</option>
                                <option value="Rev. Fr. Ben" {{ old('priest') == 'Rev. Fr. Ben' ? 'selected' : '' }}>Rev. Fr. Ben</option>
                                <option value="Rev. Fr. Uche" {{ old('priest') == 'Rev. Fr. Uche' ? 'selected' : '' }}>Rev. Fr. Uche</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="appointment_date">Preferred Date *</label>
                                <input type="date" id="appointment_date" name="appointment_date" 
                                       value="{{ old('appointment_date') }}" 
                                       min="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="appointment_time">Preferred Time *</label>
                                <select id="appointment_time" name="appointment_time" required>
                                    <option value="">Select time</option>
                                    @if($availableSettings->count() > 0)
                                        @foreach($availableSettings as $setting)
                                            @php
                                                $start = \Carbon\Carbon::parse($setting->start_time);
                                                $end = \Carbon\Carbon::parse($setting->end_time);
                                                $current = $start->copy();
                                            @endphp
                                            @while($current < $end)
                                                <option value="{{ $current->format('H:i') }}">
                                                    {{ $current->format('h:i A') }}
                                                </option>
                                                @php $current->addMinutes(30); @endphp
                                            @endwhile
                                        @endforeach
                                    @else
                                        <option value="09:00">9:00 AM</option>
                                        <option value="09:30">9:30 AM</option>
                                        <option value="10:00">10:00 AM</option>
                                        <option value="10:30">10:30 AM</option>
                                        <option value="11:00">11:00 AM</option>
                                        <option value="11:30">11:30 AM</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Purpose of Visit (Optional)</label>
                            <textarea id="description" name="description" rows="4" 
                                      placeholder="Please briefly describe the purpose of your visit...">{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-submit">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                    </form>
                </div>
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
</body>
</html>
