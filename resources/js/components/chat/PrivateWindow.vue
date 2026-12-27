<script setup lang="ts">
import { useTemplateRef, watch } from 'vue';
import Conversation from '@/components/chat/Conversation.vue';
import { fetchPrivateMessages, sendPrivateMessage } from '@/lib/chatApi';
import type { ChatUser, PrivateMessage } from '@/types';

const props = defineProps<{
    partner: ChatUser;
    me: ChatUser;
    online: boolean;
    incoming: PrivateMessage | null;
}>();

const conversation = useTemplateRef('conversation');

watch(
    () => props.incoming,
    (message) => {
        const partnerId = props.partner.id;

        if (
            message &&
            (message.user.id === partnerId ||
                message.recipient_id === partnerId)
        ) {
            conversation.value?.addMessage(message);
        }
    },
);
</script>

<template>
    <Conversation
        ref="conversation"
        :me="me"
        :title="`Súkromne: ${partner.name}`"
        :placeholder="`Napíš len pre ${partner.name}`"
        :closed="online ? undefined : `${partner.name} už nie je online.`"
        :fetch-page="(cursor) => fetchPrivateMessages(partner.id, cursor)"
        :send="(text) => sendPrivateMessage(partner.id, text)"
    />
</template>
