<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, home } from '@/routes';
import { index as manageProjects } from '@/routes/manage/projects';

const props = defineProps<{
    projectsCount: number;
    skillsCount: number;
    lastUpdated: string;
    messagesCount: number;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="dashboard-page">
        <div class="dashboard-overview">
            <header class="welcome-heading">
                <h1>Welcome, Shaina</h1>
                <p>Here is an overview of your portfolio.</p>
            </header>

            <section class="stats-grid" aria-label="Portfolio overview">
                <article class="stat-card">
                    <p class="stat-label">Projects</p>
                    <p class="stat-value projects-value">
                        {{ props.projectsCount }}
                    </p>
                </article>

                <article class="stat-card">
                    <p class="stat-label">Skills</p>
                    <p class="stat-value skills-value">
                        {{ props.skillsCount }}
                    </p>
                </article>

                <article class="stat-card">
                    <p class="stat-label">Last update</p>
                    <p class="stat-value last-updated">
                        {{ props.lastUpdated }}
                    </p>
                </article>

                <Link
                    class="stat-card messages-card"
                    href="/messages"
                    aria-label="Messages, view inbox"
                >
                    <p class="stat-label">Messages</p>
                    <p class="stat-value messages-value">
                        {{ props.messagesCount }}
                    </p>
                    <span class="messages-hint">View inbox</span>
                </Link>
            </section>

            <div class="dashboard-actions">
                <Link class="manage-link" :href="manageProjects()">
                    Manage projects
                </Link>
                <Link class="public-link" :href="home()">
                    View public portfolio
                </Link>
            </div>
        </div>
    </div>
</template>

<style scoped>
.dashboard-page {
    width: min(100%, 1200px);
    margin: 0 auto;
    min-height: calc(100vh - 4rem);
    padding: clamp(1.5rem, 4vw, 3rem);
    color: #fff;
}

.dashboard-overview {
    width: min(100%, 1120px);
    margin: 0 auto;
}

.welcome-heading h1 {
    color: #fff;
    font-size: clamp(1.75rem, 3vw, 2.25rem);
    font-weight: 700;
    line-height: 1.2;
}

.welcome-heading p {
    margin-top: 0.6rem;
    color: #d4d4d4;
    font-size: 0.95rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1rem;
    margin-top: 2rem;
}

.stat-card {
    min-width: 0;
    min-height: 8.5rem;
    padding: 1.25rem 1.5rem;
    background: #282b2b;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 0.85rem;
}

.messages-card {
    display: flex;
    flex-direction: column;
    color: inherit;
    text-decoration: none;
    transition:
        border-color 0.2s ease,
        transform 0.2s ease;
}

.messages-card:hover {
    transform: translateY(-2px);
    border-color: #44a1a4;
}

.messages-card:focus-visible {
    outline: 2px solid #44a1a4;
    outline-offset: 3px;
}

.messages-value {
    color: #44a1a4;
}

.messages-hint {
    margin-top: auto;
    padding-top: 0.35rem;
    color: #44a1a4;
    font-size: 0.8rem;
    font-weight: 600;
}

.stat-label {
    color: #9ca3af;
    font-size: 0.85rem;
    font-weight: 500;
}

.stat-value {
    margin-top: 0.7rem;
    color: #fff;
    font-size: clamp(1.65rem, 3vw, 2rem);
    font-weight: 700;
    line-height: 1.2;
    overflow-wrap: anywhere;
}

.projects-value {
    color: #ee6c29;
}

.skills-value {
    color: #44a1a4;
}

.last-updated {
    color: #fff;
    font-size: clamp(1.3rem, 2.5vw, 1.65rem);
}

.dashboard-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1.25rem;
    margin-top: 1.5rem;
}

.manage-link {
    display: inline-flex;
    min-height: 2.75rem;
    align-items: center;
    justify-content: center;
    padding: 0.7rem 1.15rem;
    color: #fff;
    background: #ee6c29;
    border-radius: 0.55rem;
    font-size: 0.9rem;
    font-weight: 600;
    transition: background-color 0.2s ease;
}

.manage-link:hover {
    background: #ee6c29;
}

.manage-link:focus-visible {
    outline: 2px solid #ee6c29;
    outline-offset: 3px;
}

.public-link {
    color: #44a1a4;
    font-size: 0.9rem;
    font-weight: 600;
    transition: color 0.2s ease;
}

.public-link:hover {
    color: #3eb7bb;
    text-decoration: underline;
}

.public-link:focus-visible {
    outline: 2px solid #3eb7bb;
    outline-offset: 3px;
}

@media (max-width: 720px) {
    .stats-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .stat-card {
        min-height: 7rem;
    }
}

@media (min-width: 721px) and (max-width: 980px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
</style>
