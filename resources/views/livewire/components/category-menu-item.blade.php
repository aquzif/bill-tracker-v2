<?php

use Livewire\Volt\Component;


new class extends Component {

    public $id = 0;
    public $icon = 'fas-folder';
    public $title = 'Default title';
    public $color = '#000000';


    public function onGoto() {
        if($this->id)
            $this->redirect(route('dashboard.settings.categories.edit', ['id' => $this->id]));
    }


}; ?>


<div
    class="border-b-[1px] border-neutral-700 flex flex-row justify-between cursor-pointer"
    wire:click="onGoto"
>
    <div class="flex flex-row text-gray-400" >
        <div class="w-8 h-8 rounded-full m-3" style="background-color: {{$color}}" >
            <x-dynamic-component :component="$icon" wire:sortable.handle class="w-4 h-4 text-white m-2" />
        </div>
        <div class="flex flex-col" >
            <span style="color: {{$color}}" class="block text-[15px] mt-4">{{$title}}</span>
        </div>
    </div>

    <x-fas-chevron-right class="w-4 h-4 text-gray-400 mt-5 mr-2" />

</div>
