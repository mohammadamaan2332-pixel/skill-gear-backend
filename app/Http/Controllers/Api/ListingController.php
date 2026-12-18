<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index()
    {
        return response()->json(
            Listing::with('user')->where('status', 'available')->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:Skill,Gear',
            'type' => 'required|in:Swap,Borrow,Free,Giveaway',
            'condition_or_level' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $listing = $request->user()->listings()->create([
            'title' => $fields['title'],
            'description' => $fields['description'],
            'category' => $fields['category'],
            'type' => $fields['type'],
            'condition_or_level' => $fields['condition_or_level'] ?? 'Good',
            'image_path' => $imagePath,
            'status' => 'available',
        ]);

        return response()->json($listing->load('user'), 201);
    }

    public function show($id)
    {
        $listing = Listing::with('user')->findOrFail($id);
        return response()->json($listing);
    }

    public function destroy(Request $request, $id)
    {
        $listing = Listing::findOrFail($id);

        if ((int)$listing->user_id !== (int)$request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $listing->delete();
        return response()->json(['message' => 'Listing deleted successfully']);
    }
}