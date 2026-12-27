<script setup lang="ts">
import UserName from '@/components/chat/UserName.vue';
import type { ChatUser } from '@/types';

defineProps<{
    title: string;
    users: ChatUser[];
    activeId: number | null;
    unread: Record<number, number>;
}>();

defineEmits<{ open: [user: ChatUser] }>();
</script>

<template>
    <ul>
        <li class="text-xs text-muted-foreground">{{ title }}</li>
        <li v-for="user in users" :key="user.id">
            <button
                type="button"
                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-md px-2 py-1 text-left hover:bg-accent"
                :class="{ 'bg-accent font-medium': user.id === activeId }"
                :title="`Napísať súkromne: ${user.name}`"
                @click="$emit('open', user)"
            >
                <UserName :user="user" />
                <span
                    v-if="unread[user.id]"
                    class="rounded-full bg-primary px-1.5 text-xs text-primary-foreground"
                    :aria-label="`${unread[user.id]} neprečítaných`"
                >
                    {{ unread[user.id] }}
                </span>
            </button>
        </li>
    </ul>
</template>
