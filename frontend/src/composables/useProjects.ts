/**
 * Composable responsável por gerir o estado e as requisições
 * HTTP relacionadas aos projetos da aplicação.
 */

import { ref } from 'vue'

export interface Project {
    id: number
    name: string
    description: string
    status: 'active' | 'archived'
    tasks_count: number
    created_at: string
    updated_at: string
}

export function useProjects() {
    const projects = ref<Project[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)

    async function fetchProjects() {
        loading.value = true
        error.value = null
        try {
            const response = await fetch('/api/projects')
            const json = await response.json()
            // API Resource embrulha em { data: [...] }
            projects.value = json.data
        } catch (e) {
            error.value = 'Erro ao carregar projetos'
        } finally {
            loading.value = false
        }
    }

    async function createProject(data: { name: string; description: string }) {
        loading.value = true
        error.value = null
        try {
            const response = await fetch('/api/projects', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data),
            })

            if (!response.ok) {
                // Se a validação falhar (422), pega as mensagens de erro
                const errorData = await response.json()
                error.value = Object.values(errorData.errors || {}).flat().join(', ')
                return null
            }

            const json = await response.json()
            // Recarrega a lista pra pegar o tasks_count correto
            await fetchProjects()
            return json.data
        } catch (e) {
            error.value = 'Erro ao criar projeto'
            return null
        } finally {
            loading.value = false
        }
    }

    return { projects, loading, error, fetchProjects, createProject }
}
