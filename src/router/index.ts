import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/movies/:id',
    name: 'movie',
    component: () => import('../views/MovieView.vue'),
    props: true,
    children: [
      {
        path: 'reviews',
        name: 'movie-reviews',
        component: () => import('../views/MovieReviewsView.vue'),
        props: true
      }
    ]
  },
  {
    path: '/genre/:slug',
    name: 'genre',
    component: () => import('../views/GenreView.vue')
  },
  {
    path: '/search',
    name: 'search',
    component: () => import('../views/SearchView.vue')
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('../views/LoginView.vue')
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('../views/NotFoundView.vue')
  }
]

const isLoggedIn = () => window.localStorage.getItem('isLoggedIn') === 'true'

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return {
        left: savedPosition.left,
        top: savedPosition.top,
        behavior: 'smooth'
      }
    }

    return {
      top: 0,
      behavior: 'smooth'
    }
  }
})

router.beforeEach((to) => {
  const protectedRouteNames = ['movie', 'search']
  const isProtectedRoute = to.matched.some(record => protectedRouteNames.includes(String(record.name)))

  if (!isProtectedRoute || isLoggedIn()) return true

  return {
    name: 'login',
    query: { redirect: to.fullPath }
  }
})

export default router
