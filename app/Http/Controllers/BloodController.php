<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;   

class BloodController extends Controller
{
    public function index()
    {
        $donations = BloodDonation::all();
        return view('blood.index', compact('donations'));
    }

    public function create()
    {
        return view('blood.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_name' => 'required',
            'blood_type' => 'required',
            'bags' => 'required|integer',
            'status' => 'required',
            'donation_date' => 'required|date',
        ]);
        BloodDonation::create($request->all());
        return redirect()->route('dashboard')->with('success', 'Record added!');
    }

    public function edit (BloodDonation $blood) {
        return view('blood.edit', compact('blood'));
    }

    public function update(Request $request, BloodDonation $blood)
    {
        $blood->update($request->all());
        return redirect()->route('dashboard')->with('success', 'Record updated!');
    }

    public function destroy(BloodDonation $blood)
    {
        $blood->delete();
        return redirect()->route('dashboard')->with('success', 'Record deleted!');
    }
}
