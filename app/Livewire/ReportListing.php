<?php

namespace App\Livewire;

use App\Models\Property;
use App\Models\PropertyReport;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ReportListing extends Component
{
    public Property $property;
    public bool $open = false;
    public bool $alreadyReported = false;

    #[Validate(['required', 'string'])]
    public string $reason = '';

    #[Validate(['nullable', 'string', 'max:1000'])]
    public string $message = '';

    public function mount(Property $property): void
    {
        $this->property = $property;
        $this->alreadyReported = auth()->check()
            && $this->property->reports()->where('reporter_id', auth()->id())->exists();
    }

    public function submit()
    {
        if (!auth()->check()) {
            return redirect()->route('login', ['redirect' => route('properties.show', $this->property)]);
        }
        if (auth()->id() === $this->property->owner_id) {
            $this->addError('reason', "You can't report your own listing.");
            return;
        }
        if (!array_key_exists($this->reason, PropertyReport::REASONS)) {
            $this->addError('reason', 'Pick a reason.');
            return;
        }
        if ($this->alreadyReported) {
            $this->open = false;
            return;
        }

        $this->validate();

        PropertyReport::create([
            'property_id' => $this->property->id,
            'reporter_id' => auth()->id(),
            'reason' => $this->reason,
            'message' => $this->message ?: null,
            'status' => 'pending',
        ]);

        $this->checkShadowBan();

        $this->open = false;
        $this->alreadyReported = true;
        $this->reset(['reason', 'message']);

        session()->flash('flash', 'Thanks — our team will review this listing.');
    }

    protected function checkShadowBan(): void
    {
        $distinctReporterCount = $this->property->reports()
            ->where('status', 'pending')
            ->distinct('reporter_id')
            ->count('reporter_id');

        if ($distinctReporterCount >= PropertyReport::SHADOW_BAN_THRESHOLD
            && $this->property->status === 'published') {
            $this->property->forceFill(['status' => 'under_review'])->save();
        }
    }

    public function render()
    {
        return view('livewire.report-listing', [
            'reasons' => PropertyReport::REASONS,
        ]);
    }
}
