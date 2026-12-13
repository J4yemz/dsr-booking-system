@php($photos = is_array($photos ?? null) ? $photos : [])

<div data-cottage-slideshow role="group" aria-label="{{ $title }} photos" class="relative h-full w-full overflow-hidden bg-slate-200">
    @forelse ($photos as $index => $photo)
        <img
            data-cottage-slide
            src="{{ asset($photo) }}"
            alt="{{ $title }} photo {{ $index + 1 }}"
            loading="lazy"
            class="h-full w-full object-cover"
            @if ($index > 0) hidden @endif
        >
    @empty
        <div class="flex h-full w-full items-center justify-center bg-linear-to-br from-teal-700 via-cyan-700 to-slate-800 text-sm font-medium text-white">
            {{ $title }}
        </div>
    @endforelse

    @if (count($photos) > 1)
        <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-linear-to-t from-slate-950/75 to-transparent px-3 pb-3 pt-8 text-white">
            <button type="button" data-cottage-slide-previous aria-label="Previous {{ $title }} photo" class="grid h-8 w-8 place-items-center rounded-full bg-slate-950/60 text-lg hover:bg-slate-950/80">&larr;</button>
            <span data-cottage-slide-counter class="rounded-full bg-slate-950/60 px-2.5 py-1 text-[11px] font-semibold">1 / {{ count($photos) }}</span>
            <button type="button" data-cottage-slide-next aria-label="Next {{ $title }} photo" class="grid h-8 w-8 place-items-center rounded-full bg-slate-950/60 text-lg hover:bg-slate-950/80">&rarr;</button>
        </div>
    @endif
</div>