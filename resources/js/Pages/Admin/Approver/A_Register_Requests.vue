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
                <Link :href="route('document_request_approver')" class="nav-button">Document Request</Link>
                <Link :href="route('register_request_approver')" class="active">Register Request</Link>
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
                            <h3 class="mt-2 font-semibold">John Doe</h3>
                            <p class="text-sm text-gray-600">Document Request</p>
                        </div>

                        <!-- Top Middle -->
                        <div class="flex-shrink-0 w-1/4 text-center">
                            <h3>Registering as:</h3>
                            <h1>Resident</h1>
                        </div>

                            <!-- Right Side -->
                        <div class="w-1/4 flex flex-col items-center justify-center">
                            <button class="bg-gray-200 hover:bg-gray-300 text-sm py-2 px-4 rounded">
                                View Proof of Residency
                            </button>
                        </div>
                    </div>

                    <div class="flex space-x-4 mb-4">
                        <!-- Bottom Middle -->
                        <div class="flex-1 space-y-6">
                            <!-- First Row -->
                            <div class="grid grid-cols-5 gap-4 first-row">
                                <div class="birthdate">
                                    <p class="font-semibold">Birthdate:</p>
                                    <p>January 17, 1990</p>
                                </div>
                                <div class="age">
                                    <p class="font-semibold">Age:</p>
                                    <p>25</p>
                                </div>
                                <div class="sex">
                                    <p class="font-semibold">Sex:</p>
                                    <p>Male</p>
                                </div>
                                <div class="civil-status">
                                    <p class="font-semibold">Civil Status:</p>
                                    <p>Single</p>
                                </div>
                                <div class="contact-number">
                                    <p class="font-semibold">Contact Number:</p>
                                    <p>09789932832</p>
                                </div>
                            </div>

                            <!-- Second Row -->
                            <div class="grid grid-cols-3 gap-4 second-row">
                                <div class="occupation">
                                    <p class="font-semibold">Occupation:</p>
                                    <p>Bus Driver</p>
                                </div>
                                <div class="year-barangay">
                                    <p class="font-semibold">Year in Barangay:</p>
                                    <p>20 Years</p>
                                </div>
                                <div class="phase-package">
                                    <p class="font-semibold">Phase and Package:</p>
                                    <p>Phase 2 Package 3</p>
                                </div>
                            </div>

                            <!-- Third Row -->
                            <div class="third-row">
                                <p class="font-semibold">Home Address:</p>
                                <p>Phase 2 Package 3</p>
                            </div>

                            <!-- Comment section -->
                            <textarea placeholder="Leave a comment..." class="w-full p-2 border rounded resize-none" rows="4"></textarea>

                            <div class="flex justify-end mt-4 space-x-2">
                                <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded">Approve</button>
                                <button class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded">Reject</button>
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