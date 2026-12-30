@php
    $trendingArtistes = [
        '2Baba', 'Burna Boy', 'Joeboy', 'Davido',
        'Zlatan', 'Falz', 'Fireboy DML', 'Kizz Daniel',
        'Rema', 'Young Jonn', 'Naira Marley', 'Simi',
        'Wizkid', 'Phyno', 'Olamide', 'Omah Lay',
        'Wande Coal', 'Tiwa Savage', 'Patoranking',
        'Mr Eazi', 'Bella Shmurda', 'Zinoleesky',
        'Shallipopi', 'Fola', 'Peruzzi',
    ];

    $topArtistes = [
        'Adekunle Gold', 'Ayo Maff', 'Famous Pluto', 'Jeriq',
        'Ladipoe', 'Asake', 'Asa', 'Blaqbonez',
        'Buju BNXN', 'Odumodublvck', 'Timaya', 'DJ Tunez',
        'DJ Frenzy', 'Qing Madi', 'Ayra Starr', 'Yung6ix',
    ];

    $popularAlbums = \Illuminate\Support\Facades\DB::table('albums as album')
        ->leftJoin(
            'artists as artist',
            'artist.id',
            '=',
            'album.artist_id'
        )
        ->select(
            'album.*',
            \Illuminate\Support\Facades\DB::raw("
                COALESCE(
                    NULLIF(artist.stage_name, ''),
                    'TrendyBeatz'
                ) as artist_name
            ")
        )
        ->selectSub(function ($query) {
            $query
                ->from('album_populars as popular')
                ->selectRaw('MAX(popular.rate_no)')
                ->whereColumn('popular.album_id', 'album.id');
        }, 'popularity_rate')
        ->whereExists(function ($query) {
            $query
                ->selectRaw('1')
                ->from('album_populars as popular')
                ->whereColumn('popular.album_id', 'album.id');
        })
        ->where('album.is_published', 1)
        ->orderByDesc('popularity_rate')
        ->orderByDesc('album.id')
        ->limit(4)
        ->get();

    $dayFeatures = \Illuminate\Support\Facades\DB::table('listing_features')
        ->select('listing_id')
        ->selectRaw('MAX(id) as latest_feature_id')
        ->where('listing_feature_type', 1)
        ->groupBy('listing_id');

    $featuredSongs = \Illuminate\Support\Facades\DB::table('listings as song')
        ->joinSub(
            $dayFeatures,
            'featured',
            'featured.listing_id',
            '=',
            'song.id'
        )
        ->leftJoin(
            'artists as artist',
            'artist.id',
            '=',
            'song.artist_id'
        )
        ->select(
            'song.id',
            'song.slug',
            'song.track_title',
            'song.cover_url',
            'song.featuring',
            'song.track_url',
            \Illuminate\Support\Facades\DB::raw("
                COALESCE(
                    NULLIF(artist.stage_name, ''),
                    'TrendyBeatz'
                ) as artist_name
            ")
        )
        ->where('song.listing_type', 1)
        ->where('song.is_published', 1)
        ->whereNotNull('song.slug')
        ->whereRaw("TRIM(song.slug) <> ''")
        ->orderByDesc('featured.latest_feature_id')
        ->orderByDesc('song.id')
        ->limit(5)
        ->get();

    $recentBlogs = \Illuminate\Support\Facades\DB::table('blogs as blog')
        ->select(
            'blog.id',
            'blog.slug',
            'blog.title',
            'blog.intro',
            'blog.photo'
        )
        ->where('blog.Is_published', 1)
        ->whereNotNull('blog.slug')
        ->whereRaw("TRIM(blog.slug) <> ''")
        ->orderByDesc('blog.id')
        ->limit(6)
        ->get();
@endphp



<section class="aside-panel tb-official-correspondence">
    <div class="tb-official-heading">
        <span class="tb-official-kicker">GET IN TOUCH</span>
        <h2>Official Correspondence</h2>
        <p>
            Contact the appropriate TrendyBeatz team directly for faster assistance.
        </p>
    </div>

    <div class="tb-correspondence-list">

        <a class="tb-correspondence-item" href="mailto:info@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>✉</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>General Inquiries</strong>
                <span class="tb-correspondence-email">
                    info@trendybeatz.com
                </span>
                <small>
                    General inquiries, adverts, contacts and other related matters.
                </small>
            </span>
        </a>

        <a class="tb-correspondence-item" href="mailto:promotions@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>♪</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>Music Promotion</strong>
                <span class="tb-correspondence-email">
                    promotions@trendybeatz.com
                </span>
                <small>
                    Music promotion submissions by artists, labels, promoters and official copyright holders.
                </small>
            </span>
        </a>

        <a class="tb-correspondence-item" href="mailto:copyright@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>©</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>Copyright Management</strong>
                <span class="tb-correspondence-email">
                    copyright@trendybeatz.com
                </span>
                <small>
                    Copyright management, inquiries, grants and revocations by copyright holders, labels and artists.
                </small>
            </span>
        </a>

        <a class="tb-correspondence-item" href="mailto:dmca@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>!</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>DMCA Removal Requests</strong>
                <span class="tb-correspondence-email">
                    dmca@trendybeatz.com
                </span>
                <small>
                    DMCA removal requests. The DMCA team handles valid removal requests 24/7.
                </small>
            </span>
        </a>

        <a class="tb-correspondence-item" href="mailto:partnerships@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>↗</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>Partnerships</strong>
                <span class="tb-correspondence-email">
                    partnerships@trendybeatz.com
                </span>
                <small>
                    All partnership inquiries.
                </small>
            </span>
        </a>
        
        <a class="tb-correspondence-item" href="mailto:legal@trendybeatz.com">
            <span class="tb-correspondence-icon" aria-hidden="true">
                <span>↗</span>
            </span>

            <span class="tb-correspondence-content">
                <strong>Legal Team</strong>
                <span class="tb-correspondence-email">
                    legal@trendybeatz.com
                </span>
                <small>
                    Contact for the Legal Team, Legal inquiries and Requests.
                </small>
            </span>
        </a>


    </div>
</section>


<section class="aside-panel aside-top-pages">
    <h2 class="aside-title">OUR TOP PAGES</h2>

    <a class="aside-link" href="{{ route('music.naija') }}">
        Discover Latest "Naija Music"
    </a>

    <a class="aside-link" href="{{ route('music.ghana') }}">
        Discover Latest "Ghana Music"
    </a>

    <a class="aside-link" href="{{ route('music.african') }}">
        Discover Latest "African Music"
    </a>

    <a class="aside-link" href="{{ route('songs.week') }}">
        Discover "Top 10 Songs Of The Week"
    </a>

    <a class="aside-link" href="{{ route('songs.day') }}">
        Discover "Top 10 Songs Of Today"
    </a>

    <a class="aside-link" href="{{ route('albums.index') }}">
        Discover "Music Albums / EP"
    </a>

    <a class="aside-link" href="{{ route('page.promote') }}">
        Promote Your Music<br>(For Artistes Only)
    </a>

    <a class="aside-link" href="{{ route('page.advertise') }}">
        Advertise On TrendyBeatz
    </a>

    <a class="aside-link" href="{{ route('page.about') }}">
        About Us
    </a>
</section>

<section class="aside-panel aside-artists">
    <h2 class="aside-title">Trending Artistes</h2>

    <div class="artists-list">
        @foreach ($trendingArtistes as $name)
            <a
                class="artist-pill"
                href="{{ route('artists.show', [
                    'slug' => \Illuminate\Support\Str::slug($name),
                ]) }}"
            >
                {{ $name }}
            </a>
        @endforeach
    </div>

    <h2 class="aside-title aside-subtitle">Top Artistes</h2>

    <div class="artists-list">
        @foreach ($topArtistes as $name)
            <a
                class="artist-pill"
                href="{{ route('artists.show', [
                    'slug' => \Illuminate\Support\Str::slug($name),
                ]) }}"
            >
                {{ $name }}
            </a>
        @endforeach
    </div>
