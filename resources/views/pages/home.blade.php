@extends('layouts.app')

@section('title', 'Hirelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Hirelog</h1>
        <p>Hirelog tracks a candidate, the role, the stage, and the next step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Hiring</a>
        </div>
        <ul><li><strong>Candidate</strong> — stored on each Recruitment Tracker record.</li><li><strong>Role</strong> — stored on each Recruitment Tracker record.</li><li><strong>Stage</strong> — stored on each Recruitment Tracker record.</li><li><strong>Next</strong> — stored on each Recruitment Tracker record.</li></ul>
    </div>
</section>
@endsection
