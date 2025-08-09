<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard')] class extends Component {


    public function booted()
    {

    }



}; ?>
<div>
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
            value="8 187,23 PLN"
            value-color="text-gray-400"
        />
    </livewire:components.dashboard-tile>
    <livewire:components.dashboard-tile
        title="BALANCES"
    >
        <div class="grid grid-cols-2 gap-2">
            <livewire:components.account-value-tile
                title="mBank"
                value="3 563 PLN"
                value-color="text-red-500"
                border-color="border-red-500"
                title-color="text-red-500"
            />
            <livewire:components.account-value-tile
                title="Credit agricole"
                value="1 125,27 PLN"
                value-color="text-teal-500"
                border-color="border-teal-500"
                title-color="text-teal-500"
            />
            <livewire:components.account-value-tile
                title="Revolut"
                value="168,96 PLN"
                value-color="text-neutral-500"
                border-color="border-neutral-500"
                title-color="text-neutral-500"
            />
            <livewire:components.account-value-tile
                title="Cash"
                value="3 330 PLN"
                value-color="text-neutral-400"
                border-color="border-neutral-400"
                title-color="text-neutral-400"
            />
        </div>
    </livewire:components.dashboard-tile>
    <livewire:components.dashboard-tile
        title="ACTIONS"
    >
        <div class="flex flex-row gap-2" >
            <livewire:components.dashboard-action
{{--                action="{{\App\Enums\Events::CreateExpense->value}}"--}}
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
