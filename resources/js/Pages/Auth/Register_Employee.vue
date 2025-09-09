<script setup>
import { ref, computed, reactive } from 'vue'
import { Link } from '@inertiajs/vue3'
import { Head } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import { router } from '@inertiajs/vue3'

const form = useForm({
  role_id: '',  
  last_name: '',                
  first_name: '',                
  middle_name: null,
  suffix: null,             
  birthdate: '',            
  sex: '',                
  civil_status: '',             
  contact_number: '',            
  secondary_number: null, 
  password: '',     // <-- server payload includes password
  home_address: '',              
  barangay: 'barangay176B', 
  phase: '',              
  package: null, 
  proof_of_residency: null,
  profile_description: '', 
})

// confirmPassword is local only — won't be sent to backend
const confirmPassword = ref('')

// local client-side validation errors (keeps them separate from form.errors)
const localErrors = reactive({
  password: null,
  confirmPassword: null,
})

// derived/computed
const passwordsMatch = computed(() => form.password === confirmPassword.value)
const canSubmit = computed(() => {
  return form.password.length >= 6 &&
         confirmPassword.value.length >= 6 &&
         passwordsMatch.value
})

// helper to clear client + server errors for a specific field
function clearError(field) {
  if (field === 'password') {
    localErrors.password = null
    // clear server errors for this field too (if any)
    if (form.clearErrors) form.clearErrors('password')
  } else if (field === 'confirmPassword') {
    localErrors.confirmPassword = null
  }
}

// validate live while typing confirm password (and password changes)
function validateMatch() {
  // clear previous client error
  localErrors.confirmPassword = null

  if (!confirmPassword.value) {
    localErrors.confirmPassword = 'Please confirm your password.'
    return
  }

  if (!passwordsMatch.value) {
    localErrors.confirmPassword = 'Passwords do not match.'
  } else {
    localErrors.confirmPassword = null
  }
}

// final submit with client validation first
const submit = () => {
  // reset local errors
  localErrors.password = null
  localErrors.confirmPassword = null

  // client-side checks
  if (form.password.length < 6) {
    localErrors.password = 'Password must be at least 6 characters.'
  }
  if (!confirmPassword.value) {
    localErrors.confirmPassword = 'Please confirm your password.'
  } else if (!passwordsMatch.value) {
    localErrors.confirmPassword = 'Passwords do not match.'
  }

  // if any client errors -> abort
  if (localErrors.password || localErrors.confirmPassword) {
    return
  }

  // all good -> post to server
  form.post(route('register_resident.store'), {
    onError: (errors) => {
      // reset only password fields on server error (mimicking your previous logic)
      form.reset('password')
      confirmPassword.value = ''
      // keep server errors in form.errors (they will display where used)
    },
    onSuccess: () => {
      // optional: clear confirmPassword on success
      confirmPassword.value = ''
    }
  });
};
</script>

