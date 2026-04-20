<template>
  <div>
    <VCard class="mb-6">
      <VCardItem>
        <VRow>
          <VCol
            xl="4"
            lg="4"
            md="4"
            sm="6"
            xs="6"
          >
            <AppSelect
              v-model="region"
              :items="regions"
              label="Viloyatlar"
              item-value="id"
              item-title="name"
              placeholder="Viloyat tanlang"
            />
          </VCol>
          <VCol
            xl="4"
            lg="4"
            md="4"
            sm="6"
            xs="6"
          >
            <AppSelect
              v-model="tuman"
              :items="districts"
              label="Tumanlar"
              item-value="id"
              item-title="name"
              placeholder="Tuman tanlang"
            />
          </VCol>
          <VCol
            xl="4"
            lg="4"
            md="4"
            sm="6"
            xs="6"
          >
            <AppSelect
              v-model="university"
              :items="universities"
              label="Institutlar"
              item-value="id"
              item-title="name"
              placeholder="Institut tanlang"
            />
          </VCol>
          <VCol
            xl="4"
            lg="4"
            md="4"
            sm="6"
            xs="6"
          >
            <div class="d-flex gap-x-2">
              <VBtn
                icon="tabler-search"
                class="mt-5"
                @click="handleSearch"
              />
              <VBtn
                icon="tabler-refresh"
                class="mt-5"
                color="warning"
                @click="handleRefreshFilters"
              />
              <VBtn
                color="info"
                class="mt-6"
                @click="handleExcelCreate">
                Excel
              </VBtn>
            </div>
          </VCol>
        </VRow>
      </VCardItem>
    </VCard>
    <div>
      <VCard class="mb-4">
        <VCardItem>
          <div class="d-flex justify-end">
            <p v-if="updateTime" class="font-weight-bold">
              Ma'lumot yangilangan vaqti: {{ moment(updateTime.updated_time).format('DD.MM.YYYY HH:mm') }} OTM bitiruvchilar portali
            </p>
          </div>
          <div class="mt-8">
            <VueApexCharts
              type="bar"
              height="600"
              :options="getChartConfig"
              :series="series"
            />
          </div>
        </VCardItem>
      </VCard>
    </div>
    <VCard class="mb-4">
      <VCardItem>
        <div class="d-flex justify-space-between">
          <VBtn
            color="primary"
            @click="generateExcel"
          >Excel yuklash</VBtn>
          <p v-if="updateTime" class="font-weight-bold">
            Ma'lumot yangilangan vaqti: {{ moment(updateTime.updated_time).format('DD.MM.YYYY HH:mm') }} OTM bitiruvchilar portali
          </p>
        </div>
        <VRow class="mt-4">
          <VCol
            lg="6"
            xl="6"
            md="6"
            sm="12"
            xs="12"
          >
            <VTable
              v-if="total"
              class="text-no-wrap"
            >
              <thead>
                <tr>
                  <th>Yo'nalish</th>
                  <th>Umumiy</th>
                  <th>Foiz</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-primary">
                    Jami talabalar
                  </td>
                  <td class="text-primary">
                    {{ total.total }}
                  </td>
                  <td class="text-primary">
                    100%
                  </td>
                </tr>
                <tr>
                  <td class="text-error">
                    Ishsizlar
                  </td>
                  <td class="text-error">
                    {{ total.not_employed }}
                  </td>
                  <td class="text-error">
                    {{ parseFloat((total?.not_employed / total.total * 100).toFixed(1)) }}%
                  </td>
                </tr>
                <tr>
                  <td class="text-success">
                    O'z o'zini band qilgan
                  </td>
                  <td class="text-success">
                    {{ total.self_employed }}
                  </td>
                  <td class="text-success">
                    {{ parseFloat((total?.self_employed / total.total * 100).toFixed(1)) }}%
                  </td>
                </tr>
                <tr>
                  <td class="text-info">
                    Doimiy band
                  </td>
                  <td class="text-info">
                    {{ total.employed }}
                  </td>
                  <td class="text-info">
                    {{ parseFloat((total?.employed / total.total * 100).toFixed(1)) }}%
                  </td>
                </tr>
              </tbody>
            </VTable>
          </VCol>
          <VCol
            lg="6"
            xl="6"
            md="6"
            sm="12"
            xs="12"
          >
            <VueApexCharts
              ref="chartRef"
              type="pie"
              height="300"
              :options="getPieChartConfig"
              :series="pieSeries"
            />
          </VCol>
        </VRow>
      </VCardItem>
    </VCard>
    <VCard title="">
      <VCardItem class="pb-4">
        <VTable class="text-no-wrap">
          <thead>
            <tr>
              <th>T/r</th>
              <th>Institut</th>
              <th>Jami</th>
              <th>Ishsizlar</th>
              <th>Doimiy ishlilar</th>
              <th>O'z o'zini band qilganlar</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="(item, index) in statisticsData"
              :key="item.university_id"
            >
              <td>{{ index + 1 }}</td>
              <td>{{ item.name }}</td>
              <td>
                {{ item.not_employed + item.self_employed + item.employed }}
              </td>
              <td><span class="text-error">{{ item.not_employed }}</span></td>
              <td><span class="text-success">{{ item.employed }}</span></td>
              <td><span class="text-info">{{ item.self_employed }}</span></td>
            </tr>
          </tbody>
        </VTable>
      </VCardItem>
    </VCard>
    <VDialog
      v-model="isExcelDialog"
      width="500"
    >
      <DialogCloseBtn @click="isExcelDialog = !isExcelDialog" />
      <VCard>
        <VCardItem class="pb-4">
          <div class="d-flex justify-space-between">
            <VBtn color="primary" @click="generateExcelByTuman">Tuman kesimida</VBtn>
            <VBtn color="info" @click="generateExcelByUniversities">Universitet kesimida</VBtn>
          </div>
        </VCardItem>
      </VCard>
    </VDialog>
  </div>
