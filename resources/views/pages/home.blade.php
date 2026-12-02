@extends('layouts.app')

@section('title', 'Plateplan')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Plateplan</h1>
        <p>Plateplan names breakfast, lunch, and dinner for a date, plus a shop flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Meals</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Meal Planner record.</li><li><strong>Breakfast</strong> — stored on each Meal Planner record.</li><li><strong>Lunch</strong> — stored on each Meal Planner record.</li><li><strong>Dinner</strong> — stored on each Meal Planner record.</li><li><strong>Need to shop</strong> — stored on each Meal Planner record.</li></ul>
    </div>
</section>
@endsection
