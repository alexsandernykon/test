<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head, useForm} from '@inertiajs/vue3';
import SecondaryButton from "@/Components/SecondaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import Modal from "@/Components/Modal.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";
import {ref} from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import NumberInput from "@/Components/NumberInput.vue";

defineProps({
    list: {
        type: Array,
    },
})

const isLoading = ref(false)
const modal = ref(false)
const open = async () => {
    modal.value = true
}
const close = () => {
    modal.value = false

    form.reset()
}
const openEdit = (object) => {
    modal.value = true
    form.id = object.id
    form.name = object.name
    form.method = object.method
    form.enabled = object.enabled
    form.timeout_seconds = object.timeout_seconds
    form.interval_seconds = object.interval_seconds
}

const remove = async (id) => {
    if (confirm('Delete domain check?')) {
        form.delete(`domain-check/${id}`)
    }
}

const form = useForm({
    id: '',
    name: '',
    enabled: 0,
    method: '',
    timeout_seconds: 500,
    interval_seconds: 300
});

const statusText = (status) => {
    switch (status) {
        case 1:
            return 'Active'
        case 0:
            return 'Inactive'
        default:
            return 'Inactive'
    }
}

function handleForm() {
    if (form.id) {
        form.put(route('domain-check.update', { 'domain': form.id }), {
            onFinish: function () {
                form.reset()
                close()
            }
        })
    } else {
        form.post(route('domain-check.store'), {
            onFinish: function () {
                form.reset()
                close()
            }
        })
    }
}

function handleEdit() {

}
</script>

<template>
    <Head title="Domain check settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Domain check settings
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg"
                >
                    <div class="p-6 text-gray-900">
                        <div class="p-6 min-h-screen text-white">
                            <div class="flex justify-between items-center mb-6">
                                <button
                                    class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded-xl transition shadow-lg"
                                    @click="open"
                                >
                                    + Add domain check
                                </button>
                            </div>
                            <div class="rounded-2xl shadow-lg overflow-hidden">
                                <div v-if="!list.length" class="p-6 text-center text-gray-500">
                                    No domain check yet
                                </div>

                                <table v-else class="w-full border-collapse">
                                    <thead class="text-gray-400 text-sm">
                                    <tr>
                                        <th class="text-left px-6 py-4">Name</th>
                                        <th class="text-left px-6 py-4">Method</th>
                                        <th class="text-left px-6 py-4">Enabled</th>
                                        <th class="text-left px-6 py-4">Interval (sec)</th>
                                        <th class="text-left px-6 py-4">Timeout (sec)</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <tr
                                        v-for="d in list"
                                        :key="d.id"
                                        class="border-t border-gray-800 hover:bg-gray-800/60 transition"
                                    >
                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.name }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.method }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ statusText(d.enabled) }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.interval_seconds }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.timeout_seconds }}
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <button
                                                @click="openEdit(d)"
                                                class="px-3 py-1 bg-blue-600 hover:bg-blue-500 rounded-lg text-sm"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                @click="remove(d.id)"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded-lg text-sm"
                                            >
                                                Delete
                                            </button>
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

        <Modal :show="modal" @close="close">
            <div class="p-6">
                <h2
                    class="text-lg font-medium text-gray-900"
                    v-if="!form.id"
                >
                    Create new domain
                </h2>
                <h2
                    class="text-lg font-medium text-gray-900"
                    v-else
                >
                    Update domain check - "{{ form.name }}"
                </h2>

                <form @submit.prevent="handleForm">
                    <div class="mt-6">
                        <InputLabel for="name" value="name" />
                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.name"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div class="mt-6">
                        <select name="method" id="method" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mt-1 block w-full" v-model="form.method">
                            <option disabled value="">Choose method</option>
                            <option value="GET">GET</option>
                            <option value="HEAD">HEAD</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.method" />
                    </div>

                    <div class="mt-6">
                        <InputLabel for="interval_seconds" value="Interval (sec)" />
                        <NumberInput
                            id="interval_seconds"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.interval_seconds"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.interval_seconds" />
                    </div>

                    <div class="mt-6">
                        <InputLabel for="timeout_seconds" value="Timeout (sec)" />
                        <NumberInput
                            id="timeout_seconds"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.timeout_seconds"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.timeout_seconds" />
                    </div>

                    <div class="mt-6">
                        <select name="enabled" id="enabled" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mt-1 block w-full" v-model="form.enabled">
                            <option disabled value="">Choose enabled</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.enabled" />
                    </div>

                    <div class="mt-6 flex justify-end">
                        <SecondaryButton @click="close">
                            Cancel
                        </SecondaryButton>

                        <PrimaryButton
                            class="ms-3"
                            :disabled="isLoading || form.processing"
                            v-if="!form.id"
                        >
                            Create domain check
                        </PrimaryButton>
                        <PrimaryButton
                            class="ms-3"
                            :disabled="isLoading || form.processing"
                            v-else
                        >
                            Update domain check
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
