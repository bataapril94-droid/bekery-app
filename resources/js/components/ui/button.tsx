import type { ButtonHTMLAttributes } from 'react';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

const buttonVariants = cva(
    'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#743f2b]/40 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
    {
        variants: {
            variant: {
                default: 'bg-[#743f2b] text-white shadow-sm hover:bg-[#5e3020]',
                secondary: 'bg-[#efe3d5] text-[#5e3020] hover:bg-[#e6d5c2]',
                outline: 'border border-stone-300 bg-white text-stone-800 hover:bg-stone-50',
                ghost: 'text-stone-700 hover:bg-stone-100 hover:text-stone-950',
            },
            size: {
                default: 'h-10 px-4 py-2',
                sm: 'h-9 px-3',
                lg: 'h-12 px-6',
                icon: 'h-10 w-10',
            },
        },
        defaultVariants: {
            variant: 'default',
            size: 'default',
        },
    },
);

export interface ButtonProps
    extends ButtonHTMLAttributes<HTMLButtonElement>,
        VariantProps<typeof buttonVariants> {}

export function Button({ className, size, variant, ...props }: ButtonProps) {
    return (
        <button
            className={cn(buttonVariants({ className, size, variant }))}
            {...props}
        />
    );
}

export { buttonVariants };
