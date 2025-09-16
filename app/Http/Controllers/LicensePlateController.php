<?php

namespace App\Http\Controllers;

use App\Models\LicensePlate;
use Illuminate\Http\Request;

class LicensePlateController extends Controller
{
    // Get all records
    public function index()
    {
        return response()->json(LicensePlate::all());
    }

    // Store new record
    public function store(Request $request)
    {
        // Validation (prevents missing/blank values)
        $validated = $request->validate([
            'plate_number' => 'required|string|max:255|unique:new_licenseplate,plate_number',
            'owner_name'   => 'required|string|max:255',
            'car_model'    => 'required|string|max:255',
        ]);

        $plate = LicensePlate::create($validated);

        return response()->json($plate, 201);
    }

    // Update existing record
    public function update(Request $request, $id)
    {
        $plate = LicensePlate::findOrFail($id);

        $validated = $request->validate([
            'plate_number' => 'required|string|max:255|unique:new_licenseplate,plate_number,' . $id,
            'owner_name'   => 'required|string|max:255',
            'car_model'    => 'required|string|max:255',
        ]);

        $plate->update($validated);

        return response()->json($plate);
    }

    // Delete a record
    public function destroy($id)
    {
        LicensePlate::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
