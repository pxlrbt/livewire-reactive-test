<div>

    <button wire:click="renderlessMethod">
        Click Me
    </button>


    <livewire:reactive-component
        wire:key="reactive-component"
        :prop1="$value1"
        :prop2="$value2"
    >
</div>
