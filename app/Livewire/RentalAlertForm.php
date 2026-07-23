<?php

namespace App\Livewire;

use App\Models\RentalAlert;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RentalAlertForm extends Component
{
    public ?string $localitySlug = null;
    public ?string $localityLabel = null;

    #[Validate(['required', 'email', 'max:255'])]
    public string $email = '';

    #[Validate(['nullable', 'integer', 'min:1000', 'max:10000000'])]
    public ?int $max_rent_npr = null;

    #[Validate(['nullable', 'integer', 'min:1', 'max:10'])]
    public ?int $min_bedrooms = null;

    public bool $submitted = false;
    public int $existingCount = 0;

    public function mount(?string $localitySlug = null, ?string $localityLabel = null): void
    {
        $this->localitySlug = $localitySlug;
        $this->localityLabel = $localityLabel;
        if (auth()->check()) {
            $this->email = (string) auth()->user()->email;
        }
        $this->refreshExistingCount();
    }

    protected function refreshExistingCount(): void
    {
        $this->existingCount = RentalAlert::query()
            ->when($this->localitySlug, fn ($q) => $q->where('locality_slug', $this->localitySlug))
            ->where('status', 'active')
            ->count();
    }

    public function submit()
    {
        $this->validate();

        if ($this->max_rent_npr === 0 || $this->max_rent_npr === '') {
            $this->max_rent_npr = null;
        }
        if ($this->min_bedrooms === 0 || $this->min_bedrooms === '') {
            $this->min_bedrooms = null;
        }

        RentalAlert::create([
            'user_id' => auth()->id(),
            'email' => $this->email,
            'locality_slug' => $this->localitySlug,
            'locality_label' => $this->localityLabel,
            'max_rent_npr' => $this->max_rent_npr,
            'min_bedrooms' => $this->min_bedrooms,
            'ip_address' => request()->ip(),
            'status' => 'active',
        ]);

        $this->submitted = true;
        $this->refreshExistingCount();
    }

    public function render()
    {
        return view('livewire.rental-alert-form');
    }
}
