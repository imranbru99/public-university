@extends('layouts.app')

@section('title', 'Commonside Public University')
@section('meta_description', 'Commonside unites public admissions, undergraduate majors, graduate labs, student services, housing contracts, and community continuing ed in Filament — built for Dane County families who need clear fees and registrar visibility.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Commonside<br>Public University</h1>
        <p>Commonside unites public admissions, undergraduate majors, graduate labs, student services, housing contracts, and community continuing ed in Filament — built for Dane County families who need clear fees and registrar visibility.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a public admissions packet</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse public degree pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Commonside offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Madison, Middleton, Sun Prairie, Verona & Dane County.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','Majors with shared degree maps.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','Aid, wellness, and career desks.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Dane County chooses Commonside</h2>
        <p class="lede">A public campus that publishes tuition logic, program maps, and student services on one ERP — so transfers and commuters see the same truth as residence hall staff.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tuition tables students can trust</h3>
                <p>Residency and fee schedules itemize on invoices with tax at 0.00 for demo billing.</p>
            </div>
            <div class="panel">
                <h3>Transfer-friendly program maps</h3>
                <p>Advisers and registrars reconcile credits against the same undergraduate catalog.</p>
            </div>
            <div class="panel">
                <h3>Community continuing ed tied to campus</h3>
                <p>Non-degree learners share authentication with student services when they stack into degrees.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Commonside ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24,680</strong> Enrolled students</div>
                    <div class="metric"><strong>$38.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>1,120</strong> Transfer credits queued</div>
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
