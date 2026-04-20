import requests from '@/api/request'

export function getRegions() {
  return requests({
    url: '/api/regions',
    method: 'GET',
  })
}
