<?php

use Livewire\Volt\Component;


new class extends Component {

    public $refreshed = false;
    public $routeIsDeletable = false;
    public $deleteModel = false;

    public function booted()
    {
        if($this->refreshed) return;
        $this->routeIsDeletable = request()->routeIs('dashboard.settings.accounts') ||
            request()->routeIs('dashboard.settings.categories');


        //todo: temporary disable delete for categories
        $this->routeIsDeletable = false;
        $this->refreshed = true;
    }

    public function handleDeletable()
    {
        $this->dispatch(\App\Enums\Events::ToggleDeleteCategory->value);
        $this->deleteModel = !$this->deleteModel;
    }



}; ?>

<div>
    <div
        class="fixed top-0 p-4 flex justify-between w-full bg-neutral-800 z-50"
    >
        <div class="w-5" >

        </div>
        <div class="text-white text-2xl" >BILL TRACKER</div>
        <div class="w-5" >
            @if($routeIsDeletable)
                <div wire:click="handleDeletable" >
                    @if($deleteModel)
                        <x-dynamic-component component="fas-check" class="w-5 h-5 my-1.5 text-green-600"/>
                    @else
                        <x-dynamic-component component="fas-trash" class="w-5 h-5 my-1.5 text-red-500"/>
                    @endif
                </div>
            @endif
        </div>
    </div>
    <div class="h-12" ></div>
</div>
