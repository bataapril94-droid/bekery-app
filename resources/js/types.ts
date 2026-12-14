export interface Cake {
    id: number;
    flavor: string;
    size: string;
    price: number;
    imageUrl: string;
    description: string;
    bookingsCount?: number;
}

export interface AuthData {
    loggedIn: boolean;
    isAdmin: boolean;
}

export interface PickupSlot {
    value: string;
    label: string;
}

export interface HomePageProps {
    cakes: Cake[];
}

export interface CakePageProps {
    cake: Cake;
}

export type OldInput = Record<string, string | number | boolean | null | undefined>;

export interface FormPageProps {
    csrfToken: string;
    oldInput: OldInput;
    errors: Record<string, string[]>;
    status: string | null;
}

export type AuthPageProps = FormPageProps;

export interface ResetPasswordPageProps extends FormPageProps {
    resetToken: string | null;
    email: string | null;
}

export interface BookingPageProps {
    cakes: Cake[];
    pickupSlots: PickupSlot[];
    selectedCakeId: number | null;
    oldInput: OldInput;
    errors: Record<string, string[]>;
    success: string | null;
    csrfToken: string;
    auth: AuthData;
}

export interface PaginationData {
    currentPage: number;
    lastPage: number;
    perPage: number;
    total: number;
}

export interface AdminPageProps {
    adminName: string;
    csrfToken: string;
}

export interface AdminCakeListPageProps extends AdminPageProps {
    cakes: Cake[];
    pagination: PaginationData;
    success: string | null;
    errors: Record<string, string[]>;
}

export interface AdminCakeFormPageProps extends AdminPageProps {
    cake: Cake | null;
    editing: boolean;
    oldInput: OldInput;
    errors: Record<string, string[]>;
}

export interface DashboardBooking {
    id: number;
    customerName: string;
    phone: string;
    cake: string;
    size: string;
    quantity: number;
    pickupAt: string;
    status: string;
    customization: {
        inscription: string | null;
        notes: string | null;
    };
    payment: {
        id: number;
        deposit: number;
        balanceDue: number;
        method: string;
        status: string;
        reference: string | null;
    } | null;
}

export interface UpcomingPickup {
    date: string;
    time: string;
    customer: string;
    cake: string;
    type: string;
}

export interface DashboardPageProps extends AdminPageProps {
    bookings: DashboardBooking[];
    pagination: PaginationData;
    upcomingPickups: UpcomingPickup[];
    totalOrders: number;
    pendingOrders: number;
    confirmedOrders: number;
    completedOrders: number;
    success: string | null;
    errors: Record<string, string[]>;
}
