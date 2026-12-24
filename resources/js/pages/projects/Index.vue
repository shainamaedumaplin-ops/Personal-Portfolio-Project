<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { dashboard } from '@/routes';
import {
    destroy,
    index as manageProjects,
    store,
    update,
} from '@/routes/manage/projects';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    url: string | null;
    tech_stack: string[];
};

type ProjectValues = {
    title: string;
    description: string;
    category: string;
    url: string;
    tech_stack: string;
};

const props = defineProps<{
    projects: Project[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manage Projects',
                href: manageProjects(),
            },
        ],
    },
});

const defaultCategories = ['Web', 'Portfolio', 'System', 'Design'];
const editingId = ref<number | null>(null);
const formKey = ref(0);
const formValues = ref<ProjectValues>(emptyProject());
const form = useForm<ProjectValues>(emptyProject());
const serverErrors = computed(() => form.errors);
const isProcessing = computed(() => form.processing);
const techStackError = computed(
    () =>
        Object.entries(serverErrors.value).find(([key]) =>
            key.startsWith('tech_stack'),
        )?.[1],
);
const categoryOptions = computed(() => {
    const currentCategory = formValues.value.category;
    const extraCategory =
        currentCategory && !defaultCategories.includes(currentCategory)
            ? [{ label: currentCategory, value: currentCategory }]
            : [];

    return [
        { label: 'Select a category', value: '' },
        ...extraCategory,
        ...defaultCategories.map((category) => ({
            label: category,
            value: category,
        })),
    ];
});

function emptyProject(): ProjectValues {
    return {
        title: '',
        description: '',
        category: '',
        url: '',
        tech_stack: '',
    };
}

function resetForm(): void {
    editingId.value = null;
    formValues.value = emptyProject();
    form.reset();
    form.clearErrors();
    formKey.value += 1;
}

function editProject(project: Project): void {
    editingId.value = project.id;
    formValues.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        url: project.url ?? '',
        tech_stack: project.tech_stack.join(', '),
    };
    form.clearErrors();
    formKey.value += 1;
}

function saveProject(values: ProjectValues): void {
    form.clearErrors();
    form.title = values.title;
    form.description = values.description;
    form.category = values.category;
    form.url = values.url;
    form.tech_stack = values.tech_stack;

    const onSuccess = () => resetForm();
    const options = { preserveScroll: true, onSuccess };
    const projectId = editingId.value;

    if (projectId === null) {
        form.post(store.url(), options);
    } else {
        form.put(update.url(projectId), options);
    }
}

function deleteProject(project: Project): void {
    if (!window.confirm(`Delete "${project.title}"? This cannot be undone.`)) {
        return;
    }

    router.delete(destroy.url(project.id), { preserveScroll: true });
}
</script>

