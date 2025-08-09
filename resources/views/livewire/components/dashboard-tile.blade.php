<?php

use Livewire\Volt\Component;


new class extends Component {

    public $action;
    public $actionText;
    public $title;

    public function onAction() {
        $this->dispatch($this->action);
    }


}; ?>

<div class="relative rounded-xl mt-5 ">
    <div
        class="flex flex-row justify-between mb-2"
    >
        <span class="text-gray-500" >{{$title ?? 'Title'}}</span>

        @if($action ?? false && $action)
            <div>
                <button class="flex flex-row text-blue-500" wire:click="onAction" >
                    {{$actionText ?? 'Action'}}
                    <flux:icon.chevron-right class="w-4 h-4 mt-1 ml-2"  /></button>
            </div>
        @endif
    </div>
    {{ $slot ?? '' }}
</div>

