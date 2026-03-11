/**
 * Suíte de testes unitários para o composable useProjects.
 * Utiliza mocks para isolar dependências externas (ex: chamadas API HTTP).
 */

import { describe, it, expect, vi, beforeEach } from 'vitest'
import { useProjects } from '@/composables/useProjects'

// Configuração de mock global para a API nativa fetch()
// Previne requisições HTTP reais durante a execução dos testes
const mockFetch = vi.fn()
globalThis.fetch = mockFetch

describe('useProjects', () => {
    beforeEach(() => {
        // Reseta o estado dos mocks para garantir isolamento entre os testes
        vi.clearAllMocks()
    })

    it('fetchProjects atualiza a lista de projetos', async () => {
        // ARRANGE: Contexto de simulação dos dados da API
        const fakeProjects = [
            { id: 1, name: 'Projeto 1', description: 'Desc', status: 'active', tasks_count: 5, created_at: '', updated_at: '' },
            { id: 2, name: 'Projeto 2', description: 'Desc', status: 'archived', tasks_count: 3, created_at: '', updated_at: '' },
        ]

        // Intercepta a chamada fetch() resolvendo com os dados simulados
        mockFetch.mockResolvedValueOnce({
            ok: true,
            json: async () => ({ data: fakeProjects }),
        })

        // ACT — executa o composable
        const { projects, loading, fetchProjects } = useProjects()
        await fetchProjects()

        // ASSERT — verifica o resultado
        expect(projects.value).toHaveLength(2)
        expect(projects.value[0]?.name).toBe('Projeto 1')
        expect(projects.value[1]?.tasks_count).toBe(3)
        expect(loading.value).toBe(false)
    })

    it('fetchProjects define erro quando o fetch falha', async () => {
        // ARRANGE: Simula falha na resposta de rede
        mockFetch.mockRejectedValueOnce(new Error('Network error'))

        const { error, fetchProjects } = useProjects()
        await fetchProjects()

        expect(error.value).toBe('Erro ao carregar projetos')
    })

    it('createProject envia os dados corretos', async () => {

        const newProject = { id: 3, name: 'Novo Projeto', description: 'Desc', status: 'active', tasks_count: 0, created_at: '', updated_at: '' }

        // Mock para o POST (criar)
        mockFetch.mockResolvedValueOnce({
            ok: true,
            json: async () => ({ data: newProject }),
        })
        // Mock para o fetchProjects que é chamado depois do create
        mockFetch.mockResolvedValueOnce({
            ok: true,
            json: async () => ({ data: [newProject] }),
        })

        // ACT
        const { createProject } = useProjects()
        const result = await createProject({ name: 'Novo Projeto', description: 'Desc' })

        // ASSERT — verifica que fetch foi chamado com os dados certos
        expect(mockFetch).toHaveBeenCalledWith('/api/projects', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name: 'Novo Projeto', description: 'Desc' }),
        })
        expect(result).toEqual(newProject)
    })

    it('createProject trata erros de validação (422)', async () => {
        // ARRANGE — simula resposta 422 do Form Request
        mockFetch.mockResolvedValueOnce({
            ok: false,
            json: async () => ({
                message: 'The name field is required.',
                errors: { name: ['The name field is required.'] },
            }),
        })

        // ACT
        const { error, createProject } = useProjects()
        const result = await createProject({ name: '', description: '' })

        // ASSERT
        expect(result).toBeNull()
        expect(error.value).toContain('The name field is required.')
    })
})
