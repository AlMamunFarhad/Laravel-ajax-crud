<?php

namespace App\Http\Controllers\DeveloperTest;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = City::query()->with('state.country');
        if ($request->has('state_id')) {
            $query->where('state_id', $request->state_id);
        }
        $cities = $query->get();
        return response()->json(['success' => true, 'data' => $cities]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('cities')->where(
                    fn($q) =>
                    $q->where('state_id', $request->state_id)
                ),
            ],
        ], [], [
            'name' => 'city name',
            'state_id' => 'state name',
        ]);

        $city = City::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'City created successfully.',
            'data' => $city
        ], 201);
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);

        $validated = $request->validate([
            'state_id' => 'required|exists:states,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities')
                    ->where(fn($q) => $q->where('state_id', $request->state_id))
                    ->ignore($city->id),
            ],
        ], [], [ // 👇 custom attributes
            'name' => 'city name',
            'state_id' => 'state',
        ]);

        $city->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'City updated successfully.',
            'data' => $city
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $city = City::findOrFail($id);
        $city->delete();
        return response()->json(['success' => true, 'message' => 'City deleted successfully.']);
    }
}
