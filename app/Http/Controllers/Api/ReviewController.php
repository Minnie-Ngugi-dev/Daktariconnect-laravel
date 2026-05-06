<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function hospitalReviews($id)
    {
        $reviews = Review::with(['user:id,name,avatar'])
            ->where('hospital_id', $id)
            ->latest()->paginate(10);
        return response()->json($reviews);
    }

    public function store(Request $request)
    {
        $request->validate([
            'hospital_id'    => ['required','exists:hospitals,id'],
            'appointment_id' => ['required','exists:appointments,id'],
            'rating'         => ['required','integer','min:1','max:5'],
            'comment'        => ['nullable','string','max:1000'],
            'is_anonymous'   => ['boolean'],
        ]);

        $existing = Review::where('user_id', $request->user()->id)
            ->where('appointment_id', $request->appointment_id)->first();
        if ($existing) {
            return response()->json(['message' => 'You have already reviewed this appointment.'], 422);
        }

        $review = Review::create([
            'user_id'        => $request->user()->id,
            'hospital_id'    => $request->hospital_id,
            'appointment_id' => $request->appointment_id,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            'is_anonymous'   => $request->is_anonymous ?? false,
        ]);

        // Update hospital average rating
        $avg = Review::where('hospital_id', $request->hospital_id)->avg('rating');
        $cnt = Review::where('hospital_id', $request->hospital_id)->count();
        Hospital::where('id', $request->hospital_id)
            ->update(['rating' => round($avg, 1), 'total_ratings' => $cnt]);

        return response()->json(['message' => 'Review submitted. Thank you!', 'review' => $review], 201);
    }

    public function myReviews(Request $request)
    {
        return response()->json(Review::with('hospital:id,name')
            ->where('user_id', $request->user()->id)->latest()->get());
    }

    public function adminIndex()
    {
        return response()->json(Review::with(['user:id,name','hospital:id,name'])
            ->latest()->paginate(20));
    }
}