<template>
  <section class="m-4">
    <VForm
      ref="refForm"
      @submit.prevent
    >
      <div v-if="!editId" class="mt-2">
        <AppTextField
          v-model="form.pinfl"
          label="PINFL"
          clearable
        />
      </div>

      <div v-if="pinflProcessed" class="mt-4">
        <div class="mb-6">
          <h4 class="text-lg font-weight-bold">O'z o'zini band qilganligi: {{selfEmployedData.length ? 'O\'z o\'zini band qilgan' : 'O\'z o\'zini band qilmagan'}}</h4>
          <div v-for="selfEmploy in selfEmployedData">
            {{selfEmploy}}
          </div>
        </div>
        <div class="mt-8">
          <h4 class="text-lg font-weight-bold mb-2">Doimiy bandligi: {{ employedData.length ? 'Domiy bandlik mavjud' : 'Doimiy bandlik mavjud emas' }}</h4>
          <div v-for="ed in employedData">
            {{ ed }}
          </div>
        </div>
        <div class="mt-4">
          <AppTextField
            label="FIO"
            clearable
            :rules="textRule"
            v-model="form.full_name"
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
            v-model="form.passport_serial"
            label="Passport seria"
            clearable
          />
        </div>
        <div class="mt-2">
          <AppTextField
            v-model="form.edu_type"
            label="O'qish turi"
            clearable
          />
        </div>
        <div class="mt-2">
          <AppTextField
            v-model="form.speciality"
            label="Yo'nalish"
            clearable
          />
        </div>
        <div class="mt-2">
          <AppTextField
            v-model="form.speciality"
            label="Yo'nalish"
            clearable
          />
        </div>
        <div>
          <div class="mt-2">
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
          <div class="mt-2">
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
          <div class="mt-2">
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
          <div v-if="!authDetails.profile.university_id" class="mt-2">
            <AppSelect
              v-model="university_viloyat"
              :items="regions"
              item-title="name"
              item-value="id"
              label="Universitet hududi"
              persistent-hint
              return-object
              single-line
              :rules="textRule"
              @input="handleRegionChange"
            />
          </div>
          <div v-if="!authDetails.profile.university_id" class="mt-2">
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
        </div>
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
            v-if="pinflProcessed"
            variant="flat"
            color="success"
            class="ms-2"
            type="submit"
            @click="handleSubmit"
          >
            Saqlash
          </VBtn>
          <VBtn
            variant="flat"
            color="success"
            class="ms-2"
            type="button"
            @click="handlePinflProcess"
          >Tekshirish</VBtn>
        </div>
      </div>
    </VForm>
  </section>
</template>

<script setup lang="ts">
import {onMounted, ref, watch, watchEffect} from "vue"
import type { VForm } from 'vuetify/components/VForm'
import { getMaxallas } from "@/api/requests/maxalla"
import { getTuman } from "@/api/requests/tuman"
import { getUniversities } from '@/api/requests/universities'
import { createStudent, updateStudent, getStudentById, getPinflIntegrations } from '@/api/requests/students'
import { getRegions } from '@/api/requests/viloyat'
import AppSelect from "@core/components/app-form-elements/AppSelect.vue";
import { useAuthDetails } from '@/store/auth'

const roles = ref([])

const form = ref({
  full_name: '',
  phone_number: '',
  viloyat: null,
  tuman: null,
  maxalla: null,
  pinfl: '',
  passport_serial: '',
  university: null,
  speciality: '',
  edu_type: '',
  degree_name: '',
  edu_form_name: '',
  diploma_given_date: '',
  birthday: '',
  gender: '',
  otm_nomi: '',
  otm_hududi: '',
  is_other_otm: '',
  company_stir: '',
  company_name: '',
  rank: '',
  is_self_employed: '',
  is_entrepreneur: '',
  is_employer: '',
  employed_data: '',
  self_employed_data: '',
  entrepreneur_data: '',
  f_name: '',
  l_name: '',
  m_name: '',
})
const regions = ref([])
const tumans = ref([])
const allTumans = ref([])
const allMaxallas = ref([])
const maxallas = ref([[]])
const universities = ref([])
const authDetails = useAuthDetails()
const pinflProcessed = ref(false)
const university_viloyat = ref(null)
const selfEmployedData = ref([])
const employedData = ref([])
const entrepreneurData = ref([])
const textRule = [
  v => !!v || "To'ldirish majburiy",
]
const notRequired = [
  v => !v
]
const refForm = ref<VForm>()

const props = defineProps({
  editId: {
    default: null,
  }
})

onMounted(() => {
  fetchRegions()
  fetchTuman()
  fetchMaxalla()
})

const emits = defineEmits(['close'])

