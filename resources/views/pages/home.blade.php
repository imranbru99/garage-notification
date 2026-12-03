@extends('layouts.app')
@section('title', 'Vividloft')
@section('meta_description', 'Garage Notification at Vividloft is how a Santiago garage opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Automotive</p>
<h1>Garage Notification</h1>
<p>Garage Notification at Vividloft is how a Santiago garage opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividloft keeps</h2>
<p class="lede">These six books are the operating record for Garage Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Notification</h3><p>Job card, Plate, Due, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Notification</h3><p>Account, Contact, Due, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividloft</h3><p>Payer, Money state, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Phone, Hours this week, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Notification</h3><p>Supplier SKU, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividloft</h3><p>Owner, Closed, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
