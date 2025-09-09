<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
</script>

<template>
    

    <h1>Login website for differen users</h1>
    <Link :href="route('login')">Resident</Link><br>
    <Link :href="route('login_employee')">Employee</Link><br>
    <Link :href="route('login_moderator')">Moderator</Link><br>
    <Link :href="route('login_approver')">Approver</Link><br>
    <Link :href="route('login_admin')">System Admin</Link><br>
</template>