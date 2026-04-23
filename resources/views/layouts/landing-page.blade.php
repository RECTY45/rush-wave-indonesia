@extends('layouts.base')

@section('title', $title)

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#9BCB3C',
                        'primary-bright': '#B5FF00',
                        accent: 'rgb(109, 201, 27)',
                    }
                }
            }
        }
    </script>
@endpush

@section('content')
    <div class="page landing-page-wrapper">
        <x-frontend.header />
        
        <main>
            {{ $slot }}
        </main>

        <x-frontend.footer />
    </div>
@endsection

@push('scripts')
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="{{ asset('js/landing.js') }}"></script>
@endpush

