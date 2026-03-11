<!--
  View de Listagem de Projetos
  Exibe os projetos cadastrados na aplicação em formato de grid responsivo.
-->

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useProjects, type Project } from '@/composables/useProjects'

const router = useRouter()

const { projects, loading, error, fetchProjects, createProject } = useProjects()

// Controle do formulário de criar projeto
const showForm = ref(false)
const newProjectName = ref('')
const newProjectDescription = ref('')

onMounted(() => {
  fetchProjects()
})

// Navegar para o detalhe do projeto
function goToProject(project: Project) {
  router.push({ name: 'project-detail', params: { id: project.id } })
}

// Criar projeto e limpar o formulário
async function handleCreateProject() {
  if (!newProjectName.value.trim()) return
  await createProject({
    name: newProjectName.value,
    description: newProjectDescription.value,
  })
  newProjectName.value = ''
  newProjectDescription.value = ''
  showForm.value = false
  fetchProjects()
}
</script>

<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-800">Projetos</h2>
      <button
        @click="showForm = !showForm"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors cursor-pointer"
      >
        {{ showForm ? 'Cancelar' : '+ Novo Projeto' }}
      </button>
    </div>

    <div v-if="showForm" class="bg-white rounded-lg shadow p-4 mb-6">
      <h3 class="text-lg font-semibold mb-3">Novo Projeto</h3>
      <input
        v-model="newProjectName"
        placeholder="Nome do projeto"
        class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
      <textarea
        v-model="newProjectDescription"
        placeholder="Descrição (opcional)"
        rows="2"
        class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
      ></textarea>
      <button
        @click="handleCreateProject"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors cursor-pointer"
      >
        Criar Projeto
      </button>
    </div>

    <p v-if="loading" class="text-gray-500">Carregando projetos...</p>

    <p v-if="error" class="text-red-500">{{ error }}</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div
        v-for="project in projects"
        :key="project.id"
        @click="goToProject(project)"
        class="bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-md transition-shadow"
      >
        <h3 class="font-semibold text-lg text-gray-800">{{ project.name }}</h3>

        <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ project.description }}</p>

        <div class="flex justify-between items-center mt-3">
          <span
            :class="project.status === 'active'
              ? 'bg-green-100 text-green-700'
              : 'bg-gray-100 text-gray-600'"
            class="text-xs px-2 py-1 rounded-full font-medium"
          >
            {{ project.status }}
          </span>

          <span class="text-sm text-gray-500">
            {{ project.tasks_count }} tarefa{{ project.tasks_count !== 1 ? 's' : '' }}
          </span>
        </div>
      </div>
    </div>

    <p v-if="!loading && projects.length === 0" class="text-gray-400 text-center mt-8">
      Nenhum projeto encontrado. Crie o primeiro!
    </p>
  </div>
</template>
