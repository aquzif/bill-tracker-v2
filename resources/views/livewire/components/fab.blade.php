<?php

use Livewire\Volt\Component;


new class extends Component {

    public $icon = 'fas-plus';
    public $bgColor = 'bg-neutral-800';
    public $textColor = 'text-gray-400';
    public $onClick = '';

    public function handleClick() {
        $this->dispatch($this->onClick);
    }

}; ?>


<div
    class="absolute {{$bgColor}} z-50 w-12 h-12 shadow-2xl shadow-black right-6 bottom-30 cursor-pointer rounded-full"
    wire:click="handleClick"
>
    <x-dynamic-component :component="$icon" class="m-3 w-6 h-6 {{$textColor}}" />
</div>
