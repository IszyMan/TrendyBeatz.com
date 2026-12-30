@extends('layouts.app')

@php
    /*
     * Page metadata. Visible page values are prepared inside
     * the content section below.
     */
    $metaDjName = trim((string) ($mix->dj_name ?: 'TrendyBeatz DJ'));
    $metaMixTitle = trim((string) $mix->mix_title);

    $pageTitle = 'Stream Mix: '
        . $metaDjName
        . ' - '
        . $metaMixTitle
        . 'Mix | Legal Download';
        

    $descriptionText = trim(strip_tags(
        (string) ($mix->details ?: $mix->description1 ?: '')
    ));

    $pageDescription = 'Stream '
        . $metaDjName
        . ' '
        . $metaMixTitle
        . ' Mix.';

    if ($descriptionText !== '') {
        $pageDescription .= ' ' . $descriptionText;
    }

    $pageDescription = \Illuminate\Support\Str::limit(
        preg_replace('/\s+/', ' ', $pageDescription),
        260,
        ''
    );

    $metaKeywords = implode(', ', [
        $metaDjName . ' ' . $metaMixTitle,
        'Download ' . $metaDjName . ' ' . $metaMixTitle,
        'Stream ' . $metaMixTitle,
        'Download ' . $metaDjName . ' ' . $metaMixTitle . ' mix',
        'download mp3 ' . $metaDjName . ' ' . $metaMixTitle,
        'Download ' . $metaDjName . ' - ' . $metaMixTitle,
        $metaDjName . ' ' . $metaMixTitle . ' free mp3',
        $metaDjName . ' mixtapes',
        'TrendyBeatz DJ mixes',
    ]);

    $canonicalUrl = route('mixes.show', [
        $mix->id,
        $canonicalSlug,
    ]);

    $metaCover = trim((string) $mix->cover_url);

    if ($metaCover === '') {
        $socialImage = '';
    } elseif (preg_match('~^https?://~i', $metaCover)) {
        $socialImage = $metaCover;
    } else {
        $metaCoverPath = ltrim($metaCover, '/');

        $socialImage = asset(
            str_starts_with($metaCoverPath, 'images/')
                ? $metaCoverPath
                : 'images/dj/' . basename($metaCoverPath)
        );
    }
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('meta_keywords', $metaKeywords)
@section('canonical', $canonicalUrl)
@section('social_title', $metaDjName . ' - ' . $metaMixTitle)
@section('social_description', $pageDescription)

@if ($socialImage !== '')
    @section('social_image', $socialImage)
@endif

