<script setup>
import { onMounted } from 'vue'
import BaseLayout from '@layouts/BaseLayout.vue'
import { useAgeCategoryStore } from '@stores/AgeCategoryStore.js'
import { usePassDurationStore } from '@stores/PassDurationStore.js'

const ageCategoryStore = useAgeCategoryStore()
const durationStore = usePassDurationStore()

onMounted(() => {
  ageCategoryStore.getAgeCategories()
  durationStore.getDurations()
})
</script>

<template>
  <BaseLayout>
    <h1 class="text-3xl my-6">Kategóriák</h1>

    <h2 class="text-xl mb-2">Korosztályok</h2>
    <ul class="mb-6">
      <li v-for="category in ageCategoryStore.ageCategories" :key="category.id">
        {{ category.name }} ({{ category.code }})
      </li>
    </ul>

    <h2 class="text-xl mb-2">Időtartamok</h2>
    <ul>
      <li v-for="duration in durationStore.durations" :key="duration.id">
        {{ duration.display_label }} ({{ duration.pass_type }})
      </li>
    </ul>
  </BaseLayout>
</template>

<route lang="yaml">
name: categories-index
meta:
  title: Kategóriák
</route>
