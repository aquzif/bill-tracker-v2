<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $accounts = [];

    public function booted()
    {
        $this->accounts = auth()->user()->accounts()->get();

    }




}; ?>
<div>

    @foreach($accounts as $account)
        <livewire:components.category-menu-item
            :key="$category->id"
            :id="$category->id"
            :icon="$category->icon ?? 'fas-folder'"
            :title="$category->name"
            :color="$category->color"
        />

    @endforeach
</div>
