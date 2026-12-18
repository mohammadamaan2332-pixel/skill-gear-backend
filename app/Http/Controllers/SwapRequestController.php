<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class SwapRequestController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $userId = (int) $user->id;

            $requests = SwapRequest::with(['sender', 'receiver', 'listing'])
                ->where(function ($query) use ($userId) {
                    $query->where('sender_id', $userId)
                          ->orWhere('receiver_id', $userId);
                })
                ->latest()
                ->get();

            return response()->json($requests);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Backend Execution Error',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $fields = $request->validate([
                'listing_id' => 'required|exists:listings,id',
                'offered_item_or_skill' => 'required|string',
            ]);

            $listing = Listing::findOrFail($fields['listing_id']);

            if ((int) $listing->user_id === (int) $user->id) {
                return response()->json(['message' => 'You cannot request your own listing'], 400);
            }

            $swapRequest = SwapRequest::create([
                'sender_id' => $user->id,
                'receiver_id' => $listing->user_id,
                'listing_id' => $fields['listing_id'],
                'offered_item_or_skill' => $fields['offered_item_or_skill'],
                'status' => 'pending',
            ]);

            return response()->json($swapRequest->load(['sender', 'receiver', 'listing']), 201);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Store Error',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $swapRequest = SwapRequest::findOrFail($id);

            if ((int) $swapRequest->receiver_id !== (int) $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $fields = $request->validate([
                'status' => 'required|in:accepted,rejected',
            ]);

            $swapRequest->update(['status' => $fields['status']]);

            // Automatically update the listing status to 'swapped' when accepted
            if ($fields['status'] === 'accepted' && $swapRequest->listing) {
                $swapRequest->listing->update(['status' => 'swapped']);
            }

            return response()->json($swapRequest->load(['sender', 'receiver', 'listing']));
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Update Error',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}