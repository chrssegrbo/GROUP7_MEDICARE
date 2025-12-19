<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('admin_user_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('AdminLoginPage');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'pin' => ['required', 'digits:6'],
        ]);

        if (! Schema::hasTable('admin_users')) {
            return back()->withErrors([
                'pin' => 'Admin setup is not finished. Run: php artisan migrate && php artisan db:seed',
            ]);
        }

        $pin = (string) $validated['pin'];

        $admin = AdminUser::query()->get()->first(function ($u) use ($pin) {
            return Hash::check($pin, (string) $u->pin_hash);
        });

        if (! $admin) {
            return back()->withErrors([
                'pin' => 'Invalid PIN.',
            ])->onlyInput('pin');
        }

        $request->session()->put('admin_user_id', $admin->id);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_user_id');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
