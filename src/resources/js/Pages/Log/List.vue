<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';

defineProps({
    list: {
        type: Array,
    },
})
</script>

<template>
    <Head title="Logs" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Logs
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        <div class="p-6 min-h-screen text-white">
                            <div class="rounded-2xl shadow-lg overflow-hidden">
                                <div v-if="!list.length" class="p-6 text-center text-gray-500">
                                    No logs yet
                                </div>

                                <table v-else class="w-full border-collapse">
                                    <thead class="text-gray-400 text-sm">
                                    <tr>
                                        <th class="text-left px-6 py-4">Info</th>
                                        <th class="text-left px-6 py-4">Error</th>
                                        <th class="text-left px-6 py-4">Response Code</th>
                                        <th class="text-left px-6 py-4">Response Time</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <tr
                                        v-for="d in list"
                                        :key="d.id"
                                        class="border-t border-gray-800 hover:bg-gray-800/60 transition"
                                    >
                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.info }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.error }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.response_code }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.response_time }}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
