import { getToken } from "@/utils/auth"
import axios from "axios"


// const baseURL = 'http://10.10.0.13:8888'

const baseURL = import.meta.env.VITE_API_BASE_URL

const service = axios.create({
  baseURL,
  mode: 'no-cors',
  timeout: 60000,
})

service.interceptors.request.use(config => {
  if (getToken()) {
    config.headers['Authorization'] ='Bearer ' + getToken()
  }
  config.headers['Accept'] ='application/json'
  config.headers['Content-Type'] ='multipart/form-data'
  config.headers["Access-Control-Allow-Origin"] ='*'
  config.headers["Cache-Control"] ='no-cache'

  return config
}, error => {
  Promise.reject(error)
})

export default service
