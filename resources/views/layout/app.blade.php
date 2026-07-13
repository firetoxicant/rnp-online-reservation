<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title') - RNP Transport</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet" />
    
    <link rel="stylesheet" href="{{asset('assets/izitoast/css/iziToast.min.css')}}">
    <script src="{{asset('assets/izitoast/js/iziToast.min.js')}}"></script>
</head>

<body>
    @include('layout.sidebar')

    <div class="main-content min-vh-100 d-flex flex-column">
        
        @include('layout.header')

        <main class="p-3 p-lg-4 flex-grow-1">
            @yield('content')
        </main>

        @include('layout.footer')
    </div>

    @if(session('success'))
    <script>
        iziToast.success({
        title: 'Berhasil',
        message: '{{session('success')}}',
        position: 'topRight'
        });
    </script>
    @elseif(session('error'))
    <script>
        iziToast.error({
        title: 'Gagal',
        message: '{{session('error')}}',
        position: 'topRight'
        });
    </script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>