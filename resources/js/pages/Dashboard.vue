<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Disc3, LibraryBig, Mic2 } from '@lucide/vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const breadcrumbs = [{ title: 'Dashboard', href: '/dashboard' }];

defineProps<{
    albumCount: number;
    categoryCount: number;
    artistCount: number;
    recentAlbums: { id: number; title: string; artist: string }[];
}>();
</script>

<template>
    <Head title="Dashboard" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-4 md:p-6">
            <div class="grid gap-4 md:grid-cols-3">
                <Link
                    v-for="item in [
                        { label: t('album.title'), count: albumCount, icon: Disc3, href: '/albums' },
                        { label: t('dashboard.artists'), count: artistCount, icon: Mic2, href: '/albums' },
                        { label: t('category.title'), count: categoryCount, icon: LibraryBig, href: '/categories' },
                    ]"
                    :key="item.label"
                    :href="item.href"
                    class="rounded-xl border bg-card p-5 transition-colors hover:bg-accent"
                >
                    <div class="flex items-center justify-between text-sm text-muted-foreground">
                        {{ item.label }}
                        <component :is="item.icon" class="size-5" />
                    </div>
                    <p class="mt-3 text-3xl font-semibold tabular-nums">{{ item.count }}</p>
                </Link>
            </div>
            <section class="rounded-xl border bg-card p-5">
                <h1 class="mb-3 text-lg font-semibold">{{ t('dashboard.recent') }}</h1>
                <ul v-if="recentAlbums.length" class="divide-y">
                    <li v-for="album in recentAlbums" :key="album.id" class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                        <span class="truncate font-medium">{{ album.title }}</span>
                        <span class="truncate text-muted-foreground">{{ album.artist }}</span>
                    </li>
                </ul>
                <p v-else class="text-muted-foreground">{{ t('dashboard.empty') }}</p>
            </section>
        </div>
    </AppLayout>
</template>
