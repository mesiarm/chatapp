<script setup lang="ts">
import { countryName } from '@/lib/countries';
import type { ChatUser, Gender } from '@/types';

defineProps<{ user: ChatUser }>();

const genders: Record<
    Gender,
    { symbol: string; label: string; color: string }
> = {
    male: { symbol: '♂', label: 'muž', color: 'text-sky-500' },
    female: { symbol: '♀', label: 'žena', color: 'text-pink-500' },
    other: { symbol: '•', label: 'neuvedené', color: 'opacity-50' },
};
</script>

<template>
    <span class="inline-flex min-w-0 items-center gap-1.5">
        <span
            :class="`fi fi-${user.country.toLowerCase()} shrink-0 rounded-[2px]`"
            role="img"
            :aria-label="countryName(user.country)"
            :title="countryName(user.country)"
        />
        <span class="truncate">{{ user.name }}</span>
        <span
            :class="genders[user.gender].color"
            :title="genders[user.gender].label"
            :aria-label="genders[user.gender].label"
        >
            {{ genders[user.gender].symbol }}
        </span>
    </span>
</template>
