@extends('layouts.app')

@php
    /*
     * Metadata only. Values needed by the visible page
     * are calculated in the body below.
     */
    $artistName = $song->artist_name ?: 'TrendyBeatz';
    $trackTitle = trim(html_entity_decode((string) $song->TrackTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $featuring = trim((string) $song->Featuring);
    $fullTitle = $artistName . ' - ' . $trackTitle;
    if (
        $featuring !== ''
        && !preg_match('/\b(?:ft|feat|featuring)\.?\s/i', $trackTitle)
    ) {
        $fullTitle .= ' ft. ' . $featuring;
    }
    $pageTitle = $fullTitle . ' Music';

    $canonical = route('music_details', [
        $song->id,
        \App\Support\MusicUrl::slug($song),
    ]);

    $keywordTitle = $artistName . ' ' . $trackTitle;

    if (
        $featuring !== ''
        && !preg_match('/\b(?:ft|feat|featuring)\.?\s/i', $trackTitle)
    ) {
        $keywordTitle .= ' feat. ' . $featuring;
    }

    $metaKeywords = implode(', ', [
        $keywordTitle,
        'Download ' . $keywordTitle,
        'Stream ' . $trackTitle,
        'Download ' . $keywordTitle . ' song',
        'download music mp3 ' . $keywordTitle,
        'Download ' . $fullTitle,
        $keywordTitle . ' free mp3',
    ]);

    $metaDescription = collect([
        $song->introduction ?? '',
        $song->TrackInfo ?? '',
    ])
        ->map(fn ($text) => trim(strip_tags((string) $text)))
        ->filter(fn ($text) => $text !== '')
        ->implode(' ');

    if ($metaDescription === '') {
        $metaDescription = 'Discover and stream '
            . $fullTitle
            . ' on TrendyBeatz.';
    }

    $metaDescription = \Illuminate\Support\Str::limit(
        preg_replace('/\s+/u', ' ', $metaDescription),
        260,
        ''
    );

    $metaCover = trim((string) $song->CoverUrl);

    $artistSlug = \Illuminate\Support\Str::slug($artistName);

    $socialImage = $metaCover === ''
        ? null
        : (
            preg_match('~^https?://~i', $metaCover)
                ? $metaCover
                : asset(
                    str_starts_with(ltrim($metaCover, '/'), 'images/')
                        ? ltrim($metaCover, '/')
                        : 'images/' . ltrim($metaCover, '/')
                )
        );
@endphp

@section('title', $pageTitle . ' | Legal Download » TrendyBeatz')
@section('meta_keywords', $metaKeywords)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)
@section('social_title', $pageTitle . ' | TrendyBeatz')
@section('social_description', $metaDescription)

@if ($socialImage)
    @section('social_image', $socialImage)
@endif

@section('content')

{{-- PANEL 1: Song information, listening and download --}}
<article class="tb-music-detail tb-music-detail-primary">

    <header class="tb-music-detail-header">
        <h1>{{ $pageTitle }}</h1>

        <div class="tb-music-detail-cover">
            <span class="tb-music-detail-placeholder" aria-hidden="true">
                TB
            </span>

            @if ($socialImage)
                <img
                    src="{{ $socialImage }}"
                    alt="{{ $fullTitle }} cover art"
                    onerror="this.remove()"
                >
            @endif
        </div>

        <p class="tb-music-detail-posted">
            Posted By:
            <strong>
                <a
                    class="tb-music-detail-poster-link"
                    href="{{ route('songs.posted_by', [
                        'slug' => \Illuminate\Support\Str::slug($song->posted_by_name),
                    ]) }}"
                >
                    {{ $song->posted_by_name }}
                </a>
            </strong>

            @php
                $currentTime = now();
            @endphp

            <span aria-hidden="true">•</span>

            <time datetime="{{ $currentTime->toIso8601String() }}">
                {{ $currentTime->format('M d, Y ') }}
            </time>
        </p>
    </header>

    <!--<div class="tb-music-detail-ad-label">
        Advertisement
    </div>-->
    
        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

    <section class="tb-music-detail-section">
        <h2 class="tb-music-detail-heading">
            Track Details
        </h2>

        <div class="tb-music-detail-facts">
            <p>
                <strong>Artist Name:</strong>
                <a
                    class="tb-music-detail-blue"
                    href="{{ route('artists.show', $artistSlug) }}"
                    style="text-decoration: none;"
                >
                    {{ $artistName }}
                </a>
            </p>

            <p>
                <strong>Track Title:</strong>
                <span class="tb-music-detail-red">
                    {{ $trackTitle }}
                </span>
            </p>

            @if ($featuredArtists->isNotEmpty())
                <p>
                    <strong>Featuring:</strong>

                    @foreach ($featuredArtists as $featuredArtist)
                        @if (!$loop->first)
                            <span aria-hidden="true">, </span>
                        @endif

                        <a
                            class="tb-music-detail-red"
                            href="{{ !empty($featuredArtist['slug'])
                                ? route('artists.show', $featuredArtist['slug'])
                                : route('artists.index') }}"
                            style="text-decoration: none;"
                        >
                            {{ $featuredArtist['name'] }}
                        </a>
                    @endforeach
                </p>
            @endif
            
            @if (trim((string) ($song->producedby ?? '')) !== '')
                <p>
                    <strong>Produced by:</strong>
                    <span class="tb-music-detail-green">
                        {{ $song->producedby }}
                    </span>
                </p>
            @endif

            @if (trim((string) $song->YearOfRelease) !== '')
                <p>
                    <strong>Recorded:</strong>
                    <a
                        class="tb-music-detail-green tb-music-detail-year-link"
                        href="{{ route('music.year', $song->YearOfRelease) }}"
                    >
                        {{ $song->YearOfRelease }} Music
                    </a>
                </p>
            @endif

            @if (trim((string) $song->country_id) !== '')
                <p>
                    <strong>Country:</strong>
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('music.' . $song->country_id) }}"
                        style="text-decoration: none;"
                    >
                        {{ ucfirst($song->country_id) }} Music
                    </a>
                </p>
            @endif

            @if (!empty($song->album_id) && trim((string) $song->album_name) !== '')
                <p>
                    <strong>Album Name:</strong>
                    <a
                        class="tb-music-detail-red"
                        href="{{ \App\Support\AlbumUrl::detail($song) }}"
                        style="text-decoration: none;"
                    >
                        {{ $song->album_name }}
                    </a>
                </p>
            @endif

          <p>
                <strong>Category:</strong>

                @if ((int) ($song->isgospel ?? 0) === 1)
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('music.gospel') }}"
                        style="text-decoration: none;"
                    >
                        Gospel Songs
                    </a>
                @elseif ((int) ($song->ishighlife ?? 0) === 1)
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('music.highlife') }}"
                        style="text-decoration: none;"
                    >
                        Highlife Music
                    </a>
                @else
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('music.all') }}"
                        style="text-decoration: none;"
                    >
                        Latest Music
                    </a>
                @endif
            </p>


            @php
                $copyrightFilename = \App\Support\CopyrightPermission::resolve(
                    $song->copyright_image ?? null,
                    $song->album_copyright_image ?? null,
                    $song->artist_copyright_image ?? null
                );
            
                $hasCopyrightPermission = $copyrightFilename !== null;
            
                $copyrightLabel = $hasCopyrightPermission
                    ? 'Express Copyright Authorization'
                    : 'Fair Use';
            
                $copyrightImageUrl = $hasCopyrightPermission
                    ? asset('images/copyright/' . $copyrightFilename)
                    : null;
            @endphp

            <p class="tb-copyright-row">
                <strong>Copyright License:</strong>

                <button
                    type="button"
                    class="tb-copyright-link"
                    data-copyright-open
                    aria-haspopup="dialog"
                    aria-controls="tb-copyright-dialog"
                >
                    {{ $copyrightLabel }}
                </button>
            </p>

            <dialog
                id="tb-copyright-dialog"
                class="tb-copyright-dialog{{ $hasCopyrightPermission ? '' : ' tb-copyright-dialog--fair-use' }}"
                aria-labelledby="tb-copyright-title"
            >
                <div class="tb-copyright-header">
                    <h2 id="tb-copyright-title">
                        {{ $copyrightLabel }}
                    </h2>

                    <button
                        type="button"
                        class="tb-copyright-close"
                        data-copyright-close
                        aria-label="Close copyright notice"
                        autofocus
                    >
                        &times;
                    </button>
                </div>

                <div class="tb-copyright-body">
                    @if ($hasCopyrightPermission)
                    
                        <p class="tb-copyright-authorization-note">
                            This copyright authorization was sent to our legal team via
                            <a href="mailto:copyright@trendybeatz.com">
                                copyright@trendybeatz.com
                            </a>.
                        </p>
                    
                        <img
                            class="tb-copyright-image"
                            src="{{ $copyrightImageUrl }}"
                            alt="{{ $copyrightLabel }} notice for {{ $fullTitle }}"
                        >

                        <p class="tb-copyright-image-error" hidden>
                            The notice image is currently unavailable.
                        </p>
                    @else
                        <div class="tb-copyright-fair-use">
                            <p>
                                <strong>Fair Use Doctrine Exception!</strong>
                            </p>

                            <p>
                                This Music News Post is covered under the Doctrine of Fair Use and Implied Permission. This post is a music news publication made to promote and announce the new Music release <strong class="tb-copyright-full-title">{{ $fullTitle }}</strong>. This post promotes the artistic craft of the artists and is in full compliance with copyright Laws. This post contains Public Embeds and Links to only Licensed Streaming Platforms like Apple Music, YouTube, Spotify and Audiomack for our users to navigate and legally listen and stream the songs. No part of this publication hinders or hampers the revenue of the artists as all streams and revenues from the links embedded on this page go directly to the copyright holders via the Licensed Streaming Platforms. The Audio file of this music is NOT Stored on our server, we DON'T provide or allow the Audio file of this music for download, we only link to the Legal Pages on Licensed streaming platforms which is in line with the "server test" affirmed as "No copyright infringement" by the Court in Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007). The Court already established in  Hunley v. Instagram, LLC (73 F.4th 1060) and Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007) that "Embedding" of copyrighted materials from Licensed platforms do not amount to copyright infringement. 
                                <!--This notice relates to
                                <strong class="tb-copyright-full-title">{{ $fullTitle }}</strong>.
                                All copyrights in this song, its recording and associated
                                artwork belong to their respective copyright holders.-->
                            </p>

                            <!--<p>
                                TrendyBeatz presents this page for music discovery,
                                information and commentary. No ownership of the song
                                or its associated materials is claimed.
                            </p>-->

                            
                        </div>
                        
                    @endif

                        <div class="tb-copyright-dmca">
                            Do you still want a DMCA removal? Send a removal email to
                            <a href="mailto:dmca@trendybeatz.com">
                                dmca@trendybeatz.com
                            </a>.
                        </div>
                    
                </div>
            </dialog>
            
            <dialog
                id="tb-embed-license-dialog"
                class="tb-copyright-dialog tb-copyright-dialog--fair-use tb-music-embed-license-dialog"
                aria-labelledby="tb-embed-license-title"
            >
                <div class="tb-copyright-header">
                    <h2 id="tb-embed-license-title">
                        Embed License
                    </h2>
            
                    <button
                        type="button"
                        class="tb-copyright-close"
                        data-embed-license-close
                        aria-label="Close embed license"
                    >
                        &times;
                    </button>
                </div>
            
                <div class="tb-copyright-body">
                    <div class="tb-copyright-fair-use">
                
                        {{-- YouTube License --}}
                        <div data-embed-license-content="YouTube" hidden>
                            <p>
                                <strong>YouTube Embed License and Copyright Notice</strong>
                            </p>
                
                            <p>
                                This publication features an embedded YouTube video relating
                                to <strong class="tb-copyright-full-title">{{ $fullTitle }}</strong>. The video is displayed
                                through YouTube's official embedding functionality to enable
                                visitors to discover and watch the content directly on the
                                YouTube platform.
                            </p>
                
                            
                        </div>
                
                        {{-- Audiomack License --}}
                        <div data-embed-license-content="Audiomack" hidden>
                            <p>
                                <strong>Audiomack Embed License and Copyright Notice</strong>
                            </p>
                
                            <p>
                                This publication features an embedded Audiomack player for
                                <strong class="tb-copyright-full-title">{{ $fullTitle }}</strong>. The player is provided
                                through Audiomack's official embedding functionality so
                                visitors can listen to the music directly on the Audiomack
                                platform.
                            </p>
                
                            
                        </div>
                
                        {{-- Digital Store License --}}
                        <div data-embed-license-content="Digital Store" hidden>
                            <p>
                                <strong>Digital Store Link License and Copyright Notice</strong>
                            </p>
                
                            <p>
                                This publication provides an external digital store link
                                relating to <strong class="tb-copyright-full-title">{{ $fullTitle }}</strong>. The link
                                directs visitors to the relevant digital music store where
                                they can access, purchase or stream the release, subject to
                                the services offered by that store.
                            </p>
                
                            
                        </div>
                
                        <div class="tb-copyright-dmca">
                            For copyright-related enquiries or removal requests, contact
                            <a href="mailto:dmca@trendybeatz.com">
                                dmca@trendybeatz.com
                            </a>.
                        </div>
                
                    </div>
                </div>
            </dialog>
        </div>
    </section>

    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV28"></div><script>/* MPU fixed size */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV28"+String.fromCharCode(38)+"f=28"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

    @php
        $introduction = trim(strip_tags(
            (string) $song->introduction
        ));

        $descriptionParagraphs = array_filter(
            array_map(
                static function ($text) {
                    // Convert HTML breaks into actual newlines.
                    $text = preg_replace(
                        '/<br\s*\/?>/i',
                        "\n",
                        (string) $text
                    );
        
                    return trim(strip_tags($text));
                },
                [
                    $song->TrackInfo,
                    $song->trackinfo1,
                    $song->trackinfo2,
                ]
            ),
            fn ($text) => $text !== ''
        );
    @endphp

    @if ($introduction !== '' || $descriptionParagraphs !== [])
        <section class="tb-music-detail-section">
            <h2 class="tb-music-detail-heading">
                About This Song
            </h2>

            <div class="tb-music-detail-description">
                @if ($introduction !== '')
                    <p class="tb-music-detail-introduction">
                        {{ $introduction }}
                    </p>
                @endif
        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV31"></div><script>/* 3rd 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV31"+String.fromCharCode(38)+"f=31"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
                @foreach ($descriptionParagraphs as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
                
                
                <!--<p class="tb-artist-discovery-note">
                <em>
                    Discover Latest {{ $artistName }} Songs / Music,
                    Videos &amp; Albums/EP's here On TrendyBeatz.
                </em>
            </p>-->
            </div>
            
            
            
        </section>
    @endif
    
    <br>
        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV9"></div><script>/* 2nd 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV9"+String.fromCharCode(38)+"f=9"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
    <div class="tb-green-button-group">
        <a
            class="tb-green-button"
            href="https://t.me/+TodwxcYXdmu-P5Mh"
            target="_blank"
            rel="nofollow"
        >
            Join Our Telegram Group For Latest Music News
        </a>
    
        <a
            class="tb-green-button"
            href="https://trendybeatz.com/blog/why-you-should-stop-downloading-music-and-start-streaming-instead"
            target="_blank"
        >
            Read: Why You Should Stop Downloading Music and Start Streaming Instead
        </a>
    </div>
        <div class="tb-music-detail-ad-label">
        Trending on TrendyBeatz
        <div id="AADIV33"></div><script>/* Trending Songs 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV33"+String.fromCharCode(38)+"f=33"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

    @php
    
        $showAudioDownload = $hasAudioFile && $hasCopyrightPermission;

        $digitalStore = trim((string) $song->buy_song);

        $digitalStoreUrl = filter_var(
            $digitalStore,
            FILTER_VALIDATE_URL
        ) && in_array(
            parse_url($digitalStore, PHP_URL_SCHEME),
            ['http', 'https'],
            true
        ) ? $digitalStore : null;

        /*
         * The restored listing table contains scriptUrl.
         * Extract recognized media URLs; do not print
         * scriptUrl directly as executable HTML.
         */
        $embedSource = (string) $song->scriptUrl;

        $youtubeEmbed = trim((string) ($song->youtube_embed_url ?? ''));
        $audiomackEmbed = trim((string) ($song->audiomack_embed_url ?? ''));
    @endphp
    
    
       

  
        @if ($youtubeEmbed || $audiomackEmbed || $digitalStoreUrl || $showAudioDownload)
            <section class="tb-music-detail-listening">
                
                
                {{-- MP3 playback and download --}}
                @if ($showAudioDownload)
                    <div class="tb-music-detail-audio">
                        <h2>Listen and Download {{ $fullTitle }} Mp3 Legally</h2>

                        <p class="tb-music-copyright-notice">
                            <strong>Copyright Authorization/License:</strong>
                            This song, its audio material and other associated copyrighted materials are expressly licensed to TrendyBeatz by the copyright holder, in accordance with our <a href="https://trendybeatz.com/terms-of-use" style="color:blue;">Terms and Conditions of Use</a>.
                        <br><br>
                        <button
                            type="button"
                            class="tb-copyright-link tb-mp3-license-link"
                            data-copyright-open
                            aria-haspopup="dialog"
                            aria-controls="tb-copyright-dialog"
                        >
                            <span class="tb-embed-license-label">Copyright License:</span>
                            <span class="tb-embed-license-action">View License</span>
                        </button>
                        
                        </p>
                        
                        

                        <audio controls preload="none">
                            <source src="{{ $trackUrl }}">
                            Your browser does not support audio playback.
                        </audio>

                        <div class="tb-music-detail-digital">
                            <div class="tb-music-detail-digital-actions">
                        
                                <a
                                    class="tb-music-detail-store"
                                    href="{{ $trackUrl }}"
                                    download
                                >
                                    Download {{ $fullTitle }} Mp3 Music Legally
                                </a>
                        
                                <button
                                    type="button"
                                    class="tb-copyright-link tb-embed-license-link"
                                    data-copyright-open
                                    aria-haspopup="dialog"
                                    aria-controls="tb-copyright-dialog"
                                >
                                    <span class="tb-embed-license-label">Music Download Copyright License:</span>
                                    <span class="tb-embed-license-action">View License</span>
                                </button>
                        
                            </div>
                        </div>
                    </div>
                        
                @endif
                
                <br>

               {{-- YouTube and Audiomack --}}
                @if ($youtubeEmbed || $audiomackEmbed)
                    <h2>
                        Stream {{ $fullTitle }} Legally on TrendyBeatz Below:
                    </h2>

                    @if ($youtubeEmbed)
                        <div class="tb-music-detail-youtube">
                            <iframe
                                src="{{ $youtubeEmbed }}"
                                title="{{ $fullTitle }} on YouTube"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen
                            ></iframe>
                        </div>
                        
                        <button
                            type="button"
                            class="tb-copyright-link tb-embed-license-link"
                            data-embed-license-open
                            data-embed-platform="YouTube"
                            data-embed-artist="{{ $artistName }}"
                            data-embed-song="{{ $fullTitle }}"
                        >
                            <span class="tb-embed-license-label">YouTube Embed License:</span>
                            <span class="tb-embed-license-action">View License</span>
                        </button>
                    @endif

                      <br><br>
                    <!--<h2>Stream {{ $fullTitle }} on Audiomack</h2>-->

                    @if ($audiomackEmbed)
                        <div class="tb-music-detail-audiomack">
                            <iframe
                                src="{{ $audiomackEmbed }}"
                                title="{{ $fullTitle }} on Audiomack"
                                loading="lazy"
                                allow="autoplay"
                            ></iframe>
                        </div>
                        
                        <button
                            type="button"
                            class="tb-copyright-link tb-embed-license-link"
                            data-embed-license-open
                            data-embed-platform="Audiomack"
                            data-embed-artist="{{ $artistName }}"
                            data-embed-song="{{ $fullTitle }}"
                        >
                            <span class="tb-embed-license-label">Audiomack Embed License:</span>
                            <span class="tb-embed-license-action">View License</span>
                        </button>
                    @endif
                @endif
                
                <!--<br><br>-->

                {{-- Digital store --}}
                @if ($digitalStoreUrl)
                    <div class="tb-music-detail-digital">
                
                        <!--<h2>
                            Stream {{ $fullTitle }} on Digital Store
                        </h2>-->
                
                        <div class="tb-music-detail-digital-actions">
                
                            <a
                                class="tb-music-detail-store"
                                href="{{ $digitalStoreUrl }}"
                                target="_blank"
                                rel="nofollow"
                            >
                                Stream {{ $fullTitle }} on Digital Store
                            </a>
                
                            <button
                                type="button"
                                class="tb-copyright-link tb-embed-license-link"
                                data-embed-license-open
                                data-embed-platform="Digital Store"
                                data-embed-artist="{{ $artistName }}"
                                data-embed-song="{{ $fullTitle }}"
                            >
                                <span class="tb-embed-license-label">Embed License:</span>
                                <span class="tb-embed-license-action">View License</span>
                            </button>
                
                        </div>
                    </div>
                @endif
                

               
            </section>
        @endif
        
      

        {{-- Google Preferred Source --}}
        <div class="tb-google-favorite-banner">
        
            <div class="tb-google-favorite-info">
                <strong>
                    Follow Trendy<span>Beatz</span>
                </strong>
        
                <small>See more of us on Google Search.</small>
            </div>
        
            <a
                id="tb-article-favorite"
                class="tb-google-favorite-button"
                href="https://www.google.com/preferences/favorites?q=trendybeatz.com"
                target="_blank"
                rel="nofollow noopener"
            >
                <img
                    src="{{ asset('images/google-g.svg') }}"
                    width="16"
                    height="16"
                    alt=""
                >
                <span>Add to favorites</span>
            </a>
        
        </div>
        
        <br>
        
        <div id="taboola-below-article-thumbnails"></div>
        <script type="text/javascript">
          window._taboola = window._taboola || [];
          _taboola.push({
            mode: 'alternating-thumbnails-a',
            container: 'taboola-below-article-thumbnails',
            placement: 'Below Article Thumbnails',
            target_type: 'mix'
          });
        </script>

</article>

{{-- The share section  --}}

<section class="tb-share-card">
    <p class="tb-share-heading">
        🔗 Share {{ $fullTitle }} Music with others on
    </p>

    <div class="tb-share-row">
        <button
            type="button"
            class="tb-share-copy"
            onclick="tbCopyPageLink(this)"
            aria-live="polite"
        >Copy Link</button>
        <div class="a2a_kit a2a_kit_size_24 a2a_default_style">
            <a class="a2a_button_facebook"></a>
            <a class="a2a_button_x"></a>
            <a class="a2a_button_email"></a>
            <a class="a2a_button_pinterest"></a>
            <a class="a2a_button_telegram"></a>
            <a class="a2a_button_whatsapp"></a>
        </div>

        
    </div>
</section>

{{-- PANEL 2: Discovery sections --}}
<aside class="tb-music-detail tb-music-detail-related">

    @if ($artistSongs->isNotEmpty())
        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover {{ $artistName }} Other Songs
            </h2>

            <div class="tb-music-detail-discovery-list">
                @foreach ($artistSongs as $related)
                @php
                    $featuring = trim((string) (
                        $related->featuring ?? $related->Featuring ?? ''
                    ));
                @endphp
                    <a href="{{ \App\Support\MusicUrl::detail($related) }}">
                        <span
                            class="tb-music-detail-icon"
                            aria-hidden="true"
                        >♫</span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>
                                {{ $related->artist_name }}
                                - {{ $related->track_title }}
                            </strong>

                            <span>
                                 <b>   @if (filled($related->featuring))
                                        feat. {{ $related->featuring }}
                                    @endif
                                </b>
                            </span>

                            <small>Tap to Discover</small>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
                <a
                    class="tb-home-view-all"
                    href="{{ route('artists.show', $artistSlug) }}"
                >
                    View All {{ $artistName }} Songs →
                </a>

    @if ($artistVideos->isNotEmpty())
    <section class="tb-music-detail-discovery">
        <h2 class="tb-music-detail-heading">
            Discover {{ $artistName }} Videos
        </h2>

        <div class="tb-music-detail-discovery-list">
            @foreach ($artistVideos as $video)
                @php
                    $featuring = trim((string) (
                        $video->featuring
                        ?? $video->Featuring
                        ?? ''
                    ));
                @endphp

                <a
                    class="tb-home-song tb-home-video"
                    href="{{ \App\Support\VideoUrl::detail($video) }}"
                >
                    <span
                        class="tb-music-detail-icon"
                        aria-hidden="true"
                    >▶</span>

                    <span class="tb-music-detail-discovery-text">
                        <strong>
                            {{ $artistName }}
                            - {{ $video->track_title }}
                        </strong>

                       <b> @if ($featuring !== '')
                            <span>feat. {{ $featuring }}</span>
                            @endif
                        </b>

                            <small>Discover video</small>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($artistAlbums->isNotEmpty())
        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                {{ $artistName }} Music Albums
            </h2>

            <div class="tb-music-detail-discovery-list">
                @foreach ($artistAlbums as $album)
                    <a href="{{ \App\Support\AlbumUrl::detail($album) }}">
                        <span
                            class="tb-music-detail-icon"
                            aria-hidden="true"
                        >♫</span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>
                                → {{ $album->title }}

                                @if ($album->released_year)
                                    Released in
                                    {{ $album->released_year }}
                                @endif
                            </strong>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($collaborations->isNotEmpty())
        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover
                {{ $artistName }} Various Collaborations
            </h2>

            <div class="tb-music-detail-discovery-list">
                @foreach ($collaborations as $related)
                    @php
                        $featuring = trim((string) (
                            $related->featuring
                            ?? $related->Featuring
                            ?? ''
                        ));
                    @endphp

                    <a href="{{ \App\Support\MusicUrl::detail($related) }}">
                        <span
                            class="tb-music-detail-icon"
                            aria-hidden="true"
                        >♫</span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>
                                {{ $related->artist_name }}
                                - {{ $related->track_title }}
                            </strong>

                           <b> @if ($featuring !== '')
                                <span>feat. {{ $featuring }}</span>
                            @endif
                            </b>

                            <small>Tap to Discover</small>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($latestMusic->isNotEmpty())
        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover Latest Music
                &amp; Videos Below
            </h2>

            <div class="tb-music-detail-discovery-list">
                @foreach ($latestMusic as $related)
                    @php
                        $isVideo = strtolower(
                            (string) $related->listing_type
                        ) === 'video';

                        $featuring = trim((string) (
                            $related->featuring
                            ?? $related->Featuring
                            ?? ''
                        ));
                    @endphp

                    <a href="{{ $isVideo
                        ? route('videos.index')
                        : \App\Support\MusicUrl::detail($related) }}">
                        <span
                            class="tb-music-detail-icon"
                            aria-hidden="true"
                        >
                            {{ $isVideo ? '▶' : '♫' }}
                        </span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>
                                {{ $related->artist_name }}
                                - {{ $related->track_title }}
                            </strong>

                           <b> @if ($featuring !== '')
                                <span>feat. {{ $featuring }}</span>
                            @endif</b>

                            <small>
                                {{ $isVideo
                                    ? 'Discover Video'
                                    : 'Tap to Discover' }}
                            </small>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

   
        <a class="tb-home-view-all" href="{{ route('music.download') }}">
            Click Here for more Music on TrendyBeatz.com →
        </a>
       

</aside>


{{-- Comments can be inserted here later. --}}

    @include('partials.comments', [
        'postType' => 'music',
        'postId' => $song->id,
        'postTitle' => $fullTitle,
    ])
    <!--<script>
window.addEventListener('load', function () {
    setTimeout(function () {

        var script = document.createElement('script');
        script.src = 'https://dpjf9a2rbjbvp.cloudfront.net/?afjpd=1254146';
        script.async = true;
        script.setAttribute('data-cfasync', 'false');
        document.body.appendChild(script);
        var script = document.createElement('script');
        script.src = 'https://js.mbidadm.com/static/scripts.js';
        script.async = true;
        script.setAttribute('data-admpid', '437132');
        document.body.appendChild(script);

    }, 3000);
}, { once: true });
</script>-->

    <!--<script>
window.addEventListener('load', function () {
    setTimeout(function () {

        var script = document.createElement('script');
        script.src = '//d7oc8z3lu6svo.cloudfront.net/?lzcod=1739245';
        script.async = true;
        script.setAttribute('data-cfasync', 'false');
        document.body.appendChild(script);

    }, 3000);
}, { once: true });
</script>-->
@endsection