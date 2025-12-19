<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = User::query()->findOrFail(Auth::id());

        $appointments = Appointment::query()
            ->with('schedule')
            ->where('user_id', $user->id)
            ->whereIn('status', ['PENDING', 'COMPLETED', 'CANCELLED'])
            ->get();

        $totalVisits = $appointments->count();
        $upcoming = $appointments->where('status', 'PENDING')->count();

        $lastCompleted = $appointments
            ->where('status', 'COMPLETED')
            ->sortByDesc(function ($a) {
                return optional($a->schedule)->date;
            })
            ->first();

        $lastVisit = optional(optional($lastCompleted)->schedule)->date
            ? optional(optional($lastCompleted)->schedule)->date->format('M d, Y')
            : null;

        $memberSince = $user->created_at ? $user->created_at->format('M Y') : null;

        return view('ProfilePage', [
            'user' => $user,
            'totalVisits' => $totalVisits,
            'upcoming' => $upcoming,
            'lastVisit' => $lastVisit,
            'memberSince' => $memberSince,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'address' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:10240'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::query()->findOrFail(Auth::id());

        $user->name = $validated['name'];
        if (array_key_exists('age', $validated)) $user->age = $validated['age'];
        if (array_key_exists('address', $validated)) $user->address = $validated['address'];
        if (array_key_exists('date_of_birth', $validated)) $user->date_of_birth = $validated['date_of_birth'];
        if (array_key_exists('gender', $validated)) $user->gender = $validated['gender'];
        if (array_key_exists('blood_type', $validated)) $user->blood_type = $validated['blood_type'];
        if (array_key_exists('phone_number', $validated)) $user->phone_number = $validated['phone_number'];
        if (array_key_exists('emergency_contact_name', $validated)) $user->emergency_contact_name = $validated['emergency_contact_name'];
        if (array_key_exists('emergency_contact_phone', $validated)) $user->emergency_contact_phone = $validated['emergency_contact_phone'];

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        $user->save();

        $mcProfileComplete = ($user->phone_number) && ($user->address) && ($user->date_of_birth) && ($user->gender);
        if ($mcProfileComplete) {
            $request->session()->forget('mc_prompt_profile');
        }

        return redirect()->route('profile.show')->with('toast', 'Information updated successfully');
    }

    public function destroy(Request $request)
    {
        $user = User::query()->findOrFail(Auth::id());

        DB::transaction(function () use ($user) {
            $appointments = Appointment::query()
                ->where('user_id', $user->id)
                ->get();

            $pendingScheduleIds = $appointments
                ->where('status', 'PENDING')
                ->pluck('schedule_id')
                ->filter()
                ->unique()
                ->values();

            if ($pendingScheduleIds->count() > 0) {
                Schedule::query()
                    ->whereIn('id', $pendingScheduleIds)
                    ->update(['is_available' => true]);
            }

            Appointment::query()->where('user_id', $user->id)->delete();

            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $user->delete();
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('toast', 'Account deleted successfully');
    }
}
