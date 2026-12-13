export interface Cake {
    id: number;
    flavor: string;
    size: string;
    price: number;
    imageUrl: string;
    description: string;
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

export type OldInput = Record<string, string | number | null | undefined>;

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
