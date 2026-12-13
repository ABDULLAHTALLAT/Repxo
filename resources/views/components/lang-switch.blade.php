@props(['class' => 'btn-light'])
{{-- زر تبديل اللغة عربي / English --}}
<a href="{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="btn btn-sm {{ $class }} lang-switch" title="Language"><i class="bi bi-translate"></i> {{ app()->getLocale() === 'ar' ? 'English' : 'عربي' }}</a>
