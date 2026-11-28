@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Virelle offers aesthetic consults, neuromodulator visits, dermal filler plans, chemical peels, laser packages, and memberships across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['aesthetic-consult','Aesthetic Consult','https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1600&q=80'],
                ['neuromodulator-visit','Neuromodulator Visit','https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1600&q=80'],
                ['filler-plan','Filler Plan','https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'],
                ['chemical-peel','Chemical Peel','https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80'],
                ['laser-package','Laser Package','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
                ['spa-membership','Spa Membership','https://images.unsplash.com/photo-1560750588-73207b1ef5b6?auto=format&fit=crop&w=1600&q=80'],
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
