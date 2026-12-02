@extends('layouts.app')

@section('title', 'Adspend')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Adspend</h1>
        <p>Adspend logs a day\'s ad spend, the platform, and the clicks you paid for.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Ads</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Ad Spend Tracker record.</li><li><strong>Platform</strong> — stored on each Ad Spend Tracker record.</li><li><strong>Spend</strong> — stored on each Ad Spend Tracker record.</li><li><strong>Clicks</strong> — stored on each Ad Spend Tracker record.</li></ul>
    </div>
</section>
@endsection
