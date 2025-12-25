@extends('front.layouts.app')

@section('title', 'Home - StarTech Clone')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/banner.css') }}">
@endpush

@section('content')
<!-- ================= BANNER SECTION ================= -->
<div class="container banner-section">
    <div class="banner-container">
        <!-- Main Banner Slider (70%) -->
        <div class="main-banner">
            <div class="banner-slider">
                <!-- Slide 1 -->
                <div class="banner-slide active">
                    <img src="{{ asset('images/banners/big-banner.png') }}" alt="Banner 1">
                </div>
                <!-- Slide 2 -->
                <div class="banner-slide">
                    <img src="{{ asset('images/banners/big-banner-2.png') }}" alt="Banner 2">
                </div>
                <!-- Slide 3 -->
                <div class="banner-slide">
                    <img src="{{ asset('images/banners/big-banner-3.png') }}" alt="Banner 3">
                </div>
                <!-- Slide 4 -->
                <div class="banner-slide">
                    <img src="{{ asset('images/banners/big-banner-4.png') }}" alt="Banner 4">
                </div>
            </div>
        </div>

        <!-- Side Banners (30%) -->
        <div class="side-banners">
            <div class="side-banner">
                <img src="{{ asset('images/banners/small-banner-1.png') }}" alt="Gaming Laptops">
                <div class="banner-overlay">
                    <div class="banner-title">Gaming Laptops</div>
                    <div class="banner-subtitle">Latest RTX Series</div>
                </div>
            </div>
            <div class="side-banner">
                <img src="{{ asset('images/banners/small-banner-2.png') }}" alt="Smartphones">
                <div class="banner-overlay">
                    <div class="banner-title">Smartphones</div>
                    <div class="banner-subtitle">New Arrivals</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add more home content here -->

@endsection

@push('scripts')
<script src="{{ asset('js/banner-slider.js') }}"></script>
@endpush