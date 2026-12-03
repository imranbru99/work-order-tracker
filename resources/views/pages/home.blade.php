@extends('layouts.app')
@section('title', 'Lumenhouse')
@section('meta_description', 'In Paris, Lumenhouse runs Work Order Tracker as the daily book of the plant, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Manufacturing</p>
<h1>Work Order Tracker</h1>
<p>In Paris, Lumenhouse runs Work Order Tracker as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenhouse keeps</h2>
<p class="lede">These six books are the operating record for Work Order Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Work Order Tracker</h3><p>Work order, Batch, Good quantity, Unit cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Work Order Tracker</h3><p>Account, Contact, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenhouse</h3><p>Money record, Paid, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Work Order Tracker</h3><p>Item, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenhouse</h3><p>Location, Follow up, File reference, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@work-order-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@work-order-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
