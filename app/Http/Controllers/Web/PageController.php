<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function landing()
    {
        return view('LandingPage');
    }

    public function home()
    {
        return view('HomePage');
    }

    public function about()
    {
        return view('AboutPage');
    }

    public function contact()
    {
        return view('ContactPage');
    }

    public function newsletterSubscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $request->session()->flash('toast', 'Subscribed successfully');

        return redirect()->back();
    }
}
