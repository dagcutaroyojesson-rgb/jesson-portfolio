<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Registration Disabled" />

    <div class="p-8 text-center">
        <h1 class="text-2xl font-bold">
            Registration Disabled
        </h1>

        <p class="mt-4">
            Only the portfolio owner can access the admin dashboard.
        </p>

        <Link href="/login" class="mt-4 inline-block text-blue-600">
            Back to Login
        </Link>
    </div>
</template>