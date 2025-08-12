<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;
use Masmerise\Toaster\Toaster;

new #[\Livewire\Attributes\Layout('layouts.dashboard-nopadding')] class extends Component {

    public $category = null;
    public $id = 0;
    public $selectedColor = '#000000';
    #[Validate(['categoryName' => 'required|string|max:255'])]
    public $categoryName = '';
    public $selectedIcon = 'fas-folder';

    public $availableColors = [];


    public function mount()
    {
        $this->availableColors = config('bt-icons.colors');
        $this->selectedColor = $this->availableColors[0] ?? '#000000';

        if ($this->id) {
            $this->category = \App\Models\Category::find($this->id);
            if ($this->category) {
                $this->selectedColor = $this->category->color ?? '#000000';
                $this->categoryName = $this->category->name ?? '';
                $this->selectedIcon = $this->category->icon ?? 'fas-folder';
            }
        }


    }

    public function changeColor($color)
    {
        $this->selectedColor = $color;
    }

    #[On(\App\Enums\Events::UpdateCategoryIcon->value)]
    public function updatedCategoryIcon($props)
    {
        $this->selectedIcon = $props['icon'];
    }

    public function save()
    {
        $this->validate();


        if ($this->category) {
            $this->category->name = $this->categoryName;
            $this->category->color = $this->selectedColor;
            $this->category->icon = $this->selectedIcon;

            $this->category->save();
            Toaster::success('Category updated successfully');
        } else {
            \App\Models\Category::create([
                'name' => $this->categoryName,
                'color' => $this->selectedColor,
                'icon' => $this->selectedIcon
            ]);
            Toaster::success('Category created successfully');
        }

        return redirect()->route('dashboard.settings.categories');
    }

    public function deleteCategory()
    {
        if ($this->category) {
            $this->category->delete();
        }

        return redirect()->route('dashboard.settings.categories');
    }


}; ?>
<div class="mx-4 my-8 flex flex-col justify-between" style="height: calc(100% - 208px)">

    <div>
        <div class="flex flex-row items-center justify-between mb-4 items-start">
            <livewire:components.icon-selector
                :backgroundColor="$selectedColor"
                :selectedIcon="$selectedIcon"
                onIconChange="{{\App\Enums\Events::UpdateCategoryIcon->value}}"
            />
            <div style="width: calc(100% - 56px);">
                <input type="text"
                       wire:model="categoryName"
                       class="border-[1px] border-neutral-700 rounded-lg p-2 block w-full"
                       style=" color:{{$selectedColor}}"
                />
                @error('categoryName')
                <span class="relative text-red-500 text-sm block">{{ $message }}</span>
                @enderror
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
        @if($this->category && $this->category->id)
            <button
                class="w-10 block py-2 rounded-xl"
                wire:confirm="Are you sure you want to delete category {{$category['name']}}?"
                wire:click="deleteCategory"
                style="background-color: red; color: white;"
            >
                <x-fas-trash class="w-4 ml-3 h-4"/>
            </button>
        @endif
        <button
            class="w-1/2 block py-2 rounded-xl"
            wire:click="save"
            style="background-color: {{$selectedColor}}; color: white;"
        >Save
        </button>
    </div>
</div>
