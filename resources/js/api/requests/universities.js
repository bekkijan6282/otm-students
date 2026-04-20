import request from '@/api/request'

export function getUniversities(params) {
  return request({
    url: '/api/universities',
    method: 'get',
    params,
  })
}

export function storeUniversity(data) {
  return request({
    url: '/api/universities',
    method: 'post',
    data,
  })
}

export function editUniversity(id, data) {
  return request({
    url: '/api/universities/'+id,
    method: 'put',
    data,
  })
}

export function removeUniversity(id) {
  return request({
    url: '/api/universities/'+id,
    method: 'delete',
  })
}
