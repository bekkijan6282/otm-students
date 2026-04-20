<template>
  <div>
    <div class="d-flex justify-space-between align-center">
      <h1 class="text-2xl">
        <strong>Foydalanuvchilar</strong>
      </h1>

      <VBtn @click="isDialogVisible = true">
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
          :items="maxallaData()"
          item-title="name"
          item-value="id"
          label="Maxalla"
          single-line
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
            @click="fetchUsers"
          />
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
              FIO
            </th>
            <th class="text-uppercase text-center">
              Username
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
              Rol
            </th>
            <th class="text-uppercase text-center">
              Bajarish
            </th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="item in users"
            :key="item.dessert"
          >
            <td>
              {{ item.full_name }}
            </td>
            <td class="text-center">
              {{ item.username }}
            </td>
            <td class="text-center">
              {{ item.phone_number }}
            </td>
            <td class="text-center">
              {{ item.viloyat?.name }}
            </td>
            <td class="text-center">
              {{ item.tuman?.name }}
            </td>
            <td class="text-center">
              {{ item.maxalla?.name }}
            </td>
            <td class="text-center">
              <VChip
                v-for="role in item.roles"
                :key="role"
                color="primary"
              >
                {{ role.display_name }}
              </VChip>
              {{ item.carbs }}
            </td>
            <td class="text-center">
              <div class="d-flex gap-x-2">
                <VBtn
                  size="32"
                  color="error"
                  @click="handleRemove(item.id)"
                >
                  <VIcon icon="tabler-trash" size="22" />
                </VBtn>
                <VBtn
                  v-is-permitted="['update_user']"
                  size="32"
                  color="warning"
                  @click="handleEdit(item.id)"
                >
                  <VIcon
                    icon="tabler-pencil"
                    size="22"
                  />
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
      class="v-dialog-lg"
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
    <VDialog v-model="isDeleteDialogVisible" class="v-dialog-sm">
      <DialogCloseBtn @click="isDeleteDialogVisible = !isDeleteDialogVisible" />
      <VCard>
        <VCardItem>
          <h2 class="text-lg">O'chirishni xohlaysizmi?</h2>
          <div class="d-flex justify-space-between mt-8 mb-4">
            <VBtn color="error" @click="removeUser">O'chirish</VBtn>
            <VBtn color="warning" @click="isDeleteDialogVisible=false">Orqaga</VBtn>
          </div>
        </VCardItem>
      </VCard>
    </VDialog>
  </div>
</template>

<script setup>
import { getMaxallas } from "@/api/requests/maxalla"
import { getTuman } from "@/api/requests/tuman"
import { getUsers, deleteUser } from "@/api/requests/users"
import { getRegions } from "@/api/requests/viloyat"
import Create from "@/pages/users/components/create.vue"
import { onMounted, ref } from "vue"


const currentPage = ref(1)
const users = ref([])
const isDialogVisible = ref(false)
const totalElements = ref(1)
const searchTimeout = ref(null)
const editId = ref(null)
const tumans = ref([])
const allTumans = ref([])
const maxallas = ref([])
const regions = ref([])
const isDeleteDialogVisible = ref(false)
const deleteId = ref(null)
const roles = ['suparadmin', 'viloyat_admin', 'university_rector', 'university_moderator', 'viloyat_hokim', 'tuman_hokim', 'hokim_yordamchi']


const filters = ref({
  search: '',
  page: 1,
  viloyat_id: null,
  tuman_id: null,
  maxalla_id: null,
})

onMounted(() => {
  fetchRegions()
  fetchUsers()
  fetchTumans()
  fetchMaxallas()
})

const clearUser = () => {
  filters.value.search = ''
  filters.value.maxalla_id = null
  filters.value.tuman_id = null
  filters.value.viloyat_id = null

  fetchUsers()
}

const fetchUsers = () => {
  getUsers(filters.value).then(res => {
    users.value = res.data.data.data
    totalElements.value = Math.ceil(res.data.data.total / res.data.data.per_page)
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
    maxallas.value = res.data.data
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

const handleEdit = id => {
  editId.value = id
  isDialogVisible.value = true
}

const handleRemove = id => {
  deleteId.value = id
  isDeleteDialogVisible.value = true
}

const removeUser = () => {
  deleteUser(deleteId.value).then(res => {
    isDeleteDialogVisible.value = false
    fetchUsers()
  })
}

watchEffect(() => {
  if (filters.value.viloyat_id) {
    tumans.value = allTumans.value.filter(item => item.viloyat_id === filters.value.viloyat_id)
  }
})
</script>

<route lang="yaml">
  meta:
    authRequired: true
    permissions: ['users']
</route>
