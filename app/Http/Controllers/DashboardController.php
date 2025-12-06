<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Image\Image;
use Spatie\Image\Enums\Fit;
use App\Models\Leadership;
use App\Models\Homily;
use App\Models\Events;
use App\Models\Merch;
use App\Models\Appointment;
use App\Models\AppointmentSettings;
use App\Models\User;

class DashboardController extends Controller
{

    public function index(){
        $stats = [
            'totalUsers' => User::count(),
            'totalAppointments' => Appointment::count(),
            'totalEvents' => Events::count(),
            'totalHomilies' => Homily::count(),
            'totalMerch' => Merch::count(),
            'totalLeadership' => Leadership::count(),
            'recentAppointments' => Appointment::latest()
                ->take(5)
                ->get()
                ->map(fn($appointment) => [
                    'id' => $appointment->id,
                    'name' => $appointment->name,
                    'appointment_date' => $appointment->appointment_date,
                    'priest' => $appointment->priest,
                ]),
            'upcomingEvents' => Events::where('event_date', '>=', now())
                ->orderBy('event_date', 'asc')
                ->take(5)
                ->get()
                ->map(fn($event) => [
                    'id' => $event->id,
                    'title' => $event->title,
                    'event_date' => $event->event_date,
                ]),
        ];

        return inertia('Dashboard', compact('stats'));
    }

    public function addLeadership(){
        return inertia('Dashboard/addLeadership');
    }

    public function leadership(){
        $leaderships = Leadership::all();
        return inertia('Dashboard/leadership', compact('leaderships'));
    }

    public function storeLeadership(Request $request){
        $validated = $request->validate([
            //'photo' => 'required',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $imageName = null;
        if ($request->hasFile('photo')) {

            $file = $request->file('photo');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/leadership');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Move original
            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            // Resize properly (center crop to 300x300)
            Image::load($imagePath)
                ->fit(Fit::Max, 1280, 1070)   // Best for equal size square
                ->save();

            // return redirect()->route('dashboard.leadership')
            //     ->with('success', 'Leadership member added successfully.');
        }

         // Save to database
            Leadership::create([
                'name' => $validated['name'],
                'position' => $validated['position'],
                'photo_path' => 'images/leadership/' . $imageName,
            ]);


        return redirect()->route('dashboard.leadership')->with('success', 'Leadership member added successfully.');
    }

    public function deleteLeadership($id){
        $leadership = Leadership::findOrFail($id);

        // Delete the photo file
        $photoPath = public_path($leadership->photo_path);
        if (file_exists($photoPath)) {
            unlink($photoPath);
        }

        // Delete the database record
        $leadership->delete();

        return redirect()->route('dashboard.leadership')
            ->with('success', 'Leadership member deleted successfully.');
    }

    public function editLeadership($id){
        $leadership = Leadership::findOrFail($id);
        return inertia('Dashboard/editLeadership', compact('leadership'));
    }

    public function updateLeadership(Request $request){
        $validated = $request->validate([
            //'photo' => 'required',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $leadership = Leadership::findOrFail($request->input('id'));

        if ($request->hasFile('photo')) {

            // Delete the old photo file
            $oldPhotoPath = public_path($leadership->photo_path);
            if (file_exists($oldPhotoPath)) {
                unlink($oldPhotoPath);
            }

            $file = $request->file('photo');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/leadership');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Move original
            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            // Resize properly (center crop to 300x300)
            Image::load($imagePath)
                ->fit(Fit::Max, 1280, 1070)   // Best for equal size square
                ->save();

            // Save to database
            // $leadership->update([
            //     'name' => $validated['name'],
            //     'position' => $validated['position'],
            //     'photo_path' => 'images/leadership/' . $imageName,
            // ]);

            $leadership->name = $validated['name'];
            $leadership->position = $validated['position'];
            $leadership->photo_path = 'images/leadership/' . $imageName;
                $leadership->save();

            return redirect()->route('dashboard.leadership')
                ->with('success', 'Leadership member added successfully.');
        }else{
            // Update without changing photo
            // $leadership->update([
            //     'name' => $validated['name'],
            //     'position' => $validated['position'],
            // ]);
            $leadership->name = $validated['name'];
            $leadership->position = $validated['position'];
                $leadership->save();
        }


        return redirect()->route('dashboard.leadership')->with('success', 'Leadership member added successfully.');
    }

    public function aboutSection(){
        return inertia('Dashboard/about');
    }

    // Homily Methods
    public function homilies(){
        $homilies = Homily::orderBy('date', 'desc')->get();
        return inertia('Dashboard/homilies', compact('homilies'));
    }

    public function addHomily(){
        return inertia('Dashboard/addHomily');
    }

    public function storeHomily(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'date' => 'required|date',
            'reading' => 'required|string|max:255',
            'season' => 'nullable|string|max:100',
            'preacher' => 'nullable|string|max:255',
        ]);

        $imageName = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/homilies');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Move original
            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            // Resize properly
            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();
        }

        // Save to database
        Homily::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'date' => $validated['date'],
            'reading' => $validated['reading'],
            'season' => $validated['season'],
            'preacher' => $validated['preacher'],
            'cover_image' => $imageName ? 'images/homilies/' . $imageName : null,
        ]);

