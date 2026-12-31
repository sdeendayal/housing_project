@extends('physical-possession.layouts.app')

@section('bodyClass', 'pp-body-auth')

@php
    $loginType = $loginType ?? 'user';
    $isOfficer = in_array($loginType, ['officer', 'dtp']);
    
    if ($loginType === 'dtp') {
        $bgImage = asset('images/citizen-login/dtp_bg.jpg');
    } else {
        $bgImage = asset('images/citizen-login/mmsay_30gaj_house.jpg');
    }
@endphp

@section('content')
@include('partials.executive-auth-loader', [
    'loaderAccent' => 'royal',
    'loaderBadge' => ($loginType ?? 'user') === 'dtp' ? 'DTP • Officer Portal' : 'Site Engineer • Officer Portal',
    'openTitle' => ($loginType ?? 'user') === 'dtp' ? 'DTP Login Gateway' : 'Physical Possession Login',
    'openSubtitle' => 'Loading secure officer login portal...',
    'step1' => 'Verify',
    'step2' => 'Encrypt',
    'step3' => 'Ready',
    'showOnLoad' => true,
    'openMinMs' => 650,
    'openMaxMs' => 1500,
])
@include('partials.login-home-button')
<div class="pp-auth-page">
    <div class="pp-auth-bg" aria-hidden="true">
        <img src="{{ $bgImage }}" alt="">
    </div>

    <div class="pp-auth-inner">
        <div class="pp-auth-card {{ $isOfficer ? 'pp-auth-card--officer' : '' }}">
            <header class="pp-auth-card__head">
                <div class="pp-auth-card__logo">
                    <img src="{{ asset('Haryana_emblem.png') }}" alt="Government of Haryana">
                </div>
                <p class="pp-auth-card__dept mb-0 notranslate" translate="no">
                    <span class="lang-show-en">Government of Haryana</span>
                    <span class="lang-show-hi">हरियाणा सरकार</span>
                </p>
                <p class="pp-auth-card__scheme mb-0 notranslate" translate="no">
                    <span class="lang-show-en">Housing For All — Physical Possession Portal</span>
                    <span class="lang-show-hi">हाउसिंग फॉर ऑल — भौतिक कब्ज़ा पोर्टल</span>
                </p>
                @unless($isOfficer)
                    <span class="pp-auth-chip">New Portal</span>
                @endunless
                <h1 class="pp-auth-card__title">
                    @yield('authHeading', $isOfficer ? 'Officer Login' : 'User Login')
                </h1>
                <p class="pp-auth-card__hint mb-0">
                    @yield('authSubheading', $isOfficer ? 'Department officer mobile & captcha to receive OTP' : 'Mobile number & captcha to receive OTP')
                </p>
            </header>

            <div class="pp-auth-card__body">
                @yield('loginForm')
            </div>

            <footer class="pp-auth-card__foot">
                <div class="pp-auth-features">
                    <span><i class="bi bi-shield-check"></i> Secure</span>
                    <span><i class="bi bi-cloud-upload"></i> Upload</span>
                    <span><i class="bi bi-graph-up"></i> Track</span>
                </div>
                <a href="{{ route('pp.landing') }}" class="pp-auth-back">
                    <i class="bi bi-arrow-left"></i> Back to Home
                </a>
            </footer>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush
