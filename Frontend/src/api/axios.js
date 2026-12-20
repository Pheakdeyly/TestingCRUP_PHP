import axios from 'axios'

const api = axios.create({
    baseURL: 'http://localhost/Student%20Management%20System/Backend/api/'
})

export default api