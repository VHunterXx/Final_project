<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref } from 'vue';
  // import { route } from 'ZiggyVue'
</script>


<template>

    <div>
        <!-- Header -->
        <div class="header">
        <span>📱</span> iKONEK176B
        </div>

        <!-- Menu -->
        <div class="menu-container">
            <div class="dots" @click="toggleMenu">⋮</div>
            <div class="dropdown" v-show="menuVisible">
                <Link :href="route('help_center_resident')">Help Center</Link>
                <br>
                <a href="/resident_term_condition">Terms & Conditions</a><br>

                <Link class="register-btn" :href="route('login')">LOG OUT</Link> <br>
            </div>
        </div>

        <!-- Navigation Bar -->
        <div class="navbar">
            <Link :href="route('login')">LOG IN</Link>
            <Link :href="route('registration_resident')">REGISTER</Link>
        </div>

        <!-- Slot (for dynamic content) -->
        <div class="tabs">
            <Link :href="route('guest_announcement')">ANNOUNCEMENTS</Link>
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

    </div>
</template>

<script>
    const menuVisible = ref(false);

    function toggleMenu() {
    menuVisible.value = !menuVisible.value;
    }

    function logout() {
    router.visit(route('login'));
    }

    function goTo(name) {
    router.visit(route(name));
    }

</script>

<style>

</style>