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
        <title>document req select</title>
      </Head>

      <div>
        <h2>REQUEST A DOCUMENT</h2>
        <h4>WHAT DO YOU NEED?</h4>

        
        <Link :href="route('document_request_description_employee')">
          BARANGAY ID
        </Link> <br>
        <Link :href="route('document_request_description_employee')">
          BARANGAY CERTIFICATE
        </Link> <br>
        <Link :href="route('document_request_description_employee')">
          CEDULA
        </Link> <br>
        <Link :href="route('document_request_description_employee')">
          BARANGAY BUSINESS PERMIT
        </Link> <br>
        <Link :href="route('document_request_description_employee')">
          BARANGAY BUILDING PERMIT
        </Link> <br>
      </div>
      
      
    </LayoutEmployee>
</template>

<script>

// const documents = [
//   'BARANGAY ID',
//   'BARANGAY CERTIFICATE',
//   'CEDULA',
//   'BARANGAY BUSINESS PERMIT',
//   'BARANGAY BUILDING PERMIT',
// ];

// function goToDescription(documentType) {
//   router.visit(route('document_request_description_resident', { type: documentType }))
// }
</script>