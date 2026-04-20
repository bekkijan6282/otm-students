<script setup lang="ts">
import { getUniversities, storeUniversity, editUniversity, removeUniversity } from "@/api/requests/universities"
import { getRegions } from "@/api/requests/viloyat"
import { getTuman } from "@/api/requests/tuman"
import {onMounted, ref, watch, watchEffect} from "vue"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import AppTextField from "@core/components/app-form-elements/AppTextField.vue"
import type { VForm } from "vuetify/lib/components/VForm"
import {useRouter} from "vue-router/dist/vue-router";
import {useAuthDetails} from '@/store/auth'

onMounted(() => {
  fetchUniversities()
  getRegions().then(response => {
    regions.value = response.data.data
  })
  getTuman().then(response => {
    allDistricts.value = response.data.data
  })
})

const pagination = ref({
  page: 1,
  pageSize: 15,
})

const universities = ref([])
const refForm = ref<VForm>()
const isDialogVisible = ref(false)
const regions = ref([])
const districts = ref([])
const allDistricts = ref([])
const textRule = [v => !!v || "To'ldirish majburiy"]
const editId = ref(null)
const editData = ref(null)
const deleteId = ref(null)
const isDeleteDialogVisible = ref(false)
const deleteLoading = ref(false)
const loading = ref(false)
const router = useRouter()
const authDetails = useAuthDetails()

const form = ref({
  viloyat: null,
  tuman: null,
  name: '',
  address: '',
  phone_number: '',
})

const fetchUniversities = () => {
  getUniversities({ ...pagination.value }).then(res => {
    universities.value = res.data.data.data
  })
}

const handleSubmit = () => {
  refForm.value.validate().then(({valid} )=> {
    if(valid) {
      loading.value = true
      let f = {
        name: form.value.name,
        viloyat_id: form.value.viloyat ? form.value.viloyat.id : authDetails.profile.viloyat_id,
        tuman_id: form.value.tuman.id,
        address: form.value.address,
        phone_number: form.value.phone_number,
      }
      if (editId.value) {
        editUniversity(editId.value, f).then(() => {
          isDialogVisible.value = false
          loading.value = false
          fetchUniversities()
        })
      } else  {
        storeUniversity(f).then(() => {
          isDialogVisible.value = false
          loading.value = false
          fetchUniversities()
        })
      }

    }
  })
}

const handleAdd = () => {
  form.value = {
    viloyat: null,
    tuman: null,
    name: '',
    address: '',
    phone_number: '',
  }
  editId.value = null
  editData.value = null
  isDialogVisible.value=true
}

const handleEdit = (data) => {
  editId.value = data.id
  editData.value = data
  form.value = {...data}
  isDialogVisible.value = true
}

const handleDelete = (id) => {
  deleteId.value = id
  isDeleteDialogVisible.value = true
}

const deleteData = () => {
  deleteLoading.value = true
  removeUniversity(deleteId.value).then(() => {
    isDeleteDialogVisible.value = false
    deleteId.value = null
    deleteLoading.value = false
    fetchUniversities()
  })
}

const goToDeanoffice = (id) => {
  router.push({name: 'universities-universityId-deanoffice', params: {universityId: id}})
}

watchEffect(() => {
  if (form.value.viloyat && form.value.viloyat.id !== form.value.tuman?.viloyat_id) {
    form.value.tuman = null
    districts.value = allDistricts.value.filter(item => item.viloyat_id === form.value.viloyat.id)
  }
})

watch(() => regions.value && allDistricts.value, () => {
  if (regions.value.length && allDistricts.value.length) {
    if (authDetails.roles[0] === 'viloyat_admin') {
      districts.value = allDistricts.value.filter(item => authDetails.profile.viloyat_id === item.viloyat_id)
      form.value.viloyat = regions.value.filter(item => item.id === authDetails.profile.viloyat_id)[0]
    }
  }
}, {immediate: true})
</script>

<template>
  <section>
    <div class="flex justify-between">
      <VBtn color="primary" @click="handleAdd">Qo'shish</VBtn>
    </div>
    <div class="mt-4">
      <VCard class="pa-4">
        <VTable class="text-no-wrap">
          <thead>
          <tr>
            <th>T/R</th>
            <th>Nomi</th>
            <th>Viloyat</th>
            <th>Tuman</th>
            <th>Telefon raqam</th>
            <th>Manzil</th>
            <th>Bajarish</th>
          </tr>
          </thead>

          <tbody>
          <tr
            v-for="(item, index) in universities"
            :key="item.id"
          >
            <td>
              {{ index + 1 }}
            </td>
            <td>
              {{ item.name }}
            </td>
            <td>
              {{ item.viloyat?.name }}
            </td>
            <td>
              {{ item.tuman?.name }}
            </td>
            <td>{{ item.phone_number }}</td>
            <td>{{ item.address }}</td>
            <td>
              <div class="d-flex gap-x-2">
                <VBtn icon="tabler-eye" color="info" size="small" @click="goToDeanoffice(item.id)" />
                <VBtn icon="tabler-pencil" size="small" color="warning" @click="handleEdit(item)"></VBtn>
                <VBtn icon="tabler-trash" color="error" size="small" @click="handleDelete(item.id)"></VBtn>
              </div>
            </td>
          </tr>
          </tbody>
        </VTable>
      </VCard>
    </div>

    <VDialog
      v-model="isDialogVisible"
      width="700"
    >
      <!-- Dialog close btn -->
      <DialogCloseBtn @click="isDialogVisible = !isDialogVisible" />

      <!-- Dialog Content -->
      <VCard title="Universitet " class="pb-6">
        <VCardItem>
          <VForm
            ref="refForm"
            @submit.prevent>
            <div v-if="authDetails?.roles[0] !== 'viloyat_admin'" class="mt-2">
              <AppSelect
                v-model="form.viloyat"
                :items="regions"
                item-title="name"
                item-value="id"
                label="Viloyatlar"
                persistent-hint
                return-object
                single-line
                :rules="textRule"
              />
            </div>
            <div class="mt-4">
              <AppSelect
                v-model="form.tuman"
                :items="districts"
                item-title="name"
                item-value="id"
                label="Tuman / Shahar"
                persistent-hint
                return-object
                single-line
                :rules="textRule"
                :disabled="!districts.length"
              />
            </div>
            <div class="mt-4">
              <AppTextField
                v-model="form.name"
                label="Nomi"
                placeholder="Nomi"
              />
            </div>
            <div class="mt-4">
              <AppTextField
                v-model="form.phone_number"
                label="Telefon raqam"
                placeholder="Telefon raqam"
              />
            </div>
            <div class="mt-4">
              <AppTextarea
                v-model="form.address"
                label="Manzil"
                placeholder="Manzil"
              />
            </div>
            <div class="mt-8 d-flex justify-end">
              <VBtn color="info" :loading="loading" @click="handleSubmit">Saqlash</VBtn>
            </div>
          </VForm>
        </VCardItem>
      </VCard>
    </VDialog>

    <VDialog v-model="isDeleteDialogVisible" width="500">
      <VCard class="pb-4">
        <VCardItem>
          <h2 class="text-2xl font-semibold">O'chirishni xohlaysizmi?</h2>
          <section class="d-flex justify-lg-space-between mt-8">
            <VBtn color="error" :loading="deleteLoading" @click="deleteData">O'chirish</VBtn>
            <VBtn color="secondary" @click="isDeleteDialogVisible=false">Orqaga</VBtn>
          </section>
        </VCardItem>
      </VCard>
    </VDialog>
  </section>
</template>

