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

defineProps({
    domains: {
        type: Array,
    },
})

const isLoading = ref(false)
const users = ref([])
const createDomain = ref(false)
const editDomain = ref(false)
const openCreateDomain = async () => {
    createDomain.value = true;

    await loadUsers()
}
const closeCreateDomain = () => {
    createDomain.value = false;

    form.reset()
}
const openEdit = (id, domain, status) => {
    editDomain.value = true
    form.id = id
    form.domain = domain
    form.status = status
}

const closeEditDomain = () => {
    editDomain.value = false;

    form.reset()
}

const remove = async (id) => {
    if (confirm('Delete domain?')) {
        form.delete(`domains/${id}`)
    }
}

const form = useForm({
    id: '',
    userId: '',
    domain: '',
    status: 0,
});

const statusClass = (status) => {
    switch (status) {
        case 1:
            return 'bg-green-500/20 text-green-400'
        case 2:
            return 'bg-yellow-500/20 text-yellow-400'
        case 0:
            return 'bg-gray-500/20 text-gray-400'
        default:
            return 'bg-gray-700 text-gray-300'
    }
}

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

function handleCreateDomain() {
    form.post(route('domains.store'), {
        onFinish: function () {
            form.reset()
            closeCreateDomain()
        }
    })
}

function handleEditDomain() {
    form.put(route('domains.update', { 'domain': form.id }), {
        onFinish: function () {
            form.reset()
            closeEditDomain()
        }
    })
}

const loadUsers = async () => {
    isLoading.value = true;

    try {
        const response = await axios.get('users')

        users.value = response.data
        isLoading.value = false
    } catch (e) {
        alert(e.message)
    }
}
</script>

<template>
    <Head title="Domains" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Domains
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
                                    @click="openCreateDomain"
                                >
                                    + Add Domain
                                </button>
                            </div>
                            <div class="rounded-2xl shadow-lg overflow-hidden">
                                <div v-if="!domains.length" class="p-6 text-center text-gray-500">
                                    No domains yet
                                </div>

                                <table v-else class="w-full border-collapse">
                                    <thead class="text-gray-400 text-sm">
                                    <tr>
                                        <th class="text-left px-6 py-4">ID</th>
                                        <th class="text-left px-6 py-4">Domain</th>
                                        <th class="text-left px-6 py-4">User</th>
                                        <th class="text-left px-6 py-4">Status</th>
                                        <th class="text-left px-6 py-4">Last Checked At</th>
                                        <th class="text-right px-6 py-4">Actions</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    <tr
                                        v-for="d in domains"
                                        :key="d.id"
                                        class="border-t border-gray-800 hover:bg-gray-800/60 transition"
                                    >
                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.id }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.domain }}
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.name }}
                                        </td>

                                        <td class="px-6 py-4">
                                          <span
                                              :class="statusClass(d.status)"
                                              class="px-3 py-1 text-xs rounded-full font-medium"
                                          >
                                            {{ statusText(d.status) }}
                                          </span>
                                        </td>

                                        <td class="px-6 py-4 text-gray-400">
                                            {{ d.last_checked_at }}
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <button
                                                @click="openEdit(d.id, d.domain, d.status)"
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

        <Modal :show="createDomain" @close="closeCreateDomain">
            <div class="p-6">
                <h2
                    class="text-lg font-medium text-gray-900"
                >
                    Create new domain
                </h2>

                <form @submit.prevent="handleCreateDomain">
                    <div class="mt-6">
                        <select name="userId" id="userId" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mt-1 block w-full" v-model="form.userId">
                            <option disabled value="">Choose user</option>
                            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.userId" />
                    </div>
                    <div class="mt-6">
                        <InputLabel for="domain" value="Domain" />
                        <TextInput
                            id="domain"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.domain"
                            required
                            placeholder="https://"
                        />
                        <InputError class="mt-2" :message="form.errors.domain" />
                    </div>

                    <div class="mt-6">
                        <select name="status" id="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mt-1 block w-full" v-model="form.status">
                            <option disabled value="">Choose status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.status" />
                    </div>

                    <div class="mt-6 flex justify-end">
                        <SecondaryButton @click="closeCreateDomain">
                            Cancel
                        </SecondaryButton>

                        <PrimaryButton
                            class="ms-3"
                            :disabled="isLoading || form.processing"
                        >
                            Create domain
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>

        <Modal :show="editDomain" @close="closeEditDomain">
            <div class="p-6">
                <h2
                    class="text-lg font-medium text-gray-900"
                >
                    Edit "{{ form.domain }}" domain
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    Once your account is deleted, all of its resources and data
                    will be permanently deleted. Please enter your password to
                    confirm you would like to permanently delete your account.
                </p>

                <form @submit.prevent="handleEditDomain">
                    <div class="mt-6">
                        <InputLabel for="domain" value="Domain" />
                        <TextInput
                            id="domain"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.domain"
                            required
                            placeholder="https://"
                        />
                        <InputError class="mt-2" :message="form.errors.domain" />
                    </div>

                    <div class="mt-6">
                        <select name="status" id="status" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mt-1 block w-full" v-model="form.status">
                            <option disabled value="">Choose status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.status" />
                    </div>

                    <div class="mt-6 flex justify-end">
                        <SecondaryButton @click="closeEditDomain">
                            Cancel
                        </SecondaryButton>

                        <PrimaryButton
                            class="ms-3"
                            :disabled="isLoading || form.processing"
                        >
                            Update domain
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
