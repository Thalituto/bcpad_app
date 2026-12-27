@extends('layouts.app', ['page' => 'historique'])

@section('title', 'Historique - BCPAD')

@section('description', "L'histoire du BCPAD, de la Coordination des projets de la 23ème CEC en 1992 au Bureau de Coordination des Projets et d'Appui aux Actions de Développement.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Historique</span>
            </nav>
            <h1>Historique du BCPAD</h1>
            <p>De la Coordination des projets de la 23<sup>e</sup> CEC au Bureau de Coordination des Projets et d’Appui aux Actions de Développement.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-split m-split--top m-split--media-wide">
                <div>
                    <span class="m-rule"></span>
                    <h2>L’histoire du BCPAD</h2>
                    <p>
                        Le BCPAD est l’œuvre de la Communauté Évangélique du Congo, la 23<sup>e</sup> communauté de l’Église du Christ (ECC/23<sup>e</sup> CEC), dans le cadre de sa vision holistique de l’Évangélisation qui vise aussi une société émergente, libérée et capable de se prendre en charge, jouissant de son bien-être et de la dignité humaine. L’ECC/23<sup>e</sup> CEC est donc le partenaire institutionnel du BCPAD.
                    </p>
                    <p>
                        De 1982 à 1992, plusieurs projets ont été gérés à la Communauté Évangélique du Congo sans un bureau de coordination. L’évaluation quadripartite entre l’Agence Suédoise de Développement International (ASDI), la Swedish Mission Council (SMC), la Svenska Missionsförbundet et la Communauté Évangélique du Congo (CEC) de 1991 a recommandé la création de ce bureau.
                    </p>
                    <p>
                        Ainsi fut créée en 1992 la Coordination des projets de la 23<sup>e</sup> Communauté Évangélique du Congo (CP/23<sup>e</sup> CEC), devenue en 1995 le Bureau d’études, de planification et de la Coordination des projets (BEPCP), puis en 2006 le Bureau de Coordination des Projets et d’Appui aux Actions de Développement (BCPAD), et enfin en 2013 une organisation non gouvernementale (BCPAD/23<sup>e</sup> CEC).
                    </p>
                    <p>
                        Depuis 2013, année d’adoption d’une seconde branche du BCPAD au synode de la CEC, le BCPAD dispose de deux branches distinctes : d’une part le BCPAD-CEC, comme Bureau Technique au rang des départements dans la Communauté Évangélique du Congo, et d’autre part le BCPAD-ONGD/23<sup>e</sup> CEC, comme Organisation Non Gouvernementale de Développement de la Communauté Évangélique du Congo. À ce titre, le BCPAD-ONGD est une ONGD de la CEC, comme Caritas l’est pour l’Église Catholique.
                    </p>
                </div>
                <figure class="m-figure m-figure--offset">
                    <img src="/assets/img/histo/histo.jpg" alt="Histoire du BCPAD" loading="lazy">
                </figure>
            </div>

            <div class="m-timeline-wrap">
                <h2>Les grandes dates</h2>
                <ol class="m-timeline">
                    <li>
                        <span class="m-timeline__year">1982–1992</span>
                        <p>Plusieurs projets sont gérés à la Communauté Évangélique du Congo sans bureau de coordination.</p>
                    </li>
                    <li>
                        <span class="m-timeline__year">1991</span>
                        <p>L’évaluation quadripartite (ASDI, SMC, Svenska Missionsförbundet, CEC) recommande la création d’un bureau de coordination.</p>
                    </li>
                    <li>
                        <span class="m-timeline__year">1992</span>
                        <p>Création de la Coordination des projets de la 23<sup>e</sup> Communauté Évangélique du Congo (CP/23<sup>e</sup> CEC).</p>
                    </li>
                    <li>
                        <span class="m-timeline__year">1995</span>
                        <p>Le bureau devient le Bureau d’études, de planification et de la Coordination des projets (BEPCP).</p>
                    </li>
                    <li>
                        <span class="m-timeline__year">2006</span>
                        <p>Il devient le Bureau de Coordination des Projets et d’Appui aux Actions de Développement (BCPAD).</p>
                    </li>
                    <li>
                        <span class="m-timeline__year">2013</span>
                        <p>Adoption d’une seconde branche : le BCPAD devient une ONG (BCPAD-ONGD/23<sup>e</sup> CEC), aux côtés du BCPAD-CEC.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>
</main>
@endsection
