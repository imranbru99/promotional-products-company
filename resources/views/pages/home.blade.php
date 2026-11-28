@extends('layouts.app')

@section('title', 'Merchvault Promo')
@section('meta_description', 'Twin Cities promo merch with art proofs, imprint methods, and event kits tracked in one ERP — so launch day swag arrives complete.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Merchvault<br>Promo</h1>
        <p>Twin Cities promo merch with art proofs, imprint methods, and event kits tracked in one ERP — so launch day swag arrives complete.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a merch brief</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse promo services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Merchvault delivers branded apparel, drinkware, embroidery, screen print, trade-show kits, and warehouse fulfillment for Twin Cities and remote US brands.</p>
        <div class="grid-3">
            @foreach([
                ['branded-apparel','Branded Apparel','Size-run planned launch merch.','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80'],
                ['embroidery','Embroidery','Digitizing saved for reorders.','https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80'],
                ['event-kits','Event Kits','Packing lists that reconcile.','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Twin Cities brands run on Merchvault</h2>
        <p class="lede">A promo partner that treats digitizing, imprint proofs, and kit packing as one pipeline — not three vendors blaming each other before the event.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Art proof lock</h3>
                <p>Imprints start after signed digital proofs.</p>
            </div>
            <div class="panel">
                <h3>Method-true quoting</h3>
                <p>Embroidery, screen, and DTG priced with MOQ honesty.</p>
            </div>
            <div class="panel">
                <h3>Kits that reconcile</h3>
                <p>Event packs match the packing list before they ship.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Merchvault ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Open lines</div>
                    <div class="metric"><strong>$61k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Kits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
