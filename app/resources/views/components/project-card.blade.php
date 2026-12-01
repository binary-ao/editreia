@props(['project', 'headingLevel' => 'h3'])
<article class="ed-project-card">
    <div class="ed-project-card__media">
        <x-img :media="$project->cover" size="medium" :alt="$project->cover?->altText($project->title)" sizes="(min-width: 1200px) 33vw, (min-width: 768px) 50vw, 100vw" />
    </div>
    @if ($project->is_illustrative)
        <span class="ed-demo-badge" title="Conteúdo ou imagens ilustrativas"><i class="fas fa-info-circle" aria-hidden="true"></i> Ilustrativo</span>
    @endif
    <div class="ed-project-card__body">
        @if ($project->category)
            <span class="ed-project-card__cat">{{ $project->category->name }}</span>
        @endif
        <{{ $headingLevel }}><a href="{{ route('projects.show', $project->slug) }}" class="stretched-link">{{ $project->title }}</a></{{ $headingLevel }}>
        <div class="ed-project-card__meta">
            @if ($project->location)
                <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i>{{ $project->location }}</span>
            @endif
            @if ($project->project_status)
                <span><i class="fas fa-flag" aria-hidden="true"></i>{{ $project->project_status->label() }}</span>
            @endif
            @if ($project->dateLabel())
                <span><i class="far fa-calendar" aria-hidden="true"></i>{{ $project->dateLabel() }}</span>
            @endif
        </div>
    </div>
</article>
