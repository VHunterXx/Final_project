<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref, computed, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'
  import  LayoutResident  from '@/Layouts/LayoutResident.vue';
</script>

<template>
    <div>
        <img class="header-img" src="/f904be2e-8f1d-46a1-a0f8-9341af1c698f.png" alt="Header image" />
        
        <Link :href="route('document_request_select_resident')" class="register-btn">Back</Link>
            
        

        <div class="container">
            <h1>REGISTRATION FORM</h1>
            <br />

            <form @submit.prevent>
                <h3>Personal Information</h3>
                <div class="Names">
                    <input v-model="form.lName" type="text" placeholder="Last Name" />
                    <input v-model="form.fName" type="text" placeholder="First Name" />
                    <input v-model="form.mName" type="text" placeholder="Middle Name" />
                    <select v-model="form.suffix">
                        <option disabled value="">Suffix</option>
                        <option>Jr.</option>
                        <option>Sr.</option>
                        <option>III</option>
                        <option>IV</option>
                        <option>None</option>
                    </select>
                </div>

                <div class="Personal-info">
                    <input v-model="form.dob" type="date" required />
                    <select v-model="form.sex">
                        <option disabled value="">Sex</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                    <select v-model="form.civilStatus">
                        <option disabled value="">Civil Status</option>
                        <option>Married</option>
                        <option>Single</option>
                    </select>
                    <select v-model="form.role">
                        <option disabled value="">Role</option>
                        <option>User</option>
                        <option>Official</option>
                    </select>
                </div>

                <br />
                <h3>Contact Information</h3>
                <div class="contact-info">
                    <span class="prefix">+63</span>
                    <input v-model="form.fContact" type="tel" maxlength="10" placeholder="Primary Number" required /><br />
                    <span class="prefix">+63</span>
                    <input v-model="form.sContact" type="tel" maxlength="10" placeholder="Secondary Number (Optional)" /><br />
                    <input v-model="form.otp" type="tel" placeholder="SENT OTP Code" />
                    <button type="button" @click="resendOtp">RESEND</button>
                </div>

                <br />
                <h3>Proof of Intent</h3>
                <div>
                    <select v-model="form.idType">
                        <option disabled value="">Type of Identification</option>
                        <option>1</option>
                        <option>6</option>
                    </select>
                    <button type="button">UPLOAD</button>
                    <br />
                    <textarea v-model="form.proofText"></textarea>
                </div>

                <br />
                <!-- <button type="button" @click="goToSubmission">Submit</button> -->
                 <Link :href="route('document_request_submission_resident')">Submit</Link>
            </form>
        </div>
    </div>
</template>

<script>
const form = ref({
  lName: '',
  fName: '',
  mName: '',
  suffix: '',
  dob: '',
  sex: '',
  civilStatus: '',
  role: '',
  fContact: '',
  sContact: '',
  otp: '',
  idType: '',
  proofText: ''
})

const goToLogin = () => {
  router.visit('/login')
}

const resendOtp = () => {
  alert('OTP resent.')
}

const goToSubmission = () => {
  router.visit('/resident_document_request_submission')
}
</script>