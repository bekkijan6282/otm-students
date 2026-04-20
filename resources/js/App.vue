<script setup>
import { useTheme } from 'vuetify'
import ScrollToTop from '@core/components/ScrollToTop.vue'
import { useThemeConfig } from '@core/composable/useThemeConfig'
import { hexToRgb } from '@layouts/utils'
import { getToken, removeToken } from "@/utils/auth"
import { getMe } from '@/api/requests/auth'
import { useAuthDetails } from "@/store/auth"
import { onMounted } from "vue"

const {
  syncInitialLoaderTheme,
  syncVuetifyThemeWithTheme: syncConfigThemeWithVuetifyTheme,
  isAppRtl,
  handleSkinChanges,
} = useThemeConfig()

const { global } = useTheme()

// ℹ️ Sync current theme with initial loader theme
syncInitialLoaderTheme()
syncConfigThemeWithVuetifyTheme()
handleSkinChanges()

const authDetails = useAuthDetails()
const canLoad = ref(false)
const router = useRouter()

onMounted(() => {
  if (getToken()) {
    getMe().then(res => {

      authDetails.profile = res.data.data
      authDetails.roles = res.data.data.roles.map(item => item.name)
      canLoad.value = true
    }).catch(err => {
      removeToken()
      router.push({ name: 'login' })
    })
  } else {
    canLoad.value = true
    router.push({ name: 'login' })
  }
})

</script>

<template>
  <VLocaleProvider :rtl="isAppRtl">
    <!-- ℹ️ This is required to set the background color of active nav link based on currently active global theme's primary -->
    <VApp v-if="canLoad" :style="`--v-global-theme-primary: ${hexToRgb(global.current.value.colors.primary)}`">
      <RouterView />
      <ScrollToTop />
    </VApp>
  </VLocaleProvider>
</template>
