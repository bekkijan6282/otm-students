<template>
  <section class="m-4">
    <VForm
      v-if="maxallas.length"
      ref="refForm"
      @submit.prevent
    >
      <div>
        <AppTextField
          label="FIO"
          clearable
          :rules="textRule"
          v-model="form.full_name"
        />
      </div>
      <div class="mt-2">
        <AppTextField
          v-model="form.username"
          label="Username"
          clearable
          :rules="textRule"
        />
      </div>
      <div class="mt-2">
        <AppTextField
          v-model="form.phone_number"
          label="Telefon raqam"
          clearable
          :rules="textRule"
        />
      </div>
      <div class="mt-2">
        <AppTextField
          v-model="form.passport_pin"
          label="PINFL"
          clearable
        />
      </div>
      <div class="mt-2">
        <AppTextField
          v-model="form.passport_serial"
          label="Passport seria"
          clearable
        />
      </div>
      <div class="mt-2">
        <AppSelect
          v-model="form.roles"
          :items="roles"
          item-title="display_name"
          item-value="id"
          label="Rol"
          persistent-hint
          return-object
          single-line
          :rules="textRule"
        />
      </div>
      <div>
        <div v-if="!authDetails?.profile?.viloyat_id && (!canAddFaculty && ['viloyat_admin', 'viloyat_hokim', 'university_rector', 'university_moderator', 'viloyat_hokim', 'tuman_hokim', 'hokim_yordamchi'].includes(form.roles.name))" class="mt-2">
          <AppSelect
            v-model="form.viloyat"
            :items="regions"
            item-title="name"
            item-value="id"
            label="Viloyat"
            persistent-hint
            return-object
            single-line
            :rules="textRule"
            @input="handleRegionChange"
          />
        </div>
      </div>
      <div>
        <div v-if="!authDetails?.profile?.tuman_id && !canAddFaculty && ['university_rector', 'university_moderator', 'tuman_hokim', 'hokim_yordamchi'].includes(form.roles.name)" class="mt-2">
          <AppSelect
            v-model="form.tuman"
            :items="tumans"
            item-title="name"
            item-value="id"
            label="Tuman"
            persistent-hint
            return-object
            single-line
            :rules="textRule"
          />
        </div>
        <div v-if="!canAddFaculty && ['hokim_yordamchi'].includes(form.roles.name)" class="mt-2">
          <AppSelect
            v-model="form.maxalla"
            :items="maxallaData()"
            item-title="name"
            item-value="id"
            label="Maxalla"
            persistent-hint
            return-object
            single-line
            :rules="textRule"
            :disabled="!maxallas.length"
          />
        </div>
        <div v-if="!authDetails?.profile?.university_id && !canAddFaculty && ['university_rector', 'university_moderator', 'faculty_moderator'].includes(form.roles.name)" class="mt-2">
          <AppSelect
            v-model="form.university"
            :items="universities"
            item-title="name"
            item-value="id"
            label="Universitet"
            persistent-hint
            return-object
            single-line
            :rules="textRule"
            :disabled="!universities.length"
          />
        </div>
        <div v-if="canAddFaculty" class="mt-2">
          <AppSelect
            v-model="form.dean_office_id"
            :items="deanOffices"
            item-title="name"
            item-value="id"
            label="Dekanat"
            persistent-hint
            single-line
            :rules="textRule"
            :disabled="!deanOffices.length"
          />
        </div>
        <div v-if="canAddFaculty" class="mt-2">
          <AppSelect
            v-model="form.university_faculty_id"
            :items="faculties"
            item-title="faculty_name"
            item-value="id"
            label="Fakultetlar"
            persistent-hint
            single-line
            :rules="textRule"
            :disabled="!faculties.length"
          />
        </div>
      </div>
      <div class="mt-2">
        <AppTextField
          v-model="form.password"
          label="Parol"
          clearable
          type="password"
          :rules="editId ? notRequired : textRule"
        />
      </div>
      <div class="mt-4 d-flex justify-end">
        <div>
          <VBtn
            variant="flat"
            color="secondary"
            @click="emits('close')"
          >
            Orqaga
          </VBtn>
          <VBtn
            variant="flat"
            color="success"
            class="ms-2"
            type="submit"
            @click="handleSubmit"
          >
            Saqlash
          </VBtn>
        </div>
      </div>
    </VForm>
  </section>
</template>

<script setup lang="ts">
import {computed, onMounted, ref, watch, watchEffect} from "vue"
import type { VForm } from 'vuetify/components/VForm'
import { getMaxallas } from "@/api/requests/maxalla"
import { getTuman } from "@/api/requests/tuman"
import { getUniversities } from '@/api/requests/universities'
import { getRoles, showUser, storeUser, updateUser } from "@/api/requests/users"
import { getRegions } from '@/api/requests/viloyat'
import AppSelect from "@core/components/app-form-elements/AppSelect.vue";
import { getDeans } from '@/api/requests/deanoffice'
import { getFaculties } from '@/api/requests/university-faculties'
import { useAuthDetails } from '@/store/auth'

const roles = ref([])

