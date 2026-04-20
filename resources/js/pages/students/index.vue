<template>
  <div>
    <div class="d-flex justify-space-between align-center">
      <h1 class="text-2xl">
        <strong>Talabalar</strong>
      </h1>

      <VBtn v-if="profile.roles.some(item => !['viloyat_hokim', 'tuman_hokim', 'viloyat_hokimining_yoshlar_buyicha_urinbosari', 'tuman_hokimining_yoshlar_buyicha_urinbosari'].includes(item.name))" @click="handleAdd">
        Qo'shish
        <VIcon
          end
          icon="tabler-plus"
        />
      </VBtn>
    </div>
    <VRow class="mt-2">
      <VCol cols="3">
        <AppTextField
          v-model="filters.search"
          label="Qidirish"
          clearable
        />
      </VCol>
      <VCol cols="3">
        <AppSelect
          v-model="filters.viloyat_id"
          :items="regions"
          item-title="name"
          item-value="id"
          label="Viloyat"
          single-line
        />
      </VCol>
      <VCol cols="3">
        <AppSelect
          v-model="filters.tuman_id"
          :items="tumans"
          item-title="name"
          item-value="id"
          label="Tuman"
          single-line
        />
      </VCol>
      <VCol cols="3">
        <AppSelect
          v-model="filters.maxalla_id"
          :items="maxallas"
          item-title="name"
          item-value="id"
          label="Maxalla"
          single-line
        />
      </VCol>
      <VCol
        xl="3"
        lg="3"
        md="3"
        sm="6"
        xs="6"
      >
        <AppSelect
          v-model="filters.university_id"
          :items="universities"
          label="Institutlar"
          item-value="id"
          item-title="name"
          placeholder="Institut tanlang"
        />
      </VCol>
      <VCol
        xl="3"
        lg="3"
        md="3"
        sm="6"
        xs="6"
      >
        <AppSelect
          v-model="filters.status"
          :items="[
            {id: 'self_employed', name: 'O\'z o\'zini band qilgan'},
            { id: 'is_employed', name: 'Doimiy band' },
            { id: 'not_employed', name: 'Ishsiz' }
          ]"
          label="Bandlik Holati"
          item-value="id"
          item-title="name"
          placeholder="Institut tanlang"
        />
      </VCol>
      <VCol cols="3">
        <div
          class="d-flex gap-x-2"
          style="align-items: center;"
        >
          <VBtn
            color="warning"
            icon="tabler-refresh"
            class="mt-5"
            @click="clearUser"
          />
          <VBtn
            icon="tabler-search"
            class="mt-5"
            @click="handleSearch"
          />
          <VBtn
            class="mt-5"
            color="info"
            :loading="loading"
            @click="handleExcel"
          >
            Excel
          </VBtn>
        </div>
      </VCol>
    </VRow>
    <VCard class="pa-4 mt-4">
      <VTable
        density="compact"
        class="text-no-wrap border-b pb-2"
      >
        <thead>
          <tr>
            <th class="text-uppercase">
              T/R
            </th>
            <th class="text-uppercase">
              FIO
            </th>
            <th class="text-uppercase text-center">
              Telefon raqam
            </th>
            <th class="text-uppercase text-center">
              Viloyat
            </th>
            <th class="text-uppercase text-center">
              Tuman
            </th>
            <th class="text-uppercase text-center">
              Maxalla
            </th>
            <th class="text-uppercase text-center">
              Institut
            </th>
            <th class="text-uppercase text-center">
              Bajarish
            </th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="(item, index) in users"
            :key="item.id"
          >
            <td @click="handleGoPage(item.id)">{{ index + 1 + ((filters.page - 1) * pageSize) }}</td>
            <td @click="handleGoPage(item.id)">
              {{ item.full_name }}
            </td>
            <td @click="handleGoPage(item.id)" class="text-center">
              {{ item.phone_number }}
            </td>
            <td @click="handleGoPage(item.id)" class="text-center">
              {{ item.viloyat?.name }}
            </td>
            <td @click="handleGoPage(item.id)" class="text-center">
              {{ item.tuman?.name }}
            </td>
            <td @click="handleGoPage(item.id)" class="text-center">
              {{ item.maxalla?.name }}
            </td>
            <td @click="handleGoPage(item.id)" class="text-center">
              {{ item.university?.name }}
            </td>
            <td class="text-center">
              <div class="d-flex gap-x-2">
                <VBtn
                  v-if="profile.roles.some(item => !['viloyat_hokim', 'tuman_hokim', 'viloyat_hokimining_yoshlar_buyicha_urinbosari', 'tuman_hokimining_yoshlar_buyicha_urinbosari'].includes(item.name))"
                  size="32"
                  icon="tabler-pencil"
                  color="warning"
                  @click="handleEdit(item.id)"
                >
                </VBtn>
              </div>
            </td>
          </tr>
        </tbody>
      </VTable>
      <div class="mt-8 d-flex justify-end">
        <VPagination
          v-model="filters.page"
          :length="totalElements"
          :total-visible="10"
          @click="fetchUsers"
        />
      </div>
    </VCard>

    <VDialog
      v-model="isDialogVisible"
      class="v-dialog-xl"
      persistent
    >
      <!-- Dialog close btn -->
      <DialogCloseBtn @click="isDialogVisible = !isDialogVisible" />
      <VCard style="padding: 15px">
        <Create
          :edit-id="editId"
          @close="closeModal"
        />
      </VCard>
    </VDialog>
  </div>
