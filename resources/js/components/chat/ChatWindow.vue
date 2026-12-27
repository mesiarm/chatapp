<script setup lang="ts">
import { useEchoPresence } from '@laravel/echo-vue';
import { useTemplateRef } from 'vue';
import Conversation from '@/components/chat/Conversation.vue';
import { fetchMessages, sendMessage } from '@/lib/chatApi';
import type { ChatMessage, ChatRoom, ChatUser } from '@/types';

const props = defineProps<{
    room: ChatRoom;
    me: ChatUser;
    channelPrefix: string;
}>();

const conversation = useTemplateRef('conversation');

useEchoPresence<{ message: ChatMessage }>(
    `${props.channelPrefix}chat.${props.room.id}`,
    '.message.sent',
    (event) => conversation.value?.addMessage(event.message),
);
</script>

<template>
    <Conversation
        ref="conversation"
        :me="me"
        :title="`# ${room.name}`"
        :placeholder="`Napíš správu do #${room.name}`"
        :fetch-page="(cursor) => fetchMessages(room.id, cursor)"
        :send="(text) => sendMessage(room.id, text)"
    />
</template>
