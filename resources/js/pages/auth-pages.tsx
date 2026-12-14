import { AuthLayout } from '@/components/auth-layout';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { AuthPageProps, ResetPasswordPageProps } from '@/types';

function FieldError({ messages }: { messages?: string[] }) {
    if (!messages?.length) return null;
    return <p className="mt-1.5 text-sm text-red-700">{messages[0]}</p>;
}

function AuthStatus({ status }: { status: string | null }) {
    if (!status) return null;
    return <div className="mb-5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800" role="status">{status}</div>;
}

function LoginForm({
    csrfToken,
    oldInput,
    errors,
    status,
    audience,
}: AuthPageProps & { audience: 'customer' | 'admin' }) {
    const isAdmin = audience === 'admin';
    const title = isAdmin ? 'Admin login' : 'Customer sign in';

    return (
        <AuthLayout title={title}>
            <div className="mb-7 text-center">
                <span className="mx-auto mb-4 grid size-12 place-items-center rounded-full bg-[#f2e7dc] font-serif text-xl font-semibold text-[#743f2b]">A</span>
                <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#9b684d]">
                    {isAdmin ? 'Administrator access' : 'Customer account'}
                </p>
                <h2 className="mt-2 font-serif text-3xl font-semibold text-stone-900">{title}</h2>
                <p className="mt-2 text-sm leading-6 text-stone-600">
                    {isAdmin ? 'Sign in to manage bakery bookings.' : 'Sign in to continue to your bakery account.'}
                </p>
            </div>
            <AuthStatus status={status} />
            <form method="post" action={isAdmin ? '/admin/login' : '/login'} className="space-y-5">
                <input type="hidden" name="_token" value={csrfToken} />
                <div>
                    <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-stone-700">Email address</label>
                    <Input id="email" name="email" type="email" required autoFocus autoComplete="email" placeholder="email@example.com"
                        defaultValue={String(oldInput.email ?? '')} aria-invalid={Boolean(errors.email?.length)} />
                    <FieldError messages={errors.email} />
                </div>
                <div>
                    <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-stone-700">Password</label>
                    <Input id="password" name="password" type="password" required autoComplete="current-password"
                        aria-invalid={Boolean(errors.password?.length)} />
                    <FieldError messages={errors.password} />
                </div>
                <div className="flex items-center justify-between gap-4">
                    <label className="flex items-center gap-2 text-sm text-stone-600">
                        <input type="checkbox" name="remember" value="1" defaultChecked={Boolean(oldInput.remember)}
                            className="size-4 rounded border-stone-300 text-[#743f2b] focus:ring-[#743f2b]" />
                        Remember me
                    </label>
                    <a href="/forgot-password" className="text-sm font-medium text-[#743f2b] underline underline-offset-2 hover:text-[#5e3020]">Forgot password?</a>
                </div>
                <Button type="submit" className="h-12 w-full">Sign in</Button>
            </form>
            <p className="mt-6 text-center text-sm text-stone-600">
                {isAdmin ? (
                    <>Customer? <a href="/login" className="font-semibold text-[#743f2b] underline underline-offset-2">Sign in here</a></>
                ) : (
                    <>New customer? <a href="/register" className="font-semibold text-[#743f2b] underline underline-offset-2">Create an account</a></>
                )}
            </p>
        </AuthLayout>
    );
}

export function LoginPage(props: AuthPageProps) {
    return <LoginForm {...props} audience="customer" />;
}

export function AdminLoginPage(props: AuthPageProps) {
    return <LoginForm {...props} audience="admin" />;
}

