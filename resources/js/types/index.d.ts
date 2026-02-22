export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
    is_organizer?: boolean;
}

export interface Flash {
    success?: string;
    error?: string;
    status?: string;
    rsvp?: Record<string, unknown>;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
    flash?: Flash;
};
