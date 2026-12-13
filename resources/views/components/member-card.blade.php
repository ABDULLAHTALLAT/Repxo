@props(['member'])
{{-- بطاقة عضوية بكود QR فريد لكل مشترك --}}
<div class="id-card">
    <div class="id-top"><img src="{{ asset('brand/logo-light.svg') }}" alt="{{ config('gym.name') }}"></div>
    <div class="id-name">{{ $member->name }}</div>
    <div class="id-code">{{ $member->code }}</div>
    <div class="id-qr"><div data-qr="{{ $member->qr_token }}"></div></div>
    <div class="id-token" dir="ltr">{{ $member->qr_token }}</div>
</div>
