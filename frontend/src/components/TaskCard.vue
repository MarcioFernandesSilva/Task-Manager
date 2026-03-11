<!--
  TASKCARD.VUE — Componente reutilizável
-->

<script setup lang="ts">
import type { Task } from '@/composables/useTasks'

// PROPS TIPADAS

const props = defineProps<{
  task: Task
}>()

// EMITS TIPADOS

const emit = defineEmits<{
  (e: 'update-status', taskId: number, status: string): void
  (e: 'delete', taskId: number): void
}>()

// Retorna a classe CSS de cor baseada na prioridade da tarefa
function priorityColor(priority: string): string {
  const colors: Record<string, string> = {
    low: 'bg-blue-100 text-blue-700',
    medium: 'bg-yellow-100 text-yellow-700',
    high: 'bg-red-100 text-red-700',
  }
  return colors[priority] || 'bg-gray-100 text-gray-700'
}

// Retorna a classe CSS de cor baseada no status da tarefa
function statusColor(status: string): string {
  const colors: Record<string, string> = {
    todo: 'bg-gray-100 text-gray-700',
    in_progress: 'bg-blue-100 text-blue-700',
    done: 'bg-green-100 text-green-700',
  }
  return colors[status] || 'bg-gray-100 text-gray-700'
}
</script>

<template>
  <div class="bg-white rounded-lg shadow p-4" :class="{ 'border-l-4 border-red-400': task.is_overdue }">
    <div class="flex justify-between items-start">
      <div class="flex-1">
        <div class="flex items-center gap-2">
          <h4 class="font-semibold text-gray-800">{{ task.title }}</h4>
          <!-- Indicador visual de prazo em atraso -->
          <span
            v-if="task.is_overdue"
            class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full font-bold animate-pulse"
          >
            Atrasada
          </span>
        </div>
        <p v-if="task.description" class="text-sm text-gray-500 mt-1">{{ task.description }}</p>
        <div class="flex gap-2 mt-2 flex-wrap">
          <span :class="statusColor(task.status)" class="text-xs px-2 py-1 rounded-full font-medium">
            {{ task.status }}
          </span>
          <span :class="priorityColor(task.priority)" class="text-xs px-2 py-1 rounded-full font-medium">
            {{ task.priority }}
          </span>
          <span
            v-if="task.due_date"
            :class="task.is_overdue ? 'text-red-500 font-semibold' : 'text-gray-400'"
            class="text-xs"
          >
            Vence: {{ new Date(task.due_date).toLocaleDateString('pt-BR') }}
          </span>
        </div>
      </div>

      <div class="flex items-center gap-2 ml-4">
        <select
          :value="task.status"
          @change="emit('update-status', task.id, ($event.target as HTMLSelectElement).value)"
          class="text-sm border rounded px-2 py-1 focus:outline-none"
        >
          <option value="todo">Todo</option>
          <option value="in_progress">In Progress</option>
          <option value="done">Done</option>
        </select>
        <button
          @click="emit('delete', task.id)"
          class="text-red-500 hover:text-red-700 text-sm cursor-pointer"
        >
          Eliminar
        </button>
      </div>
    </div>
  </div>
</template>
