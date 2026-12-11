import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '@utils/http.mjs'

export const usePassDurationStore = defineStore('passDurations', () => {
  const durations = ref([])

  async function getDurations() {
    const response = await api.get('/api/pass-durations')
    durations.value = response.data
  }

  return { durations, getDurations }
})
