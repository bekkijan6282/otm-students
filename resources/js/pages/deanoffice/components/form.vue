<script setup>
import { getUniversities } from "@/api/requests/universities"
import { ref, onMounted, watchEffect } from "vue"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import { createDean, getDean, updateDean } from "@/api/requests/deanoffice"

const props = defineProps({
  editId: {
    default: null,
  },
})

const emits = defineEmits(['created'])

const universities = ref([])

const form = ref({
  university_id: null,
  name: '',
})

onMounted(() => {
  fetchUniversities()
})

const fetchUniversities = () => {
  getUniversities({ all: true }).then(res => {
    universities.value = res.data.data
  })
}

const fetchFacultyById = () => {
  getDean(props.editId).then(res => {
    form.value = res.data.data
  })
}

const handleSubmit = () => {
  if (!props.editId) {
    createDean(form.value).then(() => {
      emits('created')
    })
  } else {
    updateDean(props.editId, form.value).then(() => {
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
          v-model="form.university_id"
          :items="universities"
          label="Universistet"
          item-title="name"
          item-value="id"
          placeholder="Universitet tanlang"
          persistent-hint
          single-line
        />
      </div>
      <div class="w-full mt-6">
        <AppTextField
          v-model="form.name"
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
