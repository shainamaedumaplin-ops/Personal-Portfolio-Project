<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight, FolderGit2, Globe2 } from '@lucide/vue';
import { dashboard, home } from '@/routes';
import { index as manageProjects } from '@/routes/manage/projects';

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

    <main class="dashboard-page">
        <header class="dashboard-heading">
            <p class="eyebrow">Portfolio workspace</p>
            <h1>Dashboard</h1>
            <p>Manage your portfolio and keep your public work up to date.</p>
        </header>

        <section
            class="dashboard-grid"
            aria-label="Portfolio dashboard actions"
        >
            <article class="dashboard-card manage-card">
                <div class="card-icon">
                    <FolderGit2 aria-hidden="true" />
                </div>
                <p class="card-label">PROJECTS</p>
                <h2>Manage your projects</h2>
                <p class="card-description">
                    Add new work, update project details, or remove projects
                    that are no longer part of your portfolio.
                </p>
                <Link class="primary-link" :href="manageProjects()">
                    Manage Projects
                    <ArrowUpRight aria-hidden="true" />
                </Link>
            </article>

            <article class="dashboard-card public-card">
                <div class="card-icon teal-icon">
                    <Globe2 aria-hidden="true" />
                </div>
                <p class="card-label">PUBLIC PAGE</p>
                <h2>View your portfolio</h2>
                <p class="card-description">
                    Preview the public page visitors see. Your saved projects
                    appear there automatically.
                </p>
                <Link class="secondary-link" :href="home()" target="_blank">
                    Open public portfolio
                    <ArrowUpRight aria-hidden="true" />
                </Link>
            </article>
        </section>
    </main>
</template>

<style scoped>
.dashboard-page {
    width: min(100%, 1200px);
    margin: 0 auto;
    padding: clamp(1.25rem, 3vw, 2.5rem);
    color: #fff;
}

.dashboard-heading {
    margin-bottom: 2rem;
}

.eyebrow,
.card-label {
    color: #44a1a4;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
}

.dashboard-heading h1 {
    margin-top: 0.4rem;
    font-size: clamp(1.8rem, 3vw, 2.5rem);
    font-weight: 700;
}

.dashboard-heading > p:last-child {
    margin-top: 0.55rem;
    color: #d4d4d4;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
}

.dashboard-card {
    display: flex;
    min-height: 270px;
    flex-direction: column;
    align-items: flex-start;
    padding: clamp(1.25rem, 3vw, 2rem);
    background: #282b2b;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 0.9rem;
}

.manage-card {
    border-top: 2px solid #ee6c29;
}

.public-card {
    border-top: 2px solid #3eb7bb;
}

.card-icon {
    display: grid;
    width: 2.75rem;
    height: 2.75rem;
    margin-bottom: 1.25rem;
    place-items: center;
    color: #fc6119;
    background: #1e2020;
    border: 1px solid rgba(238, 108, 41, 0.35);
    border-radius: 0.75rem;
}

.card-icon svg {
    width: 1.25rem;
    height: 1.25rem;
}

.teal-icon {
    color: #3eb7bb;
    border-color: rgba(62, 183, 187, 0.35);
}

.card-label {
    margin-bottom: 0.4rem;
}

.dashboard-card h2 {
    font-size: 1.2rem;
    font-weight: 700;
}

.card-description {
    max-width: 34rem;
    margin-top: 0.6rem;
    color: #d4d4d4;
    line-height: 1.65;
}

.primary-link,
.secondary-link {
    display: inline-flex;
    align-items: center;
    gap: 0.55rem;
    margin-top: auto;
    padding: 0.7rem 1rem;
    border-radius: 0.55rem;
    font-size: 0.9rem;
    font-weight: 600;
    transition:
        background-color 0.2s ease,
        color 0.2s ease;
}

.primary-link {
    color: #fff;
    background: #ee6c29;
}

.primary-link:hover {
    background: #fc6119;
}

.secondary-link {
    color: #44a1a4;
    border: 1px solid #3eb7bb;
}

.secondary-link:hover {
    color: #1e2124;
    background: #3eb7bb;
}

.primary-link svg,
.secondary-link svg {
    width: 1rem;
    height: 1rem;
}

@media (max-width: 700px) {
    .dashboard-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard-card {
        min-height: 240px;
    }
}
</style>
