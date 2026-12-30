@extends('layouts.app')

@php
    $artistName = $video->artist_name ?: 'TrendyBeatz';
    $trackTitle = trim((string) $video->TrackTitle);
    $featuring = trim((string) ($video->Featuring ?? ''));

    $displayTitle = $artistName . ' - ' . $trackTitle;
    $keywordTitle = $artistName . ' ' . $trackTitle;

    if (
        $featuring !== ''
        && !preg_match('/\b(?:ft|feat|featuring)\.?\s/i', $trackTitle)
    ) {
        $displayTitle .= ' ft. ' . $featuring;
        $keywordTitle .= ' feat. ' . $featuring;
    }

    $pageTitle = $displayTitle . ' | Watch Video » TrendyBeatz';

    $metaKeywords = implode(', ', [
        $keywordTitle . ' video',
        'Download ' . $keywordTitle . ' video',
        'Watch ' . $trackTitle . ' video',
        'Stream ' . $keywordTitle . ' video',
        'download video mp4 ' . $keywordTitle,
        'Download ' . $displayTitle . ' MP4',
        $keywordTitle . ' music video',
    ]);

    $description = collect([
        $video->introduction ?? '',
        $video->TrackInfo ?? '',
    ])
        ->map(fn ($text) => trim(strip_tags((string) $text)))
        ->filter(fn ($text) => $text !== '')
        ->implode(' ');

    if ($description === '') {
        $description = 'Discover and Watch ' . $displayTitle
            . ' music video on TrendyBeatz.';
    }

    $description = \Illuminate\Support\Str::limit(
        preg_replace('/\s+/u', ' ', $description),
        280,
        ''
    );

    $canonicalUrl = \App\Support\VideoUrl::detail($video);

    $coverPath = trim((string) ($video->CoverUrl ?? ''));

    if ($coverPath === '') {
        $socialImage = '';
    } elseif (preg_match('~^https?://~i', $coverPath)) {
        $socialImage = $coverPath;
    } else {
        $coverPath = ltrim($coverPath, '/');

        $socialImage = asset(
            str_starts_with($coverPath, 'images/')
                ? $coverPath
                : 'images/' . $coverPath
        );
    }
@endphp

@section('title', $pageTitle)
@section('meta_description', $description)
@section('meta_keywords', $metaKeywords)
@section('canonical', $canonicalUrl)
@section('social_title', $displayTitle)
@section('social_description', $description)

@if ($socialImage !== '')
    @section('social_image', $socialImage)
@endif