const fetchRegions = () => {
  getRegions().then(res => {
    regions.value = res.data.data
  })
}
const fetchTuman = () => {
  getTuman().then(res => {
    tumans.value = res.data.data;
    allTumans.value = res.data.data;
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
  getUniversities({viloyat_id: university_viloyat.value?.id, all: true}).then(res => {
    universities.value = res.data.data
  })
}

const handlePinflProcess = () => {
  getPinflIntegrations({pinfl: form.value.pinfl}).then(res => {
    var passportData = null
    if (res.data.passport_data) {
      passportData = res.data.passport_data
      form.value.full_name = `${passportData.data.data[0].engsurname} ${passportData.data.data[0].engname} ${passportData.data.data[0].engpatronym}`
      form.value.f_name = passportData.data.data[0].engname
      form.value.l_name = passportData.data.data[0].engsurname
      form.value.m_name = passportData.data.data[0].engpatronym
      form.value.passport_serial = `${passportData.active_passport.document}`
    }
    if (res.data.diploma[0][0]) {
      let diplomaData = res.data.diploma[0][0]
      if (!passportData)
        form.value.full_name = `${diplomaData.l_name} ${diplomaData.f_name} ${diplomaData.m_name}`
        form.value.f_name = diplomaData.f_name
        form.value.l_name = diplomaData.l_name
        form.value.m_name = diplomaData.m_data
        form.value.degree_name = diplomaData.degree_name
        form.value.edu_form_name = diplomaData.edu_form_name
        form.value.diploma_given_date = diplomaData.diploma_given_date
        form.value.edu_type = diplomaData.degree_name
        form.value.speciality = diplomaData.speciality_name
        form.value.birthday = getBirthdayFromPinfl(form.value.pinfl)
        form.value.gender = [3,5].includes(form.value.pinfl[0]) ? 'M' : 'F'
    }

    if (res.data.self_employed[0]?.data?.activities?.length) {
      selfEmployedData.value = res.data.self_employed[0]?.data?.activities.map(item => item.name)
      form.value.self_employed_data = JSON.stringify(res.data.self_employed[0])
      form.value.is_self_employed = true
    }
    if (res.data.employed[0]?.result?.data?.experiences.filter(item => !item.end_date).length) {
      employedData.value = res.data.employed[0].result.data.experiences.filter(item => !item.end_date).map(item => item.company_name)
      form.value.is_employer = true
      form.value.employed_data = JSON.stringify(res.data.employed[0])
    }
    if (res.data.is_entrepreneur) {
      form.value.entrepreneur_data = JSON.stringify(res.data.entrepreneur[0])
    }
    form.value.is_self_employed = res.data.is_self_employed
    form.value.is_employer = res.data.is_employed
    form.value.is_entrepreneur = res.data.is_entrepreneur
    form.value.university = res.data.university
    university_viloyat.value = regions.value.filter(item => item.id === res.data.university.viloyat_id)[0]
    // form.value.full_name = res.data.diploma[0]
    pinflProcessed.value = true
  })
}

const getBirthdayFromPinfl = (pinfl) => {
  var date = `${pinfl[3]}${pinfl[4]}-${pinfl[1]}${pinfl[2]}`

  if ([3,4].includes(pinfl[0])) {
    return `19${$pinfl[5]}${pinfl[6]}-${date}`
  } else if ([5,6].includes(pinfl[0])) {
    return `20${$pinfl[5]}${pinfl[6]}-${date}`
  }
}

const handleSubmit = () => {
  refForm.value.validate().then(({valid}) => {
    if (valid) {
      let f = {...form.value}
      f.university_id = f.university?.id
      delete f.university
      f.region_id = f.viloyat?.id
      delete f.viloyat
      f.district_id = f.tuman?.id
      delete f.tuman
      f.university_id = form.value.university?.id
      f.maxalla_id = f.maxalla?.id
      delete f.maxalla

      // let f = {
      //   full_name: form.value.full_name,
      //   phone_number: form.value.phone_number,
      //   region_id: form.value.viloyat.id,
      //   district_id: form.value.tuman?.id,
      //   pinfl: form.value?.pinfl,
      //   passport_serial: form.value?.passport_serial,
      //   maxalla_id: form.value.maxalla?.id,
      //   edu_type: form.value.edu_type,
      //   speciality: form.value.speciality,
      //   university_id: form.value.university?.id,
      // }
      if (props.editId) {
        updateStudent(props.editId, f).then(res => {
          emits('close')
        })
      } else {
        createStudent(f).then(() => {
          emits('close')
        })
      }
    }
  })
}

const handleRegionChange = () => {
  console.log("region changed ")
}

watchEffect((value) => {
  if (props.editId && !form.value.full_name) {
    pinflProcessed.value = true
    getStudentById(props.editId).then(res => {
      form.value = res.data.data
      form.value.roles = form.value.roles
    })
  }

  if (form.value.viloyat) {
    tumans.value = allTumans.value.filter(item => item.viloyat_id === form.value.viloyat.id)
  }
  if (form.value.tuman) {
    maxallas.value = allMaxallas.value.filter(item => item.tuman_id === form.value.tuman.id)
  }
})

watch(() => university_viloyat.value, () => {
  if (university_viloyat.value) {
    fetchUniversities()
  }
}, {immediate: true})

</script>

<style scoped>

</style>
