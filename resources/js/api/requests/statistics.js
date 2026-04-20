import request from "@/api/request"

export function getStatistics(params) {
  return request({
    url: '/api/statistics',
    method: 'GET',
    params,
  })
}
