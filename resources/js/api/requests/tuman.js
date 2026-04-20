import request from "@/api/request"

export function storeTuman(data) {
  return request({
    url: '/api/districts',
    method: 'post',
    data,
  })
}

export function getTuman() {
  return request({
    url: '/api/districts',
    method: 'get',
  })
}
