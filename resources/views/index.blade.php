@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">

        <section class="section" style="background-image:url('{{ template_asset('img/content/hero.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.45);">
                <div class="container py-5 text-white">
                    <div class="row align-items-center gy-4">
                        <div class="col-lg-7">
                            <h1 class="mb-3 text-white">Pages for shops that already have a counter</h1>
                            <p class="text-white">Lumen Row designs the marketing site around the room you sell from. The first screen names the offer. The rest of the page shows the goods, the hours, and one way to visit.</p>
                            <p class="mb-0 text-white">Book a working session</p>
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
                        <h2 class="mb-3">Three decisions before a layout</h2>
                        <h3 class="h5">Name the offer</h3>
                        <p>The headline says what you sell and who it is for. We do not open with a slogan about the studio.</p>
                        <h3 class="h5">Put proof next to the claim</h3>
                        <p>A photograph of the counter, the cloth, or the crate sits beside the sentence it supports.</p>
                        <h3 class="h5">Ask for one visit</h3>
                        <p class="mb-0">The close gives a day, a street, and a way to write. It does not offer a menu of buttons.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5 text-center">
                <img loading="lazy" class="img-fluid w-100 mb-4" src="{{ template_asset('img/content/season.jpg') }}" alt="">
                <h2 class="mb-3">A page that still reads next season</h2>
                <p class="mb-0">When the crates change, we change the offer and leave the layout. The page stays useful after the first harvest is gone.</p>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/type-card.jpg') }}" alt="">
                        <h2 class="h4 mt-3">Type you can read across the table</h2>
                        <p>Headlines are set large enough to read while you stand. Body type stays on one column.</p>
                        <p>See a type sample</p>
                    </div>
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/linen.jpg') }}" alt="">
                        <h2 class="h4 mt-3">Color taken from the room</h2>
                        <p>We sample the cloth, the wood, and the plaster, then use those colors on the page.</p>
                        <p>See a color set</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="background-image:url('{{ template_asset('img/content/computers.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.5);">
                <div class="container py-5 text-white">
                    <h2 class="mb-3 text-white">The notebook already on the desk is enough</h2>
                    <p class="mb-0 text-white">We review the page on the machine you use to take orders. Nothing new has to be bought before the first draft.</p>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container py-5">
                <div class="row gy-4 align-items-center">
                    <div class="col-lg-6">
                        <img loading="lazy" class="img-fluid w-100" src="{{ template_asset('img/content/proof.jpg') }}" alt="">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="mb-3">Proofs you can hold</h2>
                        <p>We print the homepage at the size of a counter card and read it standing up, the way a customer does.</p>
                        <p class="mb-0">Ask for a proof</p>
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
                        <h2 class="mb-3">The till should not need a manual</h2>
                        <p>A short note on the counter is enough. The screen stays dark until someone is ready to pay.</p>
                    </div>
                </div>
                <div class="row gy-4">
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">One total</h3>
                        <p>The price on the shelf is the price on the slip.</p>
                        <p>See the slip</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">A drawer that closes</h3>
                        <p>Cash sits in a tray. It does not wait in a second app.</p>
                        <p>See the tray</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">A screen turned away</h3>
                        <p>Customers see the wood of the counter, not a dashboard.</p>
                        <p>See the counter</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <h3 class="h5">A person at the till</h3>
                        <p>Someone on the floor can finish the sale without calling the office.</p>
                        <p>See the close</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" style="background-image:url('{{ template_asset('img/content/dusk.jpg') }}');background-size:cover;background-position:center;">
            <div style="background:rgba(0,0,0,.55);">
                <div class="container py-5 text-white">
                    <h2 class="mb-3 text-white">Read it in the room it was made for</h2>
                    <p class="mb-0 text-white">The last check is on the shop floor after dusk, with the lights on the goods. Visit the studio on Harbor Lane when you want the page read aloud.</p>
                </div>
            </div>
        </section>

    </div>

@endsection
