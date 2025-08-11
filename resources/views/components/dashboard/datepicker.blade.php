{{--
<div x-data="datepicker(@entangle($attributes->wire('model')))" class="relative">
    <div class="flex flex-col">
        <div class="flex items-center gap-2">
            <input type="text" class="w-33" x-ref="myDatepicker" x-model="value">
            <span class="cursor-pointer underline" x-on:click="reset">

            </span>
        </div>
    </div>
</div>
--}}

{{--{{$attributes}}--}}
<input type="datetime-local"
       id="meeting-time"
       name="meeting-time" value="2018-06-12T19:30"  />
