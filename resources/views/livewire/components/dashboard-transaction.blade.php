<?php

use App\Models\Entry;
use Livewire\Attributes\On;
use Livewire\Volt\Component;


new class extends Component {

    public $data;

    public function handleClick()
    {
        if ($this->data['type'] == 'expense') {
            $this->dispatch(\App\Enums\Events::ExpenseStartEdit->value, $this->data['id']);
        }
    }

    #[On(\App\Enums\Events::EntryUpdated->value)]
    public function updatedEntry($params)
    {
        if($this->data['id'] != $params['id']) {
            return;
        }
        $this->data = Entry::find($this->data['id']);
    }

}; ?>


<div>
    <div
        wire:click="handleClick"
        class="border-[1px] border-gray-600 rounded-xl px-3 py-2 flex flex-row justify-between"
    >
        <div class="flex flex-row items-center">
            @if($data['type'] == 'expense')
                <div class="w-6 h-6 rounded-full" style="background-color: {{$data->category()['color']}}">
                    <x-dynamic-component
                        :component="$data->category()['icon']"
                        class="w-4 h-4 mt-1 text-white m-auto"
                    />
                </div>

            @endif
            <div class="text-sm text-gray-200 ml-2">
                {{$data['comment']}}
            </div>
        </div>
        <div class="text-right">
            <div class="text-white">
                {{\App\Utils\CurrencyUtils::formatValue($data->amount)}} {{$data->account()['currency']}}
            </div>
            <div class="text-neutral-700 text-sm">
                {{$data->account()['name']}}
            </div>
        </div>

    </div>

</div>
