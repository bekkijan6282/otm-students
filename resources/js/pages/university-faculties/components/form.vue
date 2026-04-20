<script setup>
import { getUniversities } from "@/api/requests/universities"
import { ref, onMounted, watchEffect } from "vue"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import { createFaculty, getFaculty, updateFaculty } from "@/api/requests/university-faculties"
import { useAuthDetails } from "@/store/auth"
import { getDeans } from "@/api/requests/deanoffice"

const props = defineProps({
  editId: {
    default: null,
  },
})

const emits = defineEmits(['created'])
const authDetails = useAuthDetails()
const universities = ref([])
const deanOffices = ref([])

const form = ref({
  university_id: null,
  faculty_name: '',
})

onMounted(() => {
  // fetchUniversities()
  fetchDeanOffices()
})

const fetchUniversities = () => {
  getUniversities({ all: true }).then(res => {
    universities.value = res.data.data
  })
}

const fetchFacultyById = () => {
  getFaculty(props.editId).then(res => {
    form.value = res.data.data
  })
}

const fetchDeanOffices = () => {
  getDeans({ university_id: authDetails.profile.university_id }).then(res => {
    deanOffices.value = res.data.data
  })
}

const handleSubmit = () => {
  if (!props.editId) {
    if (authDetails.profile.university_id) {
      form.value.university_id = authDetails.profile.university_id
    }
    createFaculty(form.value).then(() => {
      emits('created')
    })
  } else {
    updateFaculty(props.editId, form.value).then(() => {
      emits('created')
    })
  }
}

watchEffect(() => {
  if(props.editId) {
    fetchFacultyById()
  }
})
</script>

<template>
  <section>
    <div>
      <div class="w-full">
        <AppSelect
          v-model="form.dean_office_id"
          :items="deanOffices"
          label="Dekanatlar"
          item-title="name"
          item-value="id"
          placeholder="Dekanat tanlang"
          persistent-hint
          single-line
        />
      </div>
      <div class="w-full mt-6">
        <AppTextField
          v-model="form.faculty_name"
          label="Fakultet nomi"
          placeholder=""
        />
      </div>
      <div class="mt-8 pb-4 d-flex justify-end">
        <VBtn color="success" @click="handleSubmit">Saqlash</VBtn>
      </div>
    </div>
  </section>
</template>

<style scoped lang="scss">

</style>
