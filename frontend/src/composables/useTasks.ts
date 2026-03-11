/**
 * Composable responsável por gerir o estado e as requisições
 * HTTP relativas às tarefas de um projeto específico.
 */

import { ref } from 'vue'

export interface Task {
    id: number
    project_id: number
    title: string
    description: string
    status: 'todo' | 'in_progress' | 'done'
    priority: 'low' | 'medium' | 'high'
    due_date: string | null
    is_overdue: boolean      // Atributo calculado pelo backend (API Resource)
    created_at: string
    updated_at: string
}

export function useTasks() {
    const tasks = ref<Task[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)
    // Mensagem de sucesso para feedback visual
    const success = ref<string | null>(null)

    // Limpa mensagens após 3 segundos
    function clearMessages() {
        setTimeout(() => {
            error.value = null
            success.value = null
        }, 3000)
    }

    // Buscar tarefas com filtros opcionais
    async function fetchTasks(projectId: number, filters?: { status?: string; priority?: string }) {
        loading.value = true
        error.value = null
        try {
            // Constrói a query string com os filtros
            const params = new URLSearchParams()
            if (filters?.status) params.set('status', filters.status)
            if (filters?.priority) params.set('priority', filters.priority)

            const queryString = params.toString() ? `?${params.toString()}` : ''
            const response = await fetch(`/api/projects/${projectId}/tasks${queryString}`)
            const json = await response.json()
            tasks.value = json.data
        } catch (e) {
            error.value = 'Erro ao carregar tarefas'
        } finally {
            loading.value = false
        }
    }

    async function createTask(projectId: number, data: { title: string; description: string; priority: string; due_date: string }) {
        loading.value = true
        error.value = null
        try {
            const response = await fetch(`/api/projects/${projectId}/tasks`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data),
            })

            if (!response.ok) {
                const errorData = await response.json()
                error.value = Object.values(errorData.errors || {}).flat().join(', ')
                clearMessages()
                return null
            }

            const json = await response.json()
            tasks.value.unshift(json.data)
            success.value = 'Tarefa criada com sucesso!'
            clearMessages()
            return json.data
        } catch (e) {
            error.value = 'Erro ao criar tarefa'
            clearMessages()
            return null
        } finally {
            loading.value = false
        }
    }

    async function updateTask(taskId: number, data: Partial<Task>) {
        try {
            const response = await fetch(`/api/tasks/${taskId}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data),
            })

            if (!response.ok) {
                const errorData = await response.json()
                error.value = Object.values(errorData.errors || {}).flat().join(', ')
                clearMessages()
                return null
            }

            const json = await response.json()
            const index = tasks.value.findIndex(t => t.id === taskId)
            if (index !== -1) tasks.value[index] = json.data
            success.value = 'Tarefa atualizada!'
            clearMessages()
            return json.data
        } catch (e) {
            error.value = 'Erro ao atualizar tarefa'
            clearMessages()
            return null
        }
    }

    async function deleteTask(taskId: number) {
        try {
            await fetch(`/api/tasks/${taskId}`, { method: 'DELETE' })
            // Remove da lista local
            tasks.value = tasks.value.filter(t => t.id !== taskId)
            success.value = 'Tarefa eliminada!'
            clearMessages()
        } catch (e) {
            error.value = 'Erro ao eliminar tarefa'
            clearMessages()
        }
    }

    return { tasks, loading, error, success, fetchTasks, createTask, updateTask, deleteTask }
}
