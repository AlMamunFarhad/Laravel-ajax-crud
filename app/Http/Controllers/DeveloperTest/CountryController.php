<?php

namespace App\Http\Controllers\DeveloperTest;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = Country::get();
        return response()->json(['success'=>true, 'data'=>$countries]);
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
        $request->validate([
            'country_name' => 'required|string|max:100|unique:countries,name',
        ]);
        $country = Country::create([
            'name' => $request->country_name,
        ]);
        return response()->json(['success'=>true, 'message'=>'Country Created Successfully.', 'data'=>$country], 201);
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
    public function update(Request $request, country $country)
    {
         $request->validate([
            'country_name' => 'required|string|max:255|unique:countries,name,'.$country->id,
        ]);
        $country->update([
            'name' => $request->country_name,
        ]);
        return response()->json(['success'=>true, 'message'=>'Country updated successfully.', 'data'=>$country]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        $country->delete();
        return response()->json(['success'=>true, 'message'=>'Country deleted successfully.']);
    }
}
