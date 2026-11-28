@extends('layouts.app')

@section('title', 'Curtaincall Costume Vault')
@section('meta_description', 'Chicago costume rental with sized theatrical pieces, character packages, and weekend event kits — fittings, deposits, and returns logged so opening night stays calm.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Curtaincall<br>Costume Vault</h1>
        <p>Chicago costume rental with sized theatrical pieces, character packages, and weekend event kits — fittings, deposits, and returns logged so opening night stays calm.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a fitting</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse rental services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Curtaincall Costume Vault delivers theatrical rentals, character packages, school show bundles, weekend event kits, fittings with minor alterations, and production deposit management across Greater Chicago.</p>
        <div class="grid-3">
            @foreach([
                ['theatrical-rental','Theatrical Rental','Sized pieces for stage casts.','https://images.unsplash.com/photo-1503095396549-807759245b35?auto=format&fit=crop&w=1600&q=80'],
                ['character-packages','Character Packages','Themed looks with accessories.','https://images.unsplash.com/photo-1518834107812-67b0b7c58434?auto=format&fit=crop&w=1600&q=80'],
                ['fitting-alteration','Fitting & Alteration','Pins, hems, and take-ins.','https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago casts rent from Curtaincall</h2>
        <p class="lede">A vault that treats garments, alterations, and deposit invoices as one rental file — not a rack and a sticky note.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sized inventory that matches</h3>
                <p>SKUs track size runs so cast lists convert to pick lists without guesswork.</p>
            </div>
            <div class="panel">
                <h3>Weekend turnaround playbooks</h3>
                <p>Cleaning, steaming, and restock jobs share the same return timeline.</p>
            </div>
            <div class="panel">
                <h3>Deposit-visible ERP</h3>
                <p>Rentals, damages, and invoices sit in Filament for production managers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Curtaincall ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1.2k</strong> Active SKUs</div>
                    <div class="metric"><strong>$86k</strong> Rental pipeline</div>
                    <div class="metric"><strong>48</strong> Out this week</div>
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
