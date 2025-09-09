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
            <title>notif request</title>
        </Head>

        <div class="tabs">
            <Link :href="route('notification_activities_employee')" class="active">ACTIVITIES</Link>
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
            :href="route('notification_pick_info_employee')"
            class="block w-full h-full"
            >
            <!-- everything inside here is clickable -->
            <div class="request-number">#00235</div>
            <h3>Request for Barangay Certificate</h3>
            <!-- …etc… -->
            </Link>
        </div>
    </LayoutEmployee>
</template>

<script>
const sort = ref('NEWEST');
const search = ref('');

function goToPickupInfo() {
  router.visit('/notification_pick_info_employee')
}
</script>