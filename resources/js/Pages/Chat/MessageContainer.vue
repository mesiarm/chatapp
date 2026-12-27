<template>
    <div class="h-96 w-full">
        <div class="h-full p-2 flex flex-col-reverse overflow-scroll">
            <div v-for="message in messages" :key="message.id">
                <message-item :message="message"></message-item>
            </div>
            <button v-if="hasMore" type="button" @click="$emit('loadOlder')"
                    class="self-center text-sm text-gray-500 hover:underline">
                Load older messages
            </button>
        </div>
    </div>
</template>
<script>
import MessageItem from "./MessageItem";

export default {
    components: {'message-item': MessageItem},
    props: ['messages', 'hasMore'],
    emits: ['loadOlder']
}
</script>
