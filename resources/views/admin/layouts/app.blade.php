<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Jewellery Shop')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>


@include('components.navbar')


<main class="py-4">
<div class="container">
@includeWhen(session('success'),'components.alert',['type'=>'success','message'=>session('success')])
@includeWhen(session('error'),'components.alert',['type'=>'danger','message'=>session('error')])
@yield('content')
</div>
</main>


@include('components.footer')


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
