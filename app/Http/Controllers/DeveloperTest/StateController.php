<?php

namespace App\Http\Controllers\DeveloperTest;

use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = State::query();
        if ($request->has('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        $states = $query->with('country')->get();
        return response()->json([
            'success' => true,
            'data' => $states
        ]);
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
            'country_id' => 'required|exists:countries,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('states')->where(
                    fn($q) =>
                    $q->where('country_id', $request->country_id)
                ),
            ],
        ], [], [
            'name' => 'state name',
            'country_id' => 'country name',
        ]);

        $state = State::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'State created successfully.',
            'data' => $state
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

    public function update(Request $request, string $id)
    {
        $state = State::findOrFail($id);

        $validated = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('states')
                    ->where(fn($q) => $q->where('country_id', $request->country_id))
                    ->ignore($state->id),
            ],
        ], [], [
            'name' => 'state name',
            'country_id' => 'country name',
        ]);

        $state->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'State updated successfully.',
            'data' => $state
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $state = State::findOrFail($id);
        $state->delete();
        return response()->json([
            'success' => true,
            'message' => 'State deleted successfully!'
        ]);
    }
}
