@props(['items' => []])
@foreach ($items as $item)
    <script type="application/ld+json">{!! \App\Core\StructuredData::encode($item) !!}</script>
@endforeach
