import { CakeSlice } from 'lucide-react';

export function SiteFooter() {
    return (
        <footer className="border-t border-stone-200 bg-white">
            <div className="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <a href="/" className="inline-flex items-center gap-2 font-medium text-stone-700">
                    <CakeSlice aria-hidden="true" size={16} />
                    Artisan Bakery
                </a>
                <p>Baked with care, made for sharing.</p>
            </div>
        </footer>
    );
}
