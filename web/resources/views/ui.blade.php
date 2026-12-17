{{-- Design system preview: every base component in one page. Route: /ui --}}
@extends('layouts.app')

@section('title', 'مكونات الواجهة')

@php
    $colors = [
        'primary-bg' => '#080F1C', 'secondary-bg' => '#0B1628', 'card-bg' => '#111E32',
        'elevated-card' => '#172943', 'border' => '#243650', 'primary-cyan' => '#00C8F0',
        'electric-blue' => '#00A9FF', 'soft-cyan' => '#65DFFF', 'primary-text' => '#F4F8FF',
        'secondary-text' => '#A8B8CC', 'muted-text' => '#71839B', 'success' => '#00D6A0',
        'warning' => '#FFB547', 'danger' => '#FF5263', 'purple-accent' => '#9B83FF',
    ];
    $cities = ['jeddah' => 'جدة', 'riyadh' => 'الرياض', 'dammam' => 'الدمام'];
@endphp

@section('content')
    <div class="container" style="padding-top: var(--space-6)">
        <h1>مكونات الواجهة</h1>
        <p>صفحة مراجعة لكل مكونات التصميم الأساسية في <span lang="en">CIVIX KSA</span>.</p>

        <section class="ui-section">
            <h2>الشعار <code lang="en">x-logo</code></h2>
            <div class="ui-row" style="gap: var(--space-6)">
                <x-logo />
                <x-logo size="lg" />
                <x-logo :text="false" />
            </div>
        </section>

        <section class="ui-section">
            <h2>الألوان</h2>
            <div class="swatches">
                @foreach($colors as $name => $hex)
                    <div class="swatch">
                        <div class="swatch__color" style="background: var(--{{ $name }})"></div>
                        <div class="swatch__meta"><code>--{{ $name }}</code><code>{{ $hex }}</code></div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="ui-section">
            <h2>الخطوط</h2>
            <x-card>
                <h1 style="margin-bottom: var(--space-2)">صوّرها، والباقي علينا</h1>
                <h2>عنوان فرعي بخط <span lang="en">Cairo</span></h2>
                <h3>عنوان صغير</h3>
                <p>نص عادي باللون الثانوي. الأرقام والكلمات الإنجليزية مثل <span lang="en">CIVIX KSA 2026</span> تظهر بخط <span lang="en">Plus Jakarta Sans</span>.</p>
                <p class="muted">نص خافت للملاحظات.</p>
            </x-card>
        </section>

        <section class="ui-section">
            <h2>الأزرار <code lang="en">x-button</code></h2>
            <div class="ui-row">
                <x-button>أساسي</x-button>
                <x-button variant="secondary">ثانوي</x-button>
                <x-button variant="danger">حذف</x-button>
                <x-button disabled>معطّل</x-button>
            </div>
            <div class="ui-row" style="margin-top: var(--space-4)">
                <x-button size="sm">صغير</x-button>
                <x-button>متوسط</x-button>
                <x-button size="lg">بلّغ الآن</x-button>
                <x-button variant="secondary" href="#">رابط بشكل زر</x-button>
            </div>
            <div style="margin-top: var(--space-4); max-width: 360px">
                <x-button block>زر بعرض كامل</x-button>
            </div>
        </section>

        <section class="ui-section">
            <h2>شارات حالة البلاغ <code lang="en">x-badge</code></h2>
            <div class="ui-row">
                @foreach(\App\Enums\ReportStatus::cases() as $status)
                    <x-badge :status="$status" />
                @endforeach
            </div>
        </section>

        <section class="ui-section">
            <h2>البطاقات <code lang="en">x-card</code></h2>
            <div class="ui-grid ui-grid--3">
                <x-card title="بطاقة عادية">
                    <p>محتوى البطاقة على خلفية <code lang="en">card-bg</code>.</p>
                </x-card>
                <x-card title="بطاقة مرفوعة" elevated>
                    <p>خلفية <code lang="en">elevated-card</code> مع ظل.</p>
                </x-card>
                <x-card title="حفرة في الطريق" interactive>
                    <p class="muted" style="margin-bottom: var(--space-3)">حي الروضة، جدة · <span lang="en" dir="ltr">#CVX-1042</span></p>
                    <x-badge status="in_progress" />
                </x-card>
            </div>
        </section>

        <section class="ui-section">
            <h2>حقول النماذج <code lang="en">x-input</code> و <code lang="en">x-select</code></h2>
            <x-card>
                <div class="ui-grid ui-grid--2">
                    <x-input name="tracking_code" label="رقم البلاغ" placeholder="CVX-1042" hint="الرقم اللي وصلك بعد إرسال البلاغ" required dir="ltr" />
                    <x-select name="city" label="المدينة" :options="$cities" placeholder="اختر المدينة" required />
                    <x-input name="email" type="email" label="البريد الإلكتروني (اختياري)" placeholder="name@example.com" dir="ltr" />
                    <x-select name="city_selected" label="مدينة محددة مسبقاً" :options="$cities" selected="riyadh" />
                    <x-input name="disabled_field" label="حقل معطّل" value="لا يمكن تعديله" disabled />
                    <x-select name="disabled_select" label="قائمة معطّلة" :options="$cities" disabled />
                </div>
                <div class="field field--error">
                    <label class="field__label" for="err-demo">حقل فيه خطأ</label>
                    <input class="input" id="err-demo" value="CVX-??" aria-invalid="true" dir="ltr">
                    <span class="field__error">رقم البلاغ غير صحيح</span>
                </div>
            </x-card>
        </section>
    </div>
@endsection
