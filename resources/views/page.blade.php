<x-layouts.site :title="$page->title" :description="$page->meta_description" :accent="$page->accent">
    @foreach ($page->blocks ?? [] as $block)
        @includeIf('blocks.'.$block['type'], ['data' => $block['data'], 'first' => $loop->first])
    @endforeach
</x-layouts.site>
