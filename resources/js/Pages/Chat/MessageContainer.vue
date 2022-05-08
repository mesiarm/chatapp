<template>
    <div class="h-96 w-full">
        <div class="h-full p-2 flex flex-col-reverse overflow-scroll">
            <div v-for="(message, index) in messages" :key="index">
                <message-item :message="message"></message-item>
            </div>
        </div>
    </div>
</template>
<script>
import MessageItem from "./MessageItem";

export default {
    components: {'message-item': MessageItem},
    props: ['messages']
}
</script>
