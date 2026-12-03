@extends('layouts.app')
@section('title', 'Batch Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Riverforge keeps Batch Tracker on one screen so a manufacturing team in Doha can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Batch Tracker</h3><p>Work order, Batch, Good quantity, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Batch Tracker</h3><p>Account, Contact, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverforge</h3><p>Payer, Due, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Role title, Hourly rate, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Batch Tracker</h3><p>Item, Pack quantity, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverforge</h3><p>Location, Follow up, Closed, Severity</p></div></a></div>
</div></section>
@endsection
