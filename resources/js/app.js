import '@wotz/livewire-sortablejs';
import '../../vendor/masmerise/livewire-toaster/resources/js'; // 👈

document.addEventListener('alpine:init', () => {
    Alpine.data('datepicker', (model) => ({
        value: model,
        init(){
            console.log(this.value)
            this.pickr = flatpickr(this.$refs.myDatepicker, {enableTime: true,
                locale: "pl",
                time_24hr: true,
                defaultDate: this.value,
                dateFormat: "d.m.Y H:i",

            })
            this.$watch('value', function(newValue){
                this.pickr.setDate(newValue);
            }.bind(this));
        },
        reset(){
            this.value = null;
        }
    }))
})

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js')
            .then((registration) => {
                console.log('Service Worker registered with scope: ', registration.scope);
            })
            .catch((error) => {
                console.log('Service Worker registration failed: ', error);
            });
    });
}


