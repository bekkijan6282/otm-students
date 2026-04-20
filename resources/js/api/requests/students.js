import request from '../request'

export function getStudents(params) {
  return request({
    url: '/api/students',
    method: 'GET',
    params,
  })
}

export function getStudentById(id) {
  return request({
    url: '/api/students/' + id,
    method: 'GET',
  })
}

export function createStudent(data) {
  return request({
    url: '/api/students',
    method: 'post',
    data,
  })
}

export function updateStudent(id, data) {
  return request({
    url: '/api/students/' + id,
    method: 'put',
    data,
  })
}

export function deleteStudent(id) {
  return request({
    url: '/api/students/' + id,
    method: 'delete',
  })
}

export function getPinflIntegrations(data) {
  return request({
    url: '/api/get-pinfl-integrations',
    method: 'post',
    data,
  })
}

export function exportStudentsExcel(data) {
  return request({
    url: '/api/export-students-excel',
    method: 'POST',
    data,
    responseType: 'blob',
  })
}
