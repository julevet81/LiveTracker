<?php

namespace App\Http\Controllers;

use App\Events\LocationUpdated;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        return view('location.index');
    }

    // public function store(Request $request)
    // {
    //     // Validate the incoming request data
    //     $request->validate([
    //         'latitude' => 'required|numeric',
    //         'longitude' => 'required|numeric',
    //     ]);

    //     // Store the location data in the database or perform any necessary actions
    //     // For example, you can create a new Location model instance and save it to the database

    //     // Return a response indicating success
    //     return response()->json(['message' => 'Location stored successfully']);
    // }

    // public function show($id)
    // {
    //     // Retrieve the location data from the database using the provided ID
    //     // For example, you can find a Location model instance by its ID

    //     // Return the location data as a response
    //     return response()->json(['latitude' => 0, 'longitude' => 0]); // Replace with actual data
    // }

    public function update(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $userId = session()->getId(); // Get the session ID as the user ID
        broadcast(new LocationUpdated(
            $userId, 
            $validated['latitude'], 
            $validated['longitude']
            ));

        // Update the location data in the database using the provided ID
        // For example, you can find a Location model instance by its ID and update its attributes

        // Return a response indicating success
        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully']);
    }
}
