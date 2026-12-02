@extends('layouts.app')
@section('title', 'Vividlane')
@section('meta_description', 'Vividlane in Mumbai: For retail in Mumbai, Vividlane uses Retail Event Planner instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Retail</p>
<h1>Retail Event Planner</h1>
<p>Vividlane in Mumbai: For retail in Mumbai, Vividlane uses Retail Event Planner instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Event Planner</h3><p>Counter, SKU, Aisle, Taxable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Event Planner</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividlane</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Shift, Hourly rate, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Event Planner</h3><p>Supplier, Supplier SKU, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividlane</h3><p>Entry, Time, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
