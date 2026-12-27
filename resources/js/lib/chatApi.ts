import { echo } from '@laravel/echo-vue';
import {
    index,
    store,
} from '@/actions/App/Http/Controllers/ChatMessageController';
import {
    index as privateIndex,
    store as privateStore,
} from '@/actions/App/Http/Controllers/PrivateMessageController';
import type { ChatMessage, MessagePage, PrivateMessage } from '@/types';

async function request<T>(url: string, init: RequestInit = {}): Promise<T> {
    const token = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/)?.[1];
    // lets the server skip the sender when broadcasting
    const socketId = echo().socketId();

    const response = await fetch(url, {
        ...init,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-XSRF-TOKEN': decodeURIComponent(token ?? ''),
            ...(socketId ? { 'X-Socket-ID': socketId } : {}),
        },
    });

    if (!response.ok) {
        const body = await response.json().catch(() => null);

        throw new Error(body?.message ?? `Request failed (${response.status})`);
    }

    return response.json();
}

export function fetchMessages(
    room: number,
    cursor: string | null = null,
): Promise<MessagePage<ChatMessage>> {
    return request(index.url(room, { query: cursor ? { cursor } : {} }));
}

export async function sendMessage(
    room: number,
    message: string,
): Promise<ChatMessage> {
    const response = await request<{ data: ChatMessage }>(store.url(room), {
        method: 'POST',
        body: JSON.stringify({ message }),
    });

    return response.data;
}

export function fetchPrivateMessages(
    user: number,
    cursor: string | null = null,
): Promise<MessagePage<PrivateMessage>> {
    return request(privateIndex.url(user, { query: cursor ? { cursor } : {} }));
}

export async function sendPrivateMessage(
    user: number,
    message: string,
): Promise<PrivateMessage> {
    const response = await request<{ data: PrivateMessage }>(
        privateStore.url(user),
        { method: 'POST', body: JSON.stringify({ message }) },
    );

    return response.data;
}
