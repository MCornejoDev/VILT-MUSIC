import type { SharedData } from './index';

declare global {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME?: string;
    }
}

declare module '@inertiajs/core' {
    interface InertiaConfig {
        sharedPageProps: SharedData;
    }
}