        return redirect()->route('dashboard.homilies')->with('success', 'Homily added successfully.');
    }

    public function deleteHomily($id){
        $homily = Homily::findOrFail($id);

        // Delete the cover image file if it exists
        if ($homily->cover_image) {
            $imagePath = public_path($homily->cover_image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete the database record
        $homily->delete();

        return redirect()->route('dashboard.homilies')->with('success', 'Homily deleted successfully.');
    }

    public function editHomily($id){
        $homily = Homily::findOrFail($id);
        return inertia('Dashboard/editHomily', compact('homily'));
    }

    public function updateHomily(Request $request, $id){
        $homily = Homily::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'date' => 'required|date',
            'reading' => 'required|string|max:255',
            'season' => 'nullable|string|max:100',
            'preacher' => 'nullable|string|max:255',
        ]);

        // Handle cover image update
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($homily->cover_image) {
                $oldImagePath = public_path($homily->cover_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/homilies');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();

            $validated['cover_image'] = 'images/homilies/' . $imageName;
        }

        // Update the homily
        $homily->update($validated);

        return redirect()->route('dashboard.homilies')->with('success', 'Homily updated successfully.');
    }

    // Event Methods
    public function events(){
        $events = Events::orderBy('event_date', 'desc')->get();
        return inertia('Dashboard/events', compact('events'));
    }

    public function addEvent(){
        return inertia('Dashboard/addEvent');
    }

    public function storeEvent(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable',
        ]);

        $imageName = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/events');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Move original
            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            // Resize properly
            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();
        }

        // Save to database
        Events::create([
            'title' => $validated['title'],
            'event_date' => $validated['event_date'],
            'event_time' => $validated['event_time'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'cover_image' => $imageName ? 'images/events/' . $imageName : null,
        ]);

        return redirect()->route('dashboard.events')->with('success', 'Event added successfully.');
    }

    public function deleteEvent($id){
        $event = Events::findOrFail($id);

        // Delete the cover image file if it exists
        if ($event->cover_image) {
            $imagePath = public_path($event->cover_image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete the database record
        $event->delete();

        return redirect()->route('dashboard.events')->with('success', 'Event deleted successfully.');
    }

    public function editEvent($id){
        $event = Events::findOrFail($id);
        return inertia('Dashboard/editEvent', compact('event'));
    }

    public function updateEvent(Request $request, $id){
        $event = Events::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'event_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable',
        ]);

        // Handle cover image update
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($event->cover_image) {
                $oldImagePath = public_path($event->cover_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/events');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();

            $validated['cover_image'] = 'images/events/' . $imageName;
        }

        // Update the event
        $event->update($validated);

        return redirect()->route('dashboard.events')->with('success', 'Event updated successfully.');
    }

    // Merch Methods
    public function merch(){
        $merch = Merch::orderBy('created_at', 'desc')->get();
        return inertia('Dashboard/merch', compact('merch'));
    }

    public function addMerch(){
        return inertia('Dashboard/addMerch');
    }

    public function storeMerch(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'features' => 'nullable|string',
            'is_new' => 'boolean',
        ]);

        $imageName = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/merch');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Move original
            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            // Resize properly
            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();
        }

        // Save to database
        Merch::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'size' => $validated['size'],
            'color' => $validated['color'],
            'features' => $validated['features'],
            'is_new' => $request->has('is_new') ? $validated['is_new'] : false,
            'cover_image' => $imageName ? 'images/merch/' . $imageName : null,
        ]);

        return redirect()->route('dashboard.merch')->with('success', 'Merch item added successfully.');
    }

    public function deleteMerch($id){
        $merch = Merch::findOrFail($id);

        // Delete the cover image file if it exists
        if ($merch->cover_image) {
            $imagePath = public_path($merch->cover_image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete the database record
        $merch->delete();

        return redirect()->route('dashboard.merch')->with('success', 'Merch item deleted successfully.');
    }

    public function editMerch($id){
        $merch = Merch::findOrFail($id);
        return inertia('Dashboard/editMerch', compact('merch'));
    }

    public function updateMerch(Request $request, $id){
        $merch = Merch::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'features' => 'nullable|string',
            'is_new' => 'boolean',
        ]);

        // Handle cover image update
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($merch->cover_image) {
                $oldImagePath = public_path($merch->cover_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('cover_image');
            $imageName = time() . '_' . $file->getClientOriginalName();

            $directory = public_path('images/merch');

            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $file->move($directory, $imageName);

            $imagePath = $directory . '/' . $imageName;

            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();

            $validated['cover_image'] = 'images/merch/' . $imageName;
        }

        $validated['is_new'] = $request->has('is_new') ? $validated['is_new'] : false;

        // Update the merch
        $merch->update($validated);

        return redirect()->route('dashboard.merch')->with('success', 'Merch item updated successfully.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $imageName = time() . '_' . $file->getClientOriginalName();
            
            $directory = public_path('images/uploads');
            
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Move original
            $file->move($directory, $imageName);
            
            $imagePath = $directory . '/' . $imageName;
            
            // Resize to reasonable size
            Image::load($imagePath)
                ->fit(Fit::Max, 1920, 1080)
                ->save();
            
            $url = asset('images/uploads/' . $imageName);
            
            // Return response in CKEditor format
            return response()->json([
                'url' => $url,
                'uploaded' => 1,
                'fileName' => $imageName
            ]);
        }
        
        return response()->json([
            'uploaded' => 0,
            'error' => [
                'message' => 'Upload failed'
            ]
        ], 400);
    }

    // Appointment Settings Methods
    public function appointmentSettings(){
        if(auth()->user()->user_type !=='priest'){
            return redirect()->route('dashboard')->with('error', 'Unauthorized access to appointment settings.');
        }
        $settings = AppointmentSettings::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return inertia('Dashboard/appointmentSettings', compact('settings'));
    }

    public function storeAppointmentSettings(Request $request){
        $validated = $request->validate([
            'available_month' => 'required|string',
            'available_days' => 'required|array',
            'available_days.*' => 'date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        AppointmentSettings::create([
            'user_id' => auth()->id(),
            'available_month' => $validated['available_month'],
            'available_days' => implode(',', $validated['available_days']),
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return redirect()->route('dashboard.appointmentSettings')->with('success', 'Availability setting added successfully!');
    }

    public function deleteAppointmentSettings($id){
        $setting = AppointmentSettings::findOrFail($id);
        $setting->delete();

        return redirect()->route('dashboard.appointmentSettings')->with('success', 'Availability setting deleted successfully!');
    }

    // Appointments Methods
    public function appointments(){
        $appointments = Appointment::where('priest', auth()->user()->id)
                    ->orderBy('appointment_date', 'asc')
                    ->get();
        return inertia('Dashboard/appointments', compact('appointments'));
    }

    public function deleteAppointment($id){
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('dashboard.appointments')->with('success', 'Appointment deleted successfully!');
    }

    // Users Methods
    public function users(){
        $users = User::orderBy('created_at', 'desc')->get();
        return inertia('Dashboard/users', compact('users'));
    }

    public function addUser(){
        return inertia('Dashboard/addUser');
    }

    public function storeUser(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'user_type' => 'required|in:priest,admin,user',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'user_type' => $validated['user_type'],
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('dashboard.users')->with('success', 'User created successfully!');
    }

    public function deleteUser($id){
        $user = User::findOrFail($id);
        
        // Prevent deleting your own account
        if($user->id === auth()->id()){
            return redirect()->route('dashboard.users')->with('error', 'You cannot delete your own account!');
        }

        if(auth()->user()->user_type === 'user'){
            return redirect()->route('dashboard.users')->with('error', 'You cannot delete as a regular user accounts!');
        }

        if(auth()->user()->user_type === 'admin'  && auth()->user()->email !== 'admin@admin.com' && $user->user_type === 'priest'){
            return redirect()->route('dashboard.users')->with('error', 'You do not have the privilleges to delete a priest!');
            
        }

         // Prevent deleting main admin account

        if($user->user_type === 'admin' && $user->email =='admin@admin.com'){
           return redirect()->route('dashboard.users')->with('error', 'Cannot delete the main admin account!');
        }
        
        $user->delete();
        return redirect()->route('dashboard.users')->with('success', 'User deleted successfully!');
    }
}
