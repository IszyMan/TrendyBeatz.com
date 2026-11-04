@extends('layouts.app')

@php
    $pageTitle = 'Copyright Licensing — TrendyBeatz';

    $metaDescription = 'Learn about copyright licensing on TrendyBeatz, including music permissions, streaming and embedding, digital store links, and licensing enquiries.';

    $metaKeywords = 'TrendyBeatz copyright licensing, music licensing, music permissions, YouTube embed license, Audiomack embed license, digital music licensing, music copyright';

    $canonical = route('page.copyright');
@endphp

@section('title', $pageTitle)
@section('meta_keywords', $metaKeywords)
@section('meta_description', $metaDescription)
@section('canonical', $canonical)
@section('social_title', $pageTitle)
@section('social_description', $metaDescription)

@section('content')
    <style>
        .tb-copyright {
            --copyright-green: #198754;
            width: 100%;
            max-width: 900px;
            margin: 28px auto;
            padding: 0 16px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #25332b;
            overflow-wrap: anywhere;
        }

        .tb-copyright * {
            box-sizing: border-box;
        }

        .tb-copyright-header {
            padding: 26px;
            border: 1px solid #dce8df;
            border-top: 4px solid var(--copyright-green);
            border-radius: 8px;
            background: #f3f8f5;
        }


        .tb-copyright-updated {
            margin: 0;
            color: #617168;
            font-size: 13px;
            line-height: 1.6;
        }

        .tb-copyright-intro {
            margin: 24px 0;
        }

        .tb-copyright p {
            margin: 0 0 16px;
            font-size: 15px;
            line-height: 1.9;
        }

        .tb-copyright-section {
            margin-top: 18px;
            padding: 22px 24px;
            border: 1px solid #e0e6e2;
            border-radius: 8px;
            background: #fff;
        }

        .tb-copyright h2 {
            margin: 0 0 16px;
            padding-left: 12px;
            border-left: 3px solid var(--copyright-green);
            color: #14251b;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.4;
        }

        .tb-copyright h3 {
            margin: 20px 0 10px;
            color: #14251b;
            font-size: 17px;
            font-weight: 700;
            line-height: 1.5;
        }

        .tb-copyright-section p:last-child {
            margin-bottom: 0;
        }

        .tb-copyright-list {
            margin: 0;
            padding-left: 22px;
        }

        .tb-copyright-list li {
            margin-bottom: 10px;
            font-size: 15px;
            line-height: 1.8;
        }

        .tb-copyright-list li:last-child {
            margin-bottom: 0;
        }

        .tb-copyright a {
            color: #0066cc;
            text-decoration: none;
        }

        .tb-copyright a:hover {
            text-decoration: underline;
        }

        .tb-copyright a:focus-visible {
            outline: 3px solid var(--copyright-green);
            outline-offset: 4px;
        }

        .tb-copyright-contact {
            border-color: #dce8df;
            background: #f3f8f5;
        }

        .tb-copyright .tb-copyright-button {
            display: inline-block;
            max-width: 100%;
            margin-top: 4px;
            padding: 12px 18px;
            border-radius: 5px;
            background: var(--copyright-green);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
        }

        .tb-copyright .tb-copyright-button:hover {
            background: #146c43;
            text-decoration: none;
        }
        
        
        .tb-copyright .tb-copyright-header {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        
        .tb-copyright .tb-copyright-header > .tb-copyright-label,
        .tb-copyright .tb-copyright-header > .tb-copyright-title,
        .tb-copyright .tb-copyright-header > .tb-copyright-updated {
            display: block !important;
            position: static !important;
            float: none !important;
            width: 100% !important;
            text-align: left !important;
            transform: none !important;
        }
        
        .tb-copyright .tb-copyright-header > .tb-copyright-label {
            margin: 0 0 8px !important;
            padding: 0 !important;
            color: var(--copyright-green) !important;
            font-size: 12px !important;
            font-weight: 800 !important;
            letter-spacing: 1.2px !important;
            line-height: 1.5 !important;
            text-transform: uppercase !important;
        }
        
        .tb-copyright .tb-copyright-header > .tb-copyright-title {
            margin: 0 0 12px !important;
            padding: 0 !important;
            color: #14251b !important;
            font-size: clamp(27px, 4vw, 36px) !important;
            font-weight: 800 !important;
            line-height: 1.2 !important;
        }
        
        .tb-copyright .tb-copyright-header {
            position: static !important;
            top: auto !important;
            z-index: auto !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }
        

        @media (max-width: 600px) {
            .tb-copyright {
                margin: 18px auto;
                padding: 0 12px;
            }

            .tb-copyright-header {
                padding: 20px 16px;
            }

            .tb-copyright-section {
                padding: 18px 16px;
            }

            .tb-copyright h2 {
                font-size: 18px;
            }

            .tb-copyright .tb-copyright-button {
                width: 100%;
            }
        }
    </style>

    <article class="tb-copyright">
        <header class="tb-copyright-header">
            <p class="tb-copyright-label">
                TrendyBeatz Copyright Information
            </p>
            
            <h1 class="tb-copyright-title">
                Copyright Licensing
            </h1>

            <p class="tb-copyright-updated">
                Last updated {{ date('F Y') }}
            </p>
        </header>

        <div class="tb-copyright-intro">
            <p>
                TrendyBeatz respects the rights of artists, record labels,
                music publishers, producers, distributors and other
                copyright owners. We recognise the importance of obtaining
                appropriate permission when music or other copyrighted
                material is used.
            </p>

            <p>
                This page explains the licensing information associated
                with music content published on TrendyBeatz, including
                embedded music players, streaming links and digital store
                links.
            </p>
        </div>

        <section class="tb-copyright-section">
            <h2>Copyright Ownership and Permissions</h2>

            <p>
                Copyright in a musical work or sound recording generally
                belongs to its respective creator, producer, record label,
                publisher, distributor or other lawful rights holder,
                depending on the applicable ownership and licensing
                arrangements.
            </p>

            <p>
                TrendyBeatz does not claim ownership of music merely
                because it is featured, discussed, linked to or embedded
                on the website.
            </p>

            <p>
                Where permission is required, the relevant copyright
                owner or an authorised representative is responsible
                for granting it. Any permission or licence should be
                understood according to its actual scope, terms and
                conditions.
            </p>
        </section>

        <section class="tb-copyright-section">
            <h2>Music Streaming and Embedded Players</h2>

            <p>
                Some music pages may contain embedded players from
                third-party platforms such as YouTube and Audiomack.
                These players allow visitors to listen to music through
                the services that host the content.
            </p>

            <p>
                Embedded players remain subject to the applicable
                platform terms, content availability and the rights
                granted by the relevant copyright owners.
            </p>

            <p>
                The presence of an embedded player does not, by itself,
                establish that TrendyBeatz owns the music or holds every
                copyright permission associated with it.
            </p>
        </section>

        <section class="tb-copyright-section">
            <h2>Embed License Information</h2>

            <p>
                Where an Embed License link appears beneath a YouTube,
                Audiomack or other supported embedded player, visitors
                can select <strong>View License</strong> to read the
                licensing information provided for that particular
                platform and music entry.
            </p>

            <p>
                Each platform may have its own licensing statement.
                The information displayed should be considered in
                relation to the named platform and the specific music
                entry. It should not be interpreted as a blanket
                licence covering every use, platform or distribution
                method.
            </p>
        </section>

        <section class="tb-copyright-section">
            <h2>Digital Store and Streaming Links</h2>

            <p>
                Some music pages provide links to external digital
                stores and streaming services where visitors can
                listen to or access music.
            </p>

            <p>
                These links direct visitors to third-party services.
                The availability, distribution rights, purchase terms
                and streaming conditions are governed by the relevant
                platform and the applicable rights holders.
            </p>
        </section>

        <section class="tb-copyright-section">
            <h2>Copyright Permission and Licensing Enquiries</h2>

            <p>
                Artists, record labels, publishers, distributors and
                other authorised rights holders who wish to discuss
                licensing, permissions or the use of their music on
                TrendyBeatz may contact us.
            </p>

            <p>
                Please include the following information where
                applicable:
            </p>

            <ul class="tb-copyright-list">
                <li>Your name and organisation.</li>
                <li>Your role or authority in relation to the content.</li>
                <li>The song title and artist name.</li>
                <li>The relevant TrendyBeatz page URL.</li>
                <li>A description of your licensing request.</li>
                <li>Supporting documentation, if available.</li>
            </ul>
        </section>

        <section class="tb-copyright-section">
            <h2>Copyright Complaints and Takedown Requests</h2>

            <p>
                If you believe that copyrighted material has been
                published on TrendyBeatz without proper authorisation,
                you can submit a copyright complaint through our
                DMCA process.
            </p>

            <p>
                Please provide sufficient information to identify
                the copyrighted work, the page containing the
                material and your authority to act on behalf of
                the rights holder.
            </p>

            <p>
                Visit our
                <a href="{{ route('page.dmca') }}">DMCA and Copyright Removal</a>
                page for instructions on submitting a complaint.
            </p>
        </section>

        <section class="tb-copyright-section">
            <h2>Third-Party Platforms</h2>

            <p>
                YouTube, Audiomack and other external platforms are
                independent services. TrendyBeatz is not responsible
                for their policies, licensing arrangements, content
                availability or changes to their services.
            </p>

            <p>
                Visitors should consult the relevant platform and
                rights holders for information about permitted
                uses of music outside TrendyBeatz.
            </p>
        </section>

        <section class="tb-copyright-section tb-copyright-contact">
            <h2>Contact TrendyBeatz</h2>

            <p>
                For copyright licensing, permission and general
                rights-related enquiries, contact our team by email.
            </p>

            <p>
                <strong>Email:</strong>
                <a href="mailto:DMCA@TrendyBeatz.com">
                    DMCA@TrendyBeatz.com
                </a>
            </p>

            <a
                class="tb-copyright-button"
                href="mailto:DMCA@TrendyBeatz.com?subject=Copyright%20Licensing%20Enquiry"
            >
                Send a Licensing Enquiry
            </a>
        </section>
    </article>
@endsection
