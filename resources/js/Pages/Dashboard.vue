<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import DataTable from '@/Components/DataTable.vue';
import TableAction from '@/Components/TableAction.vue';
import { useConfirmation } from '@/Composables/useConfirmation';

const props = defineProps({
    posts: Array,
});

const form = useForm({});
const { confirmAction, successAlert } = useConfirmation();

const deletePost = (id) => {
    confirmAction({
        text: "Postingan ini akan dihapus secara permanen!",
        confirmButtonText: 'Ya, hapus!',
    }).then((result) => {
        if (result.isConfirmed) {
            form.delete(route('posts.destroy', id), {
                onSuccess: () => {
                    successAlert('Terhapus!', 'Postingan Anda telah berhasil dihapus.');
                }
            });
        }
    });
};


const headers = [
  { text: "JUDUL POSTINGAN", value: "title", sortable: true, width: 300 },
  { text: "KATEGORI", value: "category.name", sortable: true },
  { text: "TANGGAL DIBUAT", value: "created_at", sortable: true },
  { text: "AKSI", value: "operation", width: 150 },
];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Postingan Saya</h2>
                <Link :href="route('posts.create')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Tambah Post Baru
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border dark:border-gray-700">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div v-if="posts.length === 0" class="text-center py-10">
                            <p class="text-gray-500 mb-4">Anda belum memiliki postingan apapun.</p>
                            <Link :href="route('posts.create')" class="text-indigo-600 hover:underline">Buat postingan pertama Anda</Link>
                        </div>

                        <div v-else>
                            <DataTable
                                :headers="headers"
                                :items="posts"
                            >
                                <template #item-title="item">
                                    <div class="py-2 truncate-container" :title="item.title">
                                        <div class="font-bold text-gray-400 dark:text-white truncate-text">
                                            {{ item.title }}
                                        </div>
                                    </div>
                                </template>

                                <template #item-category.name="item">
                                    <span v-if="item.category" class="bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ item.category.name }}
                                    </span>
                                </template>

                                <template #item-created_at="item">
                                    <span class="text-gray-500 text-sm">
                                        {{ new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}
                                    </span>
                                </template>

                                <template #item-operation="item">
                                    <div class="flex items-center space-x-2">
                                        <TableAction
                                            :href="route('posts.edit', item.id)"
                                            icon="heroicons:pencil-square"
                                            tooltip="Edit Postingan"
                                            variant="indigo"
                                        />
                                        <TableAction
                                            type="button"
                                            icon="heroicons:trash"
                                            tooltip="Hapus Postingan"
                                            variant="red"
                                            @click="deletePost(item.id)"
                                        />
                                    </div>
                                </template>
                            </DataTable>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
