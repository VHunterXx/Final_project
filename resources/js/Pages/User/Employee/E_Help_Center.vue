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
        <title>Help Center</title>
      </Head>

      <div class="p-4 max-w-md mx-auto">
        <h2 class="text-center font-bold text-xl mb-4 text-green-700">HELP CENTER</h2>

        <div class="mb-6">
          <h3 class="font-semibold text-lg mb-2">FAQs</h3>
          <div class="space-y-2">
            <div v-for="(faq, index) in faqs" :key="index" class="border rounded">
              <button
                @click="toggleFAQ(index)"
                class="w-full flex justify-between items-center px-3 py-2 text-left font-medium bg-white"
              >
                <span>{{ faq.question }}</span>
                <span class="text-green-500">{{ faq.open ? '▲' : '▼' }}</span>
              </button>
              <div v-if="faq.open" class="px-3 pb-2 text-sm text-gray-700">{{ faq.answer }}</div>
            </div>
          </div>
        </div>

        <div class="mb-6">
          <h3 class="font-semibold text-lg mb-1">Contact Us</h3>
          <p class="flex items-center gap-2 text-sm mb-1">
            <span>📞</span> +639183076338
          </p>
          <p class="flex items-center gap-2 text-sm">
            <span>📧</span> ikonak176b@dev.ph
          </p>
        </div>

        <div>
          <h3 class="font-semibold text-lg mb-2">Send us a message</h3>
          <textarea
            v-model="message"
            placeholder="Add your message here..."
            class="w-full border p-2 rounded mb-2 h-24"
          ></textarea>
          <button
            @click="submitMessage"
            class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600"
          >
            Submit
          </button>
        </div>
      </div>
    </LayoutEmployee>>
</template>

<script>
const faqs = ref([
  {
    question: 'Ilang araw bago ma-accept ang document request?',
    answer: 'Karaniwan ay 2-3 araw bago ma-approve ang request.',
    open: false,
  },
  {
    question: 'Bakit hindi natatanggap ang document request ko?',
    answer: 'Siguraduhing tama ang mga impormasyon at requirements na ipinasa.',
    open: false,
  },
  {
    question: 'Paano makita ang mga bagong announcement?',
    answer: 'Makikita ito sa Home page ng inyong resident dashboard.',
    open: false,
  },
  {
    question: 'Paano palitan ang aking profile picture?',
    answer: 'Pumunta sa Profile tab at i-click ang Edit Profile.',
    open: false,
  },
  {
    question: 'Paano mag post sa discussions section?',
    answer: 'Pumunta sa Discussions at i-click ang "New Post".',
    open: false,
  },
]);

const toggleFAQ = (index) => {
  faqs.value[index].open = !faqs.value[index].open;
};

const message = ref('');
const submitMessage = () => {
  if (message.value.trim()) {
    alert('Message submitted: ' + message.value);
    message.value = '';
  }
};
</script>