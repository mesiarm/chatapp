import { usePresenceChannel } from '@laravel/echo-vue';
import { onMounted, ref } from 'vue';
import type { ChatUser } from '@/types';

/** Everybody else who has the chat open right now. */
export function useOnlineUsers(channelName: string, me: ChatUser) {
    const others = ref<ChatUser[]>([]);
    const failed = ref(false);

    const { channel } = usePresenceChannel(channelName);

    function add(user: ChatUser) {
        if (user.id !== me.id && !others.value.some((u) => u.id === user.id)) {
            others.value.push(user);
            others.value.sort((a, b) => a.name.localeCompare(b.name, 'sk'));
        }
    }

    onMounted(() => {
        channel()
            .here((present: ChatUser[]) => {
                others.value = [];
                present.forEach(add);
            })
            .joining(add)
            .leaving((user: ChatUser) => {
                others.value = others.value.filter((u) => u.id !== user.id);
            })
            .error(() => (failed.value = true));
    });

    return { others, failed };
}
