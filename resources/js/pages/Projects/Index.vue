<script setup lang="ts">
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string;
    technologies: string | null;
    image: string | null;
    link: string | null;
}

defineProps<{
    projects: Project[];
}>();

const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    description: '',
    technologies: '',
    image: '',
    link: '',
});

function saveProject() {
    if (editingId.value !== null) {
        form.put(`/projects/${editingId.value}`, {
            onSuccess: resetForm,
        });
    } else {
        form.post('/projects', {
            onSuccess: resetForm,
        });
    }
}

function editProject(project: Project) {
    editingId.value = project.id;
    form.title = project.title;
    form.description = project.description;
    form.technologies = project.technologies || '';
    form.image = project.image || '';
    form.link = project.link || '';
    form.clearErrors();
}

function resetForm() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
}

function deleteProject(id: number) {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`);
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="mx-auto max-w-5xl space-y-6 p-6">
        <Link href="/dashboard" class="text-green-700 hover:underline">
            ← Back to Dashboard
        </Link>

        <h1 class="text-3xl font-bold">Manage Projects</h1>

        <form
            @submit.prevent="saveProject"
            class="space-y-4 rounded-xl border p-6"
        >
            <h2 class="text-xl font-bold">
                {{ editingId !== null ? 'Edit Project' : 'Add Project' }}
            </h2>

            <div>
                <label>Project Title</label>
                <input
                    v-model="form.title"
                    class="w-full rounded border p-2"
                    placeholder="Enter project title"
                />
                <p class="text-sm text-red-600">
                    {{ form.errors.title }}
                </p>
            </div>

            <div>
                <label>Description</label>
                <textarea
                    v-model="form.description"
                    class="w-full rounded border p-2"
                    placeholder="Enter project description"
                >
                </textarea>
                <p class="text-sm text-red-600">
                    {{ form.errors.description }}
                </p>
            </div>

            <div>
                <label>Technologies</label>
                <input
                    v-model="form.technologies"
                    class="w-full rounded border p-2"
                    placeholder="HTML, CSS, Laravel, Vue"
                />
                <p class="text-sm text-red-600">
                    {{ form.errors.technologies }}
                </p>
            </div>

            <div>
                <label>Image Path (Optional)</label>
                <input
                    v-model="form.image"
                    class="w-full rounded border p-2"
                    placeholder="/images/project.jpg"
                />
                <p class="text-sm text-red-600">
                    {{ form.errors.image }}
                </p>
            </div>

            <div>
                <label>Project Link (Optional)</label>
                <input
                    v-model="form.link"
                    class="w-full rounded border p-2"
                    placeholder="https://github.com/..."
                />
                <p class="text-sm text-red-600">
                    {{ form.errors.link }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="rounded bg-green-700 px-4 py-2 text-white"
            >
                {{ editingId !== null ? 'Update Project' : 'Add Project' }}
            </button>

            <button
                v-if="editingId !== null"
                type="button"
                @click="resetForm"
                class="ml-2 rounded bg-gray-500 px-4 py-2 text-white"
            >
                Cancel
            </button>
        </form>

        <h2 class="text-2xl font-bold">Project List</h2>

        <p v-if="projects.length === 0">No projects added yet.</p>

        <div
            v-for="project in projects"
            :key="project.id"
            class="space-y-2 rounded-xl border p-5"
        >
            <h3 class="text-xl font-bold">
                {{ project.title }}
            </h3>

            <p>{{ project.description }}</p>
            <p>{{ project.technologies }}</p>

            <button
                @click="editProject(project)"
                class="rounded bg-blue-600 px-4 py-2 text-white"
            >
                Edit
            </button>

            <button
                @click="deleteProject(project.id)"
                class="ml-2 rounded bg-red-600 px-4 py-2 text-white"
            >
                Delete
            </button>
        </div>
    </div>
</template>
