<?php

namespace App\Livewire;

use App\Models\Bid;
use App\Models\Property;
use Livewire\Component;

class BidForm extends Component
{
    public Property $property;
    public ?Bid $bid = null;

    public int $proposed_rent_npr = 0;
    public ?string $proposed_move_in = null;
    public string $message = '';

    public int $counterAccept = 0;

    public function mount(Property $property): void
    {
        $this->property = $property;
        $this->proposed_rent_npr = $property->rent_npr;
        $this->loadActiveBid();
    }

    protected function loadActiveBid(): void
    {
        if (!auth()->check()) {
            return;
        }
        $this->bid = $this->property
            ->bids()
            ->where('renter_id', auth()->id())
            ->latest('id')
            ->first();
    }

    protected function rules(): array
    {
        return [
            'proposed_rent_npr' => 'required|integer|min:1000|max:10000000',
            'proposed_move_in' => 'nullable|date|after_or_equal:today',
            'message' => 'nullable|string|max:1000',
        ];
    }

    public function submit()
    {
        if (!auth()->check()) {
            return redirect()->route('login', ['redirect' => route('properties.show', $this->property)]);
        }
        if (auth()->id() === $this->property->owner_id) {
            $this->addError('proposed_rent_npr', "You can't bid on your own listing.");
            return;
        }
        if ($this->bid && $this->bid->isOpen()) {
            $this->addError('proposed_rent_npr', 'You already have an open bid for this property.');
            return;
        }

        $data = $this->validate();

        $this->bid = Bid::create([
            'property_id' => $this->property->id,
            'renter_id' => auth()->id(),
            'proposed_rent_npr' => $data['proposed_rent_npr'],
            'proposed_move_in' => $data['proposed_move_in'] ?: null,
            'message' => $data['message'] ?: null,
            'status' => 'pending',
        ]);

        $this->reset(['message']);
        session()->flash('bid_flash', 'Bid sent to the owner. You\'ll be notified when they respond.');
    }

    public function withdraw()
    {
        if (!$this->bid || $this->bid->renter_id !== auth()->id() || !$this->bid->isOpen()) {
            return;
        }
        $this->bid->update(['status' => 'withdrawn', 'decided_at' => now()]);
        session()->flash('bid_flash', 'Bid withdrawn.');
        $this->loadActiveBid();
    }

    public function acceptCounter()
    {
        if (!$this->bid || $this->bid->renter_id !== auth()->id() || $this->bid->status !== 'countered') {
            return;
        }
        $this->bid->update([
            'status' => 'accepted',
            'proposed_rent_npr' => $this->bid->counter_amount,
            'decided_at' => now(),
        ]);

        \App\Models\Conversation::findOrCreateFor($this->property, auth()->user());

        session()->flash('bid_flash', "Counter-offer accepted at Rs. ".number_format($this->bid->proposed_rent_npr)." — owner contact unlocked below.");
        $this->loadActiveBid();
    }

    public function rejectCounter()
    {
        if (!$this->bid || $this->bid->renter_id !== auth()->id() || $this->bid->status !== 'countered') {
            return;
        }
        $this->bid->update(['status' => 'withdrawn', 'decided_at' => now()]);
        session()->flash('bid_flash', 'Counter-offer declined.');
        $this->loadActiveBid();
    }

    public function render()
    {
        return view('livewire.bid-form');
    }
}
