@extends('layouts.app', ['page' => 'contact'])

@section('title', 'Contact - BCPAD')

@section('description', "Contacter le BCPAD : formulaire de contact, siège à Kimpese (Kongo Central), téléphone et adresses e-mail.")

@section('content')
<main>
    @php $yearsOfExperience = max(0, now()->year - config('bcpad.founded_year')); @endphp
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Contact</span>
            </nav>
            <h1>Contactez Nous</h1>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8" id="formulaire-contact">
                    @if (session('contact_status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('contact_status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="form-contact contact_form" action="{{ route('contact.send') }}" method="post" id="contact-form">
                        @csrf
                        <div class="d-none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea class="form-control w-100" name="message" id="message" cols="30" rows="9" placeholder="Entrez votre message" required>{{ old('message') }}</textarea>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control valid" name="name" id="name" type="text" placeholder="Entrez votre nom" value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input class="form-control valid" name="email" id="email" type="email" placeholder="Entrez votre adresse mail" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <input class="form-control" name="subject" id="subject" type="text" placeholder="Entrez le motif" value="{{ old('subject') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <button type="submit" class="btn" style="background-color:#f27420; color:#ffffff;">Envoyer</button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4">
                    <aside class="m-contact-info">
                        <div class="m-contact-info__item">
                            <span class="m-contact-info__icon"><i class="ti-home"></i></span>
                            <div>
                                <h3>{{ $contactInfo['address_title'] }}</h3>
                                <p>{{ $contactInfo['address'] }}</p>
                            </div>
                        </div>
                        <div class="m-contact-info__item">
                            <span class="m-contact-info__icon"><i class="ti-tablet"></i></span>
                            <div>
                                <h3>{{ $contactInfo['phone'] }}</h3>
                                <p>{{ $contactInfo['phone_label'] }}</p>
                            </div>
                        </div>
                        <div class="m-contact-info__item">
                            <span class="m-contact-info__icon"><i class="ti-email"></i></span>
                            <div>
                                <h3>{{ $contactInfo['emails'] }}</h3>
                                <p>{{ $contactInfo['email_label'] }}</p>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>

            <figure class="m-contact-map">
                <img src="/assets/img/contact/BCPADMAPS.png" alt="Localisation du BCPAD" loading="lazy">
            </figure>
        </div>
    </section>

    <section class="m-counters" aria-label="Le BCPAD en chiffres">
        <div class="container">
            <div class="m-counters__grid">
                <div class="m-counter">
                    <i class="fa fa-briefcase"></i>
                    <h3 class="timer count-title count-number" data-to="{{ $yearsOfExperience }}" data-speed="1500">{{ $yearsOfExperience }}</h3>
                    <p class="count-text">Années d'expériences</p>
                </div>
                <div class="m-counter">
                    <i class="fa fa-file-alt"></i>
                    <h3 class="timer count-title count-number" data-to="5" data-speed="1500">5</h3>
                    <p class="count-text">Rapport</p>
                </div>
                <a href="/assets/pdf/RéalisationsBCPAD.pdf#toolbar=0" class="m-counter m-counter--link" target="_blank" rel="noopener">
                    <i class="fa fa-building"></i>
                    <h3 class="timer count-title count-number" data-to="110" data-speed="1500">110</h3>
                    <p class="count-text">Projets réalisés</p>
                </a>
                <a href="{{ route('pages.partenaires') }}" class="m-counter m-counter--link">
                    <i class="fa fa-handshake"></i>
                    <h3 class="timer count-title count-number" data-to="11" data-speed="1500">11</h3>
                    <p class="count-text">Partenaires</p>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
