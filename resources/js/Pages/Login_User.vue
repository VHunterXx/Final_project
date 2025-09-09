<script setup>
  import { Link } from '@inertiajs/vue3'
  import { Head } from '@inertiajs/vue3'
  import { ref } from 'vue';
  import { router } from '@inertiajs/vue3'
  import { useForm } from '@inertiajs/vue3'
  // import { route } from 'ZiggyVue'

  // const { props } = usePage()
  // const role = props.value.auth?.user?.role

  const loginUrl = '/login/check'

  const form = useForm({
    phone: '',
    password: '',
  })

  // function submit() {
  //   form.post(loginUrl, {
  //     preserveState: false,
  //     onFinish: () => {
  //       // optional: any UI cleanup
  //     }
  //   })
  // }
  function submit() {
    form.post(loginUrl, {
      onError: () => {
        // errors are available in form.errors
      }
    })
  }
</script>

<template>
  <Head>
    <title>Login</title>
  </Head>

  <div>
    <img class="header-img" src="f904be2e-8f1d-46a1-a0f8-9341af1c698f.png" alt="Header image" />

    <div class="container">
      <div class="logo">iKONEK<span>176B</span></div>
      <h2>Magandang araw,<br><span>Ka-Barangay!</span></h2>

      <form @submit.prevent="submit">
      <!-- <form action="{{ route('login.check') }}" method="POST"> -->
        <div class="input-wrapper">
          <span class="icon">📱</span>
          <input type="tel" name="phone" v-model="form.phone" placeholder="+639" required />
          <div v-if="form.errors.phone" class="error">
            {{ form.errors.phone }}
          </div>
        </div>

        <div class="input-wrapper">
          <span class="lock-icon">🔒</span>
          <input type="password" name="password" v-model="form.password" placeholder="password Code (Text Message)" />
          <div v-if="form.errors.password" class="error">
          {{ form.errors.password }}
        </div>
        </div>

        <Link type="submit" class="link" :href="route('find_account_user')">
          Lost your contact number?
        </Link>

        <br>

        <button type="submit" class="login-btn" :disabled="form.processing">
          LOGIN
        </button> <br>

        <div class="or-divider">OR</div>

        <Link :href="route('registration_resident')" class="register-btn">
          REGISTER AS RESIDENT
        </Link><br>
        <Link :href="route('registration_employee')" class="register-btn">
          REGISTER AS EMPLOYEE
        </Link>
        
      </form>

      <Link class="link" :href="route('guest_announcement')">Continue without signing in?</Link>

      <p class="disclaimer">
        <strong>Disclaimer</strong><br />
        This website is exclusive for Barangay 176B residents only.
      </p>
    </div>
  </div>
</template>

<style scoped>
/* Add your styles here or import external stylesheet */
</style>
