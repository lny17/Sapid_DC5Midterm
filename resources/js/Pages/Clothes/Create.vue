<script setup>
import ClothesLayout from '@/Layouts/ClothesLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  description: '',
  price: '',
});

const submit = () => {
  form.post(route('clothes.store'), {
    onSuccess: () => form.reset(),
  });
};
</script>

<template>
  <Head title="Create New Clothing Item" />

  <ClothesLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Create New Clothing Item
      </h2>
    </template>

    <div class="max-w-2xl mx-auto">
      <div class="mb-6">
        <Link
          :href="route('clothes.index')"
          class="text-blue-600 hover:text-blue-800 font-medium"
        >
          ← Back to Clothing Items
        </Link>
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-lg shadow p-6">
        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
            Name
          </label>
          <input
            v-model="form.name"
            id="name"
            type="text"
            required
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            placeholder="Enter item name"
          />
          <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
        </div>

        <div class="mb-4">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
            Description
          </label>
          <textarea
            v-model="form.description"
            id="description"
            required
            rows="4"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            placeholder="Enter item description"
          ></textarea>
          <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
        </div>

        <div class="mb-6">
          <label class="block text-gray-700 text-sm font-bold mb-2" for="price">
            Price (₱)
          </label>
          <input
            v-model="form.price"
            id="price"
            type="number"
            step="0.01"
            min="0"
            required
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            placeholder="Enter price in pesos"
          />
          <p v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</p>
        </div>

        <div class="flex items-center justify-between">
          <button
            type="submit"
            :disabled="form.processing"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline disabled:opacity-50"
          >
            {{ form.processing ? 'Saving...' : 'Save Item' }}
          </button>
        </div>
      </form>
    </div>
  </ClothesLayout>
</template>
