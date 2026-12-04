@extends('layouts.app')

@php
    $pageTitle = 'Discover and Stream Latest Music Albums/EPs - Naija Music Albums, Ghana and African'
        . ' » TrendyBeatz';

    $pageDescription = 'Discover, Stream and Legally Download the latest Nigerian, Ghanaian and'
        . ' African music albums and EPs on TrendyBeatz. Browse album'
        . ' covers, release dates and tracklists, then explore songs'
        . ' from your favorite artists.';

    $baseUrl = route('albums.index');

    $canonicalUrl = $albums->currentPage() === 1
        ? $baseUrl
        : $albums->url($albums->currentPage());

    $firstCover = trim((string) (
        $albums->first()->cover_url ?? ''
    ));

    if ($firstCover === '') {
        $socialImage = '';
    } elseif (preg_match('~^https?://~i', $firstCover)) {
        $socialImage = $firstCover;
    } else {
        $coverPath = ltrim($firstCover, '/');

        $socialImage = asset(
            str_starts_with($coverPath, 'images/')
                ? $coverPath
                : 'images/' . $coverPath
        );
    }
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('canonical', $canonicalUrl)
@section('social_title', $pageTitle)
@section('social_description', $pageDescription)

@if ($socialImage !== '')
    @section('social_image', $socialImage)
@endif

@if ($albums->currentPage() > 1)
    @section(
        'previous_url',
        $albums->currentPage() === 2
            ? $baseUrl
            : $albums->previousPageUrl()
    )
@endif

@if ($albums->hasMorePages())
    @section('next_url', $albums->nextPageUrl())
@endif

@section('content')
    <section class="tb-day-page">
        <h1 class="section-heading">
            Discover Latest Music Albums/EPs, Nigerian Music Albums,
            Ghana Music Albums, and African Albums
        </h1>

        @php
            $currentDate = now();
        @endphp

        <p class="tb-day-page-date">
            <time datetime="{{ $currentDate->toDateString() }}">
                {{ $currentDate->format('M d, Y') }}
            </time>
        </p>
        
    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

        @include('partials.home.albums', [
            'id' => 'all-artist-albums',
            'heading' => 'Latest Albums and EPs',
            'items' => $albums,
            'more' => null,
        ])

        @include('partials.pagination', [
            'paginator' => $albums,
        ])
    </section>
@endsection