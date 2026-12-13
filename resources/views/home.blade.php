<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Thoughtfully handcrafted cakes for birthdays, celebrations, and all of life's sweetest moments.">
    <title>Artisan Bakery | Made for your sweetest moments</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[#fbf8f3] text-stone-900 antialiased">
    <header class="border-b border-stone-200/80 bg-[#fbf8f3]">
        <nav aria-label="Main navigation" class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Artisan Bakery home">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#743f2b] font-serif text-lg text-white">A</span>
                <span>
                    <span class="block font-serif text-xl font-semibold leading-tight">Artisan Bakery</span>
                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.22em] text-stone-500">Baked with care</span>
                </span>
            </a>

            <div class="flex items-center gap-3 sm:gap-7">
                <a href="#our-cakes" class="hidden text-sm font-medium text-stone-600 transition hover:text-[#743f2b] sm:inline">Our cakes</a>
                <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 transition hover:text-[#743f2b]">Admin login</a>
                <a href="{{ route('bakery.order.create') }}" class="rounded-full bg-[#743f2b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5e3020] sm:px-5">
                    Order a cake
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 sm:px-8 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:py-24">
            <div class="max-w-xl">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.24em] text-[#9b684d]">Small batches · Made to order</p>
                <h1 class="font-serif text-5xl font-medium leading-[1.08] tracking-tight text-stone-900 sm:text-6xl">
                    A little more
                    <span class="text-[#9b684d]">sweetness</span>
                    for every occasion.
                </h1>
                <p class="mt-6 max-w-lg text-base leading-7 text-stone-600 sm:text-lg">
                    From the first swirl of frosting to the final candle, we make cakes that turn life's everyday moments into something worth celebrating.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('bakery.order.create') }}" class="inline-flex items-center justify-center rounded-full bg-[#743f2b] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5e3020]">
                        Start your order
                        <span aria-hidden="true" class="ml-2">→</span>
                    </a>
                    <a href="#our-cakes" class="rounded-full px-4 py-3 text-sm font-semibold text-stone-700 transition hover:text-[#743f2b]">
                        Explore our cakes
                    </a>
                </div>
                <div class="mt-10 flex items-center gap-3 border-t border-stone-200 pt-6">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#efe3d5] text-[#743f2b]" aria-hidden="true">✦</span>
                    <p class="text-sm text-stone-600"><span class="font-semibold text-stone-800">Made fresh for you</span> · Pick a cake and pickup time that works.</p>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -left-4 top-8 h-24 w-24 rounded-full bg-[#efe3d5] sm:-left-7 sm:h-32 sm:w-32"></div>
                <div class="absolute -right-3 bottom-5 h-28 w-28 rounded-full bg-[#f2ded9] sm:-right-5 sm:h-36 sm:w-36"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-3 shadow-[0_24px_70px_-35px_rgba(74,49,34,0.35)] transition duration-300 hover:-translate-y-1 sm:p-4">
                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&amp;fit=crop&amp;w=1200&amp;q=85" alt="Freshly decorated celebration cake with smooth frosting" fetchpriority="high" decoding="async" class="aspect-[4/3] w-full rounded-[1.5rem] object-cover">
                    <div class="flex items-center justify-between gap-4 px-2 py-4 sm:px-3">
                        <div>
                            <p class="font-serif text-xl font-semibold">Strawberry cheesecake</p>
                            <p class="mt-1 text-sm text-stone-500">A celebration favorite</p>
                        </div>
                        <span class="rounded-full bg-[#f7eee7] px-3 py-1.5 text-xs font-semibold text-[#743f2b]">Made to order</span>
                    </div>
                </div>
                <div class="absolute -bottom-5 left-5 rounded-2xl border border-stone-100 bg-white px-4 py-3 shadow-lg sm:left-8">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Baked with</p>
                    <p class="mt-1 font-serif text-lg font-semibold text-[#743f2b]">love &amp; real butter</p>
                </div>
            </div>
        </section>

        <section id="our-cakes" class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#9b684d]">The cake counter</p>
                        <h2 class="mt-3 font-serif text-3xl font-medium sm:text-4xl">Find your new favorite</h2>
                    </div>
                    <a href="{{ route('bakery.order.create') }}" class="text-sm font-semibold text-[#743f2b] hover:text-[#5e3020]">
                        View cakes &amp; book a pickup <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="mt-7 max-w-md">
                    <label for="cake-search" class="mb-2 block text-sm font-medium text-stone-700">Search cakes by flavor</label>
                    <input id="cake-search" type="search" autocomplete="off" placeholder="Try chocolate or vanilla" aria-controls="cake-grid" class="w-full rounded-xl border border-stone-300 bg-[#fbf8f3] px-4 py-3 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-[#9b684d] focus:ring-2 focus:ring-[#9b684d]/20">
                    <p id="cake-search-results" class="mt-2 min-h-5 text-sm text-stone-500" aria-live="polite">Browse the cakes in our counter.</p>
                </div>

                <div id="cake-grid" class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($cakes as $cake)
                        <a href="{{ route('cakes.show', $cake) }}" data-cake-card data-cake-name="{{ strtolower($cake->cake_flavor) }}" class="group overflow-hidden rounded-2xl border border-stone-200 bg-[#fbf8f3] transition duration-300 hover:-translate-y-1 hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#743f2b]">
                            <img src="{{ asset($cake->imagePath()) }}" alt="{{ $cake->cake_flavor }}" loading="lazy" decoding="async" class="aspect-[3/2] w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            <div class="p-4">
                                <h3 class="font-serif text-lg font-semibold">{{ $cake->cake_flavor }}</h3>
                                <p class="mt-1 text-sm text-stone-500">{{ $cake->cake_size }} · ₱{{ number_format($cake->base_price, 2) }}</p>
                                <span class="mt-4 inline-flex items-center text-sm font-semibold text-[#743f2b]">See details <span aria-hidden="true" class="ml-2 transition-transform group-hover:translate-x-1">→</span></span>
                            </div>
                        </a>
                    @empty
                        <p class="rounded-2xl border border-stone-200 bg-[#fbf8f3] p-5 text-sm text-stone-600 sm:col-span-2 lg:col-span-4">
                            Our cake catalog is being prepared. Please check back soon.
                        </p>
                    @endforelse
                </div>
                <p id="cake-search-empty" class="mt-5 hidden rounded-2xl border border-stone-200 bg-[#fbf8f3] p-5 text-sm text-stone-600">No cakes match that flavor. Try another search.</p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
            <div class="rounded-[2rem] bg-[#743f2b] px-6 py-10 text-center text-white sm:px-12 sm:py-14">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#e8cabb]">Your next celebration starts here</p>
                <h2 class="mx-auto mt-3 max-w-2xl font-serif text-3xl font-medium sm:text-4xl">Tell us what you’re celebrating.</h2>
                <p class="mx-auto mt-4 max-w-xl text-sm leading-6 text-white/75">Choose your cake, add a personal touch, and reserve a pickup time in just a few steps.</p>
                <a href="{{ route('bakery.order.create') }}" class="mt-7 inline-flex rounded-full bg-white px-6 py-3.5 text-sm font-semibold text-[#743f2b] transition hover:bg-[#f7eee7]">
                    Book your cake
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>Artisan Bakery · Baked with care, made for sharing.</p>
            <a href="{{ route('login') }}" class="font-medium transition hover:text-[#743f2b]">Admin login</a>
        </div>
    </footer>

    <script>
        const cakeSearch = document.getElementById('cake-search');

        if (cakeSearch) {
            const cakeCards = Array.from(document.querySelectorAll('[data-cake-card]'));
            const searchResults = document.getElementById('cake-search-results');
            const emptyState = document.getElementById('cake-search-empty');

            cakeSearch.addEventListener('input', () => {
                const query = cakeSearch.value.trim().toLowerCase();
                let visibleCount = 0;

                cakeCards.forEach((card) => {
                    const matches = card.dataset.cakeName.includes(query);
                    card.hidden = !matches;
                    visibleCount += matches ? 1 : 0;
                });

                searchResults.textContent = `${visibleCount} ${visibleCount === 1 ? 'cake' : 'cakes'} found`;
                emptyState.classList.toggle('hidden', visibleCount !== 0);
            });
        }
    </script>
</body>
</html>
