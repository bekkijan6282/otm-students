import request from "@/api/request"

export function getUsers(params) {
  return request({
    url: "/api/users",
    method: 'get',
    params,
  })
}

export function storeUser(data) {
  return request({
    url: '/api/users',
    method: 'post',
    data,
  })
}

export function getRoles() {
  return request({
    url: '/api/roles',
    methods: 'get',
  })
}

export function showUser(id) {
  return request({
    url: '/api/users/'+id,
    method: 'get',
  })
}

export function updateUser(id, data) {
  return request({
    url: '/api/users/'+id,
    method: 'put',
    data,
  })
}

export function deleteUser(id) {
  return request({
    url: '/api/users/'+id,
    method: 'delete',
  })
}

export function getPermissions() {
  return request({
    url: '/api/get-permissions',
    method: 'get',
  })
}

export function storeRole(data) {
  return request({
    url: '/api/roles',
    method: 'post',
    data,
  })
}

export function showRole(id) {
  return request({
    url: '/api/roles/'+id,
    method: 'get',
  })
}

export function editRoleData(data, id) {
  return request({
    url: '/api/roles/'+id,
    method: 'put',
    data,
  })
}
