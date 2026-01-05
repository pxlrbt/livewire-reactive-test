<?php

namespace App\Livewire;

use Livewire\Attributes\Renderless;
use Livewire\Component;

class ParentComponent extends Component
{

    #[Renderless]
    public function renderlessMethod()
    {
        sleep(1);
    }

    public function render()
    {
        return view('livewire.parent-component', [
            'value1' => 1,
            'value2' => 2,
        ]);
    }
}
