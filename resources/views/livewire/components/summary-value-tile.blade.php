<?php

use Livewire\Volt\Component;


new class extends Component {

    public $titleColor = 'text-gray-400';
    public $valueColor = 'text-gray-400';
    public $title = 'Title';
    public $value = 'Value';




}; ?>


<div
    class=" my-2 rounded-xl border-2 border-gray-600 p-2 text-center font-normal"
>
    <p class="font-normal {{$titleColor}}" >
        {{$title}}
    </p>
    <p class="font-normal" >
        <span class="text-2xl {{$valueColor}}">
            {{$value}}
        </span>
    </p>
</div>
