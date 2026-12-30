<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\Appointment;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Database se asli data count kar rahe hain
        $totalChildren = Child::count();
        $pendingRequests = Appointment::where('status', 'Pending')->count();
        $activeHospitals = Hospital::where('status', 'Approved')->count();
        $vaccinationsDone = Appointment::where('status', 'Vaccinated')->count();

        // Naya Data (Recent Requests & Vaccine Stock ke liye)
        $recentRequests = Appointment::with(['child', 'hospital'])->latest()->take(3)->get();
        $vaccinesList = Vaccine::latest()->take(4)->get(); 

        // Data ko view (HTML) mein bhej rahe hain
        return view('admin.dashboard', compact(
            'totalChildren', 
            'pendingRequests', 
            'activeHospitals', 
            'vaccinationsDone',
            'recentRequests', 
            'vaccinesList'
        ));
    }

    // --- HOSPITALS MANAGEMENT ---
    public function hospitals()
    {
        $hospitals = Hospital::all();
        return view('admin.hospitals', compact('hospitals'));
    }

    public function storeHospital(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
        ]);

        Hospital::create([
            'name' => $request->name,
            'city' => $request->city,
            'address' => $request->address,
            'phone' => $request->phone,
            'status' => 'Approved', // Admin jab add karega toh direct approved hoga
        ]);

        return redirect()->back()->with('success', 'Hospital added successfully!');
    }

    // Hospital Edit Form dikhane ke liye
    public function editHospital($id)
    {
        $hospital = Hospital::findOrFail($id);
        return view('admin.edit_hospital', compact('hospital'));
    }

    // Hospital Update karne ke liye
    public function updateHospital(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
        ]);

        $hospital = Hospital::findOrFail($id);
        $hospital->update([
            'name' => $request->name,
            'city' => $request->city,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.hospitals')->with('success', 'Hospital updated successfully!');
    }

    // Hospital Delete karne ke liye
    public function deleteHospital($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->delete();

        return redirect()->route('admin.hospitals')->with('success', 'Hospital deleted successfully!');
    }

    // Saare bachon ki list dikhane ke liye
    public function allChildren()
    {
        $children = Child::with('parent')->get();
        return view('admin.children', compact('children'));
    }

    // Saari bookings dikhane ke liye
    public function allBookings()
    {
        $appointments = Appointment::with(['child', 'hospital'])->latest()->get();
        return view ('admin.bookings', compact('appointments'));
    }

    // Vaccination Dates (Upcoming Schedule) dikhane ke liye
    public function vaccinationDates()
    {
        // Sirf wo appointments jo Pending ya Approved hain (yani aane wali hain)
        $upcomingDates = Appointment::whereIn('status', ['Pending', 'Approved'])
                            ->with(['child', 'hospital'])
                            ->orderBy('preferred_date', 'asc')
                            ->get();
        
        return view('admin.dates', compact('upcomingDates'));
    }

    // Date-wise Vaccination Reports dikhane ke liye
    public function vaccinationReports()
    {
        // Sirf mukammal ho chuki (Vaccinated) appointments ki report
        $reports = Appointment::where('status', 'Vaccinated')
                        ->with(['child', 'hospital'])
                        ->orderBy('preferred_date', 'desc')
                        ->get();
        
        return view('admin.reports', compact('reports'));
    }

    // --- VACCINES MANAGEMENT ---
    public function vaccines()
    {
        $vaccines = Vaccine::all();
        return view('admin.vaccines', compact('vaccines'));
    }

    public function storeVaccine(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'target_age' => 'required|string',
        ]);

        Vaccine::create([
            'name' => $request->name,
            'target_age' => $request->target_age,
            'availability' => 'Available',
        ]);

        return redirect()->back()->with('success', 'Vaccine added successfully!');
    }

    // Vaccine Delete karne ke liye
    public function deleteVaccine($id)
    {
        $vaccine = Vaccine::findOrFail($id);
        $vaccine->delete();

        return redirect()->back()->with('success', 'Vaccine deleted successfully!');
    }

    // Vaccine ki Availability (Available/Unavailable) change karne ke liye
    public function toggleVaccineStatus($id)
    {
        $vaccine = Vaccine::findOrFail($id);
        $newStatus = $vaccine->availability == 'Available' ? 'Unavailable' : 'Available';
        $vaccine->update(['availability' => $newStatus]);

        return redirect()->back()->with('success', 'Vaccine status updated!');
    }

    // Contact Messages dikhane ke liye
    public function contactMessages()
    {
        $messages = \App\Models\ContactMessage::latest()->get();
        return view('admin.messages', compact('messages'));
    }

    // Pending Requests dikhane ke liye
    public function requests()
    {
        $appointments = Appointment::where('status', 'Pending')->with(['child', 'hospital'])->get();
        return view('admin.requests', compact('appointments'));
    }

    // Request Approve karne ke liye
    public function approveRequest($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'Approved']);
        return redirect()->back()->with('success', 'Request Approved!');
    }

    // Request Reject karne ke liye
    public function rejectRequest($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'Rejected']);
        return redirect()->back()->with('success', 'Request Rejected!');
    }
}