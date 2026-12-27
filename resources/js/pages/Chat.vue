<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { useEcho } from '@laravel/echo-vue';
import { computed, ref, shallowRef } from 'vue';
import ChatWindow from '@/components/chat/ChatWindow.vue';
import PeopleList from '@/components/chat/PeopleList.vue';
import PrivateWindow from '@/components/chat/PrivateWindow.vue';
import UserName from '@/components/chat/UserName.vue';
import { Button } from '@/components/ui/button';
import { useOnlineUsers } from '@/composables/useOnlineUsers';
import { leave } from '@/routes';
import type { ChatRoom, ChatUser, PrivateMessage } from '@/types';

const props = defineProps<{
    rooms: ChatRoom[];
    channelPrefix: string;
}>();

const page = usePage();
// only guests who picked a nick get here
const me = page.props.auth.user!;

const roomId = ref(props.rooms[0]?.id);
const partner = shallowRef<ChatUser | null>(null);
const room = computed(() => props.rooms.find((r) => r.id === roomId.value));

const { others, failed } = useOnlineUsers(`${props.channelPrefix}online`, me);
const isOnline = (user: ChatUser) => others.value.some((u) => u.id === user.id);

const unread = ref<Record<number, number>>({});
const incoming = shallowRef<PrivateMessage | null>(null);

useEcho<{ message: PrivateMessage }>(
    `${props.channelPrefix}inbox.${me.id}`,
    '.private.sent',
    ({ message }) => {
        incoming.value = message;

        // sent by me from another tab
        if (message.user.id === me.id) {
            return;
        }

        if (partner.value?.id !== message.user.id) {
            unread.value[message.user.id] =
                (unread.value[message.user.id] ?? 0) + 1;
        }
    },
);

function openRoom(id: number) {
    partner.value = null;
    roomId.value = id;
}

function openPrivate(user: ChatUser) {
    partner.value = user;
    delete unread.value[user.id];
}
</script>

<template>
    <Head title="Chat" />

    <div class="flex h-svh flex-col md:flex-row">
        <aside
            class="flex max-h-[40svh] shrink-0 flex-col gap-4 border-b bg-muted/50 p-4 text-sm md:max-h-none md:w-56 md:border-r md:border-b-0"
        >
            <nav class="flex flex-col gap-1">
                <h2 class="text-xs text-muted-foreground">Miestnosti</h2>
                <button
                    v-for="r in rooms"
                    :key="r.id"
                    type="button"
                    class="cursor-pointer rounded-md px-2 py-1 text-left hover:bg-accent"
                    :class="{
                        'bg-accent font-medium': !partner && r.id === roomId,
                    }"
                    :aria-current="!partner && r.id === roomId"
                    @click="openRoom(r.id)"
                >
                    # {{ r.name }}
                </button>
            </nav>

            <div class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto">
                <PeopleList
                    :title="`Online (${others.length})`"
                    :users="others"
                    :active-id="partner?.id ?? null"
                    :unread="unread"
                    @open="openPrivate"
                />
                <p v-if="failed" class="text-xs text-destructive">
                    Zoznam ostatných sa nepodarilo načítať.
                </p>
            </div>

            <div class="px-2">
                <p class="text-xs text-muted-foreground">Si tu ako</p>
                <UserName :user="me" />
            </div>

            <Button
                variant="outline"
                size="sm"
                @click="router.post(leave.url())"
            >
                Odísť
            </Button>
        </aside>

        <main class="flex min-h-0 flex-1 flex-col">
            <PrivateWindow
                v-if="partner"
                :key="`user-${partner.id}`"
                :partner="partner"
                :me="me"
                :online="isOnline(partner)"
                :incoming="incoming"
            />
            <ChatWindow
                v-else-if="room"
                :key="`room-${room.id}`"
                :room="room"
                :me="me"
                :channel-prefix="channelPrefix"
            />
            <p v-else class="p-4 text-muted-foreground">
                Zatiaľ tu nie je žiadna miestnosť.
            </p>
        </main>
    </div>
</template>
