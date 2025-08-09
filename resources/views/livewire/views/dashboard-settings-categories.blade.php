<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $categories = [];

    public function booted()
    {
        $this->categories = \App\Models\Category::all();

    }




}; ?>
<div>

    @foreach($categories as $category)
        <livewire:components.category-menu-item
            :key="$category->id"
            :id="$category->id"
            :icon="$category->icon ?? 'fas-folder'"
            :title="$category->name"
            :color="$category->color"
        />

    @endforeach
</div>
