import request from "@/api/request"

export function getMaxallas(params) {
  return request({
    url: '/api/maxalla',
    method: 'get',
    params,
  })
}
