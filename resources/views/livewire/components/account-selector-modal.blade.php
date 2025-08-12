<?php

use Livewire\Attributes\Reactive;
use Livewire\Volt\Component;


new class extends Component {

    public $accountSelectorOpen = false;
    public $onSelect = '';

    public $accounts = [];

    #[Reactive]
    public $selectedAccount = null;


    public function mount()
    {
        $this->refreshData();
    }

    public function refreshData() {
        $this->accounts = auth()->user()->accounts()->get();

    }

    #[\Livewire\Attributes\On(\App\Enums\Events::OpenAccountSelectorModal->value)]
    public function openModal()
    {
        $this->accountSelectorOpen = true;
    }

    #[\Livewire\Attributes\On(\App\Enums\Events::CloseAccountSelectorModal->value)]
    public function closeModal()
    {
        $this->accountSelectorOpen = false;
    }

    public function setAccount($name) {
//        $this->selectedCategory = $name;
        $this->dispatch($this->onSelect, ['account' => $name]);
        $this->closeModal();
    }




}; ?>

<div>
    @if($accountSelectorOpen)
        <div
{{--            wire:transition.origin.bottom--}}
            style="background: rgba(0,0,0,0.3)"
            wire:click.self="closeModal"
             class="fixed z-[2000] top-0 let-0 right-0 bottom-0 w-full h-full flex flex-col justify-between">
            <div></div>
            <div class="p-4 pb-8 bg-neutral-800 rounded-t-xl relative bottom-0">
                <div class="flex flex-row justify-between items-center" >
                    <span class=" block text-white" >Select account</span>
                    <x-fas-times class="w-6 h-6 text-white cursor-pointer" wire:click="closeModal" />
                </div>

                <div class="flex flex-row" >
                    <div class="flex flex-row overflow-x-scroll flex-wrap gap-2 mt-4"  >
                        @foreach($accounts as $account)
                            <div wire:key="account-{{$account['id']}}">
                                @if($account['name'] === $selectedAccount)
                                    <button class="text-sm border-[1px] px-2 mb-1 rounded text-white" style="border-color: {{$account['color']}};background-color: {{$account['color']}}">
                                        {{$account['name']}}
                                    </button>
                                @else
                                    <button wire:click="setAccount('{{$account['name']}}')" class="mb-1 text-sm border-[1px] px-2 rounded" style="border-color: {{$account['color']}};color: {{$account['color']}}">
                                        {{$account['name']}}
                                    </button>
                                @endif
                            </div>

                        @endforeach
                        <button wire:click="createNewAccount" class="mb-1 text-sm border-[1px] px-2 rounded border-dotted" style="border-color: gray;color: gray">

                            <x-dynamic-component component="fas-plus" class="w-3 h-3 inline-block mr-1" />
                            Stwórz konto
                        </button>
                    </div>
                </div>
            </div>

        </div>

    @endif

</div>
