<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
  import  LayoutResident  from '@/Layouts/LayoutResident.vue';
</script>


<template>
    <LayoutResident>
        <Head>
            <title>notif request</title>
        </Head>

        <div class="tabs">
            <Link :href="route('notification_activities_resident')" class="active">ACTIVITIES</Link>
            <Link href="#">REQUEST</Link>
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

        <!-- Approved Card (clickable) -->
        <div class="request-card approved">
            <Link
            :href="route('notification_pick_info_resident')"
            class="block w-full h-full"
            >
            <!-- everything inside here is clickable -->
            <div class="request-number">#00235</div>
            <h3>Request for Barangay Certificate</h3>
            <!-- …etc… -->
            </Link>
        </div>
    </LayoutResident>
</template>

<script>
const sort = ref('NEWEST');
const search = ref('');

function goToPickupInfo() {
  router.visit('/notification_pick_info_resident')
}
</script>