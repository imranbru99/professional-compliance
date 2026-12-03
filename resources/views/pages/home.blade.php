@extends('layouts.app')
@section('title', 'Metrogate')
@section('meta_description', 'Metrogate keeps Professional Compliance on one screen so a professional services team in Stockholm can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Professional services</p>
<h1>Professional Compliance</h1>
<p>Metrogate keeps Professional Compliance on one screen so a professional services team in Stockholm can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metrogate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metrogate keeps</h2>
<p class="lede">These six books are the operating record for Professional Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Compliance</h3><p>Control, Rule reference, Findings, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Compliance</h3><p>Account, Contact, Reference, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metrogate</h3><p>Money record, Paid, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Active, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Compliance</h3><p>Item, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metrogate</h3><p>Owner, What happened, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metrogate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
