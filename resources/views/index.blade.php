<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        @vite('resources/css/app.css')
        <title>Simple Lister</title>
        <link rel="icon" type="image/jpg" href="{{ asset('img/icon.jpg')}}">
    </head>
    <body x-data="{view : form}">
        <x-navbar></x-navbar>
        @livewire('form')
        <x-toolbar :orders="$orders"></x-toolbar>
        @livewire('TableActive')
        @livewire('TableFinish')
        <x-footer></x-footer>
        <script src="https://unpkg.com/flowbite@latest/dist/flowbite.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    </body>
</html>