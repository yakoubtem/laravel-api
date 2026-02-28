<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequeste;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::all();

        return response()->json([
            'message' => 'Profile retrieved successfully',
            'data' => $profile
        ],200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfileRequeste $request)
    {
       $profile = Profile::create($request->validated());
       return response()->json([
        'message' => 'Profile created successfully',
        'data' => $profile
       ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $profile = Profile::where('user_id',$id)->first(); //Profile::findOrFail($id) if we want to find by profile id
        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found'
            ],404);
        }
        return response()->json([
            'message' => 'Profile retrieved successfully',
            'data' => $profile
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request,$id)
    {
        $profile = Profile::findOrFail($id);
        $profile->update($request->validated());
        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => $profile
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Profile::findOrFail($id)->delete();
        return response()->json([
            'message' => 'Profile deleted successfully'
        ],204);
    }
}
