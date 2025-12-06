<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Cadastro de Cliente') }}</title>

    <link href="{{ asset('fonts/figtree.css') }}" rel="stylesheet" />

    <link href="{{ asset('library/bootstrap/bootstrap-v.5.0.2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('library/bttn/bttn-v.0.2.4.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('library/datatable/datatable-v.2.0.1.css') }}" />
    <link rel="stylesheet" href="{{ asset('library/datatable/custom.css') }}" />
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main>
            {{ $slot }}
        </main>

    </div>

    <script src="{{ asset('library/bootstrap/bootstrap-v.5.0.2.min.js') }}">
    </script>

    <script src="{{ asset('library/jquery/jquery-v.3.7.1.min.js') }}"></script>

    <script src="{{ asset('library/sweetalert2/sweetalert2-v.11.26.3.min.js') }}"></script>



    @push('cliente_index')
        <script src="{{ asset('js/clientes/index.js') }}"></script>
    @endpush

    @push('cliente_livewire')
        <script src="{{ asset('library/global-mask/global-mask-v1.14.16.min.js') }}"></script>
        <script src="{{ asset('library/global-mask/custom.js') }}"></script>

        <script src="{{ asset('library/datatable/datatable-v.2.0.5.js') }}"></script>
        <script src="{{ asset('js/clientes/livewire/tabela-cliente.js') }}"></script>

    @endpush
</body>

</html>