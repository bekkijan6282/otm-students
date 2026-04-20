<script setup>
import { login, loginViaOneId } from "@/api/requests/auth"
import { setOneIdToken, setToken } from "@/utils/auth"
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import authV2LoginIllustrationBorderedDark from '@images/pages/auth-v2-login-illustration-bordered-dark.png'
import authV2LoginIllustrationBorderedLight from '@images/pages/auth-v2-login-illustration-bordered-light.png'
import authV2LoginIllustrationDark from '@images/pages/auth-v2-login-illustration-dark.png'
import authV2LoginIllustrationLight from '@images/pages/auth-v2-login-illustration-light.png'
import authV2MaskDark from '@images/pages/misc-mask-dark.png'
import authV2MaskLight from '@images/pages/misc-mask-light.png'
import { ref } from "vue"
import { useRoute, useRouter } from "vue-router/dist/vue-router"
import { VForm } from 'vuetify/components/VForm'

const authThemeImg = useGenerateImageVariant(authV2LoginIllustrationLight, authV2LoginIllustrationDark, authV2LoginIllustrationBorderedLight, authV2LoginIllustrationBorderedDark, true)
const authThemeMask = useGenerateImageVariant(authV2MaskLight, authV2MaskDark)
const isPasswordVisible = ref(false)
const refVForm = ref()
const username = ref('')
const password = ref('')
const rememberMe = ref(false)
const router = useRouter()
const route = useRoute()


const loginWithOneId = code => {
  loginViaOneId({ code }).then(res => {
    setToken(res.data.data.plainTextToken)
    setOneIdToken(res.data.data.oneIdToken)
    window.location.href = '/'
  })
}

if (route.query.code) {
  loginWithOneId(route.query.code)
}

const loginUser = () => {
  login({ username: username.value, password: password.value, token_name: 'shtab_web' }).then(res => {
    setToken(res.data.token)

    window.location.href = '/'
  }).catch(err => {
    console.log("error ", err)
  })
}

const redirectToOneId = () => {
  window.location.href = `https://sso.egov.uz/sso/oauth/Authorization.do?response_type=one_code&client_id=${import.meta.env.VITE_CLIENT_ID}&redirect_uri=https://otm.buxoro.uz/login&scope=myportal&state=testState`
}
</script>

<template>
  <VRow
    no-gutters
    class="auth-wrapper bg-surface"
  >
    <VCol
      lg="8"
      class="d-none d-lg-flex"
    >
      <div class="position-relative bg-background rounded-lg w-100 ma-8 me-0">
        <div class="d-flex align-center justify-center w-100 h-100">
          <VImg
            max-width="505"
            :src="authThemeImg"
            class="auth-illustration mt-16 mb-2"
          />
        </div>

        <VImg
          :src="authThemeMask"
          class="auth-footer-mask"
        />
      </div>
    </VCol>

    <VCol
      cols="12"
      lg="4"
      class="auth-card-v2 d-flex align-center justify-center"
    >
      <VCard
        flat
        :max-width="500"
        class="mt-12 mt-sm-0 pa-4"
      >

        <VCardText>
          <VForm ref="refVForm"
          >
            <VRow>
              <!-- email -->
              <VCol cols="12">
                <AppTextField
                  v-model="username"
                  label="Email"
                  type="email"
                  autofocus
                />
              </VCol>

              <!-- password -->
              <VCol cols="12">
                <AppTextField
                  v-model="password"
                  label="Password"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye-off' : 'tabler-eye'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />

                <div class="d-flex align-center flex-wrap justify-space-between mt-2 mb-4">
                  <VCheckbox
                    v-model="rememberMe"
                    label="Remember me"
                  />
                  <a
                    class="text-primary ms-2 mb-1"
                    href="#"
                  >
                    Forgot Password?
                  </a>
                </div>

                <VBtn
                  block
                  type="button"
                  color="info"
                  @click="loginUser"
                >
                  Login
                </VBtn>
                <div class="mt-6 text-center">
                  <h2>Yoki</h2>
                </div>
                <VBtn
                  block
                  type="button"
                  @click="redirectToOneId"
                  class="mt-4"
                >
                  <img src="/images/oneid.svg" alt="">
                </VBtn>
              </VCol>

            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </VCol>
  </VRow>
</template>

<style lang="scss">
@use "@core-scss/template/pages/page-auth.scss";
</style>

<route lang="yaml">
  meta:
    layout: blank
    authRequired: false
</route>
