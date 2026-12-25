<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type ContactMessage = {
    id: number;
    name: string;
    email: string;
    subject: string | null;
    message: string;
    is_read: boolean;
    read_at: string | null;
    created_at: string;
};

defineProps<{
    messages: ContactMessage[];
    totalCount: number;
    unreadCount: number;
}>();

const processingId = ref<number | null>(null);

function markAsRead(message: ContactMessage): void {
    if (message.is_read) {
        return;
    }

    processingId.value = message.id;
    router.patch(
        `/messages/${message.id}/read`,
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processingId.value = null;
            },
        },
    );
}

function formatTimestamp(timestamp: string): string {
    return new Date(timestamp).toLocaleString(undefined, {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
}
</script>

<template>
    <Head title="Messages" />

    <main class="messages-page">
        <header class="page-header">
            <div>
                <p class="eyebrow">Private inbox</p>
                <h1>Messages</h1>
            </div>
            <div class="count-pills" aria-label="Message counts">
                <span class="count-pill">{{ totalCount }} total</span>
                <span class="count-pill unread-count"
                    >{{ unreadCount }} unread</span
                >
            </div>
        </header>

        <div v-if="messages.length" class="message-list">
            <article
                v-for="message in messages"
                :key="message.id"
                class="message-card"
                :class="{ 'is-unread': !message.is_read }"
            >
                <div class="message-header">
                    <div class="sender">
                        <h2>{{ message.name }}</h2>
                        <a :href="`mailto:${message.email}`">{{
                            message.email
                        }}</a>
                    </div>
                    <span
                        class="status-pill"
                        :class="
                            message.is_read ? 'is-read' : 'is-unread-status'
                        "
                    >
                        {{ message.is_read ? 'Read' : 'Unread' }}
                    </span>
                </div>

                <h3 v-if="message.subject" class="subject">
                    {{ message.subject }}
                </h3>
                <p class="message-body">{{ message.message }}</p>

                <footer class="message-footer">
                    <time :datetime="message.created_at">
                        {{ formatTimestamp(message.created_at) }}
                    </time>
                    <button
                        v-if="!message.is_read"
                        type="button"
                        class="mark-read-button"
                        :disabled="processingId === message.id"
                        @click="markAsRead(message)"
                    >
                        {{
                            processingId === message.id
                                ? 'Marking...'
                                : 'Mark as read'
                        }}
                    </button>
                    <span v-else class="read-indicator">Read</span>
                </footer>
            </article>
        </div>

        <div v-else class="empty-state">
            <h2>Your inbox is empty</h2>
            <p>New contact form submissions will appear here.</p>
        </div>
    </main>
</template>

<style scoped>
.messages-page {
    display: flex;
    min-height: 100%;
    flex-direction: column;
    gap: 1.5rem;
    padding: 1.5rem;
    color: #edeeea;
}

.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
}

.eyebrow {
    margin-bottom: 0.25rem;
    color: #44a1a4;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.page-header h1 {
    color: #edeeea;
    font-size: 1.75rem;
    font-weight: 700;
}

.count-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.count-pill,
.status-pill {
    display: inline-flex;
    align-items: center;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 999px;
    padding: 0.35rem 0.7rem;
    color: #d4d4d4;
    font-size: 0.75rem;
    font-weight: 600;
}

.unread-count,
.is-unread-status {
    border-color: rgba(238, 108, 41, 0.55);
    background: rgba(238, 108, 41, 0.12);
    color: #ee6c29;
}

.message-list {
    display: grid;
    gap: 1rem;
}

.message-card {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    border: 1px solid rgba(237, 238, 234, 0.15);
    border-radius: 0.75rem;
    padding: 1.25rem;
    background: #282b2b;
}

.message-card.is-unread {
    border-left: 3px solid #ee6c29;
}

.message-header,
.message-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.sender h2 {
    color: #edeeea;
    font-size: 1.05rem;
    font-weight: 700;
}

.sender a {
    color: #44a1a4;
    font-size: 0.875rem;
    overflow-wrap: anywhere;
}

.sender a:hover {
    color: #3eb7bb;
    text-decoration: underline;
}

.is-read {
    color: #44a1a4;
}

.subject {
    color: #ee6c29;
    font-size: 1rem;
    font-weight: 600;
}

.message-body {
    color: #d4d4d4;
    line-height: 1.7;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
}

.message-footer {
    border-top: 1px solid rgba(237, 238, 234, 0.1);
    padding-top: 0.85rem;
    color: #9ca3af;
    font-size: 0.8rem;
}

.mark-read-button {
    border: 1px solid #44a1a4;
    border-radius: 0.5rem;
    padding: 0.45rem 0.75rem;
    color: #44a1a4;
    font-weight: 600;
    transition:
        background-color 0.2s ease,
        color 0.2s ease;
}

.mark-read-button:hover:not(:disabled) {
    background: #44a1a4;
    color: #1e2020;
}

.mark-read-button:disabled {
    cursor: wait;
    opacity: 0.65;
}

.read-indicator {
    color: #44a1a4;
    font-weight: 600;
}

.empty-state {
    border: 1px dashed rgba(237, 238, 234, 0.2);
    border-radius: 0.75rem;
    padding: 3rem 1.5rem;
    background: #282b2b;
    text-align: center;
}

.empty-state h2 {
    margin-bottom: 0.5rem;
    color: #edeeea;
    font-size: 1.1rem;
    font-weight: 700;
}

.empty-state p {
    color: #9ca3af;
}

@media (max-width: 640px) {
    .messages-page {
        padding: 1rem;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .message-card {
        padding: 1rem;
    }

    .message-header,
    .message-footer {
        align-items: flex-start;
    }
}
</style>
