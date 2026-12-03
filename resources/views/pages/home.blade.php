@extends('layouts.app')
@section('title', 'Lanternbarn')
@section('meta_description', 'Payment Tracker Wholesale at Lanternbarn is how a Austin warehouse opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Wholesale</p>
<h1>Payment Tracker Wholesale</h1>
<p>Payment Tracker Wholesale at Lanternbarn is how a Austin warehouse opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanternbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanternbarn keeps</h2>
<p class="lede">These six books are the operating record for Payment Tracker Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payment Tracker Wholesale</h3><p>Order number, Account, Priority, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payment Tracker Wholesale</h3><p>Account, Contact, Priority, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternbarn</h3><p>Reference, Late fee, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Phone, Station, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payment Tracker Wholesale</h3><p>Supplier SKU, Lead days, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternbarn</h3><p>File reference, Minutes, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanternbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payment-tracker-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payment-tracker-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
