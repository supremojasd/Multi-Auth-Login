<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserActivityController extends Controller
{
    /**
     * Return recent activity for the authenticated user as JSON.
     */
    public function recent(Request $request)
    {
        $user = Auth::user();

        // If database notifications are used, return the latest 10 notifications
        if (method_exists($user, 'notifications')) {
            $items = $user->notifications()->latest()->take(10)->get()->map(function ($n) {
                return [
                    'id' => $n->id,
                    'type' => class_basename($n->type),
                    'data' => $n->data ?? [],
                    'read' => (bool) $n->read_at,
                    'created_at' => $n->created_at->toDateTimeString(),
                ];
            })->values();

            return response()->json(['items' => $items]);
        }

        
        $items = collect([
            ['id' => 1, 'text' => 'You updated your profile', 'created_at' => now()->subMinutes(10)->toDateTimeString()],
            ['id' => 2, 'text' => 'New comment on your post', 'created_at' => now()->subHours(2)->toDateTimeString()],
            ['id' => 3, 'text' => 'Password changed successfully', 'created_at' => now()->subDays(1)->toDateTimeString()],
        ]);

        return response()->json(['items' => $items]);
    }
}
