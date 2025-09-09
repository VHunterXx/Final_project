<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref } from 'vue';
  import { router } from '@inertiajs/vue3'
  import LayoutEmployee  from '@/Layouts/LayoutEmployee.vue';
</script>

<template>
    <LayoutEmployee>
        <Head>
            <title>Discussion</title>
        </Head>

        <div class="tabs">
            <Link href="#" class="active">ANNOUNCEMENTS</Link>
            <Link :href="route('discussion_employee')">DISCUSSIONS</Link>
        </div>

        <div class="filter-bar">
            <select v-model="sort">
                <option disabled selected>NEWEST</option>
                <option>RELEVANT</option>
                <option>NEWEST</option>
                <option>OLDEST</option>
            </select>

            <select v-model="filter">
                <option disabled selected>ALL</option>
                <option>RELEVANT</option>
                <option>NEWEST</option>
                <option>OLDEST</option>
            </select>

            <input type="text" v-model="search" placeholder="🔍 Search..." />
        </div>

        <br>

        <div class="post">
            <!-- Static clickable post -->
            <div class="post-item border rounded p-4 shadow hover:bg-gray-100 transition">
                <Link :href="route('announcement_clickpost_employee', { id: 1 })">
                    <h2 class="text-xl font-semibold">Community Meeting on August 5</h2>
                    <p class="text-gray-600 mt-2">Join us for an important community meeting to discuss future plans and improvements.</p>
                </Link>
            </div>
        </div>

        <div>
            <button type="button" @click="router.visit(route('announcement_addpost_employee'))">
                ADD POST
            </button>
        </div>
    </LayoutEmployee>
</template>