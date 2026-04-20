import {useAuthDetails} from "@/store/auth"

const authDetails = useAuthDetails()

console.log('from sidebar', authDetails.profile)

var roles = [
  {
    title: 'Bosh sahifa',
    to: { name: 'index' },
    icon: { icon: 'tabler-smart-home' },
  },
  {
    title: 'Foydalanuvchilar',
    to: { name: 'users' },
    icon: { icon: 'tabler-file' },
    roles: ['superadmin', 'viloyat_admin', 'university_rector', 'university_moderator'],
  },
  {
    title: 'Talabalar',
    to: { name: 'students' },
    icon: { icon: 'tabler-file' },
    roles: ['superadmin', 'viloyat_admin', 'university_rector', 'university_moderator', 'faculty_moderator', 'viloyat_hokimining_yoshlar_buyicha_urinbosari', 'tuman_hokimining_yoshlar_buyicha_urinbosari'],
  },
  {
    title: 'Universitetlar',
    to: { name: 'universities' },
    icon: { icon: 'tabler-file' },
    roles: ['superadmin', 'viloyat_admin'],
  },
  {
    title: 'Dekanatlar',
    to: { name: 'deanoffice' },
    icon: { icon: 'tabler-file' },
    roles: ['faculty_moderator', 'university_rector', 'university_moderator'],
  },
  {
    title: 'Fakultetlar',
    to: { name: 'university-faculties' },
    icon: { icon: 'tabler-file' },
    roles: ['faculty_moderator', 'university_moderator', 'university_rector'],
  },
]

let filteredRoles = roles.filter(item => !item.roles || item.roles.includes(authDetails.roles[0]))
export default filteredRoles
