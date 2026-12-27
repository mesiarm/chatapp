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
                    <message-container :messages="messages" :has-more="hasMore" v-on:loadOlder="loadOlder"/>
                    <input-message :room="currentChatRoom" v-on:messageSent="addMessage"/>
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
            messages: [],
            hasMore: false,
            loadingOlder: false,
        }
    },
    watch: {
        currentChatRoom(room, oldRoom) {
            if (oldRoom) {
                this.disconnect(oldRoom);
            }
            this.messages = [];
            this.hasMore = false;
            this.loadingOlder = false;
            this.connect();
        }
    },
    methods: {
        connect() {
            if (this.currentChatRoom.id) {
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
                    .listen('.message.sent', (e) => this.addMessage(e.message));
                this.getMessages();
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
        },
        fetchMessages(params = {}) {
            const roomId = this.currentChatRoom.id;

            return axios
                .get(`/chat/room/${roomId}/messages`, {params})
                .then(response => {
                    // the user may have switched rooms in the meantime
                    if (roomId !== this.currentChatRoom.id) {
                        return;
                    }
                    response.data.data.forEach(this.addMessage);
                    return response.data;
                })
                .catch(error => console.error(error));
        },
        getMessages() {
            this.fetchMessages().then(page => {
                if (page) {
                    this.hasMore = page.has_more;
                }
            });
        },
        loadOlder() {
            if (this.loadingOlder || !this.messages.length) {
                return;
            }
            this.loadingOlder = true;
            this.fetchMessages({before: this.messages[this.messages.length - 1].id}).then(page => {
                if (page) {
                    this.hasMore = page.has_more;
                    this.loadingOlder = false;
                }
            });
        },
        // messages are kept newest first; the same one can arrive twice (fetch and websocket)
        addMessage(message) {
            if (message.chat_room_id !== this.currentChatRoom.id
                || this.messages.some(m => m.id === message.id)) {
                return;
            }
            this.messages.push(message);
            this.messages.sort((a, b) => b.id - a.id);
        }
    },
    created() {
        this.getRooms();
    }
}
</script>
