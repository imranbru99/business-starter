@extends('layouts.app')
@section('title', 'Hearthwest')
@section('meta_description', 'Hearthwest in Lisbon: For local business in Lisbon, Hearthwest uses Business Starter instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Local business</p>
<h1>Business Starter</h1>
<p>Hearthwest in Lisbon: For local business in Lisbon, Hearthwest uses Business Starter instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthwest keeps</h2>
<p class="lede">These six books are the operating record for Business Starter. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Starter</h3><p>Job title, Booked for, Due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Starter</h3><p>Account, Phone, City, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthwest</h3><p>Money record, Payer, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Starter</h3><p>Supplier, Supplier SKU, Pack quantity, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthwest</h3><p>Entry, Time, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-starter.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-starter.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
