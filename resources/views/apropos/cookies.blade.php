@extends('layouts.index')
@section('content')
<section class="bg-dark position-relative py-5" style="margin-top: 80px;">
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
            <li class="breadcrumb-item active text-center" aria-current="page">@lang('TRD035')
            </li>
          </ol>
        </nav>

        <h1 class=" display-2 pb-2 pb-sm-3 text-dark" >@lang('TRD035')
        </h1>

      </div>
    </div>
  </div>
</section>
<section class="container py-5">
  <div class="row">
    <aside class="col-lg-4 col-xl-3 d-none d-lg-block">
      <div class="card border-0 shadow-sm position-sticky" style="top: 6rem;">
        <div class="card-body p-3">
          <h6 class="mb-3">Sommaire</h6>
          <nav id="toc" class="nav nav-pills flex-column gap-1 small">
            <a class="nav-link" href="#definitions">@lang('TRD512')</a>
            <a class="nav-link" href="#quoi">@lang('TRD513')</a>
            <a class="nav-link" href="#types">@lang('TRD514')</a>
            <a class="nav-link" href="#finalites">@lang('TRD515')</a>
            <a class="nav-link" href="#consentement">@lang('TRD516')</a>
            <a class="nav-link" href="#parametrage">@lang('TRD517')</a>
            <a class="nav-link" href="#duree">@lang('TRD518')</a>
            <a class="nav-link" href="#tiers">@lang('TRD519')</a>
            <a class="nav-link" href="#securite">@lang('TRD520')</a>
            <a class="nav-link" href="#droits">@lang('TRD521')</a>
            <a class="nav-link" href="#contact">@lang('TRD522')</a>
            <a class="nav-link" href="#maj">@lang('TRD523')</a>
          </nav>
          <hr>
        </div>
      </div>
    </aside>

    <div class="col-lg-8 col-xl-9">
      <div data-bs-spy="scroll" data-bs-target="#toc" data-bs-offset="80" tabindex="0">

        <section id="definitions" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD512')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD524')</p>
        </section>

        <section id="quoi" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD513')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD525')</p>
        </section>

        <section id="types" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD514')</h2>
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <ul class="mb-0">
                <li class="mb-2"><span class="fw-semibold">@lang('TRD526')</span> – @lang('TRD527')</li>
                <li class="mb-2"><span class="fw-semibold">@lang('TRD528')</span> – @lang('TRD529')</li>
                <li class="mb-2"><span class="fw-semibold">@lang('TRD530')</span> – @lang('TRD531')</li>
                <li class="mb-2"><span class="fw-semibold">@lang('TRD532')</span> – @lang('TRD533')</li>
                <li class="mb-0"><span class="fw-semibold">@lang('TRD534')</span> – @lang('TRD535')</li>
              </ul>
            </div>
          </div>
        </section>

        <section id="finalites" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD515')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD537')</p>
        </section>

        <section id="consentement" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD516')</h2>
          <p class="text-body-secondary mb-0"></p>
        </section>

        <section id="parametrage" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD517')</h2>
          <p class="text-body-secondary">@lang('TRD538') </p>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="border rounded-3 p-3 h-100">
                <div class="fw-semibold mb-1">Exemples de liens d’aide</div>
                <ul class="fs-sm mb-0">
                  <li>@lang('TRD543')</li>
                  <li>@lang('TRD540')</li>
                  <li>@lang('TRD541')</li>
                  <li>@lang('TRD542')</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6">
              <div class="border rounded-3 p-3 h-100">
                <div class="fw-semibold mb-1">@lang('TRD544')</div>
                <p class="fs-sm text-body-secondary mb-0">@lang('TRD545')</p>
              </div>
            </div>
          </div>
        </section>

        <section id="duree" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD518')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD546')</p>
        </section>

        <section id="tiers" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD519')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD547')</p>
        </section>

        <section id="securite" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD520')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD548')</p>
        </section>

        <section id="droits" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD521')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD549')</p>
        </section>

        <section id="contact" class="pb-5">
          <h2 class="h3 mb-3">@lang('TRD037')</h2>
          <p class="text-body-secondary">@lang('TRD550')</p>
          <p class="mb-0"><a href="mailto:contact@example.com">@lang('TRD551')</a> · <a href="{{ route('contact') }}">@lang('TRD552')</a></p>
        </section>

        <section id="maj" class="pb-2">
          <h2 class="h3 mb-3">@lang('TRD553')</h2>
          <p class="text-body-secondary mb-0">@lang('TRD554')</p>
        </section>

      </div>
    </div>
  </div>
</section>
@endsection
