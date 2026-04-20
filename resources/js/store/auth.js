import { defineStore } from "pinia"
import { ref } from "vue"


export const useAuthDetails = defineStore('authFetails', () => {
  const profile = ref(null)
  const permissions = ref([])
  const roles = ref([])

  return {
    profile,
    permissions,
    roles,
  }
})
