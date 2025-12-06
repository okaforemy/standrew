<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isForPriest ? 'New Appointment Request' : 'New Appointment Booking' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .content {
            padding: 30px 20px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #333333;
        }
        .info-section {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-item {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        .info-item:last-child {
            margin-bottom: 0;
        }
        .info-label {
            font-weight: bold;
            color: #667eea;
            min-width: 120px;
            margin-right: 10px;
        }
        .info-value {
            color: #333333;
            flex: 1;
        }
        .description-section {
            background-color: #f8f9fa;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
            border: 1px solid #e9ecef;
        }
        .description-title {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .description-content {
            color: #333333;
            white-space: pre-wrap;
            line-height: 1.8;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
        }
        .icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 8px;
            vertical-align: middle;
        }
        .calendar-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
            transition: transform 0.2s;
        }
        .calendar-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    @php
    // Generate calendar event data
    $dateTime = \Carbon\Carbon::parse($appointmentData['date'] . ' ' . $appointmentData['time']);
    $startDateTime = $dateTime->format('Ymd\THis');
    $endDateTime = $dateTime->addHour()->format('Ymd\THis');
    
    // Create calendar event description
    $eventTitle = urlencode('Appointment with ' . ($isForPriest ? $appointmentData['name'] : $appointmentData['priest']));
    $eventDescription = urlencode(
        ($isForPriest ? 'Appointment with: ' . $appointmentData['name'] : 'Priest: ' . $appointmentData['priest']) . 
        "\nPhone: " . $appointmentData['phone'] . 
        "\nEmail: " . $appointmentData['user_email'] .
        (!empty($appointmentData['description']) ? "\n\nDescription: " . $appointmentData['description'] : '')
    );
    $eventLocation = urlencode('St. Andrew Catholic Church');
    
    // Google Calendar URL
    $googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$eventTitle}&dates={$startDateTime}Z/{$endDateTime}Z&details={$eventDescription}&location={$eventLocation}";
    
    // Outlook Calendar URL
    $outlookCalendarUrl = "https://outlook.live.com/calendar/0/deeplink/compose?subject={$eventTitle}&startdt={$startDateTime}&enddt={$endDateTime}&body={$eventDescription}&location={$eventLocation}";
    @endphp
    
    <div class="email-container">
        <div class="header">
            <h1>{{ $isForPriest ? '📅 New Appointment Request' : '📅 New Appointment Booking' }}</h1>
        </div>
        
        <div class="content">
            <p class="greeting">
                @if($isForPriest)
                    Hello,<br>
                    You have received a new appointment request.
                @else
                    Hello Admin,<br>
                    A new appointment has been booked.
                @endif
            </p>

            <div class="info-section">
                <div class="info-item">
                    <span class="info-label">{{ $isForPriest ? 'Requester' : 'Name' }}:</span>
                    <span class="info-value">{{ $appointmentData['name'] }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value">
                        <a href="mailto:{{ $appointmentData['user_email'] }}" style="color: #667eea; text-decoration: none;">
                            {{ $appointmentData['user_email'] }}
                        </a>
                    </span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $appointmentData['phone'] }}</span>
                </div>

                @if(!$isForPriest)
                <div class="info-item">
                    <span class="info-label">Priest:</span>
                    <span class="info-value">{{ $appointmentData['priest'] }}</span>
                </div>
                @endif
                
                <div class="info-item">
                    <span class="info-label">Date:</span>
                    <span class="info-value">{{ $appointmentData['date'] }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Time:</span>
                    <span class="info-value">{{ $appointmentData['time'] }}</span>
                </div>
            </div>

            @if(!empty($appointmentData['description']))
            <div class="description-section">
                <div class="description-title">📝 Description:</div>
                <div class="description-content">{{ $appointmentData['description'] }}</div>
            </div>
            @endif

            <!-- Add to Calendar Buttons -->
            <div class="button-container">
                <a href="{{ $googleCalendarUrl }}" class="calendar-button" target="_blank" style="color: #ffffff; text-decoration: none;">
                    📅 Add to Google Calendar
                </a>
            </div>
            
            <div class="button-container">
                <a href="{{ $outlookCalendarUrl }}" class="calendar-button" target="_blank" style="color: #ffffff; text-decoration: none;">
                    📅 Add to Outlook Calendar
                </a>
            </div>

            <p style="color: #6c757d; font-size: 14px; margin-top: 30px;">
                @if($isForPriest)
                    Please review this appointment request and respond accordingly.
                @else
                    This is an automated notification from your appointment booking system.
                @endif
            </p>
        </div>
        
        <div class="footer">
            <p><strong>St. Andrew Catholic Church</strong></p>
            <p>© {{ date('Y') }} All rights reserved.</p>
        </div>
    </div>
</body>
</html>
