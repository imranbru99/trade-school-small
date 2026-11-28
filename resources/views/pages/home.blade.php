@extends('layouts.app')

@section('title', 'Craftspan Trade Academy')
@section('meta_description', 'Shop-floor trade training for Western PA — electrical basics, HVAC fundamentals, carpentry, and OSHA tickets with ERP-tracked shop hours from day one to hire-ready.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Craftspan<br>Trade Academy</h1>
        <p>Shop-floor trade training for Western PA — electrical basics, HVAC fundamentals, carpentry, and OSHA tickets with ERP-tracked shop hours from day one to hire-ready.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour the shop</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse trade tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Craftspan delivers electrical basics, HVAC fundamentals, carpentry fundamentals, OSHA-10, tool crib orientation, and employer interview days across Western PA.</p>
        <div class="grid-3">
            @foreach([
                ['electrical-basics','Electrical Basics','Verified circuit and conduit labs.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['hvac-fundamentals','HVAC Fundamentals','Service labs with tool tracking.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['osha-10-ticket','OSHA-10 Ticket','Carded safety before hire day.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Pittsburgh apprentices start at Craftspan</h2>
        <p class="lede">A compact trade school that treats tool checkouts, safety cards, and employer intros as one system — not three clipboards.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shop hours that count</h3>
                <p>Competency checklists live on the enrollment job.</p>
            </div>
            <div class="panel">
                <h3>Safety before spark</h3>
                <p>OSHA and PPE tickets are inventoried and scheduled.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cohorts</h3>
                <p>Tool cribs, invoices, and interview days stay visible.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Craftspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>96</strong> Active trainees</div>
                    <div class="metric"><strong>$168k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Shop bays</div>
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
