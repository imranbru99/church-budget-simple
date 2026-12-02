@extends('layouts.app')

@section('title', 'Stewardbox')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Stewardbox</h1>
        <p>Stewardbox tracks one budget line, the amount the vestry set, the amount already spent, and the ministry that owns it.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Budget</a></div>
        <ul><li><strong>Line</strong> — recorded on each budget row.</li><li><strong>Amount set</strong> — recorded on each budget row.</li><li><strong>Spent</strong> — recorded on each budget row.</li><li><strong>Ministry</strong> — recorded on each budget row.</li><li><strong>As of</strong> — recorded on each budget row.</li><li><strong>Over budget</strong> — recorded on each budget row.</li><li><strong>Vestry note</strong> — recorded on each budget row.</li></ul>
    </div>
</section>
@endsection
