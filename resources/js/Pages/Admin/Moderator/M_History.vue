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
                <Link :href="route('postRequest_moderator')" class="nav-button">Post Request</Link>
                <Link :href="route('report_moderator')" class="nav-button">Report</Link>
                <Link :href="route('users_moderator')" class="nav-button">Users</Link>
                <Link :href="route('history_moderator')" class="active">History</Link>
            </nav>
        </template>

        <h1>iKonek176B</h1>

        <div class="top-menu">
            <h4>HISTORY</h4>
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

        <div class="user-table-container p-4">
          <table class="w-full text-sm text-left text-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-green-500 text-white">
              <tr>
                <th class="px-4 py-2">Profile Picture</th>
                <th class="px-4 py-2">Full Name</th>
                <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">Activity</th>
                <th class="px-4 py-2">Action</th>
                <th class="px-4 py-2">Moderator</th>
                <th class="px-4 py-2">Date</th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr
                v-for="(user, index) in users"
                :key="index"
                class="border-b hover:bg-gray-100"
              >
                <td class="px-4 py-2">
                  <img :src="user.avatar" alt="Avatar" class="w-10 h-10 rounded-full" />
                </td>
                <td class="px-4 py-2">{{ user.name }}</td>
                <td class="px-4 py-2 uppercase">{{ user.role }}</td>
                <td class="px-4 py-2">{{ user.activity }}</td>
                <td class="px-4 py-2">{{ user.action }}</td>
                <td class="px-4 py-2">{{ user.moderator }}</td>
                <td class="px-4 py-2">{{ user.date }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="users.length === 0" class="text-center text-gray-500 mt-4">
          No users found.
        </div>
        
    </LayoutModerator>
</template>

<script>

const users = ref([
  {
    name: 'John Rey Santiago',
    role: 'Resident',
    activity: 'Post Request',
    action: 'Approved',
    moderator: 'Shawn C.',
    date: '05/31/2025',
    avatar: '/avatars/john.png',
  },
  {
    name: 'Joshua Rodriguez',
    role: 'Resident',
    activity: 'Post Request',
    action: 'Deleted',
    moderator: 'Rave C.',
    date: '04/01/2025',
    avatar: '/avatars/joshua.png',
  },
])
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