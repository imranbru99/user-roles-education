@extends('layouts.app')
@section('title', 'Ivoryroom')
@section('meta_description', 'User Roles Education is the operating desk Ivoryroom uses in Madrid for education work: customers, stock, money, and the people on the campus.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Education</p>
<h1>User Roles Education</h1>
<p>User Roles Education is the operating desk Ivoryroom uses in Madrid for education work: customers, stock, money, and the people on the campus.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryroom keeps</h2>
<p class="lede">These six books are the operating record for User Roles Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Education</h3><p>Learner code, Course, Session date, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Education</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryroom</h3><p>Reference, Chase on, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Station, Badge, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Education</h3><p>Supplier contact, Contract until, Quality ok, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryroom</h3><p>Location, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
