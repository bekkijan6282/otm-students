<script setup>
import { getFaculties } from "@/api/requests/university-faculties"
import Form from './components/form.vue'
import { ref } from "vue"

const faculties = ref()
const isDialogVisible = ref(false)
const editId = ref(null)

onMounted(() => {
  fetchFaculties()
})

const fetchFaculties = () => {
  getFaculties().then(response => {
    faculties.value = response.data.data
  })
}

const handleCreated = () => {
  isDialogVisible.value = false
  fetchFaculties()
}

const handleAdd = () => {
  editId.value = null
  isDialogVisible.value=true
}

const handleEdit = data => {
  editId.value = data.id
  isDialogVisible.value = true
}
</script>

<template>
  <section>
    <div class="d-flex justify-end">
      <VBtn color="primary" @click="handleAdd">Qo'shish</VBtn>
    </div>
    <VTable class="text-no-wrap mt-4">
      <thead>
        <tr>
          <th>
            T/R
          </th>
          <th>
            Dekanat
          </th>
          <th>
            Fakultet Nomi
          </th>
          <th>
            Bajarish
          </th>
        </tr>
      </thead>

      <tbody>
        <tr
          v-for="(item, index) in faculties"
          :key="item.id"
        >
          <td>{{ index + 1 }}</td>
          <td>{{ item.dean_office?.name }}</td>
          <td>{{ item.faculty_name }}</td>
          <td>
            <div class="d-flex">
              <VBtn color="warning" icon="tabler-pencil" size="small" @click="handleEdit(item)"></VBtn>
            </div>
          </td>
        </tr>
      </tbody>
    </VTable>

    <VDialog
      v-model="isDialogVisible"
      width="600"
    >
      <!-- Dialog close btn -->
      <DialogCloseBtn @click="isDialogVisible = !isDialogVisible" />

      <!-- Dialog Content -->
      <VCard title="Fakultet qo'shish">

        <VCardItem>
          <Form :edit-id="editId" @created="handleCreated" />
        </VCardItem>
      </VCard>
    </VDialog>
  </section>
</template>
