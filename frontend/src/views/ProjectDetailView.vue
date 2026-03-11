<!--
  View de Detalhes do Projeto
  Exibe a listagem de tarefas associadas a um projeto,
  com suporte a criação, filtros dinâmicos e exclusão responsiva.
-->

<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useTasks } from '@/composables/useTasks'
import TaskCard from '@/components/TaskCard.vue'

const route = useRoute()
const router = useRouter()
const projectId = Number(route.params.id)

const { tasks, loading, error, success, fetchTasks, createTask, updateTask, deleteTask } = useTasks()

const showForm = ref(false)
const newTitle = ref('')
const newDescription = ref('')
const newPriority = ref('medium')
const newDueDate = ref('')

const filterStatus = ref('')
const filterPriority = ref('')

const confirmingDeleteId = ref<number | null>(null)

onMounted(() => {
  fetchTasks(projectId)
})

// Observa mudanças reativas nos filtros dropdown e solicita a atualização das tarefas
watch([filterStatus, filterPriority], () => {
  fetchTasks(projectId, {
    status: filterStatus.value || undefined,
    priority: filterPriority.value || undefined,
  })
})

async function handleCreateTask() {
  if (!newTitle.value.trim()) return
  await createTask(projectId, {
    title: newTitle.value,
    description: newDescription.value,
    priority: newPriority.value,
    due_date: newDueDate.value,
  })
  newTitle.value = ''
  newDescription.value = ''
  newPriority.value = 'medium'
  newDueDate.value = ''
  showForm.value = false
  // Recarrega com filtros atuais
  fetchTasks(projectId, {
    status: filterStatus.value || undefined,
    priority: filterPriority.value || undefined,
  })
}

// Gerencia o evento de alteração de status emitido pelo componente TaskCard
async function handleUpdateStatus(taskId: number, newStatus: string) {
  await updateTask(taskId, { status: newStatus as any })
}

// Gerencia o fluxo de exclusão de tarefa exigindo confirmação (two-step delete)
function handleDelete(taskId: number) {
  if (confirmingDeleteId.value === taskId) {
    deleteTask(taskId)
    confirmingDeleteId.value = null
  } else {
    confirmingDeleteId.value = taskId
  }
}

function goBack() {
  router.push({ name: 'projects' })
}
</script>

<template>
  <div>
    <div class="flex items-center gap-3 mb-6">
      <button
        @click="goBack"
        class="text-blue-600 hover:text-blue-800 transition-colors cursor-pointer"
      >
        ← Voltar
      </button>
      <h2 class="text-2xl font-bold text-gray-800">Tarefas do Projeto #{{ projectId }}</h2>
    </div>

    <div
      v-if="success"
      class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4 transition-opacity"
    >
      ✅ {{ success }}
    </div>

    <div
      v-if="error"
      class="bg-red-100 text-red-700 px-4 py-2 rounded-lg mb-4"
    >
      ❌ {{ error }}
    </div>

    <div class="flex flex-wrap gap-3 mb-4 items-center">
      <button
        @click="showForm = !showForm"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors cursor-pointer"
      >
        {{ showForm ? 'Cancelar' : '+ Nova Tarefa' }}
      </button>

      <select
        v-model="filterStatus"
        class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
        <option value="">Todos os status</option>
        <option value="todo">Todo</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>

      <select
        v-model="filterPriority"
        class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
        <option value="">Todas as prioridades</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
      </select>
    </div>

    <div v-if="showForm" class="bg-white rounded-lg shadow p-4 mb-6">
      <h3 class="text-lg font-semibold mb-3">Nova Tarefa</h3>
      <input
        v-model="newTitle"
        placeholder="Título da tarefa"
        class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
      <textarea
        v-model="newDescription"
        placeholder="Descrição (opcional)"
        rows="2"
        class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
      ></textarea>
      <div class="flex gap-3 mb-3">
        <select
          v-model="newPriority"
          class="border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="low">Baixa</option>
          <option value="medium">Média</option>
          <option value="high">Alta</option>
        </select>
        <input
          v-model="newDueDate"
          type="date"
          class="border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>
      <button
        @click="handleCreateTask"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors cursor-pointer"
      >
        Criar Tarefa
      </button>
    </div>

    <p v-if="loading" class="text-gray-500">Carregando tarefas...</p>

    <div class="space-y-3">
      <!-- TaskCard recebe a prop "task" e emite eventos @update-status e @delete -->
      <div v-for="task in tasks" :key="task.id">
        <!-- Wrapper para deleção segura (Two-step verification) -->
        <TaskCard
          v-if="confirmingDeleteId !== task.id"
          :task="task"
          @update-status="handleUpdateStatus"
          @delete="handleDelete"
        />
        <!-- Interface de confirmação de exclusão (Aguardando segundo clique) -->
        <div
          v-else
          class="bg-red-50 border border-red-200 rounded-lg p-4 flex justify-between items-center"
        >
          <span class="text-red-700 font-medium">Eliminar "{{ task.title }}"?</span>
          <div class="flex gap-2">
            <button
              @click="handleDelete(task.id)"
              class="bg-red-500 text-white px-3 py-1 rounded cursor-pointer hover:bg-red-600 text-sm"
            >
              Confirmar
            </button>
            <button
              @click="confirmingDeleteId = null"
              class="text-gray-500 px-3 py-1 rounded cursor-pointer hover:text-gray-700 text-sm"
            >
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>

    <p v-if="!loading && tasks.length === 0" class="text-gray-400 text-center mt-8">
      Nenhuma tarefa encontrada.
    </p>
  </div>
</template>
