@extends('layouts.app', ['page' => 'gallerybcpad'])

@section('title', "Galerie - BCPAD")

@section('description', "Galerie photos des réalisations du BCPAD : ponts et routes, écoles, centres de santé, bâtiments, eau et assainissement, équipements.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Galerie</span>
            </nav>
            <h1>Réalisations en images</h1>
            <p>Ponts, écoles, centres de santé, forages… découvrez les réalisations du BCPAD au service des communautés.</p>
        </div>
    </section>

    <section class="m-section m-gallery-page">
        <div class="container">
    @php
    $gallery = [
        [
            'id' => 'ponts',
            'label' => 'Ponts et routes',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/Ponts/luozi2.jpg', 'caption' => 'Pont de Luozi, cité de Luozi (Mini-plan)'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ponts/PontNDUNDJI.jpg', 'caption' => 'Pont Ndundji, axe Muanda / Gouvernorat du Kongo-Central'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ponts/PontLubuziII.jpg', 'caption' => 'Pont Lubuzi II, axe Tshela – Sumbi'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ponts/PontNdada.jpg', 'caption' => 'Pont Ndada, Songololo'],
                ['src' => '/assetsgallery/images/gallerybcpad/route1.jpg', 'caption' => 'Ouverture d\'une piste rurale, Luozi'],
                ['src' => '/assetsgallery/images/gallerybcpad/route.jpg', 'caption' => 'Réhabilitation des pistes rurales, axe Luozi – Mbanza-Ngoyo'],
            ],
        ],
        [
            'id' => 'ecoles',
            'label' => 'Écoles',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/EP%20Madimba,%20BCECO.jpg', 'caption' => 'École primaire de Madimba (BCECO)'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/Latrines,%20EP%20Madimba.jpg', 'caption' => 'Latrines de l\'école primaire de Madimba'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/ITS%202%20Luo.jpg', 'caption' => 'Institut technique et social (ITS 2), Luozi'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/EPA%20Nkebani.jpg', 'caption' => 'École primaire alternative de Nkebani'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/Institut%20MAWANDA.jpg', 'caption' => 'Institut Mawanda'],
                ['src' => '/assetsgallery/images/gallerybcpad/Ecoles/ITP%20Lubau%20Mbanza-Ngoy.jpg', 'caption' => 'Institut technique pédagogique de Lubau, Mbanza-Ngoyo'],
            ],
        ],
        [
            'id' => 'sante',
            'label' => 'Centres de santé',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/C.S.%20Ath%C3%A9n%C3%A9e.jpg', 'caption' => 'Centre de santé de l\'Athénée'],
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/Cs%20Monga,%20perspectives.jpg', 'caption' => 'Centre de santé de Monga — perspectives'],
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/Latrines%20CS%20Monga.jpg', 'caption' => 'Latrines du centre de santé de Monga'],
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/luozi.png', 'caption' => 'Centre de santé de Luozi'],
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/luozi2.jpg', 'caption' => 'Centre de santé de Luozi — vue extérieure'],
                ['src' => '/assetsgallery/images/gallerybcpad/HGR/C.S%20NGANDA%20DIZ.jpg', 'caption' => 'Centre de santé de Nganda Diz'],
            ],
        ],
        [
            'id' => 'batiments',
            'label' => 'Autres bâtiments',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/Autresbat/B%C3%A2timents%20BCPAD.JPG', 'caption' => 'Bâtiments du BCPAD'],
                ['src' => '/assetsgallery/images/gallerybcpad/Autresbat/depot.jpg', 'caption' => 'Dépôt du BCPAD'],
                ['src' => '/assetsgallery/images/gallerybcpad/Autresbat/gothia.jpg', 'caption' => 'Bâtiment de Gothia'],
                ['src' => '/assetsgallery/images/gallerybcpad/Autresbat/gothia1.jpg', 'caption' => 'Bâtiment de Gothia — autre vue'],
                ['src' => '/assetsgallery/images/gallerybcpad/Autresbat/bureausynode.jpg', 'caption' => 'Bureau du Synode'],
            ],
        ],
        [
            'id' => 'eau',
            'label' => 'Eau et assainissement',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/forage.jpg', 'caption' => 'Forage d\'eau potable'],
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/Douches%20et%20latrines.jpg', 'caption' => 'Bloc de douches et latrines'],
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/Doucheslatrine.jpg', 'caption' => 'Douches et latrines'],
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/incinerateur.jpg', 'caption' => 'Incinérateur'],
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/incinerateur1.jpg', 'caption' => 'Incinérateur — détail'],
                ['src' => '/assetsgallery/images/gallerybcpad/Forage/citerne.jpg', 'caption' => 'Citerne ferro-ciment de 12 000 litres'],
            ],
        ],
        [
            'id' => 'mobilier',
            'label' => 'Équipements mobiliers',
            'images' => [
                ['src' => '/assetsgallery/images/gallerybcpad/meubles/meuble.jpg', 'caption' => 'Mobilier scolaire et de bureau'],
                ['src' => '/assetsgallery/images/gallerybcpad/meubles/O.jpg', 'caption' => 'Équipements mobiliers'],
                ['src' => '/assetsgallery/images/gallerybcpad/meubles/ordi.jpg', 'caption' => 'Équipements informatiques'],
                ['src' => '/assetsgallery/images/gallerybcpad/meubles/lithp.png', 'caption' => 'Équipement lithographique'],
            ],
        ],
    ];
    @endphp
            @include('partials.gallery', ['gallery' => $gallery, 'galleryId' => 'galerie-realisations', 'perPage' => 12])
        </div>
    </section>
</main>
@endsection
