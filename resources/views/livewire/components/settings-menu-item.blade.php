<?php

use Livewire\Volt\Component;


new class extends Component {


    public $title = 'Default currency';
    public $subtitle = '';
    public $icon = 'fas-dollar-sign';
    public $goto = '';


    public function onGoto() {
        if($this->goto)
            $this->redirect($this->goto);
    }



}; ?>


<div
    class="border-b-[1px] border-neutral-700 flex flex-row justify-between cursor-pointer"
    wire:click="onGoto"
>
    <div class="flex flex-row text-gray-400" >
        <x-dynamic-component :component="$icon" class="w-5 h-5 text-white m-3" />
        <div class="flex flex-col" >
            <span class="block text-white text-[13px] {{$subtitle ? 'mt-1' : 'mt-3'}}">{{$title}}</span>
            @if($subtitle)
                <span class="block text-gray-400 text-[11px] ">{{$subtitle}}</span>
            @endif
        </div>
    </div>

    <x-fas-chevron-right class="w-4 h-4 text-gray-400 mt-3 mr-2" />

</div>
