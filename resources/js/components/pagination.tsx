import type { PaginationData } from '@/types';

export function Pagination({ currentPage, lastPage, total, perPage }: PaginationData) {
    if (lastPage <= 1) {
        return <p className="mt-4 text-sm text-stone-500">{total} {total === 1 ? 'result' : 'results'}</p>;
    }

    const hrefFor = (page: number) => `?page=${page}`;
    const firstItem = (currentPage - 1) * perPage + 1;
    const lastItem = Math.min(currentPage * perPage, total);

    return (
        <nav className="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="Pagination">
            <p className="text-stone-500">Showing {firstItem}–{lastItem} of {total}</p>
            <div className="flex gap-2">
                {currentPage > 1 && <a className="rounded-md border border-stone-300 bg-white px-3 py-2 hover:bg-stone-50" href={hrefFor(currentPage - 1)}>Previous</a>}
                {currentPage < lastPage && <a className="rounded-md border border-stone-300 bg-white px-3 py-2 hover:bg-stone-50" href={hrefFor(currentPage + 1)}>Next</a>}
            </div>
        </nav>
    );
}
