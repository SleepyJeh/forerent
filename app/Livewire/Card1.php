<?php

namespace App\Livewire;

use Livewire\Component;

class Card1 extends Component
{
    public string $title;
    public string $value;
    public ?string $subtitle = null;
    public string $bgColor = 'bg-blue-500';
    public string $textColor = 'text-white';
    
    public function mount(
        string $title,
        string $value,
        ?string $subtitle = null,
        string $bgColor = 'bg-blue-500',
        string $textColor = 'text-white'
    ) {
        $this->title = $title;
        $this->value = $value;
        $this->subtitle = $subtitle;
        $this->bgColor = $bgColor;
        $this->textColor = $textColor;
    }

    public function render()
    {
        return view('components.layouts.card1');
    }
}