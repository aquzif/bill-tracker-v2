<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $currency = '';

    public function booted()
    {
        $this->currency = auth()->user()->default_currency;
    }



}; ?>
<div >
    <livewire:components.settings-menu-item
        title="Default currency"
        subtitle="{{$currency}}"
        icon="fas-dollar-sign"
    />
    <livewire:components.settings-menu-item
        title="Accounts"
        goto="{{route('dashboard.settings.accounts')}}"
        icon="fas-briefcase"
    />
    <livewire:components.settings-menu-item
        title="Categories"
        icon="fas-shopping-cart"
        goto="{{route('dashboard.settings.categories')}}"
    />
</div>
