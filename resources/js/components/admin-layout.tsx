import type { ReactNode } from 'react';

interface AdminLayoutProps {
    adminName: string;
    activePage: 'bookings' | 'cakes';
    csrfToken: string;
    children: ReactNode;
}

export function AdminLayout({ adminName, activePage, csrfToken, children }: AdminLayoutProps) {
    return (
        <div className="min-h-screen bg-stone-50 text-stone-800 md:flex">
            <aside className="border-b border-stone-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
                <div className="px-6 py-5">
                    <a href="/" className="font-serif text-lg font-semibold text-stone-900">Artisan Bakery</a>
                    <p className="mt-1 text-xs font-medium uppercase tracking-widest text-stone-400">Admin panel</p>
                </div>
                <nav aria-label="Admin navigation" className="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-3 md:py-4">
                    <a href="/dashboard" aria-current={activePage === 'bookings' ? 'page' : undefined}
                        className={`rounded-lg px-3 py-2.5 text-sm font-medium ${activePage === 'bookings' ? 'bg-stone-100 font-semibold text-stone-900' : 'text-stone-600 hover:bg-stone-50'}`}>
                        Bookings
                    </a>
                    <a href="/admin/cakes" aria-current={activePage === 'cakes' ? 'page' : undefined}
                        className={`rounded-lg px-3 py-2.5 text-sm font-medium ${activePage === 'cakes' ? 'bg-stone-100 font-semibold text-stone-900' : 'text-stone-600 hover:bg-stone-50'}`}>
                        Manage cakes
                    </a>
                    <a href="/book" className="rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">
                        Public booking page
                    </a>
                </nav>
                <div className="flex items-center justify-between border-t border-stone-200 px-6 py-3 md:mt-auto md:block md:p-4">
                    <span className="truncate text-sm font-semibold">{adminName}</span>
                    <form method="post" action="/logout" className="md:mt-3">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <button type="submit" className="text-sm font-medium text-stone-600 hover:text-stone-900">Log out</button>
                    </form>
                </div>
            </aside>
            <main className="min-w-0 flex-1 p-5 md:ml-64 md:p-8">{children}</main>
        </div>
    );
}
