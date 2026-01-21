<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homily;
use App\Models\Merch;
use App\Models\Events;
use App\Models\EventMails;
use App\Models\Contact;
use App\Models\Appointment;
use App\Models\AppointmentSettings;
use App\Mail\ContactFormMail;
use App\Mail\AppointmentNotification;
use Illuminate\Support\Facades\Mail;
use App\Models\User;    

class HomeController extends Controller
{
    public function index(){
        $homilies = Homily::orderBy('date', 'desc')->take(3)->get();
        $events = Events::orderBy('event_date', 'desc')->take(2)->get();
        $event1 = $events->first();
        $event2 = $events->skip(1)->first();
        $merch = Merch::orderBy('created_at', 'desc')->take(3)->get();
       
        return view('index', compact('homilies', 'event1', 'event2','merch'));
    }

    public function about(){
        return view('about');
    }

    public function homiliesArchive(){
        $homilies = Homily::orderBy('date', 'desc')->paginate(12);
        return view('homilies', compact('homilies'));
    }

    public function merchStore(){
        $merch = Merch::orderBy('created_at', 'desc')->paginate(12);
        return view('merch', compact('merch'));
    }

    public function homily($id){
        $homily = Homily::findOrFail($id);
        
        // Get recent homilies (exclude current one)
        $recentHomilies = Homily::where('id', '!=', $id)
            ->orderBy('date', 'desc')
            ->take(2)
            ->get();


        return view('homily', compact('homily', 'recentHomilies'));
    }

    public function merchDetail($id){
        $merch = Merch::findOrFail($id);
        
        // Get related merch items (exclude current one)
        $relatedMerch = Merch::where('id', '!=', $id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('merch-detail', compact('merch', 'relatedMerch'));
    }

    public function addEventMail(Request $request){
        $request->validate([
            'email' => 'required|email|max:255|unique:event_mails',
        ]);

       $ev = new EventMails();
       $ev->email = $request->email;
       $ev->save();

        return redirect()->back()->with('success', 'Email added to our mail list for event updates!');
    }

    public function sendContactEmail(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Save to database
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // Send email
        try {
            Mail::to('standreworozo@gmail.com')->send(new ContactFormMail([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
            ]));

            return redirect()->back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
        } catch (\Exception $e) {
            return redirect()->back()->with('success', 'Your message has been received. We will get back to you soon.');
        }
    }

    public function showAppointmentForm(){
        $priests = User::where('user_type', 'priest')->get();
        
        // Get all appointment settings with priest information
        $appointmentSettings = AppointmentSettings::with('user:id,name')
            ->get()
            ->map(function($setting) {
                return [
                    'priest_id' => $setting->user_id,
                    'priest_name' => $setting->user->name ?? 'Unknown',
                    'available_month' => $setting->available_month,
                    'available_days' => $setting->available_days,
                    'start_time' => $setting->start_time,
                    'end_time' => $setting->end_time,
                ];
            });
        
        return view('appointment', compact('appointmentSettings', 'priests'));
    }

    public function bookAppointment(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'priest' => 'required|string',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'description' => 'nullable|string|max:1000',
        ]);
        if (auth()->check()) {
            $user = auth()->user();

            $mailData = [
                'name' => $request->name,
                'phone' => $request->phone,
                'priest' => $request->priest,
                'date' => $request->appointment_date,
                'time' => $request->appointment_time,
                'description' => $request->description,
                'user_email' => $user->email ?? null,
            ];

            try {
                // Notify site admin
               // Mail::to('standreworozo@gmail.com')->send(new AppointmentNotification($mailData, false));

                // Notify selected priest if they exist and have an email
                $priestUser = User::find($request->priest);
                if ($priestUser && !empty($priestUser->email)) {
                    Mail::to($priestUser->email)->send(new AppointmentNotification($mailData, true));
                }
            } catch (\Exception $e) {
                // Do not block booking on mail failure; optionally log the exception
                \Log::error('Appointment mail error: '.$e->getMessage());
            }
        }
        
        // Create appointment
        $appointment = Appointment::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'priest' => $request->priest,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Your appointment has been booked successfully! We will contact you shortly to confirm.');
    }
}
