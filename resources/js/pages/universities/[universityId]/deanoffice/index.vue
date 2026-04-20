<script setup>
import { getDeans } from "@/api/requests/deanoffice"
import Form from './components/form.vue'
import { ref, onMounted } from "vue"

const faculties = ref()
const isDialogVisible = ref(false)
const editId = ref(null)
const router = useRouter()

onMounted(() => {
  fetchFaculties()
})

const fetchFaculties = () => {
  getDeans().then(response => {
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

const handleShow = id => {
  router.push({ name: 'universities-universityId-deanoffice-id-university-faculties', params: { id } })
}
</script>

<template>
  <section>
    <div class="d-flex justify-end">
      <VBtn
        color="primary"
        @click="handleAdd"
      >
        Qo'shish
      </VBtn>
    </div>
    <VTable class="text-no-wrap mt-4">
      <thead>
        <tr>
          <th>T/R</th>
          <th>
            Universitet
          </th>
          <th>
            Dekanat nomi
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
          <td>{{ item.university.name }}</td>
          <td>{{ item.name }}</td>
          <td>
            <div class="d-flex gap-x-2">
              <VBtn
                icon="tabler-eye"
                color="primary"
                size="small"
                @click="handleShow(item.id)"
              />
              <VBtn
                color="warning"
                icon="tabler-pencil"
                size="small"
                @click="handleEdit(item)"
              />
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
          <Form
            :edit-id="editId"
            @created="handleCreated"
          />
        </VCardItem>
      </VCard>
    </VDialog>
  </section>
</template>
