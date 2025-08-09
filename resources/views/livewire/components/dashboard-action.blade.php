<?php

use Livewire\Volt\Component;


new class extends Component {

    public $color = 'purple-700';
    public $icon = 'far-square-minus';
    public $title = 'Expense';
    public $action = '';

    public function onAction() {
        $this->dispatch($this->action);

    }



}; ?>


<div class="w-16 text-white text-center" wire:click="onAction" >
    <div class="w-12 h-12 rounded-full border-3 border-{{$color}} m-auto" >
        <x-dynamic-component :component="$icon" class="w-6 h-6 mt-2 m-auto text-{{$color}}" />
    </div>
    <p class="font-normal mt-1" >{{$title}}</p>
</div>