<template>
  <div>
    <img class="header-img" src="f904be2e-8f1d-46a1-a0f8-9341af1c698f.png" alt="Header image" />
    
    <Link :href="route('login')" class="back-login-btn">
      Back to Login
    </Link>

    <div class="container">
      <h1>REGISTRATION FORM</h1><br />

      <form @submit.prevent="submit" method="post">
        
        
        <h3>PERSONAL INFORMATION</h3>
        <div class="Names">
          <input name="last_name" id="last_name" v-model="form.last_name" type="text" placeholder="Last Name" />
          <input name="first_name" id="first_name" v-model="form.first_name" type="text" placeholder="First Name" />
          <input name="middle_name" id="middle_name" v-model="form.middle_name" type="text" placeholder="Middle Name" />
          <select name="suffix" id="suffix" v-model="form.suffix">
            <option disabled value="">Suffix</option>
            <option value="Jr.">Jr.</option>
            <option value="Sr.">Sr.</option>
            <option value="III">III</option>
            <option value="IV">IV</option>
            <option value="">None</option>
          </select>
        </div>

        <div class="Personal-info">
          <input name="birthdate" id="birthdate" v-model="form.birthdate" type="date" required />
          <select name="sex" id="sex" v-model="form.sex">
            <option disabled value="">Sex</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
          <select name="civil_status" id="civil_status" v-model="form.civil_status">
            <option disabled value="">Civil_status</option>
            <option value="Single">Single</option>
            <option value="Married">Married</option>
            <option value="Widowed">Widowed</option>
            <option value="Separated">Separated</option>
            <option value="Divorced">Divorced</option>
          </select>
          <select name="role_id" id="role_id" v-model="form.role_id">
            <option disabled value="">Role_id</option>
            <option value="1">RESIDENT</option>
            <option value="2">BARANGAY CAPTAIN</option>
            <option value="3">BARANGAY SECRETARY</option>
            <option value="4">BARANGAY TREASURER</option>
            <option value="5">BARANGAY KAGAWAD</option>
            <option value="6">SANGGUNIANG KABATAAN CHAIRMAN</option>
            <option value="7">SANGGUNIANG KABATAAN KAGAWAD</option>
          </select>
        </div>

        <br />
        <h3>CONTACT INFORMATION</h3>
        <div class="contact-info">
          <span class="prefix">+63</span>
          <input name="contact_number" id="contact_number" v-model="form.contact_number" type="tel" placeholder="Primary Number" maxlength="10" required />
          <small>{{ form.errors.contact_number }}</small>
          <br />
          <span class="prefix">+63</span>
          <input name="secondary_number" id="secondary_number" v-model="form.secondary_number" type="tel" placeholder="Secondary Number (Optional)" maxlength="10" />
          <small>{{ form.errors.secondary_number }}</small>
          <br />

          <label for="password">Password</label>
          <input
            id="password"
            name="password"
            v-model="form.password"
            type="password"
            placeholder="Enter password"
            :aria-invalid="!!(localErrors.password || form.errors.password)"
            aria-describedby="passwordHelp passwordError"
            @input="clearError('password'); validateMatch()"
          />
          <small id="passwordHelp">Minimum 6 characters.</small>
          <div id="passwordError" class="error" v-if="localErrors.password">{{ localErrors.password }}</div>
          <div id="passwordServerError" class="error" v-else-if="form.errors.password">{{ form.errors.password }}</div>
          <br>

          <label for="confirmPassword">Confirm Password</label>
          <input
            id="confirmPassword"
            name="confirmPassword"
            v-model="confirmPassword"
            type="password"
            placeholder="Confirm password"
            :aria-invalid="!!localErrors.confirmPassword"
            aria-describedby="confirmError"
            @input="clearError('confirmPassword'); validateMatch()"
          />
          <div id="confirmError" v-if="localErrors.confirmPassword" class="error">{{ localErrors.confirmPassword }}</div>
          <div v-else-if="confirmPassword && !passwordsMatch" class="error">Passwords do not match.</div>
   
        </div>

        <br />
        <h3>home_ADDRESS INFORMATION</h3>
        <div class="home_address-info">
          <input name="home_address" id="home_address" v-model="form.home_address" type="text" placeholder="Home home_Address Line" />
          <br />
          <input disabled placeholder="Barangay 176B" />
          <select name="phase" id="phase" v-model="form.phase">
            <option disabled value="">Phase</option>
            <option value="1">Phase 1</option>
            <option value="2">Phase 2</option>
            <option value="3">Phase 3</option>
            <option value="4">Phase 4</option>
            <option value="5">Phase 5</option>
            <option value="6">Phase 6</option>
          </select>
          <select name="package" id="package" v-model="form.package">
            <option disabled value="">Package</option>
            <option value="1">1</option>
            <option value="2">2</option>
          </select>
        </div>

        <br />
        <h3>PROOF_of_residency OF RESIDENCY</h3>
        <div>
          <select name="proof_of_residency" id="proof_of_residency" v-model="form.proof_of_residency">
            <option disabled value="">Type of Identification</option>
            <option>1</option>
            <option>6</option>
          </select>
          <button type="button" @click="uploadId">UPLOAD</button>
        </div>

        <br />
        <button type="submit" :disabled="form.processing || !canSubmit">Register</button>
      </form>
    </div>
  </div>
</template>

<style scoped>
/* Add component styles here */
.error { color: #b00020; margin-top:6px; font-size:0.9em; }
</style>
