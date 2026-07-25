import { AxiosInstance } from 'axios';

declare global {
    interface Window {
        axios: AxiosInstance;
    }

    var route: any;
}

declare module 'vue' {
    interface ComponentCustomProperties {
        route: any;
        $page: import('@inertiajs/core').Page;
    }
}

declare module '@vue/runtime-core' {
    interface ComponentCustomProperties {
        route: any;
        $page: import('@inertiajs/core').Page;
    }
}

declare module '@inertiajs/core' {
    interface PageProps {
        auth: {
            user:
            | {
                id: number;
                name: string;
                email: string;
                email_verified_at: string | null;
            }
            | null;
        };
    }
}

export { };