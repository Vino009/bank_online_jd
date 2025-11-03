@extends('layouts.index')
@section('navbar_position', '')
@section('navbar_classes', 'bg-white shadow-sm')
@section('content')
<section class="bg-dark position-relative py-5">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background:  #448c74"></div>
    <div class="d-none d-dark-mode-block position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(255,255,255, .03);"></div>
    <div class="container position-relative z-2 py-5 mb-4 mb-sm-5" data-bs-theme="dark">
        <div class="row pb-5 mb-2 mb-sm-0 mb-lg-3">
            <div class="col-lg-10 col-xl-9">

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="pt-lg-3 pb-lg-4 pb-2 breadcrumb justify-content-center">
                        <li class="breadcrumb-item">
                            <a href="/">@lang('TRD030')</a>
                        </li>
                        <li class="breadcrumb-item active text-center" aria-current="page">@lang('mention legales')</li>
                    </ol>
                </nav>

                <h1 class="display-2 pb-2 pb-sm-3 text-dark">@lang('TRD555')</h1>

            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row">
        <aside class="col-lg-4 col-xl-3 d-none d-lg-block">
            <div class="card border-0 shadow-sm position-sticky" style="top: 6rem;">
                <div class="card-body p-3">
                    <h6 class="mb-3">@lang('Sommaire')</h6>
                    <nav id="toc" class="nav nav-pills flex-column gap-1 small">
                        <a class="nav-link" href="#definitions">@lang('TRD555')</a>
                        <a class="nav-link" href="#presentation">@lang('TRD557')</a>
                        <a class="nav-link" href="#cgu">@lang('TRD572')</a>
                        <a class="nav-link" href="#services">@lang('TRD575')</a>
                        <a class="nav-link" href="#limitations-techniques">@lang('TRD577')</a>
                        <a class="nav-link" href="#propriete-intellectuelle">@lang('TRD579')</a>
                        <a class="nav-link" href="#responsabilite">@lang('TRD581')</a>
                        <a class="nav-link" href="#donnees-personnelles">@lang('TRD583')</a>
                        <a class="nav-link ms-3" href="#responsables-traitement">@lang('TRD585')</a>
                        <a class="nav-link ms-3" href="#finalites">@lang('TRD587')</a>
                        <a class="nav-link ms-3" href="#droits">@lang('TRD589')</a>
                        <a class="nav-link ms-3" href="#non-communication">@lang('TRD591')</a>
                        <a class="nav-link" href="#securite">@lang('TRD593')</a>
                        <a class="nav-link" href="#cookies">@lang('TRD595')</a>
                        <a class="nav-link ms-3" href="#utilisation-cookies">@lang('TRD596')</a>
                        <a class="nav-link ms-3" href="#tags">@lang('TRD598')</a>
                        <a class="nav-link" href="#droit-applicable">@lang('TRD600')</a>
                    </nav>
                    <hr>
                </div>
            </div>
        </aside>

        <div class="col-lg-8 col-xl-9">
            <div data-bs-spy="scroll" data-bs-target="#toc" data-bs-offset="80" tabindex="0">

                <section id="definitions" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD555')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD556')</p>
                </section>

                <section id="presentation" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD557')</h2>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD558')</span>
                                        <span class="text-body-secondary">@lang('TRD559')</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD560')</span>
                                        <span class="text-body-secondary">@lang('TRD561')</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD562')</span>
                                        <span class="text-body-secondary">@lang('TRD563')</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD564')</span>
                                        <span class="text-body-secondary">@lang('TRD565')</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD566')</span>
                                        <span class="text-body-secondary">@lang('TRD567')</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD568')</span>
                                        <span class="text-body-secondary">
                                            <a href="mailto:contact@example.com">contact@example.com</a> ·
                                            <a href="tel:+33123456789">+33&nbsp;1&nbsp;23&nbsp;45&nbsp;67&nbsp;89</a>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex flex-column">
                                        <span class="fw-semibold">@lang('TRD570')</span>
                                        <span class="text-body-secondary">@lang('TRD571')</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="cgu" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD572')</h2>
                    <p class="text-body-secondary">@lang('TRD573')</p>
                    <p class="text-body-secondary mb-0">@lang('TRD574')</p>
                </section>

                <section id="services" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD575')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD576')</p>
                </section>

                <section id="limitations-techniques" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD577')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD578')</p>
                </section>

                <section id="propriete-intellectuelle" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD579')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD580')</p>
                </section>

                <section id="responsabilite" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD581')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD582')</p>
                </section>

                <section id="donnees-personnelles" class="pb-4">
                    <h2 class="h3 mb-3">@lang('TRD583')</h2>
                    <p class="text-body-secondary">@lang('TRD584')</p>

                    <div id="responsables-traitement" class="pt-2 pb-4">
                        <h3 class="h5 mb-2">@lang('TRD585')</h3>
                        <p class="text-body-secondary mb-0">@lang('TRD586')</p>
                    </div>

                    <div id="finalites" class="pt-2 pb-4">
                        <h3 class="h5 mb-2">@lang('TRD587')</h3>
                        <p class="text-body-secondary mb-0">@lang('TRD588')</p>
                    </div>

                    <div id="droits" class="pt-2 pb-4">
                        <h3 class="h5 mb-2">@lang('TRD589')</h3>
                        <p class="text-body-secondary mb-0">@lang('TRD590')</p>
                    </div>

                    <div id="non-communication" class="pt-2">
                        <h3 class="h5 mb-2">@lang('TRD591')</h3>
                        <p class="text-body-secondary mb-0">@lang('TRD592')</p>
                    </div>
                </section>

                <section id="securite" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD593')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD594')</p>
                </section>

                <section id="cookies" class="pb-5">
                    <h2 class="h3 mb-3">@lang('TRD595')</h2>
                    <div id="utilisation-cookies" class="pb-4">
                        <h3 class="h5 mb-2">@lang('TRD596')</h3>
                        <p class="text-body-secondary mb-2">@lang('TRD597') <a href="{{ route('about.cookies') }}">@lang('politique de cookies')</a>.</p>
                    </div>
                    <div id="tags" class="pb-0">
                        <h3 class="h5 mb-2">@lang('TRD598')</h3>
                        <p class="text-body-secondary mb-0">@lang('TRD599')</p>
                    </div>
                </section>

                <section id="droit-applicable" class="pb-2">
                    <h2 class="h3 mb-3">@lang('TRD600')</h2>
                    <p class="text-body-secondary mb-0">@lang('TRD601')</p>
                </section>

            </div>
        </div>
    </div>
</section>
@endsection
