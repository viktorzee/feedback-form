<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function showForm()
    {
        return view('feedback-form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'feedback'      => 'required|string|min:20',
        ]);

        $feedback = Feedback::create($validated);

        return response()->json([
            'success'  => true,
            'feedback' => $feedback,
        ]);
    }

    public function dashboard()
    {
        $feedbacks = Feedback::latest()->get();

        return view('dashboard', compact('feedbacks'));
    }

    public function markReviewed(int $id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['status' => 'Reviewed']);

        return response()->json([
            'success' => true,
            'status'  => $feedback->status,
        ]);
    }
}
