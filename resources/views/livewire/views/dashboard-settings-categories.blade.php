<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $categories = [];
    public $deleteMode = false;

    public function booted()
    {
        $this->refreshData();
    }

    public function updateOrder($data)
    {
        foreach ($data as $item) {
            $category = auth()->user()->categories()->find($item['value']);
            if ($category) {
                $category->update(['order' => $item['order']]);
            }
        }
        $this->refreshData();
    }

    public function refreshData() {
        $this->categories = auth()->user()->categories()->get();
    }

    #[On(\App\Enums\Events::CreateNewCategory->value)]
    public function onCreateNewCategory() {
        $this->redirect(route('dashboard.settings.categories.create'));
    }


}; ?>
<div>
    <livewire:components.fab
        onClick="{{\App\Enums\Events::CreateNewCategory->value}}"
    />
    <div wire:sortable="updateOrder" wire:sortable.options="{ animation: 100 }" >

        @foreach($categories as $category)
            <div
                wire:sortable.item="{{ $category->id }}"
                wire:sortable.handle
                wire:ignore
                wire:key="category-{{$category->id}}"
            >
                <livewire:components.category-menu-item


                    :id="$category->id"
                    :icon="$category->icon ?? 'fas-folder'"
                    :title="$category->name"
                    :color="$category->color"
                />
            </div>

        @endforeach
    </div>
</div>


