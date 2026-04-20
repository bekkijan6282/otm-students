import request from "@/api/request"

export function getDeans(params) {
  return request({
    url: "/api/dean-office",
    method: "GET",
    params,
  })
}

export function getDean(id) {
  return request({
    url: '/api/dean-office/'+id,
    method: 'get',
  })
}

export function createDean(data) {
  return request({
    url: '/api/dean-office',
    method: 'post',
    data,
  })
}

export function updateDean(id, data) {
  return request({
    url: '/api/dean-office/'+id,
    method: 'put',
    data,
  })
}