<template>
    <Head title="Manage Projects" />

    <main class="manage-projects">
        <header class="page-heading">
            <div>
                <p class="eyebrow">Portfolio workspace</p>
                <h1>Manage Projects</h1>
                <p class="heading-copy">
                    Add, update, and organize the work shown on your public
                    portfolio.
                </p>
            </div>
            <Link class="back-link" :href="dashboard()">Dashboard</Link>
        </header>

        <div class="manage-grid">
            <section class="form-card" aria-labelledby="project-form-title">
                <header class="card-heading">
                    <p class="eyebrow">Project details</p>
                    <h2 id="project-form-title">
                        {{
                            editingId === null ? 'Add project' : 'Edit project'
                        }}
                    </h2>
                </header>

                <FormKit
                    :key="formKey"
                    type="form"
                    :value="formValues"
                    :actions="false"
                    :classes="{ form: 'project-form' }"
                    @submit="saveProject"
                >
                    <div class="project-fields">
                        <div class="form-field">
                            <FormKit
                                type="text"
                                name="title"
                                label="Title"
                                placeholder="Task tracker"
                                validation="required|length:1,255"
                                outer-class="form-field-control"
                                label-class="field-label"
                                input-class="field-input"
                            />
                            <InputError :message="serverErrors.title" />
                        </div>

                        <div class="form-field">
                            <FormKit
                                type="select"
                                name="category"
                                label="Category"
                                :options="categoryOptions"
                                validation="required"
                                outer-class="form-field-control"
                                label-class="field-label"
                                input-class="field-input"
                            />
                            <InputError :message="serverErrors.category" />
                        </div>

                        <div class="form-field full-width">
                            <FormKit
                                type="url"
                                name="url"
                                label="Project URL (optional)"
                                placeholder="https://"
                                validation="optional|url"
                                outer-class="form-field-control"
                                label-class="field-label"
                                input-class="field-input"
                            />
                            <InputError :message="serverErrors.url" />
                        </div>

                        <div class="form-field full-width">
                            <FormKit
                                type="text"
                                name="tech_stack"
                                label="Tech stack / Badges"
                                placeholder="HTML, CSS, JavaScript, GitHub"
                                outer-class="form-field-control"
                                label-class="field-label"
                                input-class="field-input"
                            />
                            <InputError :message="techStackError" />
                        </div>

                        <div class="form-field full-width">
                            <FormKit
                                type="textarea"
                                name="description"
                                label="Description"
                                placeholder="Simple to-do app."
                                validation="required"
                                outer-class="form-field-control"
                                label-class="field-label"
                                input-class="field-input description-input"
                            />
                            <InputError :message="serverErrors.description" />
                        </div>
                    </div>

                    <div class="form-actions">
                        <button
                            class="primary-button"
                            type="submit"
                            :disabled="isProcessing"
                        >
                            {{
                                isProcessing
                                    ? 'Saving...'
                                    : editingId === null
                                      ? 'Add project'
                                      : 'Update project'
                            }}
                        </button>
                        <button
                            v-if="editingId !== null"
                            class="secondary-button"
                            type="button"
                            @click="resetForm"
                        >
                            Cancel
                        </button>
                    </div>
                </FormKit>
            </section>

            <section class="projects-panel" aria-labelledby="projects-title">
                <header class="projects-heading">
                    <div>
                        <p class="eyebrow">Portfolio content</p>
                        <h2 id="projects-title">Your projects</h2>
                    </div>
                    <span class="project-count">{{
                        props.projects.length
                    }}</span>
                </header>

                <p v-if="props.projects.length === 0" class="empty-state">
                    No projects yet. Add your first project using the form.
                </p>

                <div v-else class="projects-list">
                    <article
                        v-for="project in props.projects"
                        :key="project.id"
                        class="project-row"
                    >
                        <div class="project-copy">
                            <p class="project-category">
                                {{ project.category.toUpperCase() }}
                            </p>
                            <h3>{{ project.title }}</h3>
                            <p class="project-description">
                                {{ project.description }}
                            </p>
                            <ul
                                v-if="project.tech_stack.length"
                                class="project-tech-stack"
                            >
                                <li
                                    v-for="technology in project.tech_stack"
                                    :key="technology"
                                >
                                    {{ technology }}
                                </li>
                            </ul>
                            <a
                                v-if="project.url"
                                class="project-url"
                                :href="project.url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ project.url }}
                            </a>
                        </div>

                        <div class="project-actions">
                            <button
                                class="edit-button"
                                type="button"
                                @click="editProject(project)"
                            >
                                Edit
                            </button>
                            <button
                                class="delete-button"
                                type="button"
                                @click="deleteProject(project)"
                            >
                                Delete
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </main>
</template>

<style scoped>
.manage-projects {
    width: min(100%, 1440px);
    margin: 0 auto;
    padding: clamp(1.25rem, 3vw, 2.5rem);
    color: #fff;
}

.page-heading,
.projects-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1.25rem;
}

.page-heading {
    margin-bottom: 1.75rem;
}

.eyebrow {
    color: #44a1a4;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
}

.page-heading h1 {
    margin-top: 0.4rem;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 700;
}

.heading-copy {
    max-width: 42rem;
    margin-top: 0.55rem;
    color: #d4d4d4;
    line-height: 1.6;
}

.back-link {
    color: #44a1a4;
    font-size: 0.9rem;
    font-weight: 600;
}

.back-link:hover,
.project-url:hover {
    color: #3eb7bb;
    text-decoration: underline;
}

.manage-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    align-items: start;
    gap: 1.25rem;
}

.form-card,
.projects-panel {
    min-width: 0;
    padding: clamp(1.1rem, 2vw, 1.5rem);
    background: #282b2b;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 0.9rem;
}

.form-card {
    border-top: 2px solid #ee6c29;
}

.card-heading,
.projects-heading {
    margin-bottom: 1.4rem;
}

