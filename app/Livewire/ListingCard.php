<?php

namespace App\Livewire;

use Livewire\Component;

class ListingCard extends Component
{
    public string $title;
    public string $value;
    public ?string $subtitle = null;
    public string $bgColor = 'bg-gray-100';
    public string $textColor = 'text-gray-700';

    // New properties for the listing card
    public string $leaseType = 'Annually';
    public string $condition = 'Move-In Ready';
    public string $unitNumber = '';
    public string $address = '';
    public string $price = '';
    public string $vacantSince = '';

    public function mount(
        string $title = '',
        string $value = '',
        ?string $subtitle = null,
        string $bgColor = 'bg-gray-100',
        string $textColor = 'text-gray-700',
        string $leaseType = 'Annually',
        string $condition = 'Move-In Ready',
        string $unitNumber = '',
        string $address = '',
        string $price = '',
        string $vacantSince = ''
    ) {
        $this->title = $title;
        $this->value = $value;
        $this->subtitle = $subtitle;
        $this->bgColor = $bgColor;
        $this->textColor = $textColor;
        $this->leaseType = $leaseType;
        $this->condition = $condition;
        $this->unitNumber = $unitNumber;
        $this->address = $address;
        $this->price = $price;
        $this->vacantSince = $vacantSince;
    }

    public function getConditionBgColor(): string
    {
        return match ($this->condition) {
            'Move-In Ready' => 'bg-green-200',
            'Needs Repair' => 'bg-red-200',
            'Under Renovation' => 'bg-yellow-200',
            default => 'bg-gray-200'
        };
    }

    public function getConditionTextColor(): string
    {
        return match ($this->condition) {
            'Move-In Ready' => 'text-green-800',
            'Needs Repair' => 'text-red-800',
            'Under Renovation' => 'text-yellow-800',
            default => 'text-gray-800'
        };
    }

    public function render()
    {
        return view('components.layouts.listingcard');
    }
}
