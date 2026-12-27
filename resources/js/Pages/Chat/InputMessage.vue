<template>
    <div class="relative h-10 m-1">
        <div style="border-top: 1px solid #e6e6e6" class="grid grid-cols-6">
            <input type="text" v-model="message" @keyup.enter="sendMessage()" placeholder="Say something...." maxlength="1000"
                   class="col-span-5 outline-none p-1">
            <button
                @click="sendMessage()"
                class="place-self-end bg-gray-500 hover:bg-blue-700 p-1 mt-1 rounded text-white">
                Send
            </button>
        </div>
    </div>
</template>
<script>
export default {
    props: [
        'room',
    ],
    data: function () {
        return {
            'message': '',
            'sending': false
        }
    },
    methods: {
        sendMessage() {
            if (this.sending || !this.message.trim()) {
                return;
            }
            this.sending = true;
            axios
                .post(`/chat/room/${this.room.id}/message`, {'message': this.message})
                .then(response => {
                    if (response.status === 201) {
                        this.message = '';
                        this.$emit('messageSent', response.data);
                    }
                })
                .catch(error => console.error(error))
                .finally(() => this.sending = false);
        }
    }

}
</script>
