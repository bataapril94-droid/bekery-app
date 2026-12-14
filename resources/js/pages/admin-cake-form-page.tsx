import { AdminLayout } from '@/components/admin-layout';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { AdminCakeFormPageProps } from '@/types';

export function AdminCakeFormPage({ adminName, csrfToken, cake, editing, oldInput, errors }: AdminCakeFormPageProps) {
    const fieldValue = (name: 'cake_flavor' | 'cake_size' | 'base_price', fallback: string | number) =>
        String(oldInput[name] ?? fallback);
    const title = editing ? 'Edit cake' : 'Add a cake';

    return (
        <AdminLayout adminName={adminName} activePage="cakes" csrfToken={csrfToken}>
            <main className="mx-auto max-w-xl">
                <a href="/admin/cakes" className="text-sm font-medium text-stone-600 hover:text-stone-900">← Back to cake catalog</a>
                <section className="mt-5 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                    <p className="text-xs font-semibold uppercase tracking-widest text-stone-400">Cake catalog</p>
                    <h1 className="mt-2 text-2xl font-bold text-stone-900">{title}</h1>
                    <p className="mt-2 text-sm text-stone-600">Enter the cake details and price shown to customers.</p>

                    {Object.values(errors).flat().length > 0 && (
                        <div className="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                            {Object.values(errors).flat().map((error, index) => <p key={`${index}-${error}`}>{error}</p>)}
                        </div>
                    )}

                    <form method="post" action={editing && cake ? `/admin/cakes/${cake.id}` : '/admin/cakes'} className="mt-6 space-y-5">
                        <input type="hidden" name="_token" value={csrfToken} />
                        {editing && <input type="hidden" name="_method" value="PUT" />}
                        <div>
                            <label htmlFor="cake_flavor" className="mb-1.5 block text-sm font-medium text-stone-700">Cake name / flavor</label>
                            <Input id="cake_flavor" name="cake_flavor" required maxLength={255}
                                defaultValue={fieldValue('cake_flavor', cake?.flavor ?? '')}
                                aria-invalid={Boolean(errors.cake_flavor?.length)} />
                            {errors.cake_flavor?.[0] && <p className="mt-1 text-sm text-red-700">{errors.cake_flavor[0]}</p>}
                        </div>
                        <div>
                            <label htmlFor="cake_size" className="mb-1.5 block text-sm font-medium text-stone-700">Size</label>
                            <Input id="cake_size" name="cake_size" required maxLength={255} placeholder="8 inches"
                                defaultValue={fieldValue('cake_size', cake?.size ?? '')}
                                aria-invalid={Boolean(errors.cake_size?.length)} />
                            {errors.cake_size?.[0] && <p className="mt-1 text-sm text-red-700">{errors.cake_size[0]}</p>}
                        </div>
                        <div>
                            <label htmlFor="base_price" className="mb-1.5 block text-sm font-medium text-stone-700">Base price (₱)</label>
                            <Input id="base_price" name="base_price" type="number" min="0.01" max="99999999.99" step="0.01" required
                                defaultValue={fieldValue('base_price', cake?.price ?? '')}
                                aria-invalid={Boolean(errors.base_price?.length)} />
                            {errors.base_price?.[0] && <p className="mt-1 text-sm text-red-700">{errors.base_price[0]}</p>}
                        </div>
                        <Button type="submit" className="h-12 w-full">{editing ? 'Save changes' : 'Add cake to catalog'}</Button>
                    </form>
                </section>
            </main>
        </AdminLayout>
    );
}
