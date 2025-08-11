<?php

use Livewire\Attributes\Reactive;
use Livewire\Volt\Component;


new class extends Component {

    public $selectorOpen = false;
    public string $selectedCurrency = '';
    public $onCurrencyChange = '';
    public $searchInput = '';

    public $availableCurrencies = [];

    public function mount()
    {
        $this->availableCurrencies = \App\Models\Currency::all();
        $this->reorderCurrencies();
    }

    public function openModal()
    {
        $this->selectorOpen = true;
    }

    public function closeModal()
    {
        $this->selectorOpen = false;
    }

    public function changeCurrency($currency)
    {
        $this->selectedCurrency = $currency;
        if($this->onCurrencyChange) {
            $this->dispatch($this->onCurrencyChange, ['curr' => $currency]);
        }
        $this->closeModal();
    }


    public function updatedSearchInput()
    {
        $this->availableCurrencies = \App\Models\Currency::where('name', 'like', '%' . $this->searchInput . '%')
            ->orWhere('code', 'like', '%' . $this->searchInput . '%')->get();
        $this->reorderCurrencies();
    }

    public function reorderCurrencies() {

        //make default currency the first one in the list
        $defaultCurrency = auth()->user()->default_currency;
        $this->availableCurrencies = $this->availableCurrencies->sortBy(function ($currency) use ($defaultCurrency) {
            return $currency->Code === $defaultCurrency ? 0 : 1;
        })->values();



    }



}; ?>

<div>

    <div wire:click="openModal" class="w-10 h-10 rounded-full text-white px-1 py-2 text-center " style=" background-color: rgba(0,0,0,0.2)" >
        {{$selectedCurrency}}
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
                    <input type="text"
                       placeholder="search"
                       wire:model.live.debounce.250ms="searchInput"
                       class="border-[1px] border-neutral-700 rounded-lg p-2 block w-full text-white"
                    />
                    <div class="overflow-y-auto scroll-hidden" style="height: calc(100% - 120px)" >
                        @foreach($availableCurrencies as $currency)
                            <div wire:click="changeCurrency('{{$currency['Code']}}')" class="m-1 cursor-pointer text-white flex flex-row justify-between py-2">
                                <div>
                                    {{$currency['Name']}}
                                </div>
                                @if($currency['Code'] == $selectedCurrency)
                                    <div class="text-blue-500" >
                                        {{$currency['Code']}}
                                    </div>
                                @else
                                    <div>
                                        {{$currency['Code']}}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>


{{--                    @foreach(config('bt-icons.categories') as $cat => $icons)--}}
{{--                        <p class="text-neutral-400 mt-4 uppercase m-2 text-sm">{{$cat}}</p>--}}
{{--                        @foreach($icons as $icon)--}}
{{--                            <div style="background-color: {{$backgroundColor}}" wire:click="changeIcon('{{ $icon }}')"--}}
{{--                                 class=" m-1 inline-block p-2 rounded-full  cursor-pointer">--}}
{{--                                <x-dynamic-component :component="$icon" class="w-4 h-4 text-white"/>--}}
{{--                            </div>--}}

{{--                        @endforeach--}}
{{--                    @endforeach--}}
                </div>

            </div>

        </div>

    @endif

</div>
