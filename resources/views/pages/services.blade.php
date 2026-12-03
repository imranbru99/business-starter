@extends('layouts.app')
@section('title', 'Business Starter')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Hearthwest in Lisbon: For local business in Lisbon, Hearthwest uses Business Starter instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Starter</h3><p>Job title, Booked for, Due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Starter</h3><p>Account, Phone, City, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthwest</h3><p>Money record, Payer, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Starter</h3><p>Supplier, Supplier SKU, Pack quantity, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthwest</h3><p>Entry, Time, Location, Severity</p></div></a></div>
</div></section>
@endsection
