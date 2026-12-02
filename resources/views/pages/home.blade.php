@extends('layouts.app')

@section('title', 'Timenote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Timenote</h1>
        <p>Timenote writes what the hour was for, after the hour has passed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Log</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Time Log record.</li><li><strong>Hour</strong> — stored on each Time Log record.</li><li><strong>Spent on</strong> — stored on each Time Log record.</li><li><strong>Worth it</strong> — stored on each Time Log record.</li></ul>
    </div>
</section>
@endsection
