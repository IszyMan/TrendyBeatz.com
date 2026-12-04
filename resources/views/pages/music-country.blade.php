@extends('layouts.app')


    @php
        $countryUrl = route('music.' . $country);

        $canonicalUrl = $songs->currentPage() === 1
            ? $countryUrl
            : $songs->url($songs->currentPage());


        $firstCover = trim(
            (string) ($songs->first()->cover_url ?? '')
        );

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

@section('title', $page['title'])
@section('meta_description', $page['description'])
@section('canonical', $canonicalUrl)
@section('social_title', $page['title'])
@section('social_description', $page['description'])

@if ($socialImage !== '')
    @section('social_image', $socialImage)
@endif

@if ($songs->currentPage() > 1)
    @section(
        'previous_url',
        $songs->currentPage() === 2
            ? $countryUrl
            : $songs->previousPageUrl()
    )
@endif

@if ($songs->hasMorePages())
    @section('next_url', $songs->nextPageUrl())
@endif

@section('content')
<section class="tb-day-page">

    <h1 class="section-heading">
        {{ $page['heading'] }}
    </h1>

    @php
        $currentDate = now();
    @endphp

    <p class="home-date">
        <time datetime="{{ $currentDate->toDateString() }}">
            {{ $currentDate->format('M d, Y') }}
        </time>
    </p>
    
    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

    @include('partials.home.songs', [
        'id' => 'latest-' . $country . '-songs',
        'heading' => $page['section_heading'],
        'badge' => $page['badge'],
        'items' => $songs,
        'more' => null,
    ])

    @include('partials.pagination', [
        'paginator' => $songs,
    ])

</section>
@endsection