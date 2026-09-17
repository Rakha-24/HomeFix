@props([
    'title' => null,
    'metaDescription' => null,
    'ogImage' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',
    'bodyClass' => null,
])

@php
    $pageTitle = $title
        ? $title.' — HomeFix'
        : 'HomeFix — Reliable Home Care, Done Right';
    $description = $metaDescription
        ?? 'HomeFix provides dependable home care and repair services — regular and deep cleaning, AC maintenance, plumbing and electrical repair, furniture assembly, pest control, and general maintenance for your home.';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <meta property="og:site_name" content="HomeFix">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#5c6e4f">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['bg-paper text-ink antialiased', $bodyClass])>
    <a href="#main"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-sage-dark focus:px-5 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg">
        Skip to content
    </a>

    <x-navbar />

    <main id="main">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>