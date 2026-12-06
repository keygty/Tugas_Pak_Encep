<style>
    .project { overflow: hidden; margin-bottom: 20px; }
    .project__img {
        display: block; width: 100%; aspect-ratio: 16 / 10; object-fit: cover; object-position: top;
        border-bottom: 1px solid var(--border);
    }
    .project__body { display: flex; align-items: center; gap: 28px; padding: 28px 30px; font-size: 26px; }
    .project__body a:hover { text-decoration: underline; }
    @media (max-width: 900px) { .project__body { font-size: 20px; padding: 20px; gap: 18px; } }
</style>

@forelse($projects as $project)
    <div class="card project">
        @if($project->image)
            @if($project->url)<a href="{{ $project->url }}" target="_blank" rel="noopener">@endif
                <img class="project__img" src="{{ asset('storage/' . $project->image) }}" alt="Tampilan web {{ $project->title }}">
            @if($project->url)</a>@endif
        @endif

        <div class="project__body">
            @include('portfolio.partials.calendar-icon')
            @if($project->url)
                <a href="{{ $project->url }}" target="_blank" rel="noopener">{{ $project->title }}</a>
            @else
                <span>{{ $project->title }}</span>
            @endif
        </div>
    </div>
@empty
    <div class="card project"><div class="project__body"><span>Belum ada project.</span></div></div>
@endforelse
