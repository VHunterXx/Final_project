<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  last_name: '',
  first_name: '',
  middle_name: '',
  suffix: '',
  proofType: '',
  contact_number: '',
  secondary_contact: '',
  password: '',
  password_confirmation: '' // ✅ matches Laravel's confirmed rule
})

function uploadProof() {
  alert('Upload functionality not implemented yet.')
}

function submitForm() {
  form.post(route('account.update'))
}
</script>

<template>
  <div>
    <img class="header-img" src="/f904be2e-8f1d-46a1-a0f8-9341af1c698f.png" alt="Header image" />

    <Link :href="route('login')" class="back-link">Back to Login</Link>

    <form @submit.prevent="submitForm" class="container">
      <h1>FIND ACCOUNT</h1>
      <br />
      <h3>Account Details</h3>
      <div class="Names">
        <input type="text" v-model="form.last_name" placeholder="Last Name" required />
        <input type="text" v-model="form.first_name" placeholder="First Name" required />
        <input type="text" v-model="form.middle_name" placeholder="Middle Name" />
        <select v-model="form.suffix">
          <option value="" disabled>Suffix</option>
          <option value="Jr.">Jr.</option>
          <option value="Sr.">Sr.</option>
          <option value="III">III</option>
          <option value="IV">IV</option>
          <option value="None">None</option>
        </select>
      </div>

      <br />
      <h3>PROOF OF OWNERSHIP</h3>
      <div>
        <select v-model="form.proofType">
          <option value="" disabled>Type of Identification</option>
          <option value="1">1</option>
          <option value="6">6</option>
        </select>
        <button type="button" @click="uploadProof">UPLOAD</button>
      </div>

      <br />
      <h3>REGISTER NEW CONTACT NUMBER</h3>
      <div>
        <span class="prefix">+63</span>
        <input type="tel" v-model="form.contact_number" placeholder="Primary Number" maxlength="10" required />
        <br />
        <span class="prefix">+63</span>
        <input type="tel" v-model="form.secondary_contact" placeholder="Secondary Number (Optional)" maxlength="10" />
        <br />
      </div>

      <br />
      <h3>SET NEW PASSWORD</h3>
      <div>
        <input type="password" v-model="form.password" placeholder="New Password" required />
        <br />
        <input type="password" v-model="form.password_confirmation" placeholder="Confirm New Password" required />
      </div>

      <br />
      <button type="submit">CONFIRM</button>

      <!-- Display validation errors -->
      <div v-if="Object.keys(form.errors).length">
        <ul>
          <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
        </ul>
      </div>
    </form>
  </div>
</template>
