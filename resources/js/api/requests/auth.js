import request from '@/api/request'

export function login(data) {
  return request({
    url: '/api/login',
    method: 'POST',
    data,
  })
}

export function logout() {
  return request({
    url: '/api/logout',
    method: 'POST',
    data,
  })
}

export function getMe() {
  return request({
    url: '/api/user',
    method: 'GET',
  })
}

export function loginViaOneId(data) {
  return request({
    url: '/api/get-one-id-token',
    method: 'POST',
    data,
  })
}
