@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">ArborField Ai centers on AI Grant Proposal Writer: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-grant-proposal-writer-workspace','AI Grant Proposal Writer Workspace','https://images.unsplash.com/photo-1467232008589-9b284c57e6f8?auto=format&fit=crop&w=1200&q=80'],
                ['ai-grant-proposal-writer-batch','Batch Queue','https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=1200&q=80'],
                ['ai-grant-proposal-writer-presets','Presets Library','https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1200&q=80'],
                ['ai-grant-proposal-writer-export','Export Center','https://images.unsplash.com/photo-1467232008589-9b284c57e6f8?auto=format&fit=crop&w=1600&q=80'],
                ['ai-grant-proposal-writer-analytics','Usage Analytics','https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1400&q=80'],
                ['ai-grant-proposal-writer-support','Guided Support','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1400&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
