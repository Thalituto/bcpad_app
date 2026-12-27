@extends('layouts.app', ['page' => 'personelbcpad'])

@section('title', 'Personnel du BCPAD')

@section('description', "Le personnel clé du BCPAD-ONGD : coordinateur, chargés de programmes et d'études, responsable administratif et financier, logisticienne, communication.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Personnel</span>
            </nav>
            <h1>Personnel du BCPAD</h1>
            <p>Le personnel clé du BCPAD-ONGD : compétent, expérimenté et engagé au service des communautés.</p>
        </div>
    </section>

    @php
        $team = [
            ['image' => '/assets/img/team/A.jpg', 'name' => 'Ir. Sylvain TUTONDELE MAHEMA', 'role' => 'Coordinateur'],
            ['image' => '/assets/img/team/B.jpg', 'name' => 'Simon NLEMVO NKAMBU', 'role' => 'Chargé des programmes'],
            ['image' => '/assets/img/team/C.jpg', 'name' => 'TDR Justin MAYEMBA NLANDU', 'role' => 'Chargé d’études et capitalisation'],
            ['image' => '/assets/img/team/E.jpg', 'name' => 'Samson BAYAKIDI BATOMENE', 'role' => 'Responsable Administratif et Financier'],
            ['image' => '/assets/img/team/rn.jpg', 'name' => 'Roger MAYANGI MUANDA', 'role' => 'Secrétaire Technique Bureau d’Études'],
            ['image' => '/assets/img/team/G.jpg', 'name' => 'Flodin BITALA NTONTOLO', 'role' => 'Chef du personnel du BCPAD'],
            ['image' => '/assets/img/team/F.jpg', 'name' => 'Rosalie MINA LUNZAYILADIO', 'role' => 'Logisticienne'],
            ['image' => '/assets/img/team/H.jpg', 'name' => 'Norbert LUNSEVILA MAYENIKINI', 'role' => 'Chef de service Communication et Ressources humaines'],
        ];
    @endphp

    <section class="m-section m-page">
        <div class="container">
            <div class="m-team-intro">
                <div>
                    <span class="m-rule"></span>
                    <h2>Personnel clé du BCPAD</h2>
                    <p>Le BCPAD-ONGD dispose d’un personnel compétent et expérimenté. Liste du personnel clé dont les CV sont en annexe.</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--primary">Nous contacter</a>
            </div>

            <div class="m-team-grid">
                @foreach ($team as $member)
                    <article class="m-team-card">
                        <img src="{{ $member['image'] }}" alt="{{ $member['name'] }} — {{ $member['role'] }}" loading="lazy">
                        <div class="m-team-card__body">
                            <strong>{{ $member['name'] }}</strong>
                            <span>{{ $member['role'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
