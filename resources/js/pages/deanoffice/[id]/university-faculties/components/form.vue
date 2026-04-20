<script setup>
import { getUniversities } from "@/api/requests/universities"
import { ref, onMounted, watchEffect } from "vue"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import { createFaculty, getFaculty, updateFaculty } from "@/api/requests/university-faculties"

const props = defineProps({
  editId: {
    default: null,
  },
})

const emits = defineEmits(['created'])
const route = useRoute()
const universities = ref([])

const form = ref({
  dean_office_id: null,
  faculty_name: '',
})

const fetchFacultyById = () => {
  getFaculty(props.editId).then(res => {
    form.value = res.data.data
  })
}

const handleSubmit = () => {

  if (!props.editId) {
    form.value.dean_office_id = route.params.id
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
      <!--      <div class="w-full"> -->
      <!--        <AppSelect -->
      <!--          v-model="form.university_id" -->
      <!--          :items="universities" -->
      <!--          label="Universistet" -->
      <!--          item-title="name" -->
      <!--          item-value="id" -->
      <!--          placeholder="Universitet tanlang" -->
      <!--          persistent-hint -->
      <!--          single-line -->
      <!--        /> -->
      <!--      </div> -->
      <div class="w-full mt-6">
        <AppTextField
          v-model="form.faculty_name"
          label="Fakultet nomi"
          placeholder=""
        />
      </div>
      <div class="mt-8 pb-4 d-flex justify-end">
        <VBtn
          color="success"
          @click="handleSubmit"
        >
          Saqlash
        </VBtn>
      </div>
    </div>
  </section>
</template>

<style scoped lang="scss">

</style>
