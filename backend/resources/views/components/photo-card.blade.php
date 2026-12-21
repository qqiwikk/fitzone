@props(['photo', 'lightbox' => false])

<article class="gallery__item">
    <img class="gallery__image" src="{{ $photo->url }}" alt="{{ $photo->title }}" loading="lazy"
         @if ($lightbox) data-lightbox data-caption="{{ $photo->title }}" @endif>
    <div class="gallery__body">
        <h3><a href="{{ route('gallery.show', $photo) }}">{{ $photo->title }}</a></h3>
        <span class="gallery__meta">{{ $photo->category_name }} · {{ $photo->created_at->translatedFormat('j F Y') }}</span>
    </div>
</article>
