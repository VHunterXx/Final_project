
<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref, computed, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3'
  import LayoutEmployee  from '@/Layouts/LayoutEmployee.vue';
</script>

<template>
    <LayoutEmployee>
        <Head>
            <title>Discussion</title>
        </Head>

        <div class="tabs">
            <Link href="#">ACTIVITIES</Link>
            <Link :href="route('notification_request_employee')" class="active">REQUEST</Link>
        </div>

        <div class="filter-bar">
            <select v-model="sort">
                <option disabled selected>NEWEST</option>
                <option>RELEVANT</option>
                <option>NEWEST</option>
                <option>OLDEST</option>
            </select>

            <input type="text" v-model="search" placeholder="🔍 Search..." />
        </div>

        <br />

        <div class="post">
        <!-- Posts or requests will be rendered here dynamically -->
        </div>
    </LayoutEmployee>>
</template>

<script>
const selectedSort = ref('')
const searchQuery = ref('')
</script>