import request from "@/api/request"

export function getFaculties(params) {
  return request({
    url: "/api/university-faculties",
    method: "GET",
    params,
  })
}

export function getFaculty(id) {
  return request({
    url: '/api/university-faculties/'+id,
    method: 'get',
  })
}

export function createFaculty(data) {
  return request({
    url: '/api/university-faculties',
    method: 'post',
    data,
  })
}

export function updateFaculty(id, data) {
  return request({
    url: '/api/university-faculties/'+id,
    method: 'put',
    data,
  })
}
