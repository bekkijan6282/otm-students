<script setup>
import { getStudentById } from '@/api/requests/students'
import { onMounted, ref } from "vue"

const student = ref()
const route = useRoute()

onMounted(() => {
  fetchStudentDetails()
})

const fetchStudentDetails = () => {
  getStudentById(route.params.id).then(res => {
    student.value = res.data.data
  })
}

const getEmployerPlace = () => {
  let data = JSON.parse(student.value.job_history.employed_data)

  return data[0].company_name
}

const getSelfEmployedPlace = () => {
  let data = JSON.parse(student.value.job_history.self_employed_data)

  let text = ''

  data[0].data.activities.forEach((item, index) => {
    text += item.name+' <br />'
  })

  return text
}
</script>

<template>
  <section>
    <VRow>
      <VCol cols="6">
        <VCard
          :title="student?.full_name"
          subtitle=""
          class="mt-4"
        >
          <VCardText>
            <VList class="card-list">
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Telefon raqam
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.phone_number }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Viloyat
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.viloyat?.name }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Tuman
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.tuman.name }}</span>
                </template>
              </VListItem>
              <!--              <VListItem> -->
              <!--                <VListItemTitle class="font-weight-medium"> -->
              <!--                  Sektr -->
              <!--                </VListItemTitle> -->

              <!--                <template #append> -->
              <!--                  <span class="font-weight-medium me-4 text-primary">{{ student?.maxalla.name }}</span> -->
              <!--                </template> -->
              <!--              </VListItem> -->
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Maxalla
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.maxalla?.name }}</span>
                </template>
              </VListItem>
<!--              <VListItem>-->
<!--                <VListItemTitle class="font-weight-medium">-->
<!--                  Passport malumotlari-->
<!--                </VListItemTitle>-->

<!--                <template #append>-->
<!--                  <span class="font-weight-medium me-4 text-primary">{{ student?.pinfl }}</span>-->
<!--                </template>-->
<!--              </VListItem>-->
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Tug'ilgan sana
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.birthday }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  OTM joylashgan hudud
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.otm_hududi }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  OTM nomi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.otm_nomi }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Mutaxasisligi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.speciality }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  O'qish turi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.degree_name }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  O'qish turi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.edu_form_name }}</span>
                </template>
              </VListItem>
            </VList>
          </VCardText>
        </VCard>
      </VCol>
      <VCol cols="6">
        <VCard
          title="Ish tarixi"
          class="mt-4"
          subtitle=""
        >
          <VCardText>
            <VList>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  Doimiy bandligi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.is_employer ? 'Doimiy bandlik mavjud' : 'Doimiy bandlik aniqlanmadi' }}</span>
                </template>
              </VListItem>
              <VListItem v-if="student?.is_employer">
                <VListItemTitle class="font-weight-medium">
                  Doimiy bandlik joyi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ getEmployerPlace() }}</span>
                </template>
              </VListItem>
              <VListItem>
                <VListItemTitle class="font-weight-medium">
                  O'z o'zini band qilganligi
                </VListItemTitle>

                <template #append>
                  <span class="font-weight-medium me-4 text-primary">{{ student?.is_self_employed ? "O'z o'zini band qilgan" : "O'z o'zini band qilmagan" }}</span>
                </template>
              </VListItem>
              <div
                v-if="student?.is_self_employed"
                class="pl-5 mt-3"
              >
                <h2 class="font-weight-medium">
                  Doimiy bandlik joyi
                </h2>

                <p
                  v-html="getSelfEmployedPlace()"
                  class="font-weight-medium mt-2 text-primary"
                ></p>
              </div>
            </VList>
          </VCardText>
        </VCard>
      </VCol>
    </VRow>
  </section>
</template>
