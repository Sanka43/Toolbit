@props(['items' => []])
<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1 text-sm text-ink-muted">
        @foreach ($items as $item)
            <li class="flex min-w-0 items-center gap-1">
                @if (! $loop->first)
                    <x-icons.chevron-right class="size-3.5 shrink-0 text-ink-faint" />
                @endif
                @if ($loop->last)
                    <span aria-current="page" class="font-medium text-ink">{{ $item['label'] }}</span>
                @else
                    <a href="{{ $item['url'] }}" @class(['rounded hover:text-primary-ink focus-ring', 'max-w-[10rem] truncate sm:max-w-none' => ! $loop->first])>{{ $item['label'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