const form = ref({
  full_name: '',
  username: '',
  phone_number: '',
  password: '',
  roles: [],
  role_id: null,
  viloyat: null,
  tuman: null,
  maxalla: null,
  passport_pin: '',
  passport_serial: '',
  university: null,
  dean_office_id: null,
  university_faculty_id: null,
})
const regions = ref([])
const tumans = ref([])
const allTumans = ref([])
const allMaxallas = ref([])
const maxallas = ref([[]])
const universities = ref([])
const deanOffices = ref([])
const faculties = ref([])
const textRule = [
  v => !!v || "To'ldirish majburiy",
]
const notRequired = [
  v => !v
]
const refForm = ref<VForm>()
const authDetails = useAuthDetails()

const props = defineProps({
  editId: {
    default: null,
  }
})

onMounted(() => {
  fetchRoles()
  fetchRegions()
  fetchTuman()
  fetchMaxalla()
  if (authDetails.profile.university_id) {
    fetchDeanOffices()
  }
})

const emits = defineEmits(['close'])

const fetchRoles = () => {
  getRoles().then(res => {
    roles.value = res.data.data
    if (authDetails.roles[0] === 'viloyat_admin') {
      roles.value = roles.value.filter(item => !['superadmin', 'viloyat_admin'].includes(item.name))
    }
    if (authDetails.roles[0] === 'university_rector') {
      roles.value = roles.value.filter(item => ['university_moderator', 'faculty_moderator'].includes(item.name))
    }
    if (authDetails.roles[0] === 'university_moderator') {
      roles.value = roles.value.filter(item => ['faculty_moderator'].includes(item.name))
    }
  })
}

const fetchRegions = () => {
  getRegions().then(res => {
    regions.value = res.data.data
  })
}
const fetchTuman = () => {
  getTuman().then(res => {
    allTumans.value = res.data.data;
    if (authDetails.profile.viloyat_id) {
      tumans.value = allTumans.value.filter(item => item.viloyat_id === authDetails.profile.viloyat_id)
      fetchUniversities()
    } else {
      tumans.value = res.data.data;
    }
  })
}

const fetchMaxalla = () => {
  getMaxallas().then(res => {
    // maxallas.value = res.data.data
    allMaxallas.value = res.data.data
  })
}

const maxallaData = () => {
  if (!maxallas.value) {
    return []
  }
  return form.value.tuman ? maxallas.value.filter(item => item.tuman_id === form.value.tuman.id) : maxallas.value
}

const fetchUniversities = () => {
  getUniversities({viloyat_id: form.value.viloyat?.id, all: true}).then(res => {
    universities.value = res.data.data
  })
}

const canAddFaculty = computed(() => {
  return ['university_rector', 'university_moderator'].includes(authDetails.roles[0])
})

const handleSubmit = () => {
  refForm.value.validate().then(({valid}) => {
    if (valid) {
      let roleIds = []
      // form.value.roles.forEach(item => {
      //   roleIds.push(item.id)
      // })
      roleIds.push(form.value.roles.id)
      let f = {
        full_name: form.value.full_name,
        username: form.value.username,
        phone_number: form.value.phone_number,
        password: form.value.password,
        role_id: roleIds,
        viloyat_id: form.value.viloyat ? form.value.viloyat.id : authDetails.profile.viloyat_id,
        tuman_id: form.value.tuman ? form.value.tuman.id : authDetails.profile.tuman_id,
        passport_pin: form.value?.passport_pin,
        passport_serial: form.value?.passport_serial,
        maxalla_id: form.value.maxalla?.id,
        dean_office_id: form.value.dean_office_id,
        university_faculty_id: form.value.university_faculty_id,
        university_id: form.value.university ? form.value.university.id : authDetails.profile.university_id,
      }
      if (props.editId) {
        updateUser(props.editId, f).then(res => {
          emits('close')
        })
      } else {
        storeUser(f).then(() => {
          emits('close')
        })
      }
    }
  })
}

const fetchDeanOffices = () => {
  getDeans({university_id: form.value.university ? form.value.university.id : (authDetails.profile.university_id ? authDetails.profile.university_id : null)}).then(res => {
    deanOffices.value = res.data.data
  })
}

const fetchFaculties = () => {
  getFaculties({dean_office_id: form.value.dean_office_id}).then(res => {
    faculties.value = res.data.data
  })
}

const handleRegionChange = () => {
  console.log("region changed ")
}

watchEffect((value) => {
  if (props.editId && !form.value.full_name) {
    showUser(props.editId).then(res => {
      form.value = res.data.data
      form.value.roles = form.value.roles[0]
    })
  }
})

watch(() => form.value.viloyat, () => {
  if (form.value.viloyat) {
    tumans.value = allTumans.value.filter(item => item.viloyat_id === form.value.viloyat.id)
    fetchUniversities()
  }
}, {immediate: true, deep: true})

watch(() => form.value.tuman, () => {
  if (form.value.tuman) {
    maxallas.value = allMaxallas.value.filter(item => item.tuman_id === form.value.tuman.id)
  }
})

watch(() => form.value.university, () => {
  if (form.value.university?.id) {
    fetchDeanOffices()
  }
})

watch(() => form.value.dean_office_id, () => {
  if (form.value.dean_office_id) {
    fetchFaculties()
  }
})


</script>

<style scoped>

</style>
