@extends('layouts.app')

@section('title', 'Virelle Med Spa')
@section('meta_description', 'Scottsdale aesthetics with consult notes, consent tracking, and product lots — packages that stay next to the treatment chart, not a spreadsheet in a drawer.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Virelle<br>Med Spa</h1>
        <p>Scottsdale aesthetics with consult notes, consent tracking, and product lots — packages that stay next to the treatment chart, not a spreadsheet in a drawer.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore treatments</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Virelle offers aesthetic consults, neuromodulator visits, dermal filler plans, chemical peels, laser packages, and memberships across Scottsdale and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['aesthetic-consult','Aesthetic Consult','Goals and candidacy before treatment day.','https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1600&q=80'],
                ['neuromodulator-visit','Neuromodulator Visit','Mapped units with lot tracking.','https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1600&q=80'],
                ['laser-package','Laser Package','Multi-visit blocks with settings notes.','https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Scottsdale chooses Virelle</h2>
        <p class="lede">Providers who chart before they treat — so peels, lasers, and injectables follow a plan you can actually revisit.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Consult-first</h3>
                <p>Goals and contraindications land on the chart before product is opened.</p>
            </div>
            <div class="panel">
                <h3>Lot tracking</h3>
                <p>Injectables and peels deduct from lot inventory tied to the visit.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Memberships, packages, and invoices live beside the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Virelle ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>91</strong> Active members</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>16</strong> Open slots</div>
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
