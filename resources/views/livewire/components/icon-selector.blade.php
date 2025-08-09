<?php

use Livewire\Attributes\Reactive;
use Livewire\Volt\Component;


new class extends Component {

    public $selectorOpen = false;
    #[Reactive]
    public string $backgroundColor = '#000000';
    public string $selectedIcon = 'fas-folder';
    public $onIconChange = '';

    public function openModal()
    {
        $this->selectorOpen = true;
    }

    public function closeModal()
    {
        $this->selectorOpen = false;
    }

    public function changeIcon($icon)
    {
        $this->selectedIcon = $icon;
        if($this->onIconChange) {
            $this->dispatch($this->onIconChange, ['icon' => $icon]);
        }
        $this->closeModal();
    }

}; ?>

<div>

    <div wire:click="openModal" class="w-10 h-10 rounded-full" style="background-color: {{$backgroundColor}}">
        <x-dynamic-component :component="$selectedIcon" class="w-4 h-4 text-white top-3 left-3 relative"/>
    </div>

    @if($selectorOpen)
        <div wire:click.self="closeModal" style="background: rgba(0,0,0,0.3)"
             class="absolute z-[1000] top-0 let-0 right-0 bottom-0 w-full h-full  ">
            <div style="width: calc(100% - 32px);height: calc(100% - 32px)" class="m-4 bg-neutral-800 rounded-xl">

                <div class="flex flex-row justify-between">
                    <div>
                        <button wire:click="closeModal" class="text-white text-2xl m-4">
                            <x-fas-times class="w-6 h-6"/>
                        </button>
                    </div>
                    <div class="text-white text-xl m-4">SELECT ICON</div>
                    <div class="w-10"></div>
                </div>

                <div class="mx-4">
                    @foreach(config('bt-icons.categories') as $cat => $icons)
                        <p class="text-neutral-400 mt-4 uppercase m-2 text-sm">{{$cat}}</p>
                        @foreach($icons as $icon)
                            <div style="background-color: {{$backgroundColor}}" wire:click="changeIcon('{{ $icon }}')"
                                 class=" m-1 inline-block p-2 rounded-full  cursor-pointer">
                                <x-dynamic-component :component="$icon" class="w-4 h-4 text-white"/>
                            </div>

                        @endforeach
                    @endforeach
                </div>

            </div>

        </div>

    @endif

</div>