</template>

<script setup>
import { getMaxallas } from "@/api/requests/maxalla"
import { getTuman } from "@/api/requests/tuman"
import { exportStudentsExcel, getStudents } from "@/api/requests/students"
import { getRegions } from "@/api/requests/viloyat"
import Create from "@/pages/students/components/create.vue"
import { onMounted, ref, watch } from "vue"
import { useAuthDetails } from "@/store/auth"
import { useRouter } from 'vue-router'
import { getUniversities } from "@/api/requests/universities"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import moment from 'moment'


const currentPage = ref(1)
const users = ref([])
const isDialogVisible = ref(false)
const totalElements = ref(1)
const searchTimeout = ref(null)
const editId = ref(null)
const tumans = ref([])
const allTumans = ref([])
const maxallas = ref([])
const allMaxallas = ref([])
const regions = ref([])
const authDetails = useAuthDetails()
const router = useRouter()
const pageSize = ref(15)
const universities = ref([])
const loading = ref(false)

const filters = ref({
  search: '',
  page: 1,
  viloyat_id: null,
  tuman_id: null,
  maxalla_id: null,
  university_id: null,
  status: '',
})

const profile = computed(() => {
  return authDetails.profile
})

onMounted(() => {
  fetchRegions()
  fetchUsers()
  fetchTumans()
  fetchMaxallas()
  fetchUniversities()
})

const clearUser = () => {
  filters.value.search = ''
  filters.value.maxalla_id = null
  filters.value.tuman_id = null
  filters.value.viloyat_id = null
  filters.value.university_id = null
  filters.value.status = null
  fetchUsers()
}

const fetchUsers = () => {
  getStudents(filters.value).then(res => {
    users.value = res.data.data.data
    totalElements.value = Math.ceil(res.data.data.total / res.data.data.per_page)
  })
}

const fetchUniversities = () => {
  getUniversities({ all: true, viloyat_id: filters.value.viloyat_id }).then(res => {
    universities.value = res.data.data
  })
}

const fetchTumans = () => {
  getTuman().then(res => {
    tumans.value = res.data.data
    allTumans.value = res.data.data
  })
}

const fetchMaxallas = () => {
  getMaxallas().then(res => {
    allMaxallas.value = res.data.data
  })
}

const fetchRegions = () => {
  getRegions().then(res => {
    regions.value = res.data.data
  })
}

const closeModal = () => {
  isDialogVisible.value = false
  fetchUsers()
}

const searchUsers = () => {
  clearTimeout(searchTimeout.value)
  searchTimeout.value = setTimeout(() => {
    fetchUsers()
  }, 500)
}


const maxallaData = () => {
  if (!maxallas.value) {
    return []
  }

  return filters.value.tuman_id ? maxallas.value.filter(item => item.district_id === filters.value.tuman_id) : maxallas.value
}

const handleAdd = () => {
  editId.value = null
  isDialogVisible.value = true
}

const handleEdit = id => {
  editId.value = id
  isDialogVisible.value = true
}

const handleGoPage = id => {
  router.push({ name: 'students-id', params: { id } })
}

const handleSearch = () => {
  filters.value.page = 1
  fetchUsers()
}

const handleExcel = () => {
  loading.value = true
  exportStudentsExcel(filters.value).then(response => {
    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a')

    link.href = url
    link.setAttribute('download', `students-${moment().format('DD.MM.YYYY HH:mm:ss')}.xlsx`)
    document.body.appendChild(link)
    link.click()
    loading.value = false

    // Clean up the URL and link
    window.URL.revokeObjectURL(url)
    link.remove()
  })
}

watchEffect(() => {
  if (filters.value.viloyat_id) {
    tumans.value = allTumans.value.filter(item => item.viloyat_id === filters.value.viloyat_id)
    fetchUniversities()
  }
})

watch(() => filters.value.tuman_id, () => {
  if (filters.value.tuman_id) {
    maxallas.value = allMaxallas.value.filter(item => item.tuman_id === filters.value.tuman_id)
  }
})
</script>

<route lang="yaml">
  meta:
    authRequired: true
    permissions: ['users']
</route>
