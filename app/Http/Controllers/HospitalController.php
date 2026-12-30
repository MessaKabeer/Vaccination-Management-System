<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Hospital;

class HospitalController extends Controller
{
        public function dashboard()
    {
        // Pehle phone se dhoondein, phir naam se
        $hospital = \App\Models\Hospital::where('phone', auth()->user()->phone)
                    ->orWhere('name', auth()->user()->name)
                    ->first();

        // Agar hospital na mile toh khali list bhej dein (error nahi aayega)
        if (!$hospital) {
            $appointments = collect(); // Khali list
            return view('hospital.dashboard', compact('appointments', 'hospital'));
        }

        // Agar hospital mil gaya toh uski appointments uthayen
        $appointments = \App\Models\Appointment::where('hospital_id', $hospital->id)
            ->where('status', 'Approved')
            ->with('child', 'vaccine')
            ->get();

        return view('hospital.dashboard', compact('appointments', 'hospital'));
    }

    

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Vaccination status updated successfully!');
    }
}