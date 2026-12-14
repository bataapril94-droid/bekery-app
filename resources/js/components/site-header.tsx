import { ArrowRight, CakeSlice, ShieldCheck, UserRound } from 'lucide-react';
import { buttonVariants } from '@/components/ui/button';

interface SiteHeaderProps {
    showCakesLink?: boolean;
}

export function SiteHeader({ showCakesLink = true }: SiteHeaderProps) {
    return (
        <header className="sticky top-0 z-30 border-b border-stone-200/80 bg-[#fbf8f3]/95 backdrop-blur">
            <nav
                aria-label="Main navigation"
                className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8"
            >
                <a href="/" className="flex items-center gap-3" aria-label="Artisan Bakery home">
                    <span className="grid size-10 place-items-center rounded-full bg-[#743f2b] text-white">
                        <CakeSlice aria-hidden="true" size={20} />
                    </span>
                    <span>
                        <span className="block font-serif text-lg font-semibold leading-tight text-stone-900">
                            Artisan Bakery
                        </span>
                        <span className="mt-1 hidden text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500 sm:block">
                            Baked with care
                        </span>
                    </span>
                </a>

                <div className="flex items-center gap-2 sm:gap-5">
                    {showCakesLink && (
                        <a
                            href="/#our-cakes"
                            className="hidden text-sm font-medium text-stone-600 transition hover:text-[#743f2b] sm:inline"
                        >
                            Our cakes
                        </a>
                    )}
                    <a
                        href="/login"
                        aria-label="Customer sign in"
                        title="Customer sign in"
                        className={buttonVariants({
                            variant: 'ghost',
                            size: 'sm',
                            className: 'gap-1.5 px-2.5 sm:px-3',
                        })}
                    >
                        <UserRound aria-hidden="true" size={16} />
                        <span className="hidden sm:inline">Customer sign in</span>
                    </a>
                    <a
                        href="/admin/login"
                        aria-label="Admin account"
                        title="Admin account"
                        className={buttonVariants({
                            variant: 'outline',
                            size: 'sm',
                            className: 'gap-1.5 px-2.5 sm:px-3',
                        })}
                    >
                        <ShieldCheck aria-hidden="true" size={16} />
                        <span className="hidden sm:inline">Admin account</span>
                    </a>
                    <a href="/book" className={buttonVariants({ size: 'sm' })}>
                        Order a cake
                        <ArrowRight aria-hidden="true" size={16} />
                    </a>
                </div>
            </nav>
        </header>
    );
}
