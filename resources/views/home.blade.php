@extends('layouts.app')

@section(
    'title',
    'TrendyBeatz - Nigeria No. 1 Entertainment and Music Discovery Website For Legal Downloads'
)

@section(
    'meta_keywords',
    'TrendyBeatz, latest Nigerian music, Naija music, music discovery, legal music downloads, download music mp3, stream music, Ghana music, African music, gospel songs, highlife music, music videos, albums, EP downloads, DJ mixes, mixtapes, music reviews, entertainment news, artiste profiles, music promotion'
)

@section('content')
    <h1 class="section-heading">
        Discover Latest Naija Music and Entertainment
    </h1>

    <p class="home-date">
        <time datetime="{{ now()->toDateString() }}">
            {{ now()->format('M d, Y') }}
        </time>
    </p>
    
    <!--<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6353967042876840"
     crossorigin="anonymous"></script>
<!-- TB Auto Ads Size -->
<!--<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-6353967042876840"
     data-ad-slot="4526497895"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>-->

  <!--  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6353967042876840"
     crossorigin="anonymous"></script>
     
     <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6353967042876840"
     crossorigin="anonymous"></script>
<!-- TB Square 1 -->
<!--<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-6353967042876840"
     data-ad-slot="7341066793"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>-->

    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    <div class="tb-music-detail-ad-label">
        Advertisement
<div id="AADIV28"></div><script>/* MPU fixed size */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV28"+String.fromCharCode(38)+"f=28"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>


    @include('partials.home.songs', [
        'id' => 'song-of-the-day',
        'heading' => 'Song of the Day',
        'badge' => 'Song of the Day',
        'items' => $day,
        'more' => route('songs.day'),
    ])

    @include('partials.home.songs', [
        'id' => 'naija',
        'heading' => 'Latest Naija Songs',
        'badge' => 'Naija Music',
        'items' => $naija,
        'more' => route('music.naija'),
    ])

    @include('partials.home.blogs', [
        'id' => 'latest-blog-news',
        'heading' => 'Latest Blog & News',
        'placeholder' => 'TrendyNews',
        'items' => $news,
        'more' => route('blogs.index'),
    ])

    @include('partials.home.songs', [
        'id' => 'song-of-the-week',
        'heading' => 'Song of the Week',
        'badge' => 'Song of the Week',
        'items' => $week,
        'more' => route('songs.week'),
    ])

    @include('partials.home.songs', [
        'id' => 'ghana',
        'heading' => 'Latest Ghana Songs',
        'badge' => 'Ghana Music',
        'items' => $ghana,
        'more' => route('music.ghana'),
    ])

    @include('partials.home.songs', [
        'id' => 'african',
        'heading' => 'Latest African Songs',
        'badge' => 'African Music',
        'items' => $african,
        'more' => route('music.african'),
    ])

    @include('partials.home.albums', [
        'id' => 'latest-albums',
        'heading' => 'Latest Albums',
        'items' => $albums,
        'more' => route('albums.index'),
    ])
    

    @include('partials.home.songs', [
        'id' => 'gospel',
        'heading' => 'Latest Gospel Songs',
        'badge' => 'Gospel Music',
        'items' => $gospel,
        'more' => route('music.gospel'),
    ])

    @include('partials.home.songs', [
        'id' => 'highlife',
        'heading' => 'Latest Highlife Songs',
        'badge' => 'Highlife Music',
        'items' => $highlife,
        'more' => route('music.highlife'),
    ])

    

    @include('partials.home.mixes', [
        'id' => 'latest-dj-mix',
        'heading' => 'Latest DJ Mix',
        'badge' => 'DJ Mix',
        'items' => $mixes,
        'more' => route('mixes.index'),
    ])

    

    @include('partials.home.videos', [
        'id' => 'latest-videos',
        'heading' => 'Latest Videos',
        'badge' => 'Video',
        'items' => $videos,
        'more' => route('videos.index'),
    ])

    

    @include('partials.home.blogs', [
        'id' => 'music-reviews',
        'heading' => 'Music Reviews & News',
        'badge' => 'Music Reviews',
        'placeholder' => 'TrendyReviews',
        'items' => $reviews,
        'more' => route('blogs.index'),
    ])

@endsection