</template>

<script setup>
import { getStatistics } from "@/api/requests/statistics"
import { ref, onMounted, watch } from "vue"
import VueApexCharts from 'vue3-apexcharts'
import { getUniversities } from "@/api/requests/universities"
import { getRegions } from "@/api/requests/viloyat"
import { getTuman } from "@/api/requests/tuman"
import AppSelect from "@core/components/app-form-elements/AppSelect.vue"
import ExcelJS from "exceljs"
import { saveAs } from "file-saver"
import moment from 'moment'

const statisticsData = ref([])
const chartData = ref([])
const labels = ref([])
const series = ref([])
const universities = ref([])
const regions = ref([])
const region = ref(14)
const university = ref(null)
const pieSeries = ref([112])
const total = ref(null)
const allDistricts = ref([])
const districts = ref([])
const tuman = ref(null)
const tumanStatistics = ref([])

const diploma = ref([
  [
    {
      "id": 98386,
      "pinfl": "33005961000047",
      "f_name": "BEHRUZ",
      "m_name": "RAXMON O'G'LI",
      "l_name": "KO'ZIEV",
      "edu_type_id": 3,
      "edu_type_name": "Oliy ta'lim",
      "institution_type_id": 2,
      "institution_type_name": "Universitet",
      "institution_hemis_code": "420",
      "institution_id": 126,
      "institution_name": "Toshkent shahridagi Turin politexnika universiteti (Italiya)",
      "institution_old_name_id": 242,
      "institution_old_name": "Toshkent shahridagi Turin politexnika universiteti",
      "degree_id": 2,
      "degree_name": "Bakalavr",
      "edu_form_id": 1,
      "edu_form_name": "Kunduzgi",
      "speciality_id": 13193,
      "speciality_old_id": 13015,
      "speciality_name": "Axborot texnologiyalari va sanoatda avtomatik boshkaruv",
      "speciality_code": "5330200",
      "edu_duration_id": 4,
      "edu_duration_name": "4 yil",
      "edu_starting_date": "2015-09-02",
      "edu_finishing_date": "2019-07-01",
      "diploma_given_date": "2021-03-19",
      "diploma_serial_id": 134,
      "diploma_serial": "MATR",
      "diploma_number": "292574",
      "diploma_type_id": 2,
      "diploma_type_name": "Oddiy diplom",
      "status_id": 8,
      "status_name": "Tasdiqlangan (Noto'liq)",
    },
  ],
  200,
])

const chartRef = ref(null)
const updateTime = ref(null)
const employed = ref()
const isExcelDialog = ref(false)

onMounted(() => {
  fetchStatistics()
  fetchRegions()
  fetchUniversities()
  fetchDistricts()
})

const fetchRegions = () => {
  getRegions().then(res => {
    regions.value = res.data.data
  })
}

const fetchUniversities = () => {
  getUniversities({ all: true, viloyat_id: region.value }).then(res => {
    universities.value = res.data.data
  })
}

const fetchDistricts = () => {
  getTuman().then(res => {
    allDistricts.value = res.data.data
    districts.value = res.data.data.filter(item => item.viloyat_id === region.value)
  })
}

const handleSearch = () => {
  fetchStatistics()
}

const handleRefreshFilters = () => {
  university.value = null
  fetchStatistics()
}

const fetchStatistics = () => {
  getStatistics({ viloyat_id: region.value, university_id: university.value, tuman_id: tuman.value }).then(res => {
    statisticsData.value = res.data.data
    chartData.value = res.data.viloyat_data
    tumanStatistics.value = res.data.tuman_statistics
    labels.value = res.data.viloyat_data.map(item => item.name)
    let notEmployed = chartData.value.map(item => {return { x: item.name, y: item.not_employed }})
    let employed = chartData.value.map(item => {return { x: item.name, y: item.employed }})
    let selfEmployed = chartData.value.map(item => {return { x: item.name, y: item.self_employed }})
    pieSeries.value = [res.data.total.not_employed, res.data.total.employed, res.data.total.self_employed]
    total.value = res.data.total
    total.value.total = res.data.total.not_employed + res.data.total.employed + res.data.total.self_employed
    series.value = [
      { name: "Ishsizlar", data: notEmployed },
      { name: "Doimiy band", data: employed },
      { name: "O'z o'zini band qilgan", data: selfEmployed },
    ]
    updateTime.value = res.data.last_update_date
  })
}

const getPieChartConfig = computed(() => {
  return {
    chart: {
      width: 380,
    },
    labels: ['Ishsizlar', "Doimiy band", "O'z o'zini band qilish"],
    colors: ["#FF6347", "#1E90FF", "#32CD32"],
    dataLabels: {
      enabled: true,
    },
    responsive: [{
      breakpoint: 480,
      options: {
        chart: {
          width: 200,
        },
        legend: {
          position: 'bottom',
        },
      },
    }],
  }
})

const getChartConfig = computed(() => {
  return {

    chart: {
      id: "",
    },
    xaxis: {
      categories: labels.value,
      labels: {
        rotate: 0, // makes them horizontal
        formatter: function (val) {

          return val.split(" ")
        },
      },
    },
    colors: ["#FF6347", "#1E90FF", "#32CD32"],
    dataLabels: {
      enabled: false,
    },
    yaxis: {
      tickAmount: 10,
    },
  }
})

const generateExcel = async () => {
  const workbook = new ExcelJS.Workbook()
  const worksheet = workbook.addWorksheet("My Sheet")

  // Add headers
  worksheet.columns = [
    { header: "Yo'nalish", key: "yunalish", width: 20 },
    { header: "Umumiy", key: "total", width: 10 },
    { header: "Foiz", key: "percent", width: 20 },
  ]

  // Add rows
  worksheet.addRow({ yunalish: "Jami talabalar", total: total.value.total, percent: "100%" })
  worksheet.addRow({ yunalish: "Ishsizlar", total: total.value.not_employed, percent: `${parseFloat((total.value?.not_employed / total.value.total * 100).toFixed(1))}%` })
  worksheet.addRow({ yunalish: "O'z o'zini band qilgan", total: total.value.self_employed, percent: `${parseFloat((total.value?.self_employed / total.value.total * 100).toFixed(1))}%` })
  worksheet.addRow({ yunalish: "Doimiy band", total: total.value.employed, percent: `${parseFloat((total.value?.employed / total.value.total * 100).toFixed(1))}%` })

  // Style header row
  worksheet.getRow(1).font = { bold: true, color: { argb: "FFFFFFFF" } }
  worksheet.getRow(1).fill = {
    type: "pattern",
    pattern: "solid",
    fgColor: { argb: "FF4CAF50" },
  }

  // 1. Get chart as base64 image
  const chartDataUrl = await chartRef.value.dataURI()
  const base64 = chartDataUrl.imgURI.split(",")[1]

  // 2. Add image to workbook
  const imageId = workbook.addImage({
    base64: base64,
    extension: "png",
  })

  worksheet.addImage(imageId, {
    tl: { col: 5, row: 1 }, // top-left
    ext: { width: 640, height: 300 }, // size
  })

  // Export file
  const buffer = await workbook.xlsx.writeBuffer()

  let date = new Date()

  saveAs(new Blob([buffer]), `${regions.value.filter(item => item.id === region.value)[0].name }-${tuman.value ? districts.value.filter(item => item.id === tuman.value)[0]?.name : ''}-${date.getUTCFullYear()}-${date.getUTCMonth()+1}-${date.getUTCDate()}.xlsx`)
}

