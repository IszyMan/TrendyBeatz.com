@extends('layouts.app')

@php
    $artistName = trim((string) $album->artist_name);
    $albumTitle = trim((string) $album->title);
    $displayTitle = $artistName . ' - ' . $albumTitle;

    $pageTitle = 'Stream: ' . $displayTitle
        . ' Â» TrendyBeatz';

    $descriptionStart = 'Stream '
        . $artistName . ' ' . $albumTitle . ':';

    $albumWriteUp = trim(
        preg_replace(
            '/\s+/',
            ' ',
            strip_tags((string) $album->description)
        )
    );

    $pageDescription = $descriptionStart . ' '
        . ($albumWriteUp !== ''
            ? $albumWriteUp
            : 'Explore the tracklist, release details and songs on TrendyBeatz.');

    $pageDescription = \Illuminate\Support\Str::limit(
        $pageDescription,
        160,
        ''
    );

    $metaKeywords = implode(', ', [
        $artistName . ' ' . $albumTitle,
        'Download ' . $artistName . ' ' . $albumTitle,
        'Stream ' . $albumTitle,
        'Download ' . $artistName . ' ' . $albumTitle . ' album',
        'download album mp3 ' . $artistName . ' ' . $albumTitle,
        'Download ' . $displayTitle,
        $artistName . ' ' . $albumTitle . ' free mp3',
        $albumTitle . ' tracklist',
        $artistName . ' albums',
        'TrendyBeatz album downloads',
    ]);

    $canonicalUrl = \App\Support\AlbumUrl::detail($album);

    $cover = trim((string) $album->cover_url);

    if ($cover === '') {
        $coverUrl = '';
    } elseif (preg_match('~^https?://~i', $cover)) {
        $coverUrl = $cover;
    } else {
        $coverPath = ltrim($cover, '/');

        $coverUrl = asset(
            str_starts_with($coverPath, 'images/')
                ? $coverPath
                : 'images/' . $coverPath
        );
    }
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)
@section('meta_keywords', $metaKeywords)
@section('canonical', $canonicalUrl)
@section('social_title', $displayTitle . ' Album')
@section('social_description', $pageDescription)

@if ($coverUrl !== '')
    @section('social_image', $coverUrl)
@endif

