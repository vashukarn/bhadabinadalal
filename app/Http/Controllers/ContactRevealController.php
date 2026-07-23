<?php

namespace App\Http\Controllers;

use App\Models\ContactReveal;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactRevealController extends Controller
{
    public function __invoke(Request $request, Property $property): RedirectResponse
    {
        $user = $request->user();

        if (!$user->isPhoneVerified()) {
            return redirect()
                ->route('phone.verify', ['redirect' => route('properties.show', $property)])
                ->with('flash', 'Verify your phone via SMS to reveal owner contact details.');
        }

        ContactReveal::firstOrCreate(
            ['user_id' => $user->id, 'property_id' => $property->id],
            ['ip_address' => $request->ip(), 'created_at' => now()],
        );

        return back()->with('flash', 'Owner contact revealed.');
    }
}
