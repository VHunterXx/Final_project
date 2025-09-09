<script setup>
    import { ref } from 'vue'
    import { Link } from '@inertiajs/vue3'
    import { Head } from '@inertiajs/vue3'
    import { router } from '@inertiajs/vue3'
    import LayoutModerator from '@/Layouts/LayoutModerator.vue'

</script>

<template>
    <LayoutModerator>

        <template #navigation>
            <!-- Navigation Buttons -->
            <nav class="flex-grow flex flex-col justify-center space-y-2 px-6">
                <Link :href="route('dashboard_moderator')" class="active">Dashboard</Link>
                <Link :href="route('postRequest_moderator')" class="nav-button">Post Request</Link>
                <Link :href="route('report_moderator')" class="nav-button">Report</Link>
                <Link :href="route('users_moderator')" class="nav-button">Users</Link>
                <Link :href="route('history_moderator')" class="nav-button">History</Link>
            </nav>
        </template>

        <h1>iKonek176B</h1>

        <div class="top-menu">
            <h4>DASHBOARD</h4>
        </div>

        <div class="post-request">
            <div class="post-request-identifier">
                <h1>Total Post Request</h1>
            </div>
            <div class="post-request-number">
                <h1>1201</h1>
            </div>
            <div class="post-request-analytic">
                <h1>analytic</h1>
            </div>
        </div>

        <div class="report">
            <div class="report-identifier">
                <h1>Total Reports</h1>
            </div>
            <div class="report-number">
                <h1>1201</h1>
            </div>
            <div class="report-analytic">
                <h1>analytic</h1>
            </div>
        </div>
        <br></br>
        <div class="users-analytic">
            <div class="registered-resident">
                <div class="resident-identifier">
                    <h1>REGISTERED RESIDENT</h1>
                    <h6>Date</h6>                    
                </div>
                <div class="resident-number">
                    <h1>1201</h1>
                </div>
            </div>

            <div class="registered-employee">
                <div class="employee-identifier">
                    <h1>REGISTERED Employee</h1>
                    <h6>Date</h6>                    
                </div>
                <div class="employee-number">
                    <h1>1201</h1>
                </div>
            </div>

            <h1>Analytic</h1>
        </div>
        
    </LayoutModerator>
</template>

<style>
.nav-button {
  width: 100%;
  text-align: left;
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  background-color: #f9f9f9;
  transition: background-color 0.2s;
}

.active {
  width: 100%;
  text-align: left;
  padding: 0.75rem 1rem;
  border-radius: 0.375rem;
  background-color: #f3b008;
  transition: background-color 0.2s;
}

.nav-button:hover {
  background-color: #ececec;
}
</style>