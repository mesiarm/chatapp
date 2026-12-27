<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinChatRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class GuestController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('Join', [
            // set by Cloudflare in production; otherwise the browser language decides
            'country' => $request->header('CF-IPCountry'),
        ]);
    }

    public function store(JoinChatRequest $request): RedirectResponse
    {
        Auth::login(User::create([...$request->validated(), 'last_seen_at' => now()]));
        $request->session()->regenerate();

        return to_route('chat');
    }

    public function destroy(Request $request): RedirectResponse
    {
        // frees the nick immediately
        $request->user()->update(['last_seen_at' => null]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
