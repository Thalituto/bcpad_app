@extends('layouts.app', ['page' => 'tep'])

@section('title', "Tribune d'expression populaire - BCPAD")

@section('description', "Les tribunes d'expression populaire (TEP) organisées par le BCPAD en images.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Tribune d'expression populaire</span>
            </nav>
            <h1>Tribune d'expression populaire</h1>
            <p>Les TEP organisées par le BCPAD à travers les pools et les communautés, en images.</p>
        </div>
    </section>

    <section class="m-section m-gallery-page">
        <div class="container">
            <header class="m-head">
                <div class="m-head__text">
                    <span class="m-head__rule"></span>
                    <h2>Les TEP en images</h2>
                    <p>Retrouvez les photos des tribunes d'expression populaire organisées par le BCPAD, par localité.</p>
                </div>
            </header>
    @php
    $gallery = [
        [
            'id' => 'tep-lukala',
            'label' => 'TEP LUKALA',
            'images' => [
                ['src' => '/assetsgallery/images/tep/IMG_I.JPG', 'caption' => 'TEP LUKALA — photo 1'],
                ['src' => '/assetsgallery/images/tep/IMG_K.JPG', 'caption' => 'TEP LUKALA — photo 2'],
                ['src' => '/assetsgallery/images/tep/IMG_C.JPG', 'caption' => 'TEP LUKALA — photo 3'],
                ['src' => '/assetsgallery/images/tep/O.JPG', 'caption' => 'TEP LUKALA — photo 4'],
                ['src' => '/assetsgallery/images/tep/IMG_N.JPG', 'caption' => 'TEP LUKALA — photo 5'],
                ['src' => '/assetsgallery/images/tep/IMG_F.jpg', 'caption' => 'TEP LUKALA — photo 6'],
                ['src' => '/assetsgallery/images/tep/IMG_G.jpg', 'caption' => 'TEP LUKALA — photo 7'],
                ['src' => '/assetsgallery/images/tep/IMG_H.jpg', 'caption' => 'TEP LUKALA — photo 8'],
            ],
        ],
        [
            'id' => 'tep-seke-banza',
            'label' => 'TEP SEKE-BANZA',
            'images' => [
                ['src' => '/assetsgallery/images/tepsekebanza/A.jpg', 'caption' => 'TEP SEKE-BANZA — photo 1'],
                ['src' => '/assetsgallery/images/tepsekebanza/B.jpg', 'caption' => 'TEP SEKE-BANZA — photo 2'],
                ['src' => '/assetsgallery/images/tepsekebanza/C.jpg', 'caption' => 'TEP SEKE-BANZA — photo 3'],
                ['src' => '/assetsgallery/images/tepsekebanza/D.jpg', 'caption' => 'TEP SEKE-BANZA — photo 4'],
                ['src' => '/assetsgallery/images/tepsekebanza/E.jpg', 'caption' => 'TEP SEKE-BANZA — photo 5'],
                ['src' => '/assetsgallery/images/tepsekebanza/F.jpg', 'caption' => 'TEP SEKE-BANZA — photo 6'],
            ],
        ],
        [
            'id' => 'tep-inkisi',
            'label' => 'TEP INKISI',
            'images' => [
                ['src' => '/assetsgallery/images/tepinkisi/Ainkisi.jpg', 'caption' => 'TEP INKISI — photo 1'],
                ['src' => '/assetsgallery/images/tepinkisi/BInkisi.jpg', 'caption' => 'TEP INKISI — photo 2'],
                ['src' => '/assetsgallery/images/tepinkisi/CInkisi.jpg', 'caption' => 'TEP INKISI — photo 3'],
                ['src' => '/assetsgallery/images/tepinkisi/Dinkisi.jpg', 'caption' => 'TEP INKISI — photo 4'],
                ['src' => '/assetsgallery/images/tepinkisi/Einkisi.jpg', 'caption' => 'TEP INKISI — photo 5'],
            ],
        ],
        [
            'id' => 'tep-nsanda-samuna',
            'label' => 'TEP NSANDA SAMUNA',
            'images' => [
                ['src' => '/assetsgallery/images/tepnsadasamuna/1nsanda.jpg', 'caption' => 'TEP NSANDA SAMUNA — photo 1'],
                ['src' => '/assetsgallery/images/tepnsadasamuna/2ns.jpg', 'caption' => 'TEP NSANDA SAMUNA — photo 2'],
                ['src' => '/assetsgallery/images/tepnsadasamuna/3ns.jpg', 'caption' => 'TEP NSANDA SAMUNA — photo 3'],
                ['src' => '/assetsgallery/images/tepnsadasamuna/4ns.jpg', 'caption' => 'TEP NSANDA SAMUNA — photo 4'],
                ['src' => '/assetsgallery/images/tepnsadasamuna/5ns.jpg', 'caption' => 'TEP NSANDA SAMUNA — photo 5'],
            ],
        ],
        [
            'id' => 'tep-mbanza-ngoyo-luozi',
            'label' => 'TEP MBANZA NGOYO, Luozi',
            'images' => [
                ['src' => '/assetsgallery/images/tepMbNgoyo/PhotoTEPMbNg3.jpg', 'caption' => 'TEP MBANZA NGOYO, Luozi — photo 1'],
                ['src' => '/assetsgallery/images/tepMbNgoyo/1MB.jpg', 'caption' => 'TEP MBANZA NGOYO, Luozi — photo 2'],
                ['src' => '/assetsgallery/images/tepMbNgoyo/2MB.jpg', 'caption' => 'TEP MBANZA NGOYO, Luozi — photo 3'],
                ['src' => '/assetsgallery/images/tepMbNgoyo/3MB.jpg', 'caption' => 'TEP MBANZA NGOYO, Luozi — photo 4'],
                ['src' => '/assetsgallery/images/tepMbNgoyo/4MB.jpg', 'caption' => 'TEP MBANZA NGOYO, Luozi — photo 5'],
            ],
        ],
        [
            'id' => 'tep-kiniangi-s-lutete-secteur-de-kivunda',
            'label' => 'TEP Kiniangi, S-Lutete, secteur de Kivunda',
            'images' => [
                ['src' => '/assetsgallery/images/Tepkiniangi/TEPKINIANGI1.jpg', 'caption' => 'TEP Kiniangi, S-Lutete, secteur de Kivunda — photo 1'],
                ['src' => '/assetsgallery/images/Tepkiniangi/TEPKINIANGI2.jpg', 'caption' => 'TEP Kiniangi, S-Lutete, secteur de Kivunda — photo 2'],
                ['src' => '/assetsgallery/images/Tepkiniangi/TEPKINIANGI3.jpg', 'caption' => 'TEP Kiniangi, S-Lutete, secteur de Kivunda — photo 3'],
            ],
        ],
        [
            'id' => 'tep-kintete',
            'label' => 'TEP KINTETE',
            'images' => [
                ['src' => '/assetsgallery/images/tep_Kintete/1.jpg', 'caption' => 'TEP KINTETE — photo 1'],
                ['src' => '/assetsgallery/images/tep_Kintete/2.jpg', 'caption' => 'TEP KINTETE — photo 2'],
                ['src' => '/assetsgallery/images/tep_Kintete/3.jpg', 'caption' => 'TEP KINTETE — photo 3'],
                ['src' => '/assetsgallery/images/tep_Kintete/4.jpg', 'caption' => 'TEP KINTETE — photo 4'],
                ['src' => '/assetsgallery/images/tep_Kintete/5.jpg', 'caption' => 'TEP KINTETE — photo 5'],
                ['src' => '/assetsgallery/images/tep_Kintete/6.jpg', 'caption' => 'TEP KINTETE — photo 6'],
                ['src' => '/assetsgallery/images/tep_Kintete/7.jpg', 'caption' => 'TEP KINTETE — photo 7'],
            ],
        ],
        [
            'id' => 'tep-mb-mona-kinsemi',
            'label' => 'TEP Mb. Mona à Kinsemi',
            'images' => [
                ['src' => '/assetsgallery/images/TEPKinsemi/MbMona3.jpg', 'caption' => 'TEP Mb. Mona à Kinsemi — photo 1'],
                ['src' => '/assetsgallery/images/TEPKinsemi/TEPKinsemi1.jpg', 'caption' => 'TEP Mb. Mona à Kinsemi — photo 2'],
                ['src' => '/assetsgallery/images/TEPKinsemi/TEPKinsemi2.jpg', 'caption' => 'TEP Mb. Mona à Kinsemi — photo 3'],
            ],
        ],
        [
            'id' => 'tep-kinshasa-uckin',
            'label' => 'TEP Kinshasa UCKIN',
            'images' => [
                ['src' => '/assetsgallery/images/tepKinshasa/tepuckin1.jpg', 'caption' => 'TEP Kinshasa UCKIN — photo 1'],
                ['src' => '/assetsgallery/images/tepKinshasa/tepuckin2.jpg', 'caption' => 'TEP Kinshasa UCKIN — photo 2'],
                ['src' => '/assetsgallery/images/tepKinshasa/tepuckin3.jpg', 'caption' => 'TEP Kinshasa UCKIN — photo 3'],
            ],
        ],
    ];
    @endphp
            @include('partials.gallery', ['gallery' => $gallery, 'galleryId' => 'galerie-tep', 'perPage' => 12])
        </div>
    </section>
</main>
@endsection
