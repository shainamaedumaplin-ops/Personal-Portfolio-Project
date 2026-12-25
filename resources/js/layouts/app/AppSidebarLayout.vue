<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <div class="private-layout">
        <AppShell variant="sidebar">
            <AppSidebar />
            <AppContent
                variant="sidebar"
                class="min-w-0 overflow-x-clip bg-[#1E2124] text-white"
            >
                <AppSidebarHeader :breadcrumbs="breadcrumbs" />
                <slot />
            </AppContent>
            <Toaster />
        </AppShell>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

.private-layout {
    min-height: 100vh;
    color: #fff;
    background: #1e2124;
    font-family: 'Poppins', sans-serif;
}

.private-layout :deep([data-sidebar='sidebar']) {
    color: #fff;
    background: #282b2b;
    border-color: rgba(237, 238, 234, 0.15);
}

.private-layout :deep([data-sidebar='menu-button']) {
    color: #d4d4d4;
}

.private-layout :deep([data-sidebar='menu-button']:hover) {
    color: #3eb7bb;
    background: #1e2020;
}

.private-layout :deep([data-sidebar='menu-button'][data-active='true']) {
    color: #ee6c29;
    background: #1e2020;
    border: 1px solid #ee6c29;
}

.private-layout :deep([data-sidebar='menu-button']:focus-visible) {
    outline: 2px solid #ee6c29;
    outline-offset: 2px;
}
</style>
