@extends('layouts.app')
@section('title', 'Riverforge')
@section('meta_description', 'Riverforge keeps Batch Tracker on one screen so a manufacturing team in Doha can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Manufacturing</p>
<h1>Batch Tracker</h1>
<p>Riverforge keeps Batch Tracker on one screen so a manufacturing team in Doha can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverforge keeps</h2>
<p class="lede">These six books are the operating record for Batch Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Batch Tracker</h3><p>Work order, Batch, Good quantity, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Batch Tracker</h3><p>Account, Contact, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverforge</h3><p>Payer, Due, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Role title, Hourly rate, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Batch Tracker</h3><p>Item, Pack quantity, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverforge</h3><p>Location, Follow up, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@batch-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@batch-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