export function RegisterPage({ csrfToken, oldInput, errors, status }: AuthPageProps) {
    return (
        <AuthLayout title="Create customer account">
            <AuthStatus status={status} />
            <div className="mb-6">
                <p className="text-xs font-semibold uppercase tracking-[.15em] text-[#8a7663]">Customer account</p>
                <h2 className="mt-2 font-serif text-3xl font-normal text-[#30271f]">Create an account</h2>
                <p className="mt-2 text-sm text-[#74695f]">Sign up to access your bakery account.</p>
            </div>
            <form method="post" action="/register" className="space-y-5">
                <input type="hidden" name="_token" value={csrfToken} />
                <div>
                    <label htmlFor="name" className="mb-1.5 block text-sm font-medium text-stone-700">Name</label>
                    <Input id="name" name="name" type="text" required autoComplete="name"
                        defaultValue={String(oldInput.name ?? '')} aria-invalid={Boolean(errors.name?.length)} />
                    <FieldError messages={errors.name} />
                </div>
                <div>
                    <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-stone-700">Email address</label>
                    <Input id="email" name="email" type="email" required autoComplete="email"
                        placeholder="email@example.com" defaultValue={String(oldInput.email ?? '')}
                        aria-invalid={Boolean(errors.email?.length)} />
                    <FieldError messages={errors.email} />
                </div>
                <div>
                    <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-stone-700">Password</label>
                    <Input id="password" name="password" type="password" required autoComplete="new-password"
                        aria-invalid={Boolean(errors.password?.length)} />
                    <FieldError messages={errors.password} />
                </div>
                <div>
                    <label htmlFor="password_confirmation" className="mb-1.5 block text-sm font-medium text-stone-700">Confirm password</label>
                    <Input id="password_confirmation" name="password_confirmation" type="password" required autoComplete="new-password" />
                </div>
                <Button type="submit" className="h-12 w-full">Create customer account</Button>
            </form>
            <p className="mt-6 text-center text-sm text-stone-600">
                Already have an account? <a href="/login" className="font-semibold text-[#743f2b] underline underline-offset-2">Sign in</a>
            </p>
        </AuthLayout>
    );
}

export function ForgotPasswordPage({ csrfToken, oldInput, errors, status }: AuthPageProps) {
    return (
        <AuthLayout title="Reset your password">
            <AuthStatus status={status} />
            <div className="mb-6">
                <p className="text-xs font-semibold uppercase tracking-[.15em] text-[#8a7663]">Account access</p>
                <h2 className="mt-2 font-serif text-3xl font-normal text-[#30271f]">Reset your password</h2>
                <p className="mt-2 text-sm text-[#74695f]">Enter your email and we’ll send a reset link.</p>
            </div>
            <form method="post" action="/forgot-password" className="space-y-5">
                <input type="hidden" name="_token" value={csrfToken} />
                <div>
                    <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-stone-700">Email address</label>
                    <Input id="email" name="email" type="email" required autoFocus autoComplete="email"
                        placeholder="email@example.com" defaultValue={String(oldInput.email ?? '')}
                        aria-invalid={Boolean(errors.email?.length)} />
                    <FieldError messages={errors.email} />
                </div>
                <Button type="submit" className="h-12 w-full">Email password reset link</Button>
            </form>
            <p className="mt-6 text-center text-sm text-[#74695f]">
                <a href="/login" className="font-semibold text-[#604633] underline underline-offset-4">Return to login</a>
            </p>
        </AuthLayout>
    );
}

export function ResetPasswordPage({ csrfToken, oldInput, errors, status, resetToken, email }: ResetPasswordPageProps) {
    return (
        <AuthLayout title="Choose a new password">
            <AuthStatus status={status} />
            <div className="mb-6">
                <p className="text-xs font-semibold uppercase tracking-[.15em] text-[#8a7663]">Account access</p>
                <h2 className="mt-2 font-serif text-3xl font-normal text-[#30271f]">Choose a new password</h2>
                <p className="mt-2 text-sm text-[#74695f]">Enter and confirm your new password below.</p>
            </div>
            <form method="post" action="/reset-password" className="space-y-5">
                <input type="hidden" name="_token" value={csrfToken} />
                <input type="hidden" name="token" value={resetToken ?? ''} />
                <div>
                    <label htmlFor="email" className="mb-1.5 block text-sm font-medium text-stone-700">Email address</label>
                    <Input id="email" name="email" type="email" required autoComplete="email"
                        defaultValue={String(oldInput.email ?? email ?? '')} aria-invalid={Boolean(errors.email?.length)} />
                    <FieldError messages={errors.email} />
                </div>
                <div>
                    <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-stone-700">New password</label>
                    <Input id="password" name="password" type="password" required autoComplete="new-password"
                        aria-invalid={Boolean(errors.password?.length)} />
                    <FieldError messages={errors.password} />
                </div>
                <div>
                    <label htmlFor="password_confirmation" className="mb-1.5 block text-sm font-medium text-stone-700">Confirm new password</label>
                    <Input id="password_confirmation" name="password_confirmation" type="password" required autoComplete="new-password" />
                </div>
                <Button type="submit" className="h-12 w-full">Reset password</Button>
            </form>
        </AuthLayout>
    );
}
