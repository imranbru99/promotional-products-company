@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Merchvault delivers branded apparel, drinkware, embroidery, screen print, trade-show kits, and warehouse fulfillment for Twin Cities and remote US brands.</p>
        <div class="grid-3">
            @foreach([
                ['branded-apparel','Branded Apparel','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80'],
                ['drinkware','Drinkware','https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80'],
                ['embroidery','Embroidery','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['screen-print','Screen Print','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1600&q=80'],
                ['event-kits','Event Kits','https://images.unsplash.com/photo-1542744173-8afc85a0c8c4?auto=format&fit=crop&w=1600&q=80'],
                ['fulfillment','Warehouse Fulfillment','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
