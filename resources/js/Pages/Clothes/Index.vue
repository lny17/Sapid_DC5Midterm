<script setup>
import ClothesLayout from '@/Layouts/ClothesLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ clothes: Array });
</script>

<template>
  <Head title="Clothing Items" />

  <ClothesLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Clothing Items
      </h2>
    </template>

    <div class="mb-6">
      <Link
        :href="route('clothes.create')"
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
      >
        Add New Clothing Item
      </Link>
      <Link
        :href="route('dashboard')"
        class="ml-4 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
      >
        Back to Dashboard
      </Link>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white border border-gray-300">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">ID</th>
            <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Name</th>
            <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Description</th>
            <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Price</th>
            <th class="py-3 px-4 border-b text-left font-semibold text-gray-700">Created At</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="item in clothes"
            :key="item.id"
            class="hover:bg-gray-50 transition duration-150"
          >
            <td class="py-3 px-4 border-b">{{ item.id }}</td>
            <td class="py-3 px-4 border-b font-medium">{{ item.name }}</td>
            <td class="py-3 px-4 border-b">{{ item.description }}</td>
            <td class="py-3 px-4 border-b">₱{{ parseFloat(item.price).toFixed(2) }}</td>
            <td class="py-3 px-4 border-b">{{ new Date(item.created_at).toLocaleDateString() }}</td>
          </tr>
          <tr v-if="clothes.length === 0">
            <td colspan="5" class="py-4 text-center text-gray-500">
              No clothing items found. <Link :href="route('clothes.create')" class="text-blue-600 hover:underline">Add one now!</Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </ClothesLayout>
</template>

<style scoped>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
}

tr:hover {
  background-color: #f9fafb;
}
</style>
