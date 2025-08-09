<html
    x-cloak
    x-data="{darkMode: localStorage.getItem('dark') === 'true'}"
    x-init="$watch('darkMode', val => localStorage.setItem('dark', val))"
    x-bind:class="{'dark': darkMode}"
    lang="{{Lang::locale()}}"
>
<head>
    @livewireStyles
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bill Tracker</title>
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

    @vite('resources/css/app.css')


</head>
<body class="bg-neutral-800">
@yield('body')
@livewireScripts
@vite('resources/js/app.js')
<script src="https://npmcdn.com/flatpickr/dist/l10n/pl.js"></script>
</body>

</html>

