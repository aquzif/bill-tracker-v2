<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Masmerise\Toaster\Toaster;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $account = null;
    public $id = 0;
    public $selectedColor = '#000000';
    #[Validate(['accountName' => 'required|string|max:255'])]
    public $accountName = '';
    public $accountCurrency = '';

    #[Validate(['accountAmount' => 'numeric|required'])]
    public $accountAmount = 0;

    public $availableColors = [];


    public function mount()
    {
        $this->availableColors = config('bt-icons.colors');
        $this->selectedColor = $this->availableColors[0] ?? '#000000';

        if ($this->id) {
            $this->account = \App\Models\Account::find($this->id);
            if ($this->account) {
                $this->selectedColor = $this->account->color ?? '#000000';
                $this->accountAmount = $this->account->amount ?? 0;
                $this->accountName = $this->account->name ?? '';
                $this->accountCurrency = $this->account->currency ?? '';

            }
        } else {
            $this->accountCurrency = auth()->user()->default_currency;
        }


    }

    public function changeColor($color)
    {
        $this->selectedColor = $color;
    }


    public function save()
    {

        $this->validate();

        if ($this->account) {
            $this->account->name = $this->accountName;
            $this->account->color = $this->selectedColor;
            $this->account->currency = $this->accountCurrency;
            $this->account->amount = $this->accountAmount;

            $this->account->save();
            Toaster::success('Account updated successfully');
        } else {
            \App\Models\Account::create([
                'name' => $this->accountName,
                'color' => $this->selectedColor,
                'amount' => $this->accountAmount,
                'currency' => $this->accountCurrency,
                'user_id' => auth()->id(),
            ]);
            Toaster::success('Account created successfully');
        }

        return redirect()->route('dashboard.settings.accounts');
    }

    public function deleteAccount()
    {
        if ($this->category) {
            $this->category->delete();
        }

        return redirect()->route('dashboard.settings.accounts');
    }

    #[On(\App\Enums\Events::UpdatedAccountCurrency->value)]
    public function updatedAccountCurrency($props)
    {
        $this->accountCurrency = $props['curr'];
    }


}; ?>
<div class="mx-4 my-8 flex flex-col justify-between" style="height: calc(100% - 208px)">

    <div>
        <div class="rounded-xl mb-4 p-4 items-start" style="background-color: {{$selectedColor}}">

            <div class="w-full mb-4">
                <input type="text"
                       wire:model="accountName"
                       class=" rounded-lg p-2 block w-full text-white"
                       style=" background-color: rgba(0,0,0,0.2)"/>
                @error('accountName')
                <span class="relative text-white text-sm block">{{ $message }}</span>
                @enderror
            </div>
            <div class="w-full flex flex-row gap-2">
                <div style="width: calc(100% - 40px)">
                    <input type="number"
                           wire:model="accountAmount"
                           class=" rounded-lg p-2 block w-full text-white"
                           style=" background-color: rgba(0,0,0,0.2)"
                    />
                    @error('accountAmount')
                    <span class="relative text-white text-sm block">{{ $message }}</span>
                    @enderror
                </div>
                <livewire:components.currency-selector
                    :selectedCurrency="$accountCurrency"
                    :onCurrencyChange="\App\Enums\Events::UpdatedAccountCurrency->value"
                />

            </div>
        </div>
        <p class="text-white">Color</p>
        @foreach($availableColors as $color)
            <div wire:click="changeColor('{{ $color }}')" class="inline-block m-1 cursor-pointer"
                 style="width: 30px; height: 30px; background-color: {{ $color }}; border-radius: 50%;">
                @if($selectedColor == $color)
                    <x-fas-check class="w-4 h-4 text-white m-2"/>
                @endif
            </div>

        @endforeach
    </div>
    <div class="flex flex-row justify-center gap-4">
        @if($this->account && $this->account->id)
            <button
                class="w-10 block py-2 rounded-xl"
                wire:confirm="Are you sure you want to delete account {{$account['name']}}?"
                wire:click="deleteAccount"
                style="background-color: red; color: white;"
            >
                <x-fas-trash class="w-4 ml-3 h-4"/>
            </button>
        @endif
        <button
            class="w-1/2 block py-2 rounded-xl"
            wire:click="save()"
            style="background-color: {{$selectedColor}}; color: white;"
        >Save
        </button>
    </div>
</div>