</section>

<section class="aside-panel aside-albums">
    <h2 class="aside-title">Popular Albums</h2>

    @forelse ($popularAlbums as $album)
        <a
            class="album-card aside-media-card"
            href="{{ \App\Support\AlbumUrl::detail($album) }}"
        >
            <span class="aside-album-image">
                <span class="aside-album-fallback" aria-hidden="true">TB</span>
            
                @if (filled($album->cover_url))
                    <img
                        src="{{ asset('images/' . basename($album->cover_url)) }}"
                        alt="{{ $album->artist_name }} - {{ $album->title }} cover"
                        loading="lazy"
                        onload="this.previousElementSibling.hidden = true; this.style.opacity = '1';"
                        onerror="this.remove()"
                    >
                @endif
            </span>

            <span class="aside-media-details">
                <strong class="album-name">
                    {{ $album->artist_name }}
                </strong>

                {{ $album->title }}

                @if ($album->released_year)
                    <span class="album-year">
                        Released Year: {{ $album->released_year }}
                    </span>
                @endif
            </span>
        </a>
    @empty
        <p class="aside-empty">No albums available yet.</p>
    @endforelse

    <a class="aside-view-all" href="{{ route('albums.popular') }}">
        View All Popular Albums →
    </a>
</section>

<section class="aside-panel aside-albums">
    <h2 class="aside-title">Song of the Day</h2>

    @forelse ($featuredSongs as $song)
        <a
            class="album-card aside-media-card"
            href="{{ \App\Support\MusicUrl::detail($song) }}"
        >
            <span class="aside-album-image">
                <span class="aside-album-fallback" aria-hidden="true">TB</span>

                @if (filled($song->cover_url ?? null))
                    <img
                        src="{{ asset('images/' . basename($song->cover_url)) }}"
                        alt="{{ $song->artist_name }} - {{ $song->track_title }} cover"
                        loading="lazy"
                        onload="this.previousElementSibling.hidden = true; this.style.opacity = '1';"
                        onerror="this.remove()"
                    >
                @endif
            </span>

            <span class="aside-media-details">
                <strong class="album-name">
                    {{ $song->artist_name }}
                </strong>

                {{ $song->track_title }}

                @if (filled($song->featuring))
                    <span class="album-year">
                        Featuring: {{ $song->featuring }}
                    </span>
                @endif
            </span>
        </a>
    @empty
        <p class="aside-empty">No songs available yet.</p>
    @endforelse

    <a class="aside-view-all" href="{{ route('songs.day') }}">
        View All Songs of the Day →
    </a>
