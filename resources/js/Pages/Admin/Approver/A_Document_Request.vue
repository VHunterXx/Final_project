<script setup>
    import { ref } from 'vue'
    import { Link } from '@inertiajs/vue3'
    import { Head } from '@inertiajs/vue3'
    import { router } from '@inertiajs/vue3'
    import LayoutApprover from '@/Layouts/LayoutApprover.vue'

</script>

<template>
    <LayoutApprover>

        <template #navigation>
            <!-- Navigation Buttons -->
            <nav class="flex-grow flex flex-col justify-center space-y-2 px-6">
                <Link :href="route('dashboard_approver')" class="nav-button">Dashboard</Link>
                <Link :href="route('document_request_approver')" class="active">Document Request</Link>
                <Link :href="route('register_request_approver')" class="nav-button">Register Request</Link>
                <Link :href="route('history_approver')" class="nav-button">History</Link>
            </nav>
        </template>

        <h1>iKonek176B</h1>

        <div class="top-menu">
            <h4>DOCUMENT REQUEST</h4>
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

        <div class="p-4 max-w-3xl mx-auto">
            <!-- Request Card -->
            <div class="bg-white shadow-md rounded-lg p-4">
                <div class="flex justify-between items-center mb-4">
                    <!-- Left Side -->
                    <div class="flex items-center space-x-4">
                        <img src="/profile.jpg" class="w-14 h-14 rounded-full" alt="Profile" />
                        <div>
                            <h2 class="font-semibold">John Doe</h2>
                            <p class="text-sm text-gray-600">Resident</p>
                        </div>
                    </div>
                    <!-- Right Side -->
                    <p class="text-sm text-gray-500">07/31/2025</p>
                </div>

                <!-- Bottom Description and Button -->
                <div class="mt-2">
                    <p class="text-gray-700">Requesting a copy of my Cedula for employment verification purposes.</p>
                    <button @click="openModal" class="mt-4 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
                    View Request
                    </button>
                </div>
            </div>

            <!-- Modal Popup -->
            <div v-if="isModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-2xl relative">
                    <!-- Close Button -->
                    <button @click="closeModal" class="absolute top-2 right-2 text-gray-600 hover:text-red-500">
                    &#10005;
                    </button>

                    <div class="flex space-x-4 mb-4">
                        <!-- Left Side -->
                        <div class="flex-shrink-0 w-1/4 text-center">
                            <img src="/profile.jpg" class="w-20 h-20 rounded-full mx-auto" alt="Profile" />
                            <h3 class="mt-2 font-semibold">John Doe</h3>
                            <p class="text-sm text-gray-600">Document Request</p>
                        </div>

                        <div class="flex-shrink-0 w-1/2 text-center">

                        </div>
                        
                            <!-- Right Side -->
                        <div class="w-1/4 flex flex-col items-center justify-center">
                            <button class="bg-gray-200 hover:bg-gray-300 text-sm py-2 px-4 rounded">View Upload</button>
                        </div>


                            
                    </div>

                    <div class="flex space-x-4 mb-4">
                        <!-- Middle -->
                        <div class="flex-1">
                            <p class="mb-4 text-gray-700">
                            I am requesting a certified copy of my Cedula to be submitted to my new employer as part of the hiring
                            requirements. Please process this at the soonest possible time.
                            </p>
                            <textarea placeholder="Leave a comment..." class="w-full p-2 border rounded resize-none" rows="4"></textarea>

                            <div class="flex justify-end mt-4 space-x-2">
                            <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded">Approve</button>
                            <button class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">Decline</button>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        
    </LayoutApprover>
</template>

<script>
const isModalOpen = ref(false)

function openModal() {
  isModalOpen.value = true
}

function closeModal() {
  isModalOpen.value = false
}
</script>

<style scoped>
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