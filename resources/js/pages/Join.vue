<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { countries, guessCountry } from '@/lib/countries';
import { join } from '@/routes';

const props = defineProps<{ country: string | null }>();

const form = useForm({
    name: '',
    gender: '',
    country: guessCountry(props.country),
});

const genders = [
    { value: 'male', label: 'Muž' },
    { value: 'female', label: 'Žena' },
    { value: 'other', label: 'Neuvádzam' },
];
</script>

<template>
    <Head title="Vstup do chatu" />

    <main class="flex min-h-svh items-center justify-center p-4">
        <form
            class="flex w-full max-w-sm flex-col gap-5 rounded-xl border p-6"
            @submit.prevent="form.post(join.url())"
        >
            <h1 class="text-xl font-semibold">Vstúp do chatu</h1>

            <div class="grid gap-2">
                <Label for="name">Nick</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    maxlength="20"
                    autofocus
                    autocomplete="nickname"
                />
                <InputError :message="form.errors.name" />
            </div>

            <fieldset class="grid gap-2">
                <legend class="mb-2 text-sm font-medium">Pohlavie</legend>
                <div class="grid grid-cols-3 gap-2">
                    <label
                        v-for="g in genders"
                        :key="g.value"
                        class="cursor-pointer rounded-md border px-2 py-2 text-center text-sm has-checked:border-primary has-checked:bg-primary has-checked:text-primary-foreground has-focus-visible:ring-2 has-focus-visible:ring-ring"
                    >
                        <input
                            v-model="form.gender"
                            type="radio"
                            name="gender"
                            :value="g.value"
                            class="sr-only"
                        />
                        {{ g.label }}
                    </label>
                </div>
                <InputError :message="form.errors.gender" />
            </fieldset>

            <div class="grid gap-2">
                <Label for="country">Krajina</Label>
                <div class="flex items-center gap-2">
                    <span :class="`fi fi-${form.country.toLowerCase()}`" />
                    <select
                        id="country"
                        v-model="form.country"
                        class="w-full rounded-md border bg-background px-3 py-2 text-sm"
                    >
                        <option
                            v-for="c in countries"
                            :key="c.code"
                            :value="c.code"
                        >
                            {{ c.name }}
                        </option>
                    </select>
                </div>
                <InputError :message="form.errors.country" />
            </div>

            <Button type="submit" :disabled="form.processing">Vstúpiť</Button>
        </form>
    </main>
</template>
