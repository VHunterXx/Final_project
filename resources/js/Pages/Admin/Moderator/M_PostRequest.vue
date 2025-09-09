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
                <Link :href="route('dashboard_moderator')" class="nav-button">Dashboard</Link>
                <Link :href="route('postRequest_moderator')" class="active">Post Request</Link>
                <Link :href="route('report_moderator')" class="nav-button">Report</Link>
                <Link :href="route('users_moderator')" class="nav-button">Users</Link>
                <Link :href="route('history_moderator')" class="nav-button">History</Link>
            </nav>
        </template>

        <h1>iKonek176B</h1>

        <div class="top-menu">
            <h4>DASHBOARD</h4>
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
        </div>

        <div class="max-w-3xl mx-auto p-4 bg-white shadow rounded-lg border">
            <div class="flex justify-between items-start">
            <!-- Profile + Info -->
            <div class="flex items-center space-x-4">
                <img src="/images/avatar.jpg" alt="Profile" class="w-14 h-14 rounded-full" />
                <div>
                <h2 class="font-bold text-lg">Jane Doe</h2>
                <p class="text-sm text-gray-500">Resident</p>
                </div>
            </div>

            <!-- Date -->
            <div class="text-sm text-gray-500">July 30, 2025</div>
            </div>

            <!-- Description -->
            <div class="mt-4 text-gray-700">
            I would like to request a Cedula for employment purposes. Please let me know if any additional information is needed.
            </div>
            
            <!-- Action Buttons -->
            <div class="mt-4 flex space-x-4">
                <button @click="openModal('approve')" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Approve
                </button>
                <button @click="openModal('delete')" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Delete
                </button>
            </div>

            <!-- Modal -->
            <div v-if="modalVisible" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
                <div class="bg-white p-6 rounded-lg shadow-lg w-80 relative">
                    <button @click="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-black">&times;</button>
                    <h2 class="text-xl font-semibold mb-4">Request {{ modalAction === 'approve' ? 'Approved' : 'Deleted' }}</h2>
                    <p class="text-gray-600 mb-4">
                    This post has been <span class="font-semibold">{{ modalAction }}</span>.
                    </p>
                </div>
            </div>
        </div>
        
    </LayoutModerator>
</template>

<script>
const modalVisible = ref(false)
const modalAction = ref('')

function openModal(action) {
  modalAction.value = action
  modalVisible.value = true
}

function closeModal() {
  modalVisible.value = false
  modalAction.value = ''
}
</script>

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