@extends('layouts.app')

@section('title', $post->title . " - Blog Natur'Derm")

@section('content')

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Article Content (8 cols) -->
            <article class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-10 border border-stone-200/80 shadow-xs">
                <nav class="text-xs text-stone-500 mb-4">
                    <a href="{{ route('home') }}" class="hover:text-brand-600">Accueil</a> /
                    <a href="{{ route('blog.index') }}" class="hover:text-brand-600">Blog</a> /
                    <span class="text-stone-800 font-semibold">{{ $post->category_name }}</span>
                </nav>

                <span class="inline-block px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold mb-3">
                    {{ $post->category_name }} • {{ $post->reading_time }} min de lecture
                </span>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 leading-tight">
                    {{ $post->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-3 text-xs text-stone-500 mt-3 mb-6 pb-6 border-b border-stone-100">
                    <span>Rédigé par <strong>{{ $post->author_name }}</strong> (Docteur en Pharmacie)</span>
                    @if($post->published_at)
                        <span>•</span>
                        <span>Publié le {{ $post->published_at->format('d/m/Y') }}</span>
                    @endif
                    <span>•</span>
                    <span>{{ $post->views_count }} vues</span>
                </div>

                @if($post->image)
                    <div class="rounded-3xl overflow-hidden mb-8 bg-white border border-stone-100 p-2 flex items-center justify-center">
                        <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full max-h-[480px] h-auto object-contain rounded-2xl mx-auto">
                    </div>
                @endif

                <div class="article-content">
                    {!! $post->content !!}
                </div>

                <!-- Navigation Article Précédent / Suivant (comme sur le site original) -->
                @if(isset($previousPost) || isset($nextPost))
                    <div class="mt-12 pt-8 border-t border-stone-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if(!empty($previousPost))
                            <a href="{{ route('blog.show', $previousPost->slug) }}" class="p-4 rounded-2xl bg-cacao-50 hover:bg-brand-50 border border-stone-200/70 transition block">
                                <span class="text-xs font-bold uppercase tracking-wider text-stone-400">← Article précédent</span>
                                <p class="font-serif text-sm font-bold text-stone-900 mt-1 line-clamp-2">{{ $previousPost->title }}</p>
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if(!empty($nextPost))
                            <a href="{{ route('blog.show', $nextPost->slug) }}" class="p-4 rounded-2xl bg-cacao-50 hover:bg-brand-50 border border-stone-200/70 transition block sm:text-right">
                                <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Article suivant →</span>
                                <p class="font-serif text-sm font-bold text-stone-900 mt-1 line-clamp-2">{{ $nextPost->title }}</p>
                            </a>
                        @endif
                    </div>
                @endif

                <!-- Comments Section -->
                <div class="mt-14 pt-10 border-t border-stone-200 space-y-6">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">Commentaires ({{ $post->comments->count() }})</h2>

                    <div class="space-y-4">
                        @foreach($post->comments as $c)
                            <div class="p-4 rounded-2xl bg-cacao-50 border border-stone-100">
                                <p class="font-bold text-xs text-stone-900">{{ $c->author_name }}</p>
                                <p class="text-sm text-stone-700 mt-1">{{ $c->content }}</p>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('blog.comment.store', $post->slug) }}" method="POST" class="bg-cacao-50 p-6 rounded-3xl space-y-4 border border-stone-200/60">
                        @csrf
                        <h3 class="font-serif text-lg font-bold text-stone-900">Laisser un commentaire</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <input type="text" name="author_name" required placeholder="Votre nom *" class="rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm">
                            <input type="email" name="author_email" required placeholder="Votre e-mail *" class="rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm">
                        </div>
                        <textarea name="content" rows="3" required placeholder="Votre commentaire ou question skincare..." class="w-full rounded-xl border border-stone-200 bg-white p-4 text-sm"></textarea>
                        <button type="submit" class="px-6 py-3 rounded-xl bg-brand-600 text-white font-bold text-xs hover:bg-brand-700 transition cursor-pointer">
                            Publier le commentaire
                        </button>
                    </form>
                </div>
            </article>

            <!-- Sidebar (4 cols) -->
            <aside class="lg:col-span-4 space-y-8">
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80">
                    <h3 class="font-serif text-lg font-bold text-stone-900 mb-4">Articles les plus lus</h3>
                    <div class="space-y-4">
                        @foreach($popularPosts as $pop)
                            <a href="{{ route('blog.show', $pop->slug) }}" class="flex items-center gap-3.5 group">
                                <img src="{{ $pop->image }}" alt="{{ $pop->title }}" class="w-16 h-16 rounded-xl object-contain bg-white p-1 border border-stone-100 shrink-0">
                                <h4 class="text-xs font-bold text-stone-800 group-hover:text-brand-600 line-clamp-2">{{ $pop->title }}</h4>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-stone-200/80">
                    <h3 class="font-serif text-lg font-bold text-stone-900 mb-4">Soins recommandés</h3>
                    <div class="space-y-3.5">
                        @foreach($sidebarProducts as $sp)
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $sp->image }}" alt="{{ $sp->name }}" class="w-12 h-12 rounded-xl object-contain bg-white p-0.5 border border-stone-100 shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('product.show', $sp->slug) }}" class="text-xs font-bold text-stone-800 hover:text-brand-600 truncate block">{{ $sp->name }}</a>
                                        <span class="text-xs font-extrabold text-brand-600">{{ $sp->priceRangeLabel() }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('product.show', $sp->slug) }}" class="text-xs font-bold text-brand-600 shrink-0">Acheter</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

        </div>
    </div>

@endsection

