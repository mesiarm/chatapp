<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout title="Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <chat-room-selector v-if="currentChatRoom" :rooms="chatRooms" :currentRoom="currentChatRoom"
                                    v-on:roomChanged="setRoom($event)">
                </chat-room-selector>
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <message-container :messages="messages"/>
                    <input-message :room="currentChatRoom" v-on:messageSent="getMessages"/>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<script>
import MessageContainer from "./MessageContainer";
import InputMessage from "./InputMessage";
import ChatRoomSelector from "./ChatRoomSelector";

export default {
    components: {
        MessageContainer,
        InputMessage,
        ChatRoomSelector,
    },
    data() {
        return {
            chatRooms: [],
            currentChatRoom: null,
            messages: null,
        }
    },
    watch: {
        currentChatRoom(room, oldRoom) {
            if (oldRoom) {
                this.disconnect(oldRoom);
            }
            this.connect();
        }
    },
    methods: {
        connect() {
            if (this.currentChatRoom.id) {
                let that = this;
                this.getMessages();
                window.Echo
                    .join(`chat.${this.currentChatRoom.id}`)
                    .here((users) => {
                        console.log(users);
                    })
                    .joining((user) => {
                        console.log('joining' + user.name);
                    })
                    .leaving((user) => {
                        console.log('leaving' + user.name);
                    })
                    .listen('.message.sent',function (e) {
                        console.log(e);
                        that.getMessages();
                    })
            }
        },
        disconnect(room) {
            window.Echo.leave(`chat.${room.id}`)
        },
        getRooms() {
            axios
                .get('/chat/rooms')
                .then(response => {
                    this.chatRooms = response.data;
                    this.setRoom(response.data[0])
                })
                .catch(error => console.error(error));
        },
        setRoom(room) {
            this.currentChatRoom = room;
            this.getMessages();
        },
        getMessages() {
            axios
                .get(`/chat/room/${this.currentChatRoom.id}/messages`)
                .then(response => this.messages = response.data)
                .catch(error => console.error(error));
        }
    },
    created() {
        this.getRooms();
    }
}
</script>