</section>

<section class="aside-panel aside-albums">
    <h2 class="aside-title">Latest Blog &amp; News</h2>

    @forelse ($recentBlogs as $blog)
        <a
            class="album-card aside-media-card"
            href="{{ route('blogs.show', ['slug' => $blog->slug]) }}"
        >
            <span class="aside-album-image">
                <span class="aside-album-fallback" aria-hidden="true">TB</span>

                @if (filled($blog->photo ?? null))
                    <img
                        src="{{ asset('images/blog/' . basename($blog->photo)) }}"
                        alt="{{ $blog->title }}"
                        loading="lazy"
                        onload="this.previousElementSibling.hidden = true; this.style.opacity = '1';"
                        onerror="this.remove()"
                    >
                @endif
            </span>

            <span class="aside-media-details">
                <strong class="album-name">
                    {{ $blog->title }}
                </strong>

                @if (filled($blog->intro))
                    <span>
                        {{ \Illuminate\Support\Str::limit(
                            strip_tags($blog->intro),
                            120
                        ) }}
                    </span>
                @endif

                <span class="album-year">
                    Read more →
                </span>
            </span>
        </a>
    @empty
        <p class="aside-empty">No published stories yet.</p>
    @endforelse

    <a class="aside-view-all" href="{{ route('blogs.index') }}">
        View All News →
    </a>
</section>

<section class="aside-panel aside-social">
    <h2 class="aside-title">TrendyBeatz Social Media</h2>

    <div class="tb-green-button-group">
        <a
            class="tb-green-button"
            href="https://facebook.com/Trendybeatzmedia"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Official Facebook Page
        </a>

        <a
            class="tb-green-button"
            href="https://www.instagram.com/trendybeatzmedia/"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Official Instagram Page
        </a>

        <a
            class="tb-green-button"
            href="https://twitter.com/trendybeatzng"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Official Twitter Page
        </a>
        
        <a
            class="tb-green-button"
            href="https://ipcmap.com/trendybeatz"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Official ipcMap Page
        </a>
        
         <a
            class="tb-green-button"
            href="https://wa.me/2349076131844"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Business WhatsApp 
        </a>

        <a
            class="tb-green-button"
            href="https://wa.me/2347067455144"
            target="_blank"
            rel="nofollow"
        >
            TrendyBeatz Business WhatsApp 2
        </a>
         <!--<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6353967042876840" crossorigin="anonymous"></script>
        <!-- /21837241057/2 -->
        <!--<div id='div-gpt-ad-1792627164871-0' style='min-width: 300px; min-height: 250px;'>
          <script>
            googletag.cmd.push(function() { googletag.display('div-gpt-ad-1792627164871-0'); });
          </script>
        </div>-->
        
        
    </div>
</section>