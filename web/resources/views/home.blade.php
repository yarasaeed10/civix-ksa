@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container">
            <x-logo :text="false" class="hero__mark" />
            <h1 class="hero__title">صوّرها، <span class="text-gradient">والباقي علينا</span></h1>
            <p class="hero__lead">
                شفت حفرة أو تسريب مياه أو إنارة معطلة؟ صوّرها وأرسلها.
                المنصة تعرف نوع المشكلة وتوصّلها للجهة المختصة في مدينتك، وأنت تتابع بلاغك برقم.
            </p>
            <x-button size="lg" :href="Route::has('reports.create') ? route('reports.create') : '#'">بلّغ الآن</x-button>
        </div>
    </section>

    <section class="container" aria-labelledby="features-title">
        <h2 id="features-title" class="sr-only">مميزات المنصة</h2>
        <div class="features">
            <x-card title="بلاغ بصورة وحدة" interactive>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
                </x-slot:icon>
                <p>بدون نموذج طويل. الذكاء الاصطناعي يعرف نوع المشكلة وخطورتها ويكتب الوصف عنك.</p>
            </x-card>

            <x-card title="بدون اسم" interactive>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg>
                </x-slot:icon>
                <p>أنت تختار: يظهر اسمك أو لا. بلّغ براحتك وبدون إحراج مع الجيران.</p>
            </x-card>

            <x-card title="تتبع البلاغ" interactive>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/><path d="M11 8v3l2 2"/></svg>
                </x-slot:icon>
                <p>يوصلك رقم للبلاغ، وتقدر تعرف حالته أول بأول: استلام، معالجة، ثم حل.</p>
            </x-card>
        </div>
    </section>
@endsection
