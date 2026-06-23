<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('SalingRasa')]
class SplashScreen extends Component
{
    public function render()
    {
        return view('livewire.splash-screen');
    }
}
