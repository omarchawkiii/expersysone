<x-layouts.site :title="$page->title" :seo-title="$page->seo_title" :breadcrumbs="$page->slug === 'home' ? [] : [$page->title => url($page->slug)]" :description="$page->meta_description" :accent="$page->accent">
    @foreach ($page->blocks ?? [] as $block)
        @includeIf('blocks.'.$block['type'], ['data' => $block['data'], 'first' => $loop->first])
    @endforeach
</x-layouts.site>
