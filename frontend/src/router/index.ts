import { createRouter, createWebHistory } from 'vue-router'
import ProjectsView from '@/views/ProjectsView.vue'
import ProjectDetailView from '@/views/ProjectDetailView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'projects',
      component: ProjectsView,  // Lista de projetos
    },
    {
      path: '/projects/:id',       // :id = parâmetro dinâmico (igual {project} no Laravel)
      name: 'project-detail',
      component: ProjectDetailView, // Detalhe do projeto com tarefas
    },
  ],
})

export default router
