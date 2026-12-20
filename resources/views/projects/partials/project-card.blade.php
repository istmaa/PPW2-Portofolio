@php
    $isReal = in_array($project->project_type, ['actual', 'planned'], true);
    $thumbUrl = $project->thumbnailUrl();
@endphp

<article class="project-item {{ $isReal ? 'project-item-actual' : '' }}" data-reveal>
    <a href="{{ route('projects.show', $project) }}" class="project-card-media-link" aria-label="Buka detail {{ $project->title }}">
        @if ($thumbUrl)
            <img
                src="{{ $thumbUrl }}"
                alt="{{ $project->coverAltText() }}"
                width="1200"
                height="675"
                class="project-card-thumb"
                loading="lazy"
                decoding="async"
            >
        @else
            <div class="project-plate {{ $isReal ? 'project-plate-dark' : $project->plateThemeClass() }}">
                <div class="project-plate-top">
                    <span class="project-plate-index">{{ str_pad((string) $runningNumber, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="project-plate-cat">{{ $project->category?->name ?? 'Practice & Demo' }}</span>
                </div>
                <div class="project-plate-title">{{ $project->title }}</div>
                <div class="project-plate-foot">
                    <span class="project-plate-stack">{{ $project->technology ?: 'Demo' }}</span>
                    <span class="project-plate-cat">{{ $project->typeLabel() }}</span>
                </div>
            </div>
        @endif
    </a>

    <div class="project-item-body">
        <div class="project-item-header">
            <span class="tag">#{{ $runningNumber }}</span>
            <div class="tag-list">
                @if ($project->project_type === 'planned')
                    <span class="badge-status badge-status-draft">In Planning</span>
                @elseif ($project->project_type === 'actual')
                    <span class="tag tag-dark">Selected Work</span>
                @else
                    <span class="tag">Practice &amp; Demo</span>
                @endif
                @if ($project->technology)
                    <span class="tag tag-primary">{{ $project->technology }}</span>
                @endif
            </div>
        </div>

        <h2 class="project-item-title">
            <a href="{{ route('projects.show', $project) }}" class="project-title-link">
                {{ $project->title }}
            </a>
        </h2>

        <p class="project-item-desc">{{ $project->description }}</p>

        <div class="project-item-footer">
            @if ($project->project_date)
                <time class="project-date" datetime="{{ \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') }}">
                    {{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}
                </time>
            @else
                <span class="project-date">-</span>
            @endif

            <div style="display: flex; align-items: center; gap: 0.85rem;">
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="text-link">GitHub</a>
                @endif
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="text-link">Live Demo</a>
                @endif
                <a href="{{ route('projects.show', $project) }}" class="text-link">View Project</a>
            </div>
        </div>
    </div>
</article>
