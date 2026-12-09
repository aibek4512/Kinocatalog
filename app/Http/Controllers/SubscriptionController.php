<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $subscription = $request->user()
            ->subscriptions()
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->latest()
            ->first();

        return view('subscriptions.index', compact('subscription'));
    }

    // Учебная активация без реального списания денег.
    public function activate(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', 'in:month,quarter,year'],
        ]);

        $months = ['month' => 1, 'quarter' => 3, 'year' => 12];
        $user = $request->user();
        $start = now()->startOfDay();
        $end = $start->copy()->addMonths($months[$data['plan']])->subDay();

        $user->subscriptions()->create([
            'plan' => $data['plan'],
            'status' => 'active',
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
        ]);

        return redirect()->route('subscription.index')->with('success', 'Тестовая Premium-подписка активирована. Реальная оплата не выполнялась.');
    }
}
