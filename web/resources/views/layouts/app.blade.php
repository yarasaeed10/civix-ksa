{{--
    Main layout (RTL, Arabic, dark theme). Usage in a page:
        @extends('layouts.app')
        @section('title', 'عنوان الصفحة')
        @section('content') ... @endsection
--}}
@php
    // Nav links. A route that does not exist yet falls back to "#".
    $nav = [
        ['label' => 'الرئيسية',        'route' => 'home'],
        ['label' => 'بلّغ الآن',        'route' => 'reports.create'],
        ['label' => 'تتبع بلاغ',        'route' => 'reports.track'],
        ['label' => 'دخول الموظفين',   'route' => 'staff.login'],
    ];
    $pageTitle = trim(View::yieldContent('title'));
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080F1C">
    <title>{{ $pageTitle ? $pageTitle.' · ' : '' }}CIVIX KSA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/civix.css') }}">
</head>
<body>
    <a href="#main" class="sr-only">تخطَّ إلى المحتوى</a>

    <header class="site-header">
        <div class="container site-header__inner">
            <x-logo :href="url('/')" />

            <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="القائمة"
                    onclick="const n=document.getElementById('site-nav');const o=n.classList.toggle('is-open');this.setAttribute('aria-expanded',o)">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>

            <nav id="site-nav" class="nav" aria-label="القائمة الرئيسية">
                <ul class="nav__list">
                    @foreach($nav as $item)
                        @php $exists = Route::has($item['route']); @endphp
                        <li>
                            <a href="{{ $exists ? route($item['route']) : '#' }}"
                               @class(['nav__link', 'is-active' => $exists && request()->routeIs($item['route'])])
                               @if($exists && request()->routeIs($item['route'])) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <x-logo :href="url('/')" />
            <p>منصة بلاغات المدن في المملكة. صوّرها، والباقي علينا.</p>
            <p class="muted">© {{ date('Y') }} <span lang="en">CIVIX KSA</span></p>
        </div>
    </footer>
</body>
</html>
