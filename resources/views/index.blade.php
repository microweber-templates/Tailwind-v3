@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

        <section class="section" style="background-image:url('{{ template_asset('img/content/hero.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.45);">
                <div class="container py-5 text-white">
                    <div class="row align-items-center gy-4">
                        <div class="col-lg-7">
                            <h1 class="mb-3">Describe your company</h1>
                            <p>Describe your company and services with few words and explain why you are the best choice.</p>
                            <p class="mb-0">Call to action</p>
                        </div>
                        <div class="col-lg-5">
                            <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/hero.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-5">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/features.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-7">
                        <h2 class="mb-3">The Feature Title</h2>
                        <h3 class="h5">Feature Title</h3>
                        <p>Speaking comes to most people as naturally as breathing. On many occasions our words are.</p>
                        <h3 class="h5">Feature Title</h3>
                        <p>Speaking comes to most people as naturally as breathing. On many occasions our words are.</p>
                        <h3 class="h5">Feature Title</h3>
                        <p class="mb-0">Speaking comes to most people as naturally as breathing. On many occasions our words are.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5 text-center">
                <img loading="lazy" class="img-fluid w-100 mb-4" src="{{ template_asset('img/content/story.jpg') }}" alt="">
                <h2 class="mb-3">Your Story Should Evolve Over Time</h2>
                <p class="mb-0">Update your audience on new developments and how you're overcoming challenges.</p>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/sky.jpg') }}" alt="">
                        <h2 class="h4 mt-3">Pictures In The Sky</h2>
                        <p>Naturally, as you grow in your love of astronomy, you will</p>
                        <p>Learn More</p>
                    </div>
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/sky-wide.jpg') }}" alt="">
                        <h2 class="h4 mt-3">Pictures In The Sky</h2>
                        <p>Naturally, as you grow in your love of astronomy, you will</p>
                        <p>Learn More</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="background-image:url('{{ template_asset('img/content/computers.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.5);">
                <div class="container py-5 text-white">
                    <h2 class="mb-3">First off, you will need to set a budget for your new purchase before deciding whether to shop for notebook or desktop computers. Many offices use.</h2>
                    <p class="mb-0">Learn more</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/cartridges.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">Your Awesome Title</h2>
                        <p>Having used discount toner cartridges for twenty years, there have been a lot of changes in the toner cartridge market. The market today is approximately a twenty billion.</p>
                        <p class="mb-0">Learn more</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5 text-center">
                <img loading="lazy" class="img-fluid w-100 mb-4" src="{{ template_asset('img/content/legal.jpg') }}" alt="">
                <h2 class="mb-3">Top-notch legal support when your business needs it.</h2>
                <p class="mb-0">Schedule a demo</p>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-5">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/checkout.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-7">
                        <h2 class="mb-3">A Great Title For This Section</h2>
                        <p>Remember, your story is a dynamic tool that can evolve and adapt as your venture progresses. The way you tell your story online can indeed make a significant difference in building connections, generating interest, and achieving your goals.</p>
                    </div>
                </div>
                <div class="row gy-4">
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">First Title</h3>
                        <p>Point of Sale hardware, the till at a shop check out, has become very complex</p>
                        <p>Learn more</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">Second Title</h3>
                        <p>Point of Sale hardware, the till at a shop check out, has become very complex</p>
                        <p>Learn more</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">Third Title</h3>
                        <p>Point of Sale hardware, the till at a shop check out, has become very</p>
                        <p>Learn more</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">Last Title</h3>
                        <p>Point of Sale hardware, the till at a shop check out, has become very complex</p>
                        <p>Learn more</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="background-image:url('{{ template_asset('img/content/asteroids.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.55);">
                <div class="container py-5 text-white">
                    <p class="mb-0">Like rock stars, asteroids have been given their fair share of urban myth and lore. Many have attributed the extinction of the dinosaurs to the impact of a huge asteroid on the earth.</p>
                </div>
            </div>
        </section>

    </div>

@endsection
