<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vehicle_type.index', [
            'title' => 'Vehicle Types',
            'datas' => VehicleType::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle_type.create', ['title' => 'Vehicle Types']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // normalize jenis to allowed enum values
        $rawJenis = strtolower(trim($request->input('jenis', '')));
        $map = [
            'motor' => 'motorcycle', 'motorcycle' => 'motorcycle', 'motorbike' => 'motorcycle',
            'car' => 'car', 'mobil' => 'car',
            'bus' => 'other', 'truck' => 'other', 'truk' => 'other', 'other' => 'other'
        ];
        $jenis = $map[$rawJenis] ?? null;

        if (! $jenis) {
            // try to match by substring
            if (str_contains($rawJenis, 'motor')) $jenis = 'motorcycle';
            elseif (str_contains($rawJenis, 'car') || str_contains($rawJenis, 'mobil')) $jenis = 'car';
            else $jenis = 'other';
        }

        $request->merge(['jenis' => $jenis]);

        $data = $request->validate([
            'jenis' => 'required|in:motorcycle,car,other',
            'perjam_pertama' => 'required|integer|min:0',
            'perjam_berikutnya' => 'required|integer|min:0',
            'max_perhari' => 'required|integer|min:0',
        ]);

        VehicleType::create($data);

        return redirect()->route('vehicle_type.index')->with('success', 'Vehicle Type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('vehicle_type.edit', [
            'title' => 'Vehicle Types',
            'data'  => VehicleType::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // normalize jenis like in store
        $rawJenis = strtolower(trim($request->input('jenis', '')));
        $map = [
            'motor' => 'motorcycle', 'motorcycle' => 'motorcycle', 'motorbike' => 'motorcycle',
            'car' => 'car', 'mobil' => 'car',
            'bus' => 'other', 'truck' => 'other', 'truk' => 'other', 'other' => 'other'
        ];
        $jenis = $map[$rawJenis] ?? null;
        if (! $jenis) {
            if (str_contains($rawJenis, 'motor')) $jenis = 'motorcycle';
            elseif (str_contains($rawJenis, 'car') || str_contains($rawJenis, 'mobil')) $jenis = 'car';
            else $jenis = 'other';
        }
        $request->merge(['jenis' => $jenis]);

        $data = $request->validate([
            'jenis' => 'required|in:motorcycle,car,other',
            'perjam_pertama' => 'required|integer|min:0',
            'perjam_berikutnya' => 'required|integer|min:0',
            'max_perhari' => 'required|integer|min:0',
        ]);

        VehicleType::findOrFail($id)->update($data);
        return redirect()->route('vehicle_type.index')->with('success', 'Vehicle Type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        VehicleType::findOrFail($id)->delete();
        return redirect()->route('vehicle_type.index')->with('success', 'Vehicle Type deleted successfully.');
    }
}