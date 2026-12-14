import type { ReactNode } from 'react';

export function AuthLayout({ children, title }: { children: ReactNode; title: string }) {
    return (
        <div className="min-h-screen bg-[#fbf8f3] text-stone-800">
            <header className="border-b border-stone-200">
                <div className="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
                    <a href="/" className="flex items-center gap-3 font-serif font-semibold text-stone-900">
                        <span className="grid size-9 place-items-center rounded-full bg-[#743f2b] text-white">A</span>
                        Artisan Bakery
                    </a>
                    <a href="/" className="text-sm font-medium text-stone-600 hover:text-[#743f2b]">
                        Back to homepage
                    </a>
                </div>
            </header>
            <main className="mx-auto max-w-md px-6 py-12 sm:py-16">
                <section className="rounded-2xl border border-stone-200 bg-white p-6 shadow-[0_20px_60px_-40px_rgba(74,49,34,0.35)] sm:p-9">
                    <h1 className="sr-only">{title}</h1>
                    {children}
                </section>
            </main>
        </div>
    );
}
