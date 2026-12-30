<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Child;
use App\Models\Appointment;
use App\Models\Hospital;
use App\Models\Vaccine;

class ParentController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        $totalChildren = Child::where('user_id', $userId)->count();

        $activeRequests = Appointment::whereHas('child', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'Pending')->count();

        $vaccinesCompleted = Appointment::whereHas('child', function($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'Vaccinated')->count();

        // Naya Data (Dashboard ke neeche wale box ke liye)
        $children = Child::where('user_id', $userId)->latest()->take(5)->get();

        return view('parent.dashboard', compact('totalChildren', 'activeRequests', 'vaccinesCompleted', 'children'));
    }

    // Form dikhane ke liye
    public function createChild()
    {
        return view('parent.create_child');
    }

    // Form ka data save karne ke liye
    public function storeChild(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required',
            'blood_group' => 'nullable|string'
        ]);

        Child::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'blood_group' => $request->blood_group
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Child registered successfully!');
    }

    // Bachon ki list dikhane ke liye
    public function myChildren()
    {
        $children = Child::where('user_id', auth()->id())->get();
        return view('parent.children', compact('children'));
    }

    // Child Edit Form dikhane ke liye
    public function editChild($id)
    {
        $child = Child::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('parent.edit_child', compact('child'));
    }

    // Child Details Update karne ke liye
    public function updateChild(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required',
            'blood_group' => 'nullable|string'
        ]);

        $child = Child::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        
        $child->update([
            'name' => $request->name,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'blood_group' => $request->blood_group,
        ]);

        return redirect()->route('parent.children')->with('success', 'Child details updated successfully!');
    }

    // Child Delete karne ke liye
    public function deleteChild($id)
    {
        $child = Child::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $child->delete();

        return redirect()->back()->with('success', 'Child deleted successfully!');
    }

    // Parent ki saari requests dikhane ke liye
    public function myRequests()
    {
        $appointments = Appointment::whereHas('child', function($query) {
            $query->where('user_id', auth()->id());
        })->with(['child', 'hospital'])->latest()->get();

        return view('parent.requests', compact('appointments'));
    }

    // Vaccination History dikhane ke liye
    public function vaccinationHistory()
    {
        $history = Appointment::whereHas('child', function($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'Vaccinated')->with(['child', 'hospital'])->latest()->get();

        return view('parent.history', compact('history'));
    }

    // Parent ke liye Upcoming Vaccination Dates
    public function vaccinationDates()
    {
        $upcomingDates = Appointment::whereHas('child', function($query) {
            $query->where('user_id', auth()->id());
        })->whereIn('status', ['Pending', 'Approved'])
          ->with(['child', 'hospital'])
          ->orderBy('preferred_date', 'asc')
          ->get();

        return view('parent.dates', compact('upcomingDates'));
    }

    // Profile Update Form
    public function editProfile()
    {
        $user = auth()->user();
        return view('parent.profile', compact('user'));
    }

    // Profile Update Save
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    // Book Appointment ka form dikhane ke liye
    public function bookAppointment()
    {
        $children = Child::where('user_id', auth()->id())->get();
        $hospitals = Hospital::where('status', 'Approved')->get();
        $vaccines = Vaccine::where('availability', 'Available')->get();

        return view('parent.book', compact('children', 'hospitals', 'vaccines'));
    }

    // Appointment Request save karne ke liye
    public function storeAppointment(Request $request)
    {
        $request->validate([
            'child_id' => 'required',
            'hospital_id' => 'required',
            'vaccine_id' => 'required',
            'preferred_date' => 'required|date',
        ]);

        Appointment::create([
            'child_id' => $request->child_id,
            'hospital_id' => $request->hospital_id,
            'vaccine_id' => $request->vaccine_id,
            'preferred_date' => $request->preferred_date,
            'status' => 'Pending',
        ]);

        return redirect()->route('parent.dashboard')->with('success', 'Appointment request sent to Admin for approval!');
    }
}