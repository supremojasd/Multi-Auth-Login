<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SavedItem;
use App\Models\CustomNotification;
use Illuminate\Support\Facades\Hash;
use App\Models\Activity;

class UserProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        return view('user.profile.show', compact('user'));
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'password' => ['nullable','string','min:8','confirmed'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if(!empty($data['password'])){
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        // record activity
        Activity::create([
            'actor_id' => $user->id,
            'target_user_id' => $user->id,
            'action' => 'updated_profile',
            'message' => 'Updated profile information',
            'meta' => ['email' => $user->email],
        ]);

        return redirect()->route('profile.show')->with('status','Profile updated.');
    }

    public function counts(Request $request)
    {
        $user = $request->user();
        $saved = SavedItem::where('user_id', $user->id)->count();
        $unread = CustomNotification::where('user_id', $user->id)->where('read', false)->count();

        return response()->json([ 'saved' => $saved, 'unread' => $unread ]);
    }
}
