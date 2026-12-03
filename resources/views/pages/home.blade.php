@extends('layouts.app')
@section('title', 'Ridgehall')
@section('meta_description', 'Amsterdam is where Ridgehall put Dental Clinic. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Local business</p>
<h1>Dental Clinic</h1>
<p>Amsterdam is where Ridgehall put Dental Clinic. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgehall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgehall keeps</h2>
<p class="lede">These six books are the operating record for Dental Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Dental Clinic</h3><p>Job title, Booked for, Charge, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Dental Clinic</h3><p>Account, Phone, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgehall</h3><p>Currency, Net, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Station, Emergency contact, Language, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Dental Clinic</h3><p>Supplier contact, Quality ok, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgehall</h3><p>Next step, Extra note, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgehall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@dental-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@dental-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
