<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head, usePage } from '@inertiajs/vue3'
  import { computed, ref } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
  import  LayoutResident  from '@/Layouts/LayoutResident.vue';

  // get Inertia page props
    const page = usePage()
    const authUser = computed(() => page.props.value.auth?.user ?? null)


    // UI state
    const sort = ref('NEWEST')
    const filter = ref('ALL')
    const search = ref('')
</script>


<template>
    <LayoutResident>
        <Head>
            <title>Discussion</title>
        </Head>

        

        <div class="tabs">
            <Link :href="route('announcement_resident')">ANNOUNCEMENTS</Link>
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
            <div class="welcome" v-if="authUser">
                <p>Welcome, {{ authUser.name }}</p>
                <p>Primary contact: {{ authUser.primary_contact }}</p>
                <p>Role: {{ authUser.role_id }}</p>
            </div>
        </div>

        <br>

        <div>
            <button type="button" @click="router.visit(route('discussion_addpost_resident'))">
                ADD POST
            </button>

            
        </div>
    </LayoutResident>
</template>

<script>
    
</script>

<style>

</style>