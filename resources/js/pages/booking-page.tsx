import { useEffect, useRef, useState, type FormEvent } from 'react';
import { ArrowRight, CakeSlice, CheckCircle2, LoaderCircle } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { formatCurrency } from '@/lib/format-currency';
import { cn } from '@/lib/utils';
import type { BookingPageProps } from '@/types';

function oldValue(oldInput: BookingPageProps['oldInput'], key: string, fallback = ''): string {
    const value = oldInput[key];
    return value === null || value === undefined ? fallback : String(value);
}

function FieldError({ errors, name }: { errors: BookingPageProps['errors']; name: string }) {
    const message = errors[name]?.[0];

    return message ? (
        <p id={`${name}-error`} className="mt-1.5 text-sm text-rose-700" role="alert">
            {message}
        </p>
    ) : null;
}

export function BookingPage({
    cakes,
    pickupSlots,
    selectedCakeId,
    oldInput,
    errors,
    success,
    csrfToken,
    auth,
}: BookingPageProps) {
    const initialDeposit = oldValue(oldInput, 'total_deposit');
    const depositWasEdited = useRef(initialDeposit !== '');
    const initialCakeId = Number(oldValue(oldInput, 'cake_product_id', String(selectedCakeId ?? '')));
    const [cakeId, setCakeId] = useState(
        cakes.some((cake) => cake.id === initialCakeId) ? initialCakeId : 0,
    );
    const [customerName, setCustomerName] = useState(oldValue(oldInput, 'customer_name'));
    const [contactPhone, setContactPhone] = useState(oldValue(oldInput, 'contact_phone'));
    const [quantity, setQuantity] = useState(oldValue(oldInput, 'quantity', '1'));
    const [customInscription, setCustomInscription] = useState(oldValue(oldInput, 'custom_inscription'));
    const [decoration, setDecoration] = useState(oldValue(oldInput, 'add_on_decorations'));
    const [addOnPrice, setAddOnPrice] = useState(oldValue(oldInput, 'add_on_price', '0'));
    const [specialInstructions, setSpecialInstructions] = useState(oldValue(oldInput, 'special_instructions'));
    const [pickupDateTime, setPickupDateTime] = useState(oldValue(oldInput, 'pickup_datetime'));
    const [deposit, setDeposit] = useState(initialDeposit);
    const [paymentMethod, setPaymentMethod] = useState(oldValue(oldInput, 'payment_method', 'Cash'));
    const [paymentReference, setPaymentReference] = useState(oldValue(oldInput, 'payment_reference'));
    const [isSubmitting, setIsSubmitting] = useState(false);

    const selectedCake = cakes.find((cake) => cake.id === cakeId);
    const orderQuantity = Math.min(Math.max(Math.trunc(Number(quantity) || 1), 1), 20);
    const addOnPerCake = Number(addOnPrice);
    const safeAddOnPerCake = Number.isFinite(addOnPerCake) ? Math.max(addOnPerCake, 0) : 0;
    const baseTotal = (selectedCake?.price ?? 0) * orderQuantity;
    const addOnTotal = safeAddOnPerCake * orderQuantity;
    const total = Math.round((baseTotal + addOnTotal) * 100) / 100;
    const minimumDeposit = Math.ceil(Math.round(total * 100) / 2) / 100;
    const depositAmount = Math.max(Number(deposit) || 0, 0);
    const balanceDue = Math.max(total - depositAmount, 0);
    const allErrors = Object.values(errors).flat();

    useEffect(() => {
        if (!depositWasEdited.current && total > 0) {
            setDeposit(minimumDeposit.toFixed(2));
        }
    }, [minimumDeposit, total]);

    function normalizeQuantity() {
        if (quantity === '') {
            return;
        }

        const value = Number(quantity);

        if (!Number.isFinite(value)) {
            setQuantity('1');
            return;
        }

        setQuantity(String(Math.min(Math.max(Math.trunc(value), 1), 20)));
    }

    function handleSubmit(event: FormEvent<HTMLFormElement>) {
        if (!event.currentTarget.checkValidity()) {
            return;
        }

        setIsSubmitting(true);
    }

    const depositMessage = !selectedCake
        ? 'Select a cake to calculate your order.'
        : depositAmount < minimumDeposit
          ? 'Your deposit must be at least 50% of the total price.'
          : depositAmount > total
            ? 'Your deposit cannot exceed the total price.'
            : 'Your deposit meets the minimum requirement.';

    const depositMessageStyle = !selectedCake
        ? 'bg-stone-100 text-stone-600'
        : depositAmount < minimumDeposit
          ? 'bg-amber-50 text-amber-800'
          : depositAmount > total
            ? 'bg-rose-50 text-rose-700'
            : 'bg-emerald-50 text-emerald-800';

    return (
        <div className="min-h-screen bg-[#fbf8f3] text-stone-900 md:flex">
            <aside className="border-b border-stone-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
                <div className="flex items-center justify-between px-5 py-4 md:block md:px-6 md:py-6">
                    <a href="/" className="flex items-center gap-3 font-serif text-lg font-semibold">
                        <span className="grid size-9 place-items-center rounded-full bg-[#743f2b] text-white">
                            <CakeSlice aria-hidden="true" size={18} />
                        </span>
                        Artisan Bakery
                    </a>
                    <p className="mt-2 hidden text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-400 md:block">
                        Booking system
                    </p>
                </div>

                <nav aria-label="Booking navigation" className="flex gap-2 overflow-x-auto px-3 pb-3 md:flex-col md:px-3 md:py-4">
                    <a href="/" className="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-stone-50 hover:text-stone-900">
                        Home
                    </a>
                    <a href="#booking-form" aria-current="page" className="whitespace-nowrap rounded-lg bg-[#efe3d5] px-3 py-2 text-sm font-semibold text-[#5e3020]">
                        New booking
                    </a>
                    <a href="#pickup-time" className="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-stone-600 transition hover:bg-stone-50 hover:text-stone-900">
                        Pickup times
                    </a>
                </nav>

                <div className="hidden border-t border-stone-200 px-6 py-4 md:mt-auto md:block">
                    {auth.isAdmin && (
                        <a href="/dashboard" className="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Admin bookings
                        </a>
                    )}
                    {auth.loggedIn ? (
                        <form method="POST" action="/logout" className={cn(auth.isAdmin && 'mt-4')}>
                            <input type="hidden" name="_token" value={csrfToken} />
                            <button type="submit" className="text-sm font-medium text-stone-600 hover:text-stone-900">
                                Log out
                            </button>
                        </form>
                    ) : (
                        <a href="/login" className="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Admin login
                        </a>
                    )}
                </div>
            </aside>

            <div className="min-w-0 flex-1 md:ml-64">
                <main id="booking-form" className="mx-auto max-w-6xl px-4 py-7 md:px-8 md:py-10">
                    <section className="relative overflow-hidden rounded-[1.75rem] bg-[#743f2b] px-6 py-8 text-white md:px-9 md:py-10">
                        <div className="pointer-events-none absolute -right-10 -top-14 size-48 rounded-full border-[24px] border-white/10" />
                        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#e8cabb]">
                            Handcrafted cakes made to order
                        </p>
                        <h1 className="mt-3 max-w-2xl font-serif text-3xl font-medium tracking-tight md:text-4xl">
                            Make every celebration sweeter
                        </h1>
                        <p className="mt-3 max-w-xl text-sm leading-6 text-white/75">
                            Choose a cake, personalize the details, and reserve an available pickup time.
                        </p>
                        <a href="#cake-gallery-title" className="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-white underline decoration-white/40 underline-offset-4 hover:decoration-white">
                            Explore cakes <ArrowRight aria-hidden="true" size={15} />
                        </a>
                    </section>

                    {success && (
                        <div className="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                            <CheckCircle2 aria-hidden="true" className="mt-0.5 shrink-0" size={18} />
                            <p>{success}</p>
                        </div>
                    )}

                    {allErrors.length > 0 && (
                        <div className="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                            <p className="font-semibold">Please check the following:</p>
                            <ul className="mt-2 list-inside list-disc space-y-1">
                                {allErrors.map((error, index) => <li key={`${error}-${index}`}>{error}</li>)}
                            </ul>
                        </div>
                    )}

                    <section aria-labelledby="cake-gallery-title" className="mb-8 mt-8">
                        <div className="mb-4">
                            <h2 id="cake-gallery-title" className="font-serif text-2xl font-semibold text-stone-900">
                                Choose your cake
                            </h2>
                            <p className="mt-1 text-sm text-stone-600">Select a cake to add it to your booking.</p>
                        </div>
                        <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                            {cakes.map((cake) => {
                                const isSelected = cake.id === cakeId;

                                return (
                                    <button
                                        key={cake.id}
                                        type="button"
                                        aria-pressed={isSelected}
                                        onClick={() => {
                                            setCakeId(cake.id);
                                            document.getElementById('cake-select')?.scrollIntoView({
                                                behavior: 'smooth',
                                                block: 'center',
                                            });
                                        }}
                                        className={cn(
                                            'group overflow-hidden rounded-xl border bg-white text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#743f2b] focus-visible:ring-offset-2',
                                            isSelected ? 'border-[#743f2b] ring-2 ring-[#743f2b]/20' : 'border-stone-200 hover:border-stone-400',
                                        )}
                                    >
                                        <img
                                            src={cake.imageUrl}
                                            alt=""
                                            loading="lazy"
                                            decoding="async"
                                            className="aspect-[3/2] w-full object-cover"
                                        />
                                        <span className="block p-3">
                                            <span className="block text-sm font-semibold text-stone-900">{cake.flavor}</span>
                                            <span className="mt-1 block text-xs text-stone-600">
                                                {cake.size} · {formatCurrency(cake.price)}
                                            </span>
                                        </span>
                                    </button>
                                );
                            })}
                        </div>
                        {cakes.length === 0 && (
                            <p className="mt-3 rounded-xl border border-dashed border-stone-300 bg-white p-4 text-sm text-stone-600">
                                Our cake catalog is being prepared. Please check back soon.
                            </p>
                        )}
                    </section>

                    <div className="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">
                        <Card className="lg:col-span-2">
                            <CardHeader>
                                <CardTitle>Your booking details</CardTitle>
                                <p className="text-sm text-stone-500">Fields marked required must be completed.</p>
                            </CardHeader>
                            <CardContent className="pt-0">
                                <form action="/order" method="POST" onSubmit={handleSubmit} className="space-y-6">
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <section className="space-y-4">
                                        <h3 className="text-base font-semibold text-stone-900">Your details</h3>
                                        <div className="grid gap-4 sm:grid-cols-2">
                                            <div className="space-y-2">
                                                <Label htmlFor="customer-name">Customer name</Label>
                                                <Input
                                                    id="customer-name"
                                                    name="customer_name"
                                                    value={customerName}
                                                    onChange={(event) => setCustomerName(event.target.value)}
                                                    maxLength={255}
                                                    required
                                                    placeholder="Enter your name"
                                                    autoComplete="name"
                                                    aria-invalid={Boolean(errors.customer_name?.length)}
                                                />
                                                <FieldError errors={errors} name="customer_name" />
                                            </div>
                                            <div className="space-y-2">
                                                <Label htmlFor="contact-phone">Contact number</Label>
                                                <Input
                                                    id="contact-phone"
                                                    name="contact_phone"
                                                    type="tel"
                                                    value={contactPhone}
                                                    onChange={(event) => setContactPhone(event.target.value)}
                                                    placeholder="09XXXXXXXXX"
                                                    inputMode="numeric"
                                                    pattern="09[0-9]{9}"
                                                    minLength={11}
                                                    maxLength={11}
                                                    title="Enter an 11-digit number starting with 09."
                                                    required
                                                    autoComplete="tel"
                                                    aria-invalid={Boolean(errors.contact_phone?.length)}
                                                />
                                                <FieldError errors={errors} name="contact_phone" />
                                            </div>
                                        </div>
                                    </section>

                                    <section className="space-y-4 border-t border-stone-200 pt-6">
                                        <h3 className="text-base font-semibold text-stone-900">Cake</h3>
                                        <div className="space-y-2">
                                            <Label htmlFor="cake-select">Cake and size</Label>
                                            <select
                                                id="cake-select"
                                                name="cake_product_id"
                                                value={cakeId ? String(cakeId) : ''}
                                                onChange={(event) => setCakeId(Number(event.target.value) || 0)}
                                                required
                                                className="flex h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm outline-none focus-visible:border-[#9b684d] focus-visible:ring-2 focus-visible:ring-[#9b684d]/20"
                                                aria-invalid={Boolean(errors.cake_product_id?.length)}
                                            >
                                                <option value="">Choose a cake</option>
                                                {cakes.map((cake) => (
                                                    <option key={cake.id} value={cake.id}>
                                                        {cake.flavor} - {cake.size} ({formatCurrency(cake.price)})
                                                    </option>
                                                ))}
                                            </select>
                                            <FieldError errors={errors} name="cake_product_id" />
                                        </div>

                                        <div className="space-y-2">
                                            <Label htmlFor="quantity">Quantity</Label>
                                            <Input
                                                id="quantity"
                                                name="quantity"
                                                type="number"
                                                value={quantity}
                                                onChange={(event) => setQuantity(event.target.value)}
                                                onBlur={normalizeQuantity}
                                                min={1}
                                                max={20}
                                                step={1}
                                                inputMode="numeric"
                                                required
                                                aria-invalid={Boolean(errors.quantity?.length)}
                                            />
                                            <p className="text-xs text-stone-500">Enter a whole number from 1 to 20.</p>
                                            <FieldError errors={errors} name="quantity" />
                                        </div>

                                        <div className="space-y-2">
                                            <Label htmlFor="custom-inscription">Custom inscription <span className="font-normal text-stone-500">(optional)</span></Label>
                                            <Input
                                                id="custom-inscription"
                                                name="custom_inscription"
                                                value={customInscription}
                                                onChange={(event) => setCustomInscription(event.target.value)}
                                                maxLength={100}
                                                placeholder="Example: Happy Birthday!"
                                                aria-invalid={Boolean(errors.custom_inscription?.length)}
                                            />
                                            <FieldError errors={errors} name="custom_inscription" />
                                        </div>

                                        <div className="grid gap-4 sm:grid-cols-2">
                                            <div className="space-y-2">
                                                <Label htmlFor="decorations">Decorations</Label>
                                                <select
                                                    id="decorations"
                                                    name="add_on_decorations"
                                                    value={decoration}
                                                    onChange={(event) => setDecoration(event.target.value)}
                                                    className="flex h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm outline-none focus-visible:border-[#9b684d] focus-visible:ring-2 focus-visible:ring-[#9b684d]/20"
                                                    aria-invalid={Boolean(errors.add_on_decorations?.length)}
                                                >
                                                    <option value="">No decorations</option>
                                                    <option value="Flowers">Flowers</option>
                                                    <option value="Chocolate Drip">Chocolate Drip</option>
                                                    <option value="Fondant Design">Fondant Design</option>
                                                    <option value="Birthday Topper">Birthday Topper</option>
                                                </select>
                                                <FieldError errors={errors} name="add_on_decorations" />
                                            </div>
                                            <div className="space-y-2">
                                                <Label htmlFor="addon">Add-on price per cake (₱)</Label>
                                                <Input
                                                    id="addon"
                                                    name="add_on_price"
                                                    type="number"
                                                    value={addOnPrice}
                                                    onChange={(event) => setAddOnPrice(event.target.value)}
                                                    min={0}
                                                    max={1000000}
                                                    step="0.01"
                                                    required
                                                    aria-invalid={Boolean(errors.add_on_price?.length)}
                                                />
                                                <FieldError errors={errors} name="add_on_price" />
                                            </div>
                                        </div>

                                        <div className="space-y-2">
                                            <Label htmlFor="special-instructions">Special instructions <span className="font-normal text-stone-500">(optional)</span></Label>
                                            <Textarea
                                                id="special-instructions"
                                                name="special_instructions"
                                                value={specialInstructions}
                                                onChange={(event) => setSpecialInstructions(event.target.value)}
                                                rows={3}
                                                maxLength={2000}
                                                placeholder="Share any additional details for your order"
                                                aria-invalid={Boolean(errors.special_instructions?.length)}
                                            />
                                            <FieldError errors={errors} name="special_instructions" />
                                        </div>
                                    </section>

                                    <section id="pickup-time" className="scroll-mt-24 space-y-4 border-t border-stone-200 pt-6">
                                        <h3 className="text-base font-semibold text-stone-900">Pickup</h3>
                                        <div className="space-y-2">
                                            <Label htmlFor="pickup-datetime">Available pickup date and time</Label>
                                            <select
                                                id="pickup-datetime"
                                                name="pickup_datetime"
                                                value={pickupDateTime}
                                                onChange={(event) => setPickupDateTime(event.target.value)}
                                                required
                                                disabled={pickupSlots.length === 0}
                                                className="flex h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm outline-none focus-visible:border-[#9b684d] focus-visible:ring-2 focus-visible:ring-[#9b684d]/20 disabled:cursor-not-allowed disabled:bg-stone-100"
                                                aria-invalid={Boolean(errors.pickup_datetime?.length)}
                                            >
                                                <option value="">
                                                    {pickupSlots.length ? 'Choose an available pickup time' : 'No pickup times available'}
                                                </option>
                                                {pickupSlots.map((slot) => (
                                                    <option key={slot.value} value={slot.value}>{slot.label}</option>
                                                ))}
                                            </select>
                                            <p className="text-xs text-stone-500">
                                                Available hourly from 9:00 AM to 4:00 PM, Monday to Saturday.
                                            </p>
                                            {pickupSlots.length === 0 && (
                                                <p className="text-sm text-stone-600">No pickup times are currently available.</p>
                                            )}
                                            <FieldError errors={errors} name="pickup_datetime" />
                                        </div>
                                    </section>

                                    <section className="space-y-4 border-t border-stone-200 pt-6">
                                        <h3 className="text-base font-semibold text-stone-900">Deposit and payment</h3>
                                        <div className="space-y-2">
                                            <Label htmlFor="deposit">Requested deposit amount (₱)</Label>
                                            <Input
                                                id="deposit"
                                                name="total_deposit"
                                                type="number"
                                                value={deposit}
                                                onChange={(event) => {
                                                    depositWasEdited.current = true;
                                                    setDeposit(event.target.value);
                                                }}
                                                min={minimumDeposit.toFixed(2)}
                                                max={total.toFixed(2)}
                                                step="0.01"
                                                required
                                                aria-invalid={Boolean(errors.total_deposit?.length)}
                                            />
                                            <p className="text-xs text-stone-500">
                                                Minimum 50% of the total; you may pay more, up to the full amount.
                                            </p>
                                            <FieldError errors={errors} name="total_deposit" />
                                        </div>

                                        <div className="grid gap-4 sm:grid-cols-2">
                                            <div className="space-y-2">
                                                <Label htmlFor="payment-method">Intended payment method</Label>
                                                <select
                                                    id="payment-method"
                                                    name="payment_method"
                                                    value={paymentMethod}
                                                    onChange={(event) => setPaymentMethod(event.target.value)}
                                                    required
                                                    className="flex h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm outline-none focus-visible:border-[#9b684d] focus-visible:ring-2 focus-visible:ring-[#9b684d]/20"
                                                    aria-invalid={Boolean(errors.payment_method?.length)}
                                                >
                                                    <option value="Cash">Cash</option>
                                                    <option value="GCash">GCash</option>
                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                </select>
                                                <FieldError errors={errors} name="payment_method" />
                                            </div>
                                            <div className="space-y-2">
                                                <Label htmlFor="payment-reference">Payment reference <span className="font-normal text-stone-500">(optional)</span></Label>
                                                <Input
                                                    id="payment-reference"
                                                    name="payment_reference"
                                                    value={paymentReference}
                                                    onChange={(event) => setPaymentReference(event.target.value)}
                                                    maxLength={100}
                                                    autoComplete="off"
                                                    pattern="[A-Za-z0-9][A-Za-z0-9 ._/-]*"
                                                    aria-invalid={Boolean(errors.payment_reference?.length)}
                                                />
                                                <FieldError errors={errors} name="payment_reference" />
                                            </div>
                                        </div>
                                        <p className="text-xs leading-5 text-stone-500">
                                            No payment is processed on this website; staff will verify any transfer manually.
                                        </p>
                                    </section>

                                    <Button type="submit" size="lg" className="w-full" disabled={isSubmitting || !pickupSlots.length}>
                                        {isSubmitting ? (
                                            <>
                                                <LoaderCircle aria-hidden="true" size={17} className="animate-spin" />
                                                Sending booking…
                                            </>
                                        ) : (
                                            <>
                                                Place booking
                                                <ArrowRight aria-hidden="true" size={17} />
                                            </>
                                        )}
                                    </Button>
                                </form>
                            </CardContent>
                        </Card>

                        <Card className="h-fit lg:sticky lg:top-6">
                            <CardHeader>
                                <Badge className="w-fit">Order estimate</Badge>
                                <CardTitle className="pt-2">Summary</CardTitle>
                            </CardHeader>
                            <CardContent className="pt-0">
                                <dl className="space-y-3 rounded-xl bg-[#fbf8f3] p-4 text-sm" aria-live="polite">
                                    <div className="flex justify-between gap-3">
                                        <dt className="text-stone-500">Cake</dt>
                                        <dd className="text-right font-medium">{selectedCake?.flavor ?? 'Choose a cake'}</dd>
                                    </div>
                                    <SummaryRow label="Quantity" value={String(orderQuantity)} />
                                    <SummaryRow label="Base price" value={formatCurrency(baseTotal)} />
                                    <SummaryRow label="Add-on price" value={formatCurrency(addOnTotal)} />
                                    <div className="flex justify-between gap-3 border-t border-stone-200 pt-3 font-bold text-stone-900">
                                        <dt>Total price</dt>
                                        <dd>{formatCurrency(total)}</dd>
                                    </div>
                                    <SummaryRow label="Minimum 50% deposit" value={formatCurrency(minimumDeposit)} />
                                    <SummaryRow label="Your deposit" value={formatCurrency(depositAmount)} />
                                    <div className="rounded-lg bg-white p-3">
                                        <dt className="text-sm font-medium text-stone-600">Balance due</dt>
                                        <dd className="mt-1 font-serif text-3xl font-semibold tracking-tight text-stone-900">
                                            {formatCurrency(balanceDue)}
                                        </dd>
                                    </div>
                                </dl>
                                <p className={cn('mt-4 rounded-lg p-3 text-sm', depositMessageStyle)} role="status">
                                    {depositMessage}
                                </p>
                            </CardContent>
                        </Card>
                    </div>
                </main>
            </div>
        </div>
    );
}

function SummaryRow({ label, value }: { label: string; value: string }) {
    return (
        <div className="flex justify-between gap-3">
            <dt className="text-stone-500">{label}</dt>
            <dd className="text-right font-medium text-stone-900">{value}</dd>
        </div>
    );
}
