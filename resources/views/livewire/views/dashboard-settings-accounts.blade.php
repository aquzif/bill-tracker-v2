<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard')] class extends Component {

    public $accounts = [];

    public function booted()
    {
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->accounts = auth()->user()->accounts()->get();
    }

    #[On(\App\Enums\Events::CreateNewAccount->value)]
    public function createNewAccount()
    {
        $this->redirect(route('dashboard.settings.accounts.create'));
    }

    public function updateOrder($data)
    {
        foreach ($data as $item) {
            $account = auth()->user()->accounts()->find($item['value']);
            if ($account) {
                $account->update(['order' => $item['order']]);
            }
        }
        $this->refreshData();
    }

    public function gotoAccount($id) {
        $this->redirect(route('dashboard.settings.accounts.edit', ['id' => $id]));
    }



}; ?>
<div>
    <livewire:components.fab
        onClick="{{\App\Enums\Events::CreateNewAccount->value}}"
    />
    <div wire:sortable="updateOrder" wire:sortable.options="{ animation: 100 }" >
        @foreach($accounts as $account)

            <div
                wire:sortable.item="{{ $account->id }}"
                wire:sortable.handle
                wire:ignore
                wire:key="category-{{$account->id}}"
                wire:click="gotoAccount({{$account->id}})"
                class="w-full px-6 py-3 text-white rounded-xl flex flex-row justify-between mb-2" style="background-color: {{$account['color']}}"  >
                <div>
                    {{$account['name']}}
                </div>
                <div>
                    {{\App\Utils\CurrencyUtils::formatValue($account['amount'])}} {{$account['currency']}}
                </div>
            </div>

        @endforeach
    </div>
</div>
