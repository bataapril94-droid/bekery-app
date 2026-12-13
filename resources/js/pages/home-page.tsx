import { useMemo, useState } from 'react';
import { ArrowRight, Search, Sparkles } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { buttonVariants } from '@/components/ui/button';
import { Card, CardContent, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { SiteFooter } from '@/components/site-footer';
import { SiteHeader } from '@/components/site-header';
import { formatCurrency } from '@/lib/format-currency';
import type { HomePageProps } from '@/types';

const featuredCakeImage =
    'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=85';

export function HomePage({ cakes }: HomePageProps) {
    const [query, setQuery] = useState('');
    const featuredCake = cakes.find((cake) => cake.flavor === 'Chocolate Drip Cake') ?? cakes[0];
    const filteredCakes = useMemo(() => {
        const searchTerm = query.trim().toLowerCase();

        return cakes.filter((cake) => cake.flavor.toLowerCase().includes(searchTerm));
    }, [cakes, query]);

    return (
        <div className="min-h-screen bg-[#fbf8f3] text-stone-900">
            <SiteHeader />

            <main>
                <section className="mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 sm:px-8 sm:py-20 lg:grid-cols-2 lg:gap-16 lg:py-24">
                    <div className="max-w-xl">
                        <Badge className="mb-5 border-0 bg-[#efe3d5] text-[#743f2b]">
                            Small batches · Made to order
                        </Badge>
                        <h1 className="font-serif text-5xl font-medium leading-[1.08] tracking-tight sm:text-6xl">
                            A little more <span className="text-[#9b684d]">sweetness</span> for every occasion.
                        </h1>
                        <p className="mt-6 max-w-lg text-base leading-7 text-stone-600 sm:text-lg">
                            From the first swirl of frosting to the final candle, we make cakes that turn life’s
                            everyday moments into something worth celebrating.
                        </p>
                        <div className="mt-8 flex flex-wrap items-center gap-3">
                            <a href="/book" className={buttonVariants({ size: 'lg' })}>
                                Start your order
                                <ArrowRight aria-hidden="true" size={17} />
                            </a>
                            <a
                                className={buttonVariants({ variant: 'ghost' })}
                                onClick={() => document.getElementById('our-cakes')?.scrollIntoView({ behavior: 'smooth' })}
                                href="#our-cakes"
                            >
                                Explore our cakes
                            </a>
                        </div>
                        <div className="mt-10 flex items-center gap-3 border-t border-stone-200 pt-6">
                            <span className="grid size-10 shrink-0 place-items-center rounded-full bg-[#efe3d5] text-[#743f2b]">
                                <Sparkles aria-hidden="true" size={18} />
                            </span>
                            <p className="text-sm text-stone-600">
                                <span className="font-semibold text-stone-800">Made fresh for you</span>
                                {' · '}Pick a cake and pickup time that works.
                            </p>
                        </div>
                    </div>

                    <div className="relative mx-auto w-full max-w-xl">
                        <div className="absolute -left-4 top-8 size-24 rounded-full bg-[#efe3d5] sm:-left-7 sm:size-32" />
                        <div className="absolute -right-3 bottom-5 size-28 rounded-full bg-[#f2ded9] sm:-right-5 sm:size-36" />
                        <Card className="relative overflow-hidden border-white p-3 shadow-[0_24px_70px_-35px_rgba(74,49,34,0.35)] transition duration-300 hover:-translate-y-1 sm:p-4">
                            <img
                                src={featuredCake?.imageUrl ?? featuredCakeImage}
                                alt={featuredCake ? `Freshly decorated ${featuredCake.flavor}` : 'Freshly decorated celebration cake'}
                                fetchPriority="high"
                                decoding="async"
                                className="aspect-[4/3] w-full rounded-[1.5rem] object-cover"
                            />
                            <CardContent className="flex items-center justify-between gap-4 px-2 pb-2 pt-4 sm:px-3">
                                <div>
                                    <CardTitle>{featuredCake?.flavor ?? 'Celebration cakes'}</CardTitle>
                                    <p className="mt-1 text-sm text-stone-500">A celebration favorite</p>
                                </div>
                                <Badge>Made to order</Badge>
                            </CardContent>
                        </Card>
                        <div className="absolute -bottom-5 left-5 rounded-2xl border border-stone-100 bg-white px-4 py-3 shadow-lg sm:left-8">
                            <p className="text-xs font-semibold uppercase tracking-wider text-stone-400">Baked with</p>
                            <p className="mt-1 font-serif text-lg font-semibold text-[#743f2b]">love &amp; real butter</p>
                        </div>
                    </div>
                </section>

                <section id="our-cakes" className="scroll-mt-24 bg-white py-16 sm:py-20">
                    <div className="mx-auto max-w-7xl px-5 sm:px-8">
                        <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                            <div>
                                <p className="text-xs font-bold uppercase tracking-[0.22em] text-[#9b684d]">The cake counter</p>
                                <h2 className="mt-3 font-serif text-3xl font-medium sm:text-4xl">Find your new favorite</h2>
                            </div>
                            <a href="/book" className="inline-flex items-center gap-2 text-sm font-semibold text-[#743f2b] hover:text-[#5e3020]">
                                View cakes &amp; book a pickup <ArrowRight aria-hidden="true" size={16} />
                            </a>
                        </div>

                        <div className="mt-8 max-w-md">
                            <Label htmlFor="cake-search">Search cakes by flavor</Label>
                            <div className="relative mt-2">
                                <Search aria-hidden="true" size={18} className="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" />
                                <Input
                                    id="cake-search"
                                    type="search"
                                    value={query}
                                    onChange={(event) => setQuery(event.target.value)}
                                    placeholder="Try chocolate or vanilla"
                                    autoComplete="off"
                                    aria-controls="cake-grid"
                                    className="pl-10"
                                />
                            </div>
                            <p className="mt-2 min-h-5 text-sm text-stone-500" aria-live="polite">
                                {query.trim()
                                    ? `${filteredCakes.length} ${filteredCakes.length === 1 ? 'cake' : 'cakes'} found`
                                    : `Browse all ${cakes.length} cakes in our counter.`}
                            </p>
                        </div>

                        <div id="cake-grid" className="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            {filteredCakes.map((cake) => (
                                <a
                                    key={cake.id}
                                    href={`/cakes/${cake.id}`}
                                    className="group rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#743f2b] focus-visible:ring-offset-4"
                                >
                                    <Card className="h-full overflow-hidden bg-[#fbf8f3] transition duration-300 group-hover:-translate-y-1 group-hover:shadow-lg">
                                        <div className="overflow-hidden">
                                            <img
                                                src={cake.imageUrl}
                                                alt={cake.flavor}
                                                loading="lazy"
                                                decoding="async"
                                                className="aspect-[3/2] w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                            />
                                        </div>
                                        <CardContent className="p-4">
                                            <CardTitle className="text-lg">{cake.flavor}</CardTitle>
                                            <p className="mt-1 text-sm text-stone-500">
                                                {cake.size} · {formatCurrency(cake.price)}
                                            </p>
                                            <span className="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#743f2b]">
                                                See details
                                                <ArrowRight
                                                    aria-hidden="true"
                                                    size={15}
                                                    className="transition-transform group-hover:translate-x-1"
                                                />
                                            </span>
                                        </CardContent>
                                    </Card>
                                </a>
                            ))}
                        </div>

                        {cakes.length === 0 && (
                            <Card className="mt-5 border-dashed bg-[#fbf8f3] p-6 text-sm text-stone-600">
                                Our cake catalog is being prepared. Please check back soon.
                            </Card>
                        )}
                        {cakes.length > 0 && filteredCakes.length === 0 && (
                            <Card className="mt-5 border-dashed bg-[#fbf8f3] p-6 text-sm text-stone-600">
                                No cakes match that flavor. Try another search.
                            </Card>
                        )}
                    </div>
                </section>

                <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
                    <div className="rounded-[2rem] bg-[#743f2b] px-6 py-10 text-center text-white sm:px-12 sm:py-14">
                        <p className="text-xs font-bold uppercase tracking-[0.22em] text-[#e8cabb]">
                            Your next celebration starts here
                        </p>
                        <h2 className="mx-auto mt-3 max-w-2xl font-serif text-3xl font-medium sm:text-4xl">
                            Tell us what you’re celebrating.
                        </h2>
                        <p className="mx-auto mt-4 max-w-xl text-sm leading-6 text-white/75">
                            Choose your cake, add a personal touch, and reserve a pickup time in just a few steps.
                        </p>
                        <a
                            href="/book"
                            className={buttonVariants({
                                variant: 'outline',
                                size: 'lg',
                                className: 'mt-7 border-white bg-white text-[#743f2b] hover:bg-[#f7eee7]',
                            })}
                        >
                            Book your cake
                        </a>
                    </div>
                </section>
            </main>

            <SiteFooter />
        </div>
    );
}