.card-heading h2,
.projects-heading h2 {
    margin-top: 0.3rem;
    font-size: 1.25rem;
    font-weight: 700;
}

.projects-heading {
    align-items: center;
}

.project-count {
    display: grid;
    min-width: 2rem;
    height: 2rem;
    padding: 0 0.5rem;
    place-items: center;
    color: #44a1a4;
    background: #1e2020;
    border: 1px solid rgba(62, 183, 187, 0.3);
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
}

.manage-projects :deep(.project-form) {
    display: grid;
    gap: 1.15rem;
}

.project-fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

.form-field {
    min-width: 0;
}

.full-width {
    grid-column: 1 / -1;
}

.manage-projects :deep(.form-field-control) {
    display: grid;
    gap: 0.45rem;
}

.manage-projects :deep(.field-label) {
    color: #9ca3af;
    font-size: 0.85rem;
    font-weight: 500;
}

.manage-projects :deep(.field-input) {
    width: 100%;
    min-height: 2.75rem;
    padding: 0.7rem 0.8rem;
    color: #fff;
    background: #1e2124;
    border: 1px solid rgba(237, 238, 234, 0.2);
    border-radius: 0.5rem;
    outline: none;
    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.manage-projects :deep(.field-input::placeholder) {
    color: #9ca3af;
}

.manage-projects :deep(.field-input:focus) {
    border-color: #ee6c29;
    box-shadow: 0 0 0 3px rgba(238, 108, 41, 0.2);
}

.manage-projects :deep(.description-input) {
    min-height: 7rem;
    resize: vertical;
}

.form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
}

.primary-button,
.secondary-button,
.edit-button,
.delete-button {
    min-height: 2.5rem;
    padding: 0.55rem 0.9rem;
    border-radius: 0.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    transition:
        background-color 0.2s ease,
        color 0.2s ease;
    cursor: pointer;
}

.primary-button {
    color: #fff;
    background: #ee6c29;
}

.primary-button:hover:not(:disabled) {
    background: #fc6119;
}

.primary-button:disabled {
    cursor: wait;
    opacity: 0.7;
}

.secondary-button,
.edit-button {
    color: #44a1a4;
    background: transparent;
    border: 1px solid #3eb7bb;
}

.secondary-button:hover,
.edit-button:hover {
    color: #1e2124;
    background: #3eb7bb;
}

.projects-list {
    display: grid;
    gap: 0.85rem;
}

.project-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem;
    background: #1e2020;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 0.7rem;
}

.project-copy {
    min-width: 0;
}

.project-category {
    color: #44a1a4;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.13em;
    text-transform: uppercase;
}

.project-copy h3 {
    margin-top: 0.25rem;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.project-description {
    margin-top: 0.45rem;
    color: #d4d4d4;
    font-size: 0.85rem;
    line-height: 1.55;
    white-space: pre-wrap;
}

.project-tech-stack {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    margin-top: 0.6rem;
    padding: 0;
    list-style: none;
}

.project-tech-stack li {
    padding: 0.2rem 0.55rem;
    color: #44a1a4;
    border: 1px solid #3eb7bb;
    border-radius: 999px;
    font-size: 0.72rem;
}

.project-url {
    display: inline-block;
    max-width: 100%;
    margin-top: 0.55rem;
    overflow: hidden;
    color: #44a1a4;
    font-size: 0.78rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.project-actions {
    display: flex;
    flex: 0 0 auto;
    gap: 0.5rem;
}

.edit-button,
.delete-button {
    min-height: 2.25rem;
    padding: 0.45rem 0.75rem;
}

.delete-button {
    color: #ee6c29;
    background: transparent;
    border: 1px solid #ee6c29;
}

.delete-button:hover {
    color: #1e2124;
    background: #ee6c29;
}

.empty-state {
    padding: 2rem 1rem;
    color: #9ca3af;
    background: #1e2020;
    border: 1px dashed rgba(237, 238, 234, 0.2);
    border-radius: 0.7rem;
    text-align: center;
}

@media (max-width: 1100px) {
    .manage-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 640px) {
    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .project-fields {
        grid-template-columns: minmax(0, 1fr);
    }

    .full-width {
        grid-column: auto;
    }

    .project-row {
        flex-direction: column;
    }

    .project-actions {
        width: 100%;
    }
}
</style>
