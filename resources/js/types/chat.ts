export type ChatRoom = {
    id: number;
    name: string;
};

export type Gender = 'male' | 'female' | 'other';

export type ChatUser = {
    id: number;
    name: string;
    gender: Gender;
    country: string;
};

export type ChatMessage = {
    id: number;
    chat_room_id: number;
    message: string;
    created_at: string | null;
    user: ChatUser;
};

export type PrivateMessage = Omit<ChatMessage, 'chat_room_id'> & {
    recipient_id: number;
};

export type Message = Pick<
    ChatMessage,
    'id' | 'message' | 'created_at' | 'user'
>;

export type MessagePage<T extends Message = Message> = {
    data: T[];
    meta: { next_cursor: string | null };
};
