<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import UserName from '@/components/chat/UserName.vue';
import type { ChatUser, Message, MessagePage } from '@/types';

// The parent re-creates this component for every conversation (:key), so the
// state never outlives the room or the person it belongs to.
const props = defineProps<{
    me: ChatUser;
    title: string;
    placeholder: string;
    fetchPage: (cursor: string | null) => Promise<MessagePage>;
    send: (text: string) => Promise<Message>;
    closed?: string;
}>();

const byId = ref(new Map<number, Message>());
// newest first, the list is rendered bottom-up
const messages = computed(() =>
    [...byId.value.values()].sort((a, b) => b.id - a.id),
);
const nextCursor = ref<string | null>(null);
const draft = ref('');
const error = ref('');
const loading = ref(false);
const sending = ref(false);

// the same message can arrive twice (fetch and websocket)
function addMessage(message: Message) {
    byId.value.set(message.id, message);
}

defineExpose({ addMessage });

async function load(cursor: string | null = null) {
    if (loading.value) {
        return;
    }

    loading.value = true;

    try {
        const page = await props.fetchPage(cursor);
        page.data.forEach(addMessage);
        nextCursor.value = page.meta.next_cursor;
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        loading.value = false;
    }
}

async function submit() {
    if (sending.value || !draft.value.trim()) {
        return;
    }

    sending.value = true;
    error.value = '';

    try {
        addMessage(await props.send(draft.value));
        draft.value = '';
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        sending.value = false;
    }
}

function time(value: string | null) {
    return value
        ? new Date(value).toLocaleTimeString('sk', {
              hour: '2-digit',
              minute: '2-digit',
          })
        : '';
}

onMounted(() => load());
</script>

<template>
    <div class="flex min-h-0 flex-1 flex-col">
        <h1 class="border-b px-4 py-3 font-semibold">{{ title }}</h1>

        <div class="flex min-h-0 flex-1 flex-col-reverse overflow-y-auto p-4">
            <div
                v-for="message in messages"
                :key="message.id"
                class="mt-3 flex max-w-[75%] flex-col gap-1"
                :class="
                    message.user.id === me.id
                        ? 'items-end self-end'
                        : 'items-start self-start'
                "
            >
                <div class="flex gap-1.5 text-xs text-muted-foreground">
                    <UserName
                        v-if="message.user.id !== me.id"
                        :user="message.user"
                    />
                    <time>{{ time(message.created_at) }}</time>
                </div>
                <p
                    class="rounded-xl px-3 py-1.5 wrap-anywhere whitespace-pre-wrap"
                    :class="
                        message.user.id === me.id
                            ? 'bg-primary text-primary-foreground'
                            : 'bg-muted'
                    "
                >
                    {{ message.message }}
                </p>
            </div>
            <Button
                v-if="nextCursor"
                variant="link"
                class="shrink-0 self-center"
                :disabled="loading"
                @click="load(nextCursor)"
            >
                Načítať staršie správy
            </Button>
        </div>

        <p v-if="error" class="px-4 text-sm text-destructive">{{ error }}</p>

        <p v-if="closed" class="border-t p-4 text-sm text-muted-foreground">
            {{ closed }}
        </p>
        <form v-else class="flex gap-2 border-t p-3" @submit.prevent="submit">
            <Input
                v-model="draft"
                :placeholder="placeholder"
                maxlength="1000"
                aria-label="Správa"
            />
            <Button type="submit" :disabled="sending">Odoslať</Button>
        </form>
    </div>
</template>