@section('content')
    @php
        $djName = trim((string) ($mix->dj_name ?: 'TrendyBeatz DJ'));
        $mixTitle = trim((string) $mix->mix_title);
        $displayTitle = $djName . ' - ' . $mixTitle;

        $cover = trim((string) $mix->cover_url);

        if ($cover === '') {
            $coverUrl = null;
        } elseif (preg_match('~^https?://~i', $cover)) {
            $coverUrl = $cover;
        } else {
            $coverPath = ltrim($cover, '/');

            $coverUrl = asset(
                str_starts_with($coverPath, 'images/')
                    ? $coverPath
                    : 'images/' . basename($coverPath)
            );
        }

        
        
        
        $backCover = trim((string) ($mix->back_cover ?? ''));

        if ($backCover === '') {
            $backCoverUrl = null;
        } elseif (preg_match('~^https?://~i', $backCover)) {
            $backCoverUrl = $backCover;
        } else {
            $backCoverUrl = asset('images/' . basename($backCover));
        }

        $currentDate = now();
    @endphp

    {{-- First panel: details, playback and download --}}
    <article class="tb-music-detail tb-music-detail-primary tb-mix-detail">
        <header class="tb-music-detail-header">
            <h1>
                {{ $displayTitle }} | Discover Mix
            </h1>

            <div class="tb-music-detail-cover tb-mix-detail-cover">
                <span class="tb-music-detail-placeholder" aria-hidden="true">
                    TB
                </span>

                @if ($coverUrl)
                    <img
                        src="{{ $coverUrl }}"
                        alt="{{ $displayTitle }} mixtape cover"
                        onerror="this.remove()"
                    >
                @endif
            </div>

            <p class="tb-music-detail-posted">
                @if ($mix->posted_by_name)
                    Posted By:
                    <a
                        class="tb-music-detail-poster-link"
                        href="{{ route('mixes.posted_by', \Illuminate\Support\Str::slug($mix->posted_by_name)) }}"
                    >
                        <strong>{{ $mix->posted_by_name }}</strong>
                    </a>

                    <span aria-hidden="true">•</span>
                @endif

               
                <time datetime="{{ $currentDate->toDateString() }}">
                    {{ $currentDate->format('M d, Y') }}
                </time>
            </p>
        </header>
        
        <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
        <section class="tb-music-detail-section">
            

            <div class="tb-music-detail-facts">
                <p>
                    <strong>DJ:</strong>
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('djs.show', \Illuminate\Support\Str::slug($mix->dj_name)) }}"
                        style="text-decoration: none;"
                    >
                         <span class="tb-music-detail-blue">{{ $djName }}</span>
                    </a>
                </p>

                <p>
                    <strong>Mixtape:</strong>
                    <span class="tb-music-detail-red">{{ $mixTitle }}</span>
                </p>

                @if (filled($mix->released_year))
                    <p>
                        <strong>Recorded:</strong>
                        <a
                            class="tb-music-detail-green"
                            href="{{ route('mixes.year', $mix->released_year) }}"
                            style="text-decoration: none;"
                        >
                            {{ $mix->released_year }} DJ Mix
                        </a>
                    </p>
                @endif

                <p>
                    <strong>Category:</strong>
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('mixes.index') }}"
                        style="text-decoration: none;"
                    >
                        Latest DJ Mix
                    </a>
                </p>


                @php
                    $copyrightFilename = \App\Support\CopyrightPermission::resolve(
                        $mix->copyright_image ?? null,
                        $mix->dj_copyright_image ?? null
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
                                    This DJ Mixtape News Post is covered under the Doctrine of Fair Use and Implied Permission. This post is a DJ Mixtape news publication made to promote and announce the new Music album release <strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>. This post promotes the artistic craft of the artists and is in full compliance with copyright Laws. This post contains Public Embeds and Links to only Licensed Streaming Platforms like Apple Music, YouTube, Spotify and Audiomack for our users to navigate and legally listen and stream the songs. No part of this publication hinders or hampers the revenue of the artists as all streams and revenues from the links embedded on this page go directly to the copyright holders via the Licensed Streaming Platforms. The audio file of this music on this album is NOT Stored on our server, we only link to the Legal Pages on Licensed streaming platforms which is in line with the "server test" affirmed as "No copyright infringement" by the Court in Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007). The Court already established in  Hunley v. Instagram, LLC (73 F.4th 1060) and Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007) that "Embedding" of copyrighted materials from Licensed platforms do not amount to copyright infringement. 
                                    <!--<strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>.
                                    All copyrights in this mix, its individual tracks,
                                    sound recordings and associated artwork belong
                                    to their respective copyright holders.-->
                                </p>

                                <!--<p>
                                    TrendyBeatz presents this page for music discovery,
                                    information and commentary. No ownership of the
                                    mix or its associated materials is claimed.
                                </p>-->
                            </div>
                            
                        @endif    

                            <div class="tb-copyright-dmca">
                                Do you still want a DMCA removal? Send a removal email to
                                <a href="mailto:DMCA@Trendybeatz.com">
                                    dmca@trendybeatz.com
                                </a>
                            </div>
                        
                    </div>
                </dialog>
            </div>
        </section>

        @php
            $aboutParagraphs = collect([
                $mix->introduction ?? '',
                $mix->details ?? '',
                $mix->details2 ?? '',
                $mix->description1 ?? '',
                $mix->description2 ?? '',
            ])
                ->map(fn ($text) => trim(strip_tags((string) $text)))
                ->filter(fn ($text) => $text !== '');
        @endphp
        
        @if ($aboutParagraphs->isNotEmpty())
            <section class="tb-music-detail-section">
                <h2 class="tb-music-detail-heading">
                    About This DJ Mix
                </h2>
                
            <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV28"></div><script>/* MPU fixed size */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV28"+String.fromCharCode(38)+"f=28"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
                <div class="tb-music-detail-description">
                    @foreach ($aboutParagraphs as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                            <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV31"></div><script>/* 3rd 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV31"+String.fromCharCode(38)+"f=31"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

                    
                    <!--<p class="tb-artist-discovery-note">
                        <em>
                            Discover and Stream Latest {{ $djName }} Mixtapes here On TrendyBeatz.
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
    
    
    @if ($backCoverUrl)
        <section class="tb-music-detail-section">
            <h2 style="text-align:center">
                Mixtape Back Cover
            </h2>
    
            <div class="tb-music-detail-cover tb-mix-detail-cover">
                <img
                    src="{{ $backCoverUrl }}"
                    alt="{{ $displayTitle }} back cover"
                    loading="lazy"
                    onerror="this.parentElement.remove()"
                >
            </div>
        </section>
    @endif
        
     <div class="tb-music-detail-ad-label">
        Trending on TrendyBeatz
        <div id="AADIV33"></div><script>/* Trending Songs 300x250 */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV33"+String.fromCharCode(38)+"f=33"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
        @if (filled($mix->audiomack_embed_url ?? null))
            <section class="tb-music-detail-section">
                <h3 style="color:green; text-align:center">
                    Stream {{ $displayTitle }} Legally on TrendyBeatz Below:
                </h3>
                 <div class="tb-djmix-audiomack">
                    <iframe
                        src="{{ $mix->audiomack_embed_url }}"
                        title="{{ $displayTitle }} on Audiomack"
                        width="100%"
                        height="252"
                        scrolling="no"
                        loading="lazy"
                        style="border: 0; display: block;"
                    ></iframe>
                
                    <button
                        type="button"
                        class="tb-copyright-link tb-embed-license-link"
                        data-embed-license-open
                        data-embed-platform="Audiomack"
                        data-embed-artist="{{ $djName }}"
                        data-embed-song="{{ $displayTitle }}"
                    >
                        <span class="tb-embed-license-label">Audiomack Embed License:</span>
                        <span class="tb-embed-license-action">View License</span>
                    </button>
                </div>
                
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
                            <div data-embed-license-content="Audiomack" hidden>
                                <p><strong>Audiomack Embed License and Copyright Notice</strong></p>
                                <p>
                                    This page streams
                                    <strong class="tb-copyright-full-title">{{ $displayTitle }}</strong>
                                    through Audiomack's official embedded player.
                                </p>
                            </div>
                
                            <div class="tb-copyright-dmca">
                                For copyright enquiries or removal requests, email
                                <a href="mailto:dmca@trendybeatz.com">dmca@trendybeatz.com</a>.
                            </div>
                        </div>
                    </div>
                </dialog>
            </section>
        @endif

        @if ($hasAudioFile)
        
            <section class="tb-music-detail-listening">
                <h2>Listen to {{ $displayTitle }}</h2>

                <div class="tb-music-detail-audio">
                    <p class="tb-music-copyright-notice">
                        <strong>Copyright Notice:</strong>
                        This DJ Mixtape and its audio material is published upon
                        express request and direct permission of the Mixtape License Holder.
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
                </div>

                <div class="tb-music-detail-digital">
                    <div class="tb-music-detail-digital-actions">
                
                        <a
                            class="tb-music-detail-store"
                            href="{{ $trackUrl }}"
                            download
                        >
                            Download {{ $displayTitle }} Mix mp3 Legally
                        </a>
                
                        <button
                            type="button"
                            class="tb-copyright-link tb-embed-license-link"
                            data-copyright-open
                            aria-haspopup="dialog"
                            aria-controls="tb-copyright-dialog"
                        >
                            <span class="tb-embed-license-label">Mixtape Copyright License:</span>
                            <span class="tb-embed-license-action">View License</span>
                        </button>
                
                    </div>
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
            🔗 Share {{ $displayTitle }} DJ Mixtape with others on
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

    {{-- Other mixes and DJs --}}
    <section class="tb-music-detail tb-music-detail-related tb-mix-detail-related">
        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover Latest &amp; Other Mixes By {{ $djName }}
            </h2>

            <div class="tb-mix-detail-list">
                @forelse ($otherMixesByDj as $otherMix)
                    @php
                        $otherSlug = trim(
                            (string) $otherMix->slug,
                            " \t\n\r\0\x0B/"
                        );

                        if ($otherSlug === '') {
                            $otherSlug = \Illuminate\Support\Str::slug(
                                $otherMix->dj_name . ' ' . $otherMix->mix_title
                            );
                        }

                        $otherCover = trim((string) $otherMix->cover_url);

                        if ($otherCover === '') {
                            $otherCoverUrl = null;
                        } elseif (preg_match('~^https?://~i', $otherCover)) {
                            $otherCoverUrl = $otherCover;
                        } else {
                            $otherPath = ltrim($otherCover, '/');

                            $otherCoverUrl = asset(
                                str_starts_with($otherPath, 'images/')
                                    ? $otherPath
                                    : 'images/' . basename($otherPath)
                            );
                        }
                    @endphp

                    <a href="{{ \App\Support\DjMixUrl::detail($otherMix) }}">
                        <span class="tb-mix-detail-thumb">
                            <span aria-hidden="true">TB</span>

                            @if ($otherCoverUrl)
                                <img
                                    src="{{ $otherCoverUrl }}"
                                    alt="{{ $otherMix->dj_name }} - {{ $otherMix->mix_title }} cover"
                                    loading="lazy"
                                    onerror="this.remove()"
                                >
                            @endif
                        </span>

                        <span class="tb-mix-detail-item-text">
                            <strong>{{ $otherMix->dj_name }}</strong>
                            <span><b>{{ $otherMix->mix_title }}</b></span>

                            <small>Discover</small>
                        </span>
                    </a>
                @empty
                    <p class="tb-home-empty">
                        No other mixes by {{ $djName }} yet.
                    </p>
                @endforelse
            </div>
        </section>

        <section class="tb-music-detail-discovery">
            <h2 class="tb-music-detail-heading">
                Discover Mixes From Other DJs
            </h2>

            <div class="tb-mix-detail-list">
                @forelse ($otherDjs as $otherDj)
                    @php
                        
                        $djImage = trim((string) (
                            $otherDj->dj_photo ?: $otherDj->cover_url
                        ));

                        if ($djImage === '') {
                            $djImageUrl = null;
                        } elseif (preg_match('~^https?://~i', $djImage)) {
                            $djImageUrl = $djImage;
                        } else {
                            $djImagePath = ltrim($djImage, '/');

                            $djImageUrl = asset(
                                str_starts_with($djImagePath, 'images/')
                                    ? $djImagePath
                                    : 'images/' . basename($djImagePath)
                            );
                        }
                    @endphp

                    <a href="{{ \App\Support\DjMixUrl::detail($otherDj) }}">
                        <span class="tb-mix-detail-thumb">
                            <span aria-hidden="true">DJ</span>

                            @if ($djImageUrl)
                                <img
                                    src="{{ $djImageUrl }}"
                                    alt="{{ $otherDj->dj_name }} photo"
                                    loading="lazy"
                                    onerror="this.remove()"
                                >
                            @endif
                        </span>

                        <span class="tb-mix-detail-item-text">
                            <strong>{{ $otherDj->dj_name }}</strong>
                            <span><b>{{ $otherDj->mix_title }}</b></span>
                            <small>Discover</small>
                        </span>
                    </a>
                @empty
                    <p class="tb-home-empty">
                        No other DJs available yet.
                    </p>
                @endforelse
            </div>
        </section>

        <p class="tb-home-view-all">
            <a href="{{ route('mixes.index') }}">
                View All Latest DJ Mix →
            </a>
        </p>
    </section>

    @include('partials.comments', [
        'postType' => 'djmix',
        'postId' => $mix->id,
        'postTitle' => $djName . ' - ' . $mix->mix_title,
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