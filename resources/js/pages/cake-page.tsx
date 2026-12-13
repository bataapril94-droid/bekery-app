import { ArrowLeft, ArrowRight, Check } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { buttonVariants } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { SiteFooter } from '@/components/site-footer';
import { SiteHeader } from '@/components/site-header';
import { formatCurrency } from '@/lib/format-currency';
import type { CakePageProps } from '@/types';

export function CakePage({ cake }: CakePageProps) {
    return (
        <div className="min-h-screen bg-[#fbf8f3] text-stone-900">
            <SiteHeader showCakesLink={false} />
            <main className="mx-auto max-w-6xl px-5 py-10 sm:px-8 sm:py-16">
                <a
                    href="/#our-cakes"
                    className="inline-flex items-center gap-2 text-sm font-medium text-[#743f2b] transition hover:text-[#5e3020]"
                >
                    <ArrowLeft aria-hidden="true" size={16} />
                    Back to all cakes
                </a>

                <Card className="mt-6 grid items-center gap-6 overflow-hidden p-3 sm:p-6 lg:grid-cols-2 lg:gap-12">
                    <img
                        src={cake.imageUrl}
                        alt={cake.flavor}
                        className="aspect-[4/3] w-full rounded-[1.25rem] object-cover"
                    />
                    <CardContent className="px-2 py-4 sm:px-4">
                        <Badge>
                            <Check aria-hidden="true" size={14} className="mr-1" />
                            Freshly baked to order
                        </Badge>
                        <h1 className="mt-4 font-serif text-4xl font-medium sm:text-5xl">{cake.flavor}</h1>
                        <p className="mt-4 leading-7 text-stone-600">{cake.description}</p>

                        <dl className="mt-7 space-y-3 border-y border-stone-200 py-5">
                            <div className="flex justify-between gap-4">
                                <dt className="text-sm text-stone-500">Size</dt>
                                <dd className="text-sm font-semibold">{cake.size}</dd>
                            </div>
                            <div className="flex justify-between gap-4">
                                <dt className="text-sm text-stone-500">Price</dt>
                                <dd className="text-sm font-semibold">{formatCurrency(cake.price)}</dd>
                            </div>
                        </dl>

                        <a
                            href={`/book?cake_product_id=${cake.id}`}
                            className={buttonVariants({ size: 'lg', className: 'mt-7' })}
                        >
                            Book this cake
                            <ArrowRight aria-hidden="true" size={17} />
                        </a>
                    </CardContent>
                </Card>
            </main>
            <SiteFooter />
        </div>
    );
}
