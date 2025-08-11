<?php

use Livewire\Attributes\Reactive;
use Livewire\Volt\Component;


new class extends Component {

    public $categorySelectorOpen = false;
    public $onSelect = '';

    public $categories = [];

    #[Reactive]
    public $selectedCategory = null;


    public function mount()
    {
        $this->refreshData();
    }

    public function refreshData() {
        $this->categories = auth()->user()->categories()->get();

    }

    #[\Livewire\Attributes\On(\App\Enums\Events::OpenCategorySelectorModal->value)]
    public function openModal()
    {
        $this->categorySelectorOpen = true;
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::CloseCategorySelectorModal->value)]
    public function closeModal()
    {
        $this->categorySelectorOpen = false;
    }

    public function setCategory($name) {
//        $this->selectedCategory = $name;
        $this->dispatch($this->onSelect, ['category' => $name]);
        $this->closeModal();
    }




}; ?>

<div>
    @if($categorySelectorOpen)
        <div
{{--            wire:transition.origin.bottom--}}
            style="background: rgba(0,0,0,0.3)"
            wire:click.self="closeModal"
             class="absolute z-[2000] top-0 let-0 right-0 bottom-0 w-full h-full flex flex-col justify-between">
            <div></div>
            <div class="p-4 pb-8 bg-neutral-800 rounded-t-xl relative bottom-0">
                <div class="flex flex-row justify-between items-center" >
                    <span class=" block text-white" >Select category</span>
                    <x-fas-times class="w-6 h-6 text-white cursor-pointer" wire:click="closeModal" />
                </div>

                <div class="flex flex-row" >
                    <div class="flex flex-row overflow-x-scroll flex-wrap gap-2 mt-4"  >
                        @foreach($categories as $category)
                            @if($category['name'] === $selectedCategory)
                                <button class="text-sm border-[1px] px-2 rounded-full text-white flex flex-row" style="border-color: {{$category['color']}};background-color: {{$category['color']}}">
                                    <x-dynamic-component :component="$category['icon']" class="w-3 h-3 inline-block mt-1 mr-1" />
                                    {{$category['name']}}
                                </button>
                            @else
                                <button wire:click="setCategory('{{$category['name']}}')" class=" text-sm border-[1px] px-2 rounded-full flex flex-row" style="border-color: #404040;color: {{$category['color']}}">
                                    <x-dynamic-component :component="$category['icon']" class="w-3 h-3 inline-block mt-1 mr-1" />
                                    {{$category['name']}}
                                </button>

                            @endif

                        @endforeach
                        <button wire:click="createNewCategory" class=" text-sm border-[1px] px-2 rounded-full flex flex-row border-dotted text-nowrap" style="border-color: gray;color: gray">

                            <x-dynamic-component component="fas-plus" class="w-3 h-3 inline-block mt-1 mr-1" />
                            <div>
                                Stwórz kategorię
                            </div>
                        </button>
                    </div>
                </div>
            </div>

        </div>

    @endif

</div>