const handleExcelCreate = () => {
  isExcelDialog.value = true
}

const generateExcelByUniversities = async () => {
  const workbook = new ExcelJS.Workbook()
  const worksheet = workbook.addWorksheet("My Sheet")

  // Add headers
  worksheet.columns = [
    { header: "T/r", key: "index", width: 10 },
    { header: "Ҳудуд номи", key: "name", width: 30 },
    { header: "Битирувчилар сони", key: "total", width: 30 },
    { header: "Бандлиги таъминланган ёшлар сони", key: "employed_students", width: 30 },
    { header: "Ўз ўзини банд қилганлар", key: "self_employeds", width: 30 },
    { header: "Доимй банд ёшлар сони", key: "employeds", width: 30 },
    { header: "Бандлиги таъминланмаган ёшлар сони", key: "not_employeds", width: 30 },
    { header: "Фоиз", key: "percentage", width: 30 },
  ]

  for(let i=0;i<chartData.value.length;i++){
    let employedTotal = chartData.value[i].employed + chartData.value[i].self_employed
    let total = chartData.value[i].not_employed + employedTotal

    worksheet.addRow({
      index: i+1,
      name: chartData.value[i].name,
      total: total,
      employed_students: employedTotal,
      self_employeds: chartData.value[i].self_employed,
      employeds: chartData.value[i].employed,
      not_employeds: chartData.value[i].not_employed,
      percent: (chartData.value[i].not_employed / total) * 100,
    })
  }

  const headerRow = worksheet.getRow(1)

  // Apply styling to each cell in the header row
  headerRow.eachCell((cell, colNumber) => {
    // Set a larger font size
    cell.font = {
      bold: true,
      size: 14,
    }

    // Enable word wrapping
    cell.alignment = {
      wrapText: true,
      horizontal: 'center',
      vertical: 'middle',
    }
  })

  const buffer = await workbook.xlsx.writeBuffer()

  let date = new Date()

  saveAs(new Blob([buffer]), `Talabalar-universitet-kesimida-${date.getUTCFullYear()}-${date.getUTCMonth()+1}-${date.getUTCDate()}.xlsx`)
}

const generateExcelByTuman = async () => {
  const workbook = new ExcelJS.Workbook()
  const worksheet = workbook.addWorksheet("My Sheet")

  // Add headers
  worksheet.columns = [
    { header: "T/r", key: "index", width: 10 },
    { header: "Ҳудуд номи", key: "name", width: 30 },
    { header: "Битирувчилар сони", key: "total", width: 30 },
    { header: "Бандлиги таъминланган ёшлар сони", key: "employed_students", width: 30 },
    { header: "Ўз ўзини банд қилганлар", key: "self_employeds", width: 30 },
    { header: "Доимй банд ёшлар сони", key: "employeds", width: 30 },
    { header: "Бандлиги таъминланмаган ёшлар сони", key: "not_employeds", width: 30 },
    { header: "Фоиз", key: "percentage", width: 30 },
  ]

  for(let i=0;i<tumanStatistics.value.length;i++){
    let employedTotal = tumanStatistics.value[i].employed + tumanStatistics.value[i].self_employed
    let total = tumanStatistics.value[i].not_employed + employedTotal

    worksheet.addRow({
      index: i+1,
      name: tumanStatistics.value[i].name,
      total: total,
      employed_students: employedTotal,
      self_employeds: tumanStatistics.value[i].self_employed,
      employeds: tumanStatistics.value[i].employed,
      not_employeds: tumanStatistics.value[i].not_employed,
      percent: (tumanStatistics.value[i].not_employed / total) * 100,
    })
  }

  const headerRow = worksheet.getRow(1)

  // Apply styling to each cell in the header row
  headerRow.eachCell((cell, colNumber) => {
    // Set a larger font size
    cell.font = {
      bold: true,
      size: 14,
    }

    // Enable word wrapping
    cell.alignment = {
      wrapText: true,
      horizontal: 'center',
      vertical: 'middle',
    }
  })

  const buffer = await workbook.xlsx.writeBuffer()

  let date = new Date()

  saveAs(new Blob([buffer]), `Talabalar-tuman-kesimida-${date.getUTCFullYear()}-${date.getUTCMonth()+1}-${date.getUTCDate()}.xlsx`)
}

watch(() => region.value, () => {
  if (allDistricts.value.length) {
    districts.value = allDistricts.value.filter(item => item.viloyat_id === region.value)
  }
  fetchUniversities()
})
</script>
