<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="min-h-screen flex flex-col">

    <header class="flex justify-between items-center p-6 bg-gray-100 shadow">

      <div class="flex items-center space-x-2">
        <img src="clothlogo.jpg" alt="logo" class="h-10 w-10 rounded-full object-cover" />
        <span class="text-xl font-bold">Lenny's Clothes Shop</span>
      </div>

      <!-- Login / Register Buttons -->
      <div class="flex space-x-4">
        <Link
          href="/login"
          class="text-gray-700 hover:text-blue-600 font-semibold"
        >
          Login
        </Link>
        <Link
          href="/register"
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        >
          Register
        </Link>
      </div>
    </header>


    <main class="flex-1 flex flex-col justify-center items-center p-10 text-center">
      <h1 class="text-4xl font-bold">Welcome to Lenny's Clothes Shop</h1>
      <p class="mt-2 text-gray-600">Your online clothing store</p>
    </main>
  </div>
</template>
