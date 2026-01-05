<?php

namespace App\Livewire;

use Livewire\Component;

class ReactiveComponent extends Component
{
    public $prop1;
    public $prop2;

    #[\Livewire\Attributes\Reactive]
    public $propNotEvenUsed;

    public function render()
    {
        return <<<'HTML'
            <div style="border: 1px solid black; padding: 10px; margin: 10px;">
                Last Rendered: {{ now() }} <br>
                Value 1: {{ $this->prop1 }} (not reactive)<br>
                Value 2: {{ $this->prop2 }} (not reactive)
            </div>
        HTML;
    }
}
