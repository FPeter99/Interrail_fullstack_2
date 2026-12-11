import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '@utils/http.mjs'

export const useAgeCategoryStore = defineStore('ageCategories', () => {
  const ageCategories = ref([])

  async function getAgeCategories() {
    const response = await api.get('/api/age-categories')
    ageCategories.value = response.data
  }

  return { ageCategories, getAgeCategories }
})