@section('content')
    @php
        $releaseDate = $album->released_date
            ? \Illuminate\Support\Carbon::parse($album->released_date)
            : null;

        $currentDate = now();
    @endphp

    <article class="tb-music-detail tb-music-detail-primary tb-album-detail">
        <header class="tb-music-detail-header">
            <h1>
                {{ $displayTitle }} 
            </h1>

            <div class="tb-music-detail-cover">
                <span
                    class="tb-music-detail-placeholder"
                    aria-hidden="true"
                >
                    TB
                </span>

                @if ($coverUrl !== '')
                    <img
                        src="{{ $coverUrl }}"
                        alt="{{ $displayTitle }} album cover"
                        onerror="this.remove()"
                    >
                @endif
            </div>

            <p class="tb-music-detail-posted">
                @if ($album->posted_by_name)
                Posted By:

                <a
                    class="tb-music-detail-poster-link"
                    href="{{ route(
                        'albums.posted_by',
                        \Illuminate\Support\Str::slug($album->posted_by_name)
                    ) }}"
                >
                    <strong>{{ $album->posted_by_name }}</strong>
                </a>

                <span aria-hidden="true"></span>
            @endif

                <time datetime="{{ $currentDate->toDateString() }}">
                    {{ $currentDate->format('M d, Y') }}
                </time>
            </p>
        </header>

        <section class="tb-music-detail-section">
            
            
    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV35"></div><script>/* 5th 300x250 Banner */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV35"+String.fromCharCode(38)+"f=35"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>

            <div class="tb-music-detail-facts">
                <p>
                    <strong>Album Artist:</strong>
                    <span class="tb-music-detail-blue">
                        <a
                            href="{{ route('artists.show', \Illuminate\Support\Str::slug($artistName)) }}"
                            style="text-decoration: none;"
                        >
                            {{ $artistName }}
                        </a>
                    </span>
                </p>

                <p>
                    <strong>Title:</strong>
                  <span class="tb-music-detail-green">  {{ $albumTitle }}</span>
                </p>
                
                
                @if (filled($album->featuring))
                    @php
                        $featuredArtists = collect(
                            preg_split(
                                '/\s*[,;&]\s*/u',
                                trim((string) $album->featuring),
                                -1,
                                PREG_SPLIT_NO_EMPTY
                            )
                        )->map(fn ($name) => trim($name))
                         ->filter()
                         ->values();
                    @endphp
                
                    <p>
                        <strong>Featuring:</strong>
                
                        <span class="tb-music-detail-blue">
                            @foreach ($featuredArtists as $featuredArtist)
                                <a
                                    href="{{ route('artists.show', [
                                        'slug' => \Illuminate\Support\Str::slug($featuredArtist),
                                    ]) }}"
                                    style="text-decoration: none;"
                                >{{ $featuredArtist }}</a>@if (! $loop->last), @endif
                            @endforeach
                        </span>
                    </p>
                @endif

                @if ($releaseDate)
                    <p>
                        <strong>Released On:</strong>
                        {{ $releaseDate->format('M d, Y') }}
                    </p>
                @endif

                <p>
                    <strong>Category:</strong>
                    <a
                        class="tb-music-detail-blue"
                        href="{{ route('albums.index') }}"
                        style="text-decoration: none;"
                    >
                        Music Albums
                    </a>
                </p>                

                @if (filled($album->released_year))
                    @if (filled($album->released_year))
                        <p>
                            <strong>Released Year:</strong>
                            <a
                                class="tb-music-detail-red"
                                href="{{ route('albums.year', $album->released_year) }}"
                                style="text-decoration: none;"
                            >
                                {{ $album->released_year }} Music Albums
                            </a>
                        </p>
                    @endif
                @endif


                <p>
                    <strong>Track List:</strong>
                    {{ $tracks->count() }}
                </p>


                @php
                    $copyrightFilename = \App\Support\CopyrightPermission::resolve(
                        $album->copyright_image ?? null,
                        $album->artist_copyright_image ?? null
                    );
                
                    $hasCopyrightPermission = $copyrightFilename !== null;
                
                    $copyrightLabel = $hasCopyrightPermission
                        ? 'Express Copyright Authorization'
                        : 'Fair Use';
                
                    $copyrightImageUrl = $hasCopyrightPermission
                        ? asset('images/copyright/' . $copyrightFilename)
                        : null;
                
                    $copyrightFeaturing = trim((string) ($album->featuring ?? ''));
                
                    $copyrightAlbumTitle = $artistName . ' - ' . $albumTitle;
                
                    if (
                        $copyrightFeaturing !== ''
                        && !preg_match('/\b(?:ft|feat|featuring)\.?\s/i', $albumTitle)
                    ) {
                        $copyrightAlbumTitle .= ' ft. ' . $copyrightFeaturing;
                    }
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
                                    <strong>Fair Use Doctrine!</strong>
                                </p>

                                <p>
                                    This Music News Post is covered under the Doctrine of Fair Use and Implied Permission. This post is a music album news publication made to promote and announce the new Music album release <strong class="tb-copyright-full-title">{{ $copyrightAlbumTitle }}</strong>. This post promotes the artistic craft of the artists and is in full compliance with copyright Laws. This post contains Public Embeds and Links to only Licensed Streaming Platforms like Apple Music, YouTube, Spotify and Audiomack for our users to navigate and legally listen and stream the songs. No part of this publication hinders or hampers the revenue of the artists as all streams and revenues from the links embedded on this page go directly to the copyright holders via the Licensed Streaming Platforms. The audio file of all music on this album is NOT Stored on our server, we DON'T provide or allow the Audio file of any music in this Album for download, we only link to the Legal Pages on Licensed streaming platforms which is in line with the "server test" affirmed as "No copyright infringement" by the Court in Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007). The Court already established in  Hunley v. Instagram, LLC (73 F.4th 1060) and Perfect 10, Inc. v. Amazon.com, Inc. (508 F.3d 1146, 9th Cir. 2007) that "Embedding" of copyrighted materials from Licensed platforms do not amount to copyright infringement. 
                                    <!--<strong class="tb-copyright-full-title">{{ $copyrightAlbumTitle }}</strong>.
                                    All copyrights in this album, its individual songs,
                                    sound recordings and associated artwork belong
                                    to their respective copyright holders.-->
                                </p>

                                <!--<p>
                                    TrendyBeatz presents this page for music discovery,
                                    information and commentary. No ownership of the
                                    album or its associated materials is claimed.
                                </p>-->
                                
                            </div>
                            
                        @endif    

                        <div class="tb-copyright-dmca">
                            Do you still want a DMCA removal? Send a removal email to
                            <a href="mailto:info@trendybeatz.com">
                                dmca@trendybeatz.com
                            </a>.
                            </div>
                        
                    </div>
                </dialog>
            </div>
        </section>
        
    <div class="tb-music-detail-ad-label">
        Advertisement
        <div id="AADIV28"></div><script>/* MPU fixed size */ var ts=Math.random()+"_"+Date.now(),k=decodeURIComponent(document.cookie),ca=k.split(';'),psc="";for(var i=0;i<ca.length;i++){var c=ca[i];while(c.charAt(0)==' ') c=c.substring(1);if (c.indexOf("adcapban")==0)psc+=(psc==""?"":",")+c.replace("adcapban","").replace("=",",");}var s = document.createElement("script");s.src="https://tbadverts.com/ser.php?t=AADIV28"+String.fromCharCode(38)+"f=28"+String.fromCharCode(38)+"psc="+psc+String.fromCharCode(38)+"ts="+ts;document.head.appendChild(s);</script>
    </div>
    
        <section class="tb-music-detail-section">
            <h2 class="tb-music-detail-heading">
                About This Album
            </h2>

            <div class="tb-music-detail-description">
                <p class="tb-music-detail-introduction">
                    {{ $descriptionStart }}
                </p>

               @if ($albumWriteUp !== '')
                    @foreach (
                        preg_split('/\R{2,}/', trim((string) $album->description))
                        as $paragraph
                    )
                        @if (filled(strip_tags($paragraph)))
                            <p>{!! nl2br(e(strip_tags($paragraph))) !!}</p>
                        @endif
                    @endforeach
                @else
                    <p>
                        Explore {{ $displayTitle }} and discover its
                        songs below.
                    </p>
                @endif
                
                
                <!--<p class="tb-artist-discovery-note">
                    <em>
                        Discover Latest {{ $artistName }} Albums/EP's, Songs / Music
                         &amp; Videos right here On TrendyBeatz.
                    </em>
                </p>-->
            </div>
        </section>
        
        
       <!-- {{-- Digital store --}}
        @if (!empty($digitalStoreUrl))
            <div class="tb-music-detail-digital">
                <a
                    class="tb-music-detail-store"
                    href="{{ $digitalStoreUrl }}"
                    target="_blank"
                    rel="noopener nofollow"
                >
                    Stream {{ $displayTitle }} on Digital Store
                </a>
            </div>
        @endif-->
        
        <br>

        <section class="tb-music-detail-section" id="album-tracklist">
            <h2 class="tb-music-detail-heading">
                {{ $displayTitle }} Tracklist
            </h2>

            @forelse ($tracks as $song)
                <a
                    class="tb-album-detail-track"
                    href="{{ \App\Support\MusicUrl::detail($song) }}"
                >
                    <span class="tb-album-detail-track-number">
                        {{ $loop->iteration }}.
                    </span>
            
                    <span class="tb-album-tracklist-coverart">
                        <span
                            class="tb-album-tracklist-placeholder"
                            aria-hidden="true"
                        >TB</span>
            
                        @if ($coverUrl !== '')
                            <img
                                src="{{ $coverUrl }}"
                                alt="{{ $song->artist_name ?? $artistName }} - {{ $song->track_title }} cover art"
                                loading="lazy"
                                onerror="this.remove()"
                            >
                        @endif
                    </span>
            
                    <span class="tb-album-detail-track-info">
                        <strong>{{ $song->track_title }}</strong>
            
                        @if (filled($song->featuring))
                            <small>
                                <b>feat. {{ $song->featuring }}</b>
                            </small>
                        @endif
            
                        <small>Tap to Discover</small>
                    </span>
            
                    <span
                        class="tb-album-detail-track-arrow"
                        aria-hidden="true"
                    >→</span>
                </a>
            @empty
                <p class="tb-album-detail-empty">
                    No published songs are available for this album yet.
                </p>
            @endforelse
            </section>
            
            
            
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
            
            </article>


    {{-- The share section  --}}

    <section class="tb-share-card">
        <p class="tb-share-heading">
            Share {{ $displayTitle }} with others on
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

    <div class="tb-music-detail tb-music-detail-related tb-album-detail">
        @if ($otherAlbums->isNotEmpty())
            <section class="tb-music-detail-discovery">
                <h2 class="tb-music-detail-heading">
                    More Albums and EPs by {{ $artistName }}
                </h2>
        
                <div class="tb-music-detail-discovery-list">
                    @foreach ($otherAlbums as $otherAlbum)
                        @php
                            $otherTitle = $artistName . ' - ' . $otherAlbum->title;
        
                            $otherSlug = \Illuminate\Support\Str::slug(
                                $artistName . ' ' . $otherAlbum->title
                            );
        
                            $otherCover = trim((string) ($otherAlbum->cover_url ?? ''));
        
                            if ($otherCover === '') {
                                $otherCoverUrl = '';
                            } elseif (preg_match('~^https?://~i', $otherCover)) {
                                $otherCoverUrl = $otherCover;
                            } else {
                                $otherCoverPath = ltrim($otherCover, '/');
        
                                $otherCoverUrl = asset(
                                    str_starts_with($otherCoverPath, 'images/')
                                        ? $otherCoverPath
                                        : 'images/' . $otherCoverPath
                                );
                            }
                        @endphp
        
                        <a
                            class="tb-album-related-link"
                            href="{{ route('albums.show', [
                                $otherAlbum->id,
                                $otherSlug,
                            ]) }}"
                        >
                            <span class="tb-album-related-coverart">
                                <span
                                    class="tb-album-related-placeholder"
                                    aria-hidden="true"
                                >TB</span>
        
                                @if ($otherCoverUrl !== '')
                                    <img
                                        src="{{ $otherCoverUrl }}"
                                        alt="{{ $otherTitle }} album cover"
                                        loading="lazy"
                                        onerror="this.remove()"
                                    >
                                @endif
                            </span>
        
                            <span class="tb-music-detail-discovery-text">
                                <strong>{{ $otherTitle }}</strong>
        
                                @if (filled($otherAlbum->released_year))
                                    <small>
                                        Released in {{ $otherAlbum->released_year }}
                                    </small>
                                @endif
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <p class="tb-home-view-all">
            <a href="{{ route('albums.index') }}">
                Browse All Albums on TrendyBeatz.com
            </a>
        </p>
    </div>


    @include('partials.comments', [
        'postType' => 'album',
        'postId' => $album->id,
        'postTitle' => $displayTitle,
    ])
@endsection