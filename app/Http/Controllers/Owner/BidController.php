<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function accept(Bid $bid): RedirectResponse
    {
        $this->authorizeOwner($bid);
        $bid->update([
            'status' => 'accepted',
            'decided_at' => now(),
        ]);

        Conversation::findOrCreateFor($bid->property, $bid->renter);

        return back()->with('flash', 'Bid accepted. A conversation has been opened with the renter and they can now see your phone number.');
    }

    public function reject(Bid $bid): RedirectResponse
    {
        $this->authorizeOwner($bid);
        $bid->update([
            'status' => 'rejected',
            'decided_at' => now(),
        ]);
        return back()->with('flash', 'Bid declined.');
    }

    public function counter(Request $request, Bid $bid): RedirectResponse
    {
        $this->authorizeOwner($bid);

        $data = $request->validate([
            'counter_amount' => 'required|integer|min:1000|max:10000000',
            'counter_message' => 'nullable|string|max:1000',
        ]);

        $bid->update([
            'status' => 'countered',
            'counter_amount' => $data['counter_amount'],
            'counter_message' => $data['counter_message'] ?? null,
            'decided_at' => null,
        ]);

        return back()->with('flash', "Counter-offer sent at Rs. ".number_format($data['counter_amount']).".");
    }

    protected function authorizeOwner(Bid $bid): void
    {
        abort_unless($bid->property->owner_id === auth()->id(), 403);
    }
}
