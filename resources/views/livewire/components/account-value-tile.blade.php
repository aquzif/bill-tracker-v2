<?php

use Livewire\Volt\Component;


new class extends Component {

    public $titleColor = 'text-gray-400';
    public $valueColor = 'text-gray-400';
    public $borderColor = 'border-gray-600';
    public $title = 'Title';
    #[\Livewire\Attributes\Reactive]
    public $value = 'Value';




}; ?>


<div
    class=" rounded-xl border-2  p-2 text-left font-normal"
    style="border-color: {{$borderColor}}"
>
    <p class="font-normal text-lg mx-1" style="color: {{$titleColor}};" >
        {{$title}}
    </p>
    <p class="font-normal mx-1" >
        <span class="text-xl " style="color: {{$valueColor}}">
            {{$value}}
        </span>
    </p>
</div>
