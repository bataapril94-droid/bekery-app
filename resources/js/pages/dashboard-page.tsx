import { AdminLayout } from '@/components/admin-layout';
import { PageAlerts } from '@/components/page-alerts';
import { Pagination } from '@/components/pagination';
import { formatCurrency } from '@/lib/format-currency';
import type { DashboardBooking, DashboardPageProps } from '@/types';

const orderStatuses = [
    ['pending', 'Pending'],
    ['confirmed', 'Confirmed'],
    ['in_progress', 'Preparing'],
    ['ready_for_pickup', 'Ready for Pickup'],
    ['completed', 'Completed'],
    ['cancelled', 'Cancelled'],
] as const;

function statusLabel(status: string) {
    return status === 'in_progress'
        ? 'Preparing'
        : status.replaceAll('_', ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
}

function statusClass(status: string) {
    switch (status) {
        case 'ready_for_pickup':
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'confirmed':
        case 'in_progress':
            return 'bg-stone-200 text-stone-800';
        case 'cancelled':
            return 'bg-stone-100 text-stone-500';
        default:
            return 'bg-stone-100 text-stone-600';
    }
}

function BookingRow({ booking, csrfToken }: { booking: DashboardBooking; csrfToken: string }) {
    const canUpdate = !['completed', 'cancelled'].includes(booking.status);

    return (
        <tr className="border-b border-gray-100 text-sm text-gray-600 last:border-none">
            <td className="py-4 font-semibold text-gray-800">{booking.customerName}</td>
            <td className="py-4 font-semibold text-gray-800">
                {booking.cake} - {booking.size}
                <span className="block text-xs font-normal text-gray-500">Quantity: {booking.quantity}</span>
                {booking.customization.inscription && <span className="mt-1 block text-xs font-normal text-gray-500">Inscription: {booking.customization.inscription}</span>}
                {booking.customization.notes && <span className="mt-1 block max-w-xs whitespace-normal text-xs font-normal text-gray-500">Notes: {booking.customization.notes}</span>}
            </td>
            <td className="py-4">{booking.phone}</td>
            <td className="py-4">{booking.pickupAt}</td>
            <td className="py-4 text-xs">
                {booking.payment ? (
                    <>
                        <span className="block">Deposit: {formatCurrency(booking.payment.deposit)}</span>
                        <span className="block text-gray-500">Balance: {formatCurrency(booking.payment.balanceDue)}</span>
                        <span className="mt-1 block text-gray-500">{booking.payment.method} · {statusLabel(booking.payment.status)}</span>
                        {booking.payment.reference && <span className="block text-gray-500">Ref: {booking.payment.reference}</span>}
                        {booking.payment.status === 'pending' && (
                            <form method="post" action={`/payments/${booking.payment.id}/verify`} className="mt-2"
                                onSubmit={(event) => {
                                    if (!window.confirm('Have you confirmed receipt of this payment?')) event.preventDefault();
                                }}>
                                <input type="hidden" name="_token" value={csrfToken} />
                                <input type="hidden" name="_method" value="PATCH" />
                                <button type="submit" className="font-semibold text-gray-700 underline underline-offset-2">Verify manually</button>
                            </form>
                        )}
                    </>
                ) : <span className="text-gray-500">No payment record</span>}
            </td>
            <td className="py-4"><span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${statusClass(booking.status)}`}>{statusLabel(booking.status)}</span></td>
            <td className="py-4 text-right">
                {canUpdate ? (
                    <form method="post" action={`/bookings/${booking.id}/status`} className="flex items-center justify-end gap-2">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PATCH" />
                        <select name="order_status" defaultValue={booking.status}
                            aria-label={`Update status for ${booking.customerName}`}
                            className="max-w-36 rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs">
                            {orderStatuses.map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                        </select>
                        <button type="submit" className="text-xs font-semibold text-gray-700 underline underline-offset-2 hover:text-gray-900">Save</button>
                    </form>
                ) : <span className="text-gray-400">—</span>}
            </td>
        </tr>
    );
}

export function DashboardPage({
    adminName, csrfToken, bookings, pagination, upcomingPickups, totalOrders,
    pendingOrders, confirmedOrders, completedOrders, success, errors,
}: DashboardPageProps) {
    const metrics = [
        ['Total orders', totalOrders],
        ['Pending', pendingOrders],
        ['Confirmed', confirmedOrders],
        ['Completed', completedOrders],
    ] as const;

    return (
        <AdminLayout adminName={adminName} activePage="bookings" csrfToken={csrfToken}>
            <div className="mx-auto max-w-7xl">
                <header className="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-5">
                    <h1 className="text-2xl font-bold text-gray-900">Bookings</h1>
                    <a href="/book" className="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">Open booking page</a>
                </header>
                <PageAlerts success={success} errors={errors} />
                <section aria-label="Order totals" className="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {metrics.map(([label, value]) => (
                        <div key={label} className="rounded-xl border border-gray-200 bg-white p-5">
                            <p className="text-sm font-medium text-gray-500">{label}</p>
                            <p className="mt-2 text-3xl font-semibold tracking-tight text-gray-900">{value}</p>
                        </div>
                    ))}
                </section>
                <section className="rounded-xl border border-gray-200 bg-white p-6">
                    <div className="mb-6"><h2 className="text-xl font-bold text-gray-900">All bookings</h2></div>
                    <div className="overflow-x-auto">
                        <table className="min-w-full text-left">
                            <thead>
                                <tr className="border-b border-gray-200 text-xs uppercase tracking-wider text-gray-400">
                                    <th className="pb-3 font-semibold">Customer</th>
                                    <th className="pb-3 font-semibold">Order</th>
                                    <th className="pb-3 font-semibold">Contact</th>
                                    <th className="pb-3 font-semibold">Pickup</th>
                                    <th className="pb-3 font-semibold">Payment</th>
                                    <th className="pb-3 font-semibold">Status</th>
                                    <th className="pb-3 text-right font-semibold">Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                {bookings.length > 0
                                    ? bookings.map((booking) => <BookingRow key={booking.id} booking={booking} csrfToken={csrfToken} />)
                                    : <tr><td colSpan={7} className="py-8 text-center text-sm text-gray-500">No bookings have been placed yet.</td></tr>}
                            </tbody>
                        </table>
                    </div>
                    <Pagination {...pagination} />
                </section>
                <section className="mt-6 rounded-xl border border-gray-200 bg-white p-6">
                    <p className="text-xs font-semibold uppercase tracking-widest text-gray-400">Schedule</p>
                    <h2 className="mt-2 text-xl font-bold text-gray-900">Upcoming Pickups</h2>
                    <div className="mt-6 space-y-4">
                        {upcomingPickups.length > 0 ? upcomingPickups.map((pickup, index) => (
                            <div key={`${pickup.date}-${pickup.time}-${index}`} className="flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div>
                                    <p className="font-semibold text-gray-800">{pickup.customer}</p>
                                    <p className="text-sm text-gray-500">{pickup.cake} · {pickup.date}</p>
                                </div>
                                <div className="text-right">
                                    <p className="font-semibold text-gray-800">{pickup.time}</p>
                                    <span className="text-xs text-gray-500">{pickup.type}</span>
                                </div>
                            </div>
                        )) : <p className="text-sm text-gray-500">No upcoming pickups are scheduled.</p>}
                    </div>
                </section>
            </div>
        </AdminLayout>
    );
}
