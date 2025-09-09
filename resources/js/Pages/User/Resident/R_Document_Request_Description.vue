<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { usePage } from '@inertiajs/vue3'
  import { ref } from 'vue';
  import { computed } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
  import  LayoutResident  from '@/Layouts/LayoutResident.vue';


  const page = usePage();
  const documentType = computed(() => page.props.type || 'CEDULA');
</script>

<template>
    <LayoutResident>
        <Head>
            <title>document req description  - {{ documentType }}</title>
        </Head>

        
         
        <div class="p-6 max-w-2xl mx-auto space-y-4">
        <Link :href="route('document_request_select_resident')" class="text-blue-600 underline">Back</Link>

        <h2 class="text-2xl font-bold">{{ documentType }}</h2>

        <div>
          <h3 class="text-lg font-semibold">Description:</h3>
          <p>
            The CEDULA, or Community Tax Certificate, is a document required for legal and business purposes. It certifies that an individual has paid community tax and is often used in transactions with government agencies.
          </p>
        </div>

        <div>
          <h3 class="text-lg font-semibold">Requirements:</h3>
          <ul class="list-disc ml-6">
            <li>Valid Government-issued ID</li>
            <li>Tax declaration (if applicable)</li>
            <li>Proof of residency</li>
          </ul>
        </div>

        <div class="flex gap-4 mt-6">
          <Link
            :href="route('document_request_form_resident', { type: documentType, mode: 'single' })"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded"
          >
            FOR MYSELF
          </Link>

          <Link
            :href="route('document_request_form_resident', { type: documentType, mode: 'someone' })"
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
          >
            FOR SOMEONE ELSE
          </Link>
        </div>
      </div>

    </LayoutResident>
</template>