@section('content')
    @php

        $artistSlug = \Illuminate\Support\Str::slug($artistName);
        
        $videoFile = trim((string) ($video->TrackUrl ?? ''));
        $cdnVideoUrl = rtrim((string) config('cdn.video_url'), '/');
        $videoUrl = null;
        
        if (preg_match('~^https?://~i', $videoFile)) {
            $videoUrl = $videoFile;
        } elseif ($videoFile !== '' && $cdnVideoUrl !== '') {
            $relativePath = ltrim($videoFile, '/');
        
            if (str_ends_with($cdnVideoUrl, '/video') && str_starts_with($relativePath, 'video/')) {
                $relativePath = substr($relativePath, strlen('video/'));
            }
        
            $relativePath = implode('/', array_map(
                static fn (string $segment): string => rawurlencode(rawurldecode($segment)),
                explode('/', $relativePath)
            ));
        
            $videoUrl = $cdnVideoUrl . '/' . $relativePath;
        }

        /*
         * The old scriptUrl can contain HTML or JavaScript.
         * Extract a YouTube URL only; do not render scriptUrl as HTML.
         */
        $youtubeEmbed = null;

        foreach ([
            $video->youtube_embed_url ?? '',
            $video->scriptUrl ?? '',
        ] as $youtubeValue) {
            $youtubeValue = html_entity_decode(
                (string) $youtubeValue,
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );
        
            if (preg_match(
                '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^"\s<>]*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])~i',
                $youtubeValue,
                $youtubeMatch
            )) {
                $youtubeEmbed = 'https://www.youtube-nocookie.com/embed/'
                    . $youtubeMatch[1];
        
                break;
            }
        }
        
        
        $digitalStoreUrl = trim((string) ($video->buy_song ?? ''));

        if (
            !filter_var($digitalStoreUrl, FILTER_VALIDATE_URL)
            || !in_array(
                strtolower((string) parse_url($digitalStoreUrl, PHP_URL_SCHEME)),
                ['http', 'https'],
                true
            )
        ) {
            $digitalStoreUrl = null;
        }

        $videoLink = function ($item) use ($video): string {
            $itemSlug = trim((string) $item->slug, " \t\n\r\0\x0B/");

            if ($itemSlug === '') {
                $itemSlug = \Illuminate\Support\Str::slug(
                    $video->artist_name . ' '
                    . $item->track_title . ' '
                    . ($item->featuring ? 'ft ' . $item->featuring : '')
                );
            }

            return route('video_details', [$item->id, $itemSlug]);
        };
    @endphp

    {{-- Main video panel --}}
    <article class="tb-music-detail tb-music-detail-primary tb-video-detail">
        <header class="tb-music-detail-header">
            <h1>{{ $displayTitle }} Video</h1>

            <div class="tb-music-detail-cover">
                <span class="tb-music-detail-placeholder" aria-hidden="true">
                    TB
                </span>

                @if ($socialImage !== '')
                    <img
                        src="{{ $socialImage }}"
                        alt="{{ $displayTitle }} video cover"
                        onerror="this.remove()"
                    >
                @endif
            </div>

            <p class="tb-music-detail-posted">
                @if ($video->posted_by_name)
                    Posted By:
                    <a
                        class="tb-music-detail-poster-link"
                        href="{{ route(
                            'videos.posted_by',
                            \Illuminate\Support\Str::slug($video->posted_by_name)
                        ) }}"
                    >
                        <strong>{{ $video->posted_by_name }}</strong>
                    </a>

                    <span aria-hidden="true">•</span>
                @endif

                <time datetime="{{ now()->toDateString() }}">
                    {{ now()->format('M d, Y') }}
                </time>
            </p>
        </header>
        
        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
        <section class="tb-music-detail-section">
            <h2 class="tb-music-detail-heading">
                Video Details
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

                @if ($featuredArtists->isNotEmpty())
                    <p>
                        <strong>Featuring:</strong>

                        @foreach ($featuredArtists as $featuredArtist)
                            @if (!$loop->first)
                                <span aria-hidden="true">, </span>
                            @endif

                            @if ($featuredArtist['slug'])
                                <a
                                    class="tb-music-detail-red"
                                    href="{{ route('artists.show', $featuredArtist['slug']) }}"
                                    style="text-decoration: none;"
                                >
                                    {{ $featuredArtist['name'] }}
                                </a>
                            @else
                                <span class="tb-music-detail-red">
                                    {{ $featuredArtist['name'] }}
                                </span>
                            @endif
                        @endforeach
                    </p>
                @endif

                <p class="tb-music-detail-green">
                    <strong>Track Title:</strong>
                    {{ $trackTitle }}
                </p>

                @if (filled($video->YearOfRelease))
                    <p>
                        <strong>Year of Release:</strong>
                        <a
                            class="tb-music-detail-red"
                            href="{{ route('videos.year', $video->YearOfRelease) }}"
                            style="text-decoration: none;"
                        >
                            {{ $video->YearOfRelease }} Videos
                        </a>
                    </p>
                @endif

                @if (filled($video->directedby))
                    <p>
                        <strong>Video Directed By:</strong>
                        {{ $video->directedby }}
                    </p>
                @endif

                <p>
                    <strong>Category:</strong>
                    <a
                      
                        href="{{ route('videos.index') }}"
                        style="text-decoration: none;"
                    >
                        Latest Video
                    </a>
                </p>

                @if (in_array($video->country_id, ['naija', 'ghana', 'african'], true))
                    <p>
                        <strong>Country:</strong>
                        <a
                            class="tb-music-detail-blue"
                            href="{{ route('videos.' . $video->country_id) }}"
                            style="text-decoration: none;"
                        >
                            {{ ucfirst($video->country_id) }} Music Video
                        </a>
                    </p>
                @endif


                @php
                    $copyrightFilename = \App\Support\CopyrightPermission::resolve(
                        $video->copyright_image ?? null,
                        $video->artist_copyright_image ?? null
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
                                alt="{{ $copyrightLabel }} notice for {{ $displayTitle }}"
                            >

                            <p class="tb-copyright-image-error" hidden>
                                The notice image is currently unavailable.
                            </p>
                        @else
                            <div class="tb-copyright-fair-use">
                                <p>
                                    <strong>Fair Use Doctrine</strong>
                                </p>

                                <p>
                                    This Music News Post is covered under the Doctrine of Fair Use and Implied Permission. This post is a music news publication made to promote and announce the new Music video release <strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>. This post promotes the artistic craft of the artists and is in full compliance with copyright Laws. This post contains Public Embeds and Links to only Licensed Streaming Platforms like Apple Music, YouTube, Spotify and Audiomack for our users to navigate and legally listen and stream the songs. No part of this publication hinders or hampers the revenue of the artists as all streams and revenues from the links embedded on this page go directly to the copyright holders via the Licensed Streaming Platforms. The video file of this music is NOT Stored on our server, we DON'T provide or allow the video file of this video for download, we only link to the Legal Pages on Licensed streaming platforms which is in line with the "server test" affirmed as "No copyright infringement" by the Court in Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007). The Court already established in  Hunley v. Instagram, LLC (73 F.4th 1060) and Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007) that "Embedding" of copyrighted materials from Licensed platforms do not amount to copyright infringement. 
                                    <!--<strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>.
                                    All copyrights in this video, its sound recording
                                    and associated artwork belong to their respective
                                    copyright holders.-->
                                </p>

                                <!--<p>
                                    TrendyBeatz presents this page for music discovery,
                                    information and commentary. No ownership of the
                                    video or its associated materials is claimed.
                                </p> -->                          

                            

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
                
                @if ($youtubeEmbed)
                    <dialog
                        id="tb-embed-license-dialog"
                        class="tb-copyright-dialog tb-copyright-dialog--fair-use tb-music-embed-license-dialog"
                        aria-labelledby="tb-embed-license-title"
                    >
                        <div class="tb-copyright-header">
                            <h2 id="tb-embed-license-title">Embed License</h2>
                
                            <button
                                type="button"
                                class="tb-copyright-close"
                                data-embed-license-close
                                aria-label="Close embed license"
                            >&times;</button>
                        </div>
                
                        <div class="tb-copyright-body">
                            <div class="tb-copyright-fair-use">
                                <div data-embed-license-content="YouTube" hidden>
                                    <p>
                                        <strong>YouTube Embed License and Copyright Notice</strong>
                                    </p>
                                      <p>
                                        This publication features an embedded YouTube video relating
                                        to <strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>. The video is displayed
                                        through YouTube's official embedding functionality to enable
                                        visitors to discover and watch the content directly on the
                                        YouTube platform.
                                    </p>
                                </div>
                
                                <div class="tb-copyright-dmca">
                                    For copyright enquiries or removal requests, use our
                                    <a href="{{ route('page.dmca') }}">copyright removal form</a>.
                                </div>
                            </div>
                        </div>
                    </dialog>
                @endif
            </div>
        </section>

        @if (
            filled($video->introduction)
            || filled($video->TrackInfo)
            || filled($video->trackinfo1)
            || filled($video->trackinfo2)
        )
            <section class="tb-music-detail-section">
                <h2 class="tb-music-detail-heading">
                    About This Video
                </h2>

    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV28"></div><script>/* MPU fixed size */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV28"+String.fromCharCode(38)+"f=28"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
                <div class="tb-music-detail-description">
                    @if (filled($video->introduction))
                        <p class="tb-music-detail-introduction">
                            {{ strip_tags($video->introduction) }}
                        </p>
                    @endif

        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV31"></div><script>/* 3rd 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV31"+String.fromCharCode(38)+"f=31"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

                    @foreach ([$video->TrackInfo, $video->trackinfo1, $video->trackinfo2] as $paragraph)
                        @if (filled($paragraph))
                            @php
                                $text = preg_replace(
                                    '/<br\s*\/?>/i',
                                    "\n",
                                    (string) $paragraph
                                );
                    
                                $text = trim(strip_tags($text));
                            @endphp
                    
                            <p>{!! nl2br(e($text)) !!}</p>
                        @endif
                    @endforeach
                    
                    <!--<p class="tb-artist-discovery-note">
                        <em>
                            Discover Latest {{ $artistName }} Videos, Songs/Music &amp; Albums/EP's right here On TrendyBeatz.
                        </em>
                    </p>-->
                </div>
            </section>
        @endif
        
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
            Join Our Telegram Group For Latest Music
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

        @if ($youtubeEmbed)
            <section class="tb-music-detail-listening">
                <h2>Legally Watch and Stream {{ $displayTitle }} on TrendyBeatz Below:</h2>
        
                <div class="tb-music-detail-youtube">
                    <iframe
                        src="{{ $youtubeEmbed }}"
                        title="{{ $displayTitle }} video"
                        loading="lazy"
                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
                <button
                    type="button"
                    class="tb-copyright-link tb-embed-license-link"
                    data-embed-license-open
                    data-embed-platform="YouTube"
                    data-embed-artist="{{ $artistName }}"
                    data-embed-song="{{ $displayTitle }}"
                    aria-haspopup="dialog"
                    aria-controls="tb-embed-license-dialog"
                >
                    <span class="tb-embed-license-label">YouTube Embed License:</span>
                    <span class="tb-embed-license-action">View License</span>
                </button>
            </section>
        @endif
        
        
        {{-- Digital store --}}
            @if ($digitalStoreUrl)
                <div class="tb-music-detail-digital">
                    <a
                        class="tb-music-detail-store"
                        href="{{ $digitalStoreUrl }}"
                        target="_blank"
                        rel="nofollow"
                    >
                        Stream {{ $displayTitle }} on Digital Store
                    </a>
                </div>
            @endif
        
        
        
        
        @if ($videoUrl && $hasCopyrightPermission)
            <section class="tb-music-detail-listening">
                <div class="tb-music-detail-audio">
                    <h2>Watch and Download {{ $displayTitle }} Legally</h2>
        
                    <p class="tb-music-copyright-notice">
                        <strong>Copyright Authorization/License:</strong>
                            This song, its audio material and other associated copyrighted materials are expressly licensed to TrendyBeatz by the copyright holder.
                    </p>
        
        
                    <video
                        class="tb-video-detail-player"
                        controls
                        preload="metadata"
                        @if ($socialImage !== '') poster="{{ $socialImage }}" @endif
                    >
                        <source src="{{ $videoUrl }}">
                        Your browser does not support video playback.
                    </video>
                    <button
                        type="button"
                        class="tb-copyright-link tb-mp3-license-link"
                        data-copyright-open
                        aria-haspopup="dialog"
                        aria-controls="tb-copyright-dialog"
                    >
                        <span class="tb-embed-license-label">Music Download Copyright License:</span>
                        <span class="tb-embed-license-action">View License</span>
                    </button>
        
                    <a class="tb-music-detail-download" href="{{ $videoUrl }}" download>
                        Download {{ $displayTitle }} Video MP4
                    </a>
                </div>
            </section>
        @endif
        <br>
        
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
        
        </div><br>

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
            🔗 Share <b>{{ $displayTitle }}</b> with others on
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

    
    <div class="tb-music-detail tb-music-detail-related tb-video-detail">
        @if ($otherVideos->isNotEmpty())
            <section class="tb-music-detail-discovery">
                <h2 class="tb-music-detail-heading">
                    Discover {{ $artistName }} Other Videos
                </h2>

                <div class="tb-music-detail-discovery-list">
                    @foreach ($otherVideos as $item)
                        <a href="{{ \App\Support\VideoUrl::detail($item) }}">
                            <span class="tb-music-detail-icon" aria-hidden="true">
                                ▶
                            </span>

                            <span class="tb-music-detail-discovery-text">
                                <strong>
                                    {{ $artistName }} - {{ $item->track_title }}
                                </strong>

                                <span>
                                    

                                   @if (filled($item->featuring))
                                       <b> feat. {{ $item->featuring }}</b>
                                    @endif
                              
                                </span>

                                <small>
                                    Tap to Discover                                    
                                </small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($artistSongs->isNotEmpty())
            <section class="tb-music-detail-discovery">
                <h2 class="tb-music-detail-heading">
                    Discover {{ $artistName }} Other Songs
                </h2>

                <div class="tb-music-detail-discovery-list">
                    @foreach ($artistSongs as $song)
                        <a href="{{ \App\Support\MusicUrl::detail($song) }}">
                            <span class="tb-music-detail-icon" aria-hidden="true">
                                ♫
                            </span>

                            <span class="tb-music-detail-discovery-text">
                                <strong>
                                    {{ $artistName }} - {{ $song->TrackTitle }}
                                </strong>

                                @if (filled($song->Featuring))
                                    <span>
                                      <b>  feat. {{ $song->Featuring }}</b>
                                    </span>
                                @endif

                                <small>Tap to Discover</small>
                            </span>
                        </a>
                    @endforeach
                </div>

                <a
                    class="tb-home-view-all"
                    href="{{ route('artists.show', $artistSlug) }}"
                >
                    View All {{ $artistName }} Songs →
                </a>
            </section>
        @endif

                

        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover Latest Music &amp; Videos
            </h2>

            <div class="tb-music-detail-discovery-list">
                
                 @foreach ($latestVideos as $item)
                    <a href="{{ \App\Support\VideoUrl::detail($item) }}">
                        <span class="tb-music-detail-icon" aria-hidden="true">
                            ▶
                        </span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>{{ $item->artist_name }} - {{ $item->track_title }}</strong>
                              
                            
                            <span>
                                @if (filled($item->Featuring))
                                      <b>  feat. {{ $item->Featuring }}</b>
                                    @endif
                            </span>
                            <small>Tap to Discover</small>
                        </span>
                    </a>
                @endforeach
            

                <a class="tb-home-view-all" href="{{route('videos.index')}}">
                        View All Latest Videos →
                </a>
                @foreach ($latestSongs as $song)
                    <a href="{{ \App\Support\MusicUrl::detail($song) }}">
                        <span class="tb-music-detail-icon" aria-hidden="true">
                            ♫
                        </span>

                        <span class="tb-music-detail-discovery-text">
                            <strong>
                                {{ $song->artist_name }}
                                - {{ $song->TrackTitle }}
                            </strong>

                            <span>
                                    @if (filled($song->Featuring))
                                      <b>  feat. {{ $song->Featuring }}</b>
                                    @endif
                            </span>

                            <small>Tap to Discover</small>
                        </span>
                    </a>
                @endforeach

                <a class="tb-home-view-all" href="{{route('music.download')}}">
                    View All Latest Music→
                </a>

               </div>
        </section>
    </div>

    

    @include('partials.comments', [
        'postType' => 'video',
        'postId' => $video->id,
        'postTitle' => $artistName . ' - '
            . ($video->track_title ?? $video->TrackTitle),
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