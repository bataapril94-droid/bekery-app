import { AdminLayout } from '@/components/admin-layout';
import { PageAlerts } from '@/components/page-alerts';
import { Pagination } from '@/components/pagination';
import type { AdminCakeListPageProps } from '@/types';
import { formatCurrency } from '@/lib/format-currency';

export function AdminCakeListPage({ adminName, csrfToken, cakes, pagination, success, errors }: AdminCakeListPageProps) {
    return (
        <AdminLayout adminName={adminName} activePage="cakes" csrfToken={csrfToken}>
            <div className="mx-auto max-w-6xl">
                <header className="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-widest text-stone-400">Catalog</p>
                        <h1 className="mt-2 text-2xl font-bold text-stone-900">Manage cakes</h1>
                    </div>
                    <a href="/admin/cakes/create" className="inline-flex h-10 items-center justify-center rounded-lg bg-[#743f2b] px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#5e3020]">
                        Add a cake
                    </a>
                </header>
                <PageAlerts success={success} errors={errors} />
                <div className="overflow-x-auto rounded-xl border border-stone-200 bg-white">
                    <table className="min-w-full text-left">
                        <thead>
                            <tr className="border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                                <th className="px-5 py-3 font-semibold">Cake</th>
                                <th className="px-5 py-3 font-semibold">Size</th>
                                <th className="px-5 py-3 font-semibold">Price</th>
                                <th className="px-5 py-3 font-semibold">Bookings</th>
                                <th className="px-5 py-3 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {cakes.length === 0 ? (
                                <tr><td colSpan={5} className="px-5 py-10 text-center text-sm text-stone-500">No cakes are in the catalog yet.</td></tr>
                            ) : cakes.map((cake) => (
                                <tr key={cake.id} className="border-b border-stone-100 text-sm last:border-none">
                                    <td className="px-5 py-4 font-semibold text-stone-900">{cake.flavor}</td>
                                    <td className="px-5 py-4 text-stone-600">{cake.size}</td>
                                    <td className="px-5 py-4 text-stone-600">{formatCurrency(cake.price)}</td>
                                    <td className="px-5 py-4 text-stone-600">{cake.bookingsCount ?? 0}</td>
                                    <td className="px-5 py-4">
                                        <div className="flex justify-end gap-3">
                                            <a href={`/admin/cakes/${cake.id}/edit`} className="font-medium text-stone-700 underline underline-offset-2">Edit</a>
                                            <form method="post" action={`/admin/cakes/${cake.id}`}
                                                onSubmit={(event) => {
                                                    if (!window.confirm('Remove this cake from the catalog?')) event.preventDefault();
                                                }}>
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <input type="hidden" name="_method" value="DELETE" />
                                                <button type="submit" className="font-medium text-red-700 underline underline-offset-2">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                <Pagination {...pagination} />
            </div>
        </AdminLayout>
    );
}
