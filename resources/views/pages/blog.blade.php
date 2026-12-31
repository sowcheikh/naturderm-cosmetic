@extends('layouts.app')

@section('title', "Blog Conseils Beauté & Skincare - Natur'Derm")

@section('content')

    <section class="bg-brand-50 py-12 border-b border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Le Journal Dermo-Cosmétique</span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-stone-900 mt-1">Blog & Conseils Skincare</h1>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Main Blog Posts Grid (8 cols) -->
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($posts as $post)
                        <article class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-2xs hover:shadow-xl transition flex flex-col">
                            <a href="{{ route('blog.show', $post->slug) }}" class="aspect-[16/10] bg-white p-2 overflow-hidden flex items-center justify-center border-b border-stone-100">
                                <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-contain hover:scale-105 transition-transform duration-500">
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-brand-600 font-bold mb-2">
                                        <span>{{ $post->category_name }}</span>
                                        @if($post->published_at)
                                            <span class="text-stone-300">•</span>
                                            <span class="text-stone-400 font-normal">{{ $post->published_at->format('d/m/Y') }}</span>
                                        @endif
                                        <span class="text-stone-300">•</span>
                                        <span class="text-stone-400 font-normal">{{ $post->reading_time }} min</span>
                                    </div>
                                    <h2 class="font-serif text-xl font-bold text-stone-900 hover:text-brand-600 transition">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h2>
                                    <p class="text-sm text-stone-600 mt-2.5 line-clamp-3 leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between text-xs">
                                    <span class="text-stone-500 font-medium">Par {{ $post->author_name }}</span>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="font-bold text-brand-600 hover:underline">
                                        Lire la suite →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            </div>

            <!-- Blog Sidebar (Exact match with original Natur'Derm blog sidebar: Search, Posts les plus vus, Nos Produits, Avis récents) -->
            <aside class="lg:col-span-4 space-y-8">
                <!-- Search Blog -->
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80">
                    <h3 class="font-serif text-lg font-bold text-stone-900 mb-3">Rechercher un article</h3>
                    <form action="{{ route('blog.index') }}" method="GET" class="flex gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Beurre de cacao, acné, dépigmentation..." class="flex-1 rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700">
                            OK
                        </button>
                    </form>
                </div>

                <!-- Posts les plus vus -->
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80">
                    <h3 class="font-serif text-lg font-bold text-stone-900 mb-4">Posts les plus vus</h3>
                    <div class="space-y-4">
                        @foreach($popularPosts as $pop)
                            <a href="{{ route('blog.show', $pop->slug) }}" class="flex items-center gap-3.5 group">
                                <img src="{{ $pop->image }}" alt="{{ $pop->title }}" class="w-16 h-16 rounded-xl object-contain bg-white p-1 border border-stone-100 shrink-0">
                                <div>
                                    <h4 class="text-xs font-bold text-stone-800 group-hover:text-brand-600 line-clamp-2 leading-snug">{{ $pop->title }}</h4>
                                    <span class="text-[11px] text-stone-400">{{ $pop->views_count }} lectures</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Nos Produits Phares -->
                <div class="bg-white p-6 rounded-3xl border border-stone-200/80">
                    <h3 class="font-serif text-lg font-bold text-stone-900 mb-4">Nos Produits Phares</h3>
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
                                <a href="{{ route('product.show', $sp->slug) }}" class="text-xs font-bold text-stone-500 hover:text-brand-600 shrink-0">Voir →</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

        </div>
    </div>

@endsection

