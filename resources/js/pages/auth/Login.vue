<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';

defineOptions({
    layout: {
        title: 'Selamat datang',
        description: 'Masuk untuk melanjutkan ke SUKMADES.',
    },
});

defineProps<{
    status?: string;
    canResetPassword?: boolean;
}>();
</script>

<template>
    <Head title="Masuk" />

    <div v-if="status" class="mb-4 text-[13px] font-medium text-green-600">
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
    >
        <div class="grid gap-1.5">
            <Label for="username" class="text-[13px]">Nama pengguna</Label>
            <Input
                id="username"
                type="text"
                name="username"
                required
                v-focus
                :tabindex="1"
                autocomplete="username"
                placeholder="Masukkan nama pengguna"
                class="h-10 rounded border-[#ced4da] text-[13px]"
            />
            <InputError :message="errors.username" />
        </div>

        <div class="grid gap-1.5">
            <Label for="password" class="text-[13px]">Kata sandi</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                :tabindex="2"
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="h-10 rounded border-[#ced4da] text-[13px]"
            />
            <InputError :message="errors.password" />
        </div>

        <Label for="remember" class="flex items-center gap-2 text-[13px] font-normal">
            <Checkbox id="remember" name="remember" :tabindex="3" />
            <span>Ingat saya</span>
        </Label>

        <Button
            type="submit"
            class="mt-2 h-10 w-full rounded bg-[#405189] text-[13px] text-white hover:bg-[#364574]"
            :tabindex="4"
            :disabled="processing"
            data-test="login-button"
        >
            <Spinner v-if="processing" />
            Masuk
        </Button>
    </Form>
</template>
