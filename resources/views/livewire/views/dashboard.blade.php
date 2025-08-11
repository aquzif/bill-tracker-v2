<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard')] class extends Component {

    public $accounts = [];
    public $defaultCurrency = 'PLN';
    public $sumValue = 0;

    public $expenseOpen = false;

    public function booted()
    {
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->accounts = auth()->user()->accounts()->get();
        $this->defaultCurrency = auth()->user()->default_currency;

        foreach ($this->accounts as $item) {
            if($item->currency === $this->defaultCurrency) {
                $this->sumValue += $item->amount;
            } else {
                $this->sumValue += \App\Utils\CurrencyUtils::convert($item['currency'], $this->defaultCurrency, $item->amount);
            }
        }

    }

    #[On(\App\Enums\Events::OpenExpenseModal->value)]
    public function openExpenseModal()
    {
        $this->expenseOpen = true;
    }


    public function updatedExpenseOpen()
    {
        dd('Expense modal updated:', $this->expenseOpen);
    }



}; ?>
<div>
    <livewire:components.expense-modal
        :selectorOpen="$expenseOpen"
    />

    <livewire:components.dashboard-tile
        action="{{\App\Enums\Events::GoToStatistics->value}}"
        action-text="Show all"
        title="INSIGHTS"
    >
        <livewire:components.summary-value-tile
            title="Total monthly expenses"
            value="127,53 PLN"
            value-color="text-pink-600"
        />
        <livewire:components.summary-value-tile
            title="Net worth"
            value="{{\App\Utils\CurrencyUtils::formatValue($this->sumValue)}} {{$defaultCurrency}}"
            value-color="text-gray-400"
        />
    </livewire:components.dashboard-tile>
    <livewire:components.dashboard-tile
        title="BALANCES"
    >
        <div class="grid grid-cols-2 gap-2">

            @foreach($accounts as $account)
                <livewire:components.account-value-tile
                    :key="$account->id"
                    :title="$account->name"
                    :value="\App\Utils\CurrencyUtils::formatValue($account->amount) . ' ' . $account->currency"
                    :value-color="$account->color"
                    :border-color="$account->color"
                    :title-color="$account->color"
                />

            @endforeach


        </div>
    </livewire:components.dashboard-tile>
    <livewire:components.dashboard-tile
        title="ACTIONS"
    >
        <div class="flex flex-row gap-2">
            <livewire:components.dashboard-action
                                action="{{\App\Enums\Events::OpenExpenseModal->value}}"
                color="purple-700"
                icon="far-square-minus"
                title="Expense"
            />
            <livewire:components.dashboard-action
                {{--                action="{{\App\Enums\Events::CreateExpense->value}}"--}}
                color="green-700"
                icon="far-square-plus"
                title="Top up"
            />
            <livewire:components.dashboard-action
                {{--                action="{{\App\Enums\Events::CreateExpense->value}}"--}}
                color="yellow-600"
                icon="fas-arrow-right-arrow-left"
                title="Transfer"
            />
            <livewire:components.dashboard-action
                {{--                action="{{\App\Enums\Events::CreateExpense->value}}"--}}
                color="cyan-600"
                icon="fas-receipt"
                title="Receipt"
            />


        </div>
    </livewire:components.dashboard-tile>
</div>
