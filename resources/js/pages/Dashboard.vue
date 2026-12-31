<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="space-y-6 p-6">
        <h1 class="text-3xl font-bold">
            Portfolio Admin Dashboard
        </h1>

        <p class="text-gray-500">
            Welcome, {{ $page.props.auth.user.name }}!
            Manage your personal portfolio here.
        </p>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border p-6">
                <h2 class="text-xl font-bold">
                    Projects
                </h2>
                <p>Manage portfolio projects.</p>
            </div>

            <div class="rounded-xl border p-6">
                <h2 class="text-xl font-bold">
                    Profile
                </h2>
                <p>Manage your personal information.</p>
            </div>

            <div class="rounded-xl border p-6">
                <h2 class="text-xl font-bold">
                    Public Portfolio
                </h2>

                <Link href="/"
                    class="mt-4 inline-block rounded-lg bg-green-700 px-4 py-2 text-white">
                    View Portfolio
                </Link>
            </div>
        </div>
    </div>
</template>