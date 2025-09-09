<script setup>
  import { ref } from 'vue'
  import { useForm } from '@inertiajs/vue3'
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { router } from '@inertiajs/vue3'
  import { useForm } from '@inertiajs/vue3'

  const loginUrl = '/login/check'

  const form = useForm({
    phone: '',
    password: '',
  })

  const submit = () => {
    form.post(route('admin.login'))
  }

  function submit() {
    form.post(loginUrl, {
      onError: () => {
        // errors are available in form.errors
      }
    })
  }
</script>

<template>
  <Head title="Login Approver" />
  <div
    class="min-h-screen bg-cover bg-center flex items-center justify-center"
    style="background-image: url('/images/login-bg.png');"
  >
    <div
      class="bg-white rounded-lg shadow-lg p-10 w-full max-w-md text-center border-t-8 border-orange-500"
    >
      <img src="/images/ikonek-logo.png" alt="IKONEK 176B" class="mx-auto w-24 mb-4" />

      <h1 class="text-2xl font-bold text-green-600 mb-2">Welcome!</h1>
      <p class="mb-6 text-gray-600 text-sm">
        Thank you for keeping the platform safe and helpful.
      </p>

      <!-- <form @submit.prevent="submit" class="space-y-4"> -->
      <form @submit.prevent="submit">
        <input
          v-model="form.phone"
          type="email"
          required
          placeholder="Email"
          class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-orange-500"
        />
        <input
          v-model="form.password"
          type="password"
          required
          placeholder="Password"
          class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-orange-500"
        />
        

        <!-- <Link type="submit" :href="route('dashboard_approver')" 
        class="w-full bg-orange-500 text-white py-2 rounded-md font-bold hover:bg-orange-600">
          Login
        </Link> -->

        <button type="submit" class="login-btn" :disabled="form.processing">
          LOGIN
        </button> <br>
      </form>

      <p class="mt-6 text-xs text-gray-500">
        <strong>⚠ Disclaimer:</strong> This portal is exclusive for IKONEK-176B moderators and approvers only.
      </p>
    </div>
  </div>
</template>

<!-- <style scoped>
body {
  font-family: 'Arial', sans-serif;
}
</style> -->
