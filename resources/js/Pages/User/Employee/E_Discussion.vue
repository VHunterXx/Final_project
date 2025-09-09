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
            <Link :href="route('announcement_employee')">ANNOUNCEMENTS</Link>
            <Link href="#" class="active">DISCUSSIONS</Link>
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
        <!-- Post content goes here -->
        </div>

        <br>

        <div>
            <button type="button" @click="router.visit(route('discussion_addpost_employee'))">
                ADD POST
            </button>

            
        </div>
    </LayoutEmployee>
</template>

<script>
    
</script>

<style>

</style>