<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { FolderGit2, LayoutGrid, Mail, Settings } from '@lucide/vue';
import { computed } from 'vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { edit as profileSettings } from '@/routes/profile';
import { index as manageProjects } from '@/routes/manage/projects';
import type { NavItem } from '@/types';

const page = usePage();
const unreadMessagesCount = computed(() => {
    const count = page.props.unreadMessagesCount;

    return typeof count === 'number' ? count : 0;
});
const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    ...(page.props.auth.user?.role === 'owner'
        ? [
              {
                  title: 'Manage Projects',
                  href: manageProjects(),
                  icon: FolderGit2,
              },
              {
                  title: 'Inbox',
                  href: '/messages',
                  icon: Mail,
                  badge: unreadMessagesCount.value,
              },
          ]
        : []),
    {
        title: 'Settings',
        href: profileSettings(),
        icon: Settings,
    },
]);
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader class="border-b border-white/15 px-3 py-4">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <span
                                class="text-lg font-bold tracking-wide text-[#3eb7bb] drop-shadow-[0_0_8px_rgba(62,183,187,0.65)]"
                            >
                                Portfolio
                            </span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="px-1 py-3">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter class="border-t border-white/15 p-2">
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
