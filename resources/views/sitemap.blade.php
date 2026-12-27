<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
@php $latestProject = $projects->sortByDesc('updated_at')->first(); $lastmod = $latestProject ? $latestProject->updated_at->toW3cString() : now()->startOfMonth()->toW3cString(); @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route("projects.index") }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @foreach($projects as $project)
    <url>
        <loc>{{ route("projects.show", $project->slug) }}</loc>
        <lastmod>{{ $project->updated_at->toW3cString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach
</urlset>
