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
    
    <!-- Flatpickr CSS - Load ONCE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <style>
        /* Flatpickr custom styling - SINGLE INSTANCE */
        .flatpickr-day.available {
            background: #10b981 !important;
            color: white !important;
            border-color: #10b981 !important;
        }
        
        .flatpickr-day.available:hover {
            background: #059669 !important;
            border-color: #059669 !important;
        }
        
        .flatpickr-day.unavailable {
            background: #ef4444 !important;
            color: white !important;
            border-color: #ef4444 !important;
            cursor: not-allowed !important;
        }
        
        .flatpickr-day.unavailable:hover {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
        }
        
        .flatpickr-day.selected.available {
            background: #047857 !important;
            border-color: #047857 !important;
        }
        
        .flatpickr-calendar {
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .flatpickr-months .flatpickr-month {
            background: #667eea;
            color: white;
        }
        
        .flatpickr-months .flatpickr-prev-month:hover svg,
        .flatpickr-months .flatpickr-next-month:hover svg {
            fill: white;
        }
        
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            background: #667eea;
        }
        
        .flatpickr-current-month input.cur-year {
            color: white;
        }
        
        span.flatpickr-weekday {
            color: #667eea;
            font-weight: 600;
        }
    </style>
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
                                @foreach($priests as $priest)
                                    <option value="{{ $priest->id }}" 
                                            data-priest-id="{{ $priest->id }}"
                                            {{ old('priest') == $priest->id ? 'selected' : '' }}>
                                        {{ $priest->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="appointment_date">Preferred Date *</label>
                                <input type="text" id="appointment_date" name="appointment_date" 
                                       value="{{ old('appointment_date') }}" 
                                       placeholder="Select a priest first" 
                                       readonly required disabled>
                                <input type="hidden" id="appointment_date_hidden" name="appointment_date_hidden">
                                <div class="date-legend" style="margin-top: 10px; display: flex; gap: 15px; font-size: 13px;">
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <span style="display: inline-block; width: 10px; height: 10px; background: #10b981; border-radius: 50%;"></span>
                                        <span>Available</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <span style="display: inline-block; width: 10px; height: 10px; background: #ef4444; border-radius: 50%;"></span>
                                        <span>Unavailable</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="appointment_time">Preferred Time *</label>
                                <select id="appointment_time" name="appointment_time" required>
                                    <option value="">Select time</option>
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
                    <div class="mt-4 w-full">
                        <a href="{{ route('appointment.form') }}" class="underline text-white hover:text-[#8B4513]">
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
                <p>&copy; {{date('Y')}} St Andrew Catholic Church, Orozo Abuja. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- External Scripts -->
    <script src="{{asset('js/simple-script.js')}}"></script>
    <script src="{{asset('js/site-data-integration.js')}}"></script>
    
    <!-- Flatpickr JS - Load ONCE at the end -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Appointment Calendar Script - Wrapped in DOMContentLoaded -->
    <script>
        // Wait for DOM to be fully loaded before initializing
        document.addEventListener('DOMContentLoaded', function() {
            // All appointment settings grouped by priest
            const appointmentSettings = @json($appointmentSettings);

            const priestSelect = document.getElementById('priest');
            const dateInput = document.getElementById('appointment_date');
            const timeSelect = document.getElementById('appointment_time');
            
            let flatpickrInstance = null;
            let currentAvailableDates = [];
            
            // Initialize Flatpickr (disabled initially)
            flatpickrInstance = flatpickr(dateInput, {
                minDate: "today",
                dateFormat: "Y-m-d",
                allowInput: false,
                disableMobile: false,
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const date = dayElem.dateObj;
                    const dateString = fp.formatDate(date, "Y-m-d");
                    
                    // Check if date is in the available dates list
                    if (currentAvailableDates.includes(dateString)) {
                        dayElem.classList.add('available');
                    } else {
                        dayElem.classList.add('unavailable');
                    }
                },
                onChange: function(selectedDates, dateStr, instance) {
                    // Validate selection
                    if (dateStr && !currentAvailableDates.includes(dateStr)) {
                        alert('❌ This date is not available for appointments. Please select a date marked in green.');
                        instance.clear();
                    }
                },
                onOpen: function(selectedDates, dateStr, instance) {
                    if (currentAvailableDates.length === 0) {
                        alert('⚠️ This priest has no available dates. Please select another priest or contact the church office.');
                        instance.close();
                    }
                }
            });
            
            // When priest is selected, load their available dates
            priestSelect.addEventListener('change', function() {
                const selectedPriestId = this.value;
                
                if (!selectedPriestId) {
                    // Disable date field if no priest selected
                    dateInput.disabled = true;
                    dateInput.placeholder = 'Select a priest first';
                    flatpickrInstance.clear();
                    currentAvailableDates = [];
                    
                    // Clear time options
                    timeSelect.innerHTML = '<option value="">Select time</option>';
                    return;
                }
                
                // Get selected priest's appointment settings
                const priestSettings = appointmentSettings.filter(s => s.priest_id == selectedPriestId);
                
                // Extract all available dates for this priest
                currentAvailableDates = [];
                priestSettings.forEach(setting => {
                    if (setting.available_days) {
                        const dates = setting.available_days.split(',').map(d => d.trim());
                        currentAvailableDates.push(...dates);
                    }
                });
                
                // Remove duplicates
                currentAvailableDates = [...new Set(currentAvailableDates)];
                
                // Enable date field
                dateInput.disabled = false;
                dateInput.placeholder = 'Select a date';
                flatpickrInstance.clear();
                
                // Redraw calendar with new dates
                flatpickrInstance.redraw();
                
                // Update time options based on priest's settings
                updateTimeOptions(priestSettings);
            });
            
            function updateTimeOptions(priestSettings) {
                timeSelect.innerHTML = '<option value="">Select time</option>';
                
                const timeSlots = new Set();
                
                priestSettings.forEach(setting => {
                    if (setting.start_time && setting.end_time) {
                        // Parse time strings
                        const startTime = setting.start_time.includes('T') ? 
                            setting.start_time.split('T')[1].substring(0, 5) : 
                            setting.start_time.substring(0, 5);
                        const endTime = setting.end_time.includes('T') ? 
                            setting.end_time.split('T')[1].substring(0, 5) : 
                            setting.end_time.substring(0, 5);
                        
                        // Generate time slots (15-minute intervals)
                        let [startHour, startMin] = startTime.split(':').map(Number);
                        let [endHour, endMin] = endTime.split(':').map(Number);
                        
                        let currentHour = startHour;
                        let currentMin = startMin;
                        
                        while (currentHour < endHour || (currentHour === endHour && currentMin < endMin)) {
                            const timeValue = `${String(currentHour).padStart(2, '0')}:${String(currentMin).padStart(2, '0')}`;
                            const hour12 = currentHour % 12 || 12;
                            const ampm = currentHour < 12 ? 'AM' : 'PM';
                            const timeLabel = `${hour12}:${String(currentMin).padStart(2, '0')} ${ampm}`;
                            
                            timeSlots.add(JSON.stringify({value: timeValue, label: timeLabel}));
                            
                            // Add 15 minutes
                            currentMin += 15;
                            if (currentMin >= 60) {
                                currentMin = 0;
                                currentHour++;
                            }
                        }
                    }
                });
                
                // Add time options to select
                Array.from(timeSlots)
                    .map(s => JSON.parse(s))
                    .sort((a, b) => a.value.localeCompare(b.value))
                    .forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.value;
                        option.textContent = slot.label;
                        timeSelect.appendChild(option);
                    });
                
                if (timeSlots.size === 0) {
                    // Default times if no settings found
                    const defaultTimes = [
                        {value: '09:00', label: '9:00 AM'},
                        {value: '09:30', label: '9:30 AM'},
                        {value: '10:00', label: '10:00 AM'},
                        {value: '10:30', label: '10:30 AM'},
                        {value: '11:00', label: '11:00 AM'},
                        {value: '11:30', label: '11:30 AM'}
                    ];
                    defaultTimes.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.value;
                        option.textContent = slot.label;
                        timeSelect.appendChild(option);
                    });
                }
            }
        });
    </script>
</body>
</html>