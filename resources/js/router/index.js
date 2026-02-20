import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

// Lazy loading components
const Login = () => import('../components/Login.vue');
const Register = () => import('../components/Register.vue');
const Dashboard = () => import('../components/Dashboard.vue');
const TasksPage = () => import('../components/TasksPage.vue');
const CreateTaskPage = () => import('../components/CreateTaskPage.vue');
const WelcomeState = () => import('../components/WelcomeState.vue');
const ShopPage = () => import('../components/ShopPage.vue');
const ModeTransition = () => import('../components/ModeTransition.vue');
const SuggestedTask = () => import('../components/SuggestedTask.vue');

const routes = [
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { guest: true }
    },
    {
        path: '/register',
        name: 'Register',
        component: Register,
        meta: { guest: true }
    },
    {
        path: '/',
        redirect: '/login'
    },
    {
        path: '/welcome',
        name: 'Welcome',
        component: WelcomeState,
        meta: { requiresAuth: true }
    },
    {
        path: '/dashboard',
        name: 'Dashboard',
        component: Dashboard,
        meta: { requiresAuth: true },
        props: route => ({
            mode: route.query.mode || localStorage.getItem('last_mode') || 'focus'
        })
    },
    {
        path: '/tasks',
        name: 'Tasks',
        component: TasksPage,
        meta: { requiresAuth: true }
    },
    {
        path: '/create-task',
        name: 'CreateTask',
        component: CreateTaskPage,
        meta: { requiresAuth: true }
    },
    {
        path: '/shop',
        name: 'Shop',
        component: ShopPage,
        meta: { requiresAuth: true }
    },
    {
        path: '/transition',
        name: 'Transition',
        component: ModeTransition,
        meta: { requiresAuth: true },
        props: route => ({ mode: route.query.mode })
    },
    {
        path: '/suggestion',
        name: 'Suggestion',
        component: SuggestedTask,
        meta: { requiresAuth: true },
        props: route => ({ mode: route.query.mode })
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    // Check if user needs to be fetched (e.g. page reload)
    if (authStore.token && !authStore.user) {
        try {
            await authStore.fetchUser();
        } catch (e) {
            // Token invalid
            return next({ name: 'Login' });
        }
    }

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next({ name: 'Login' });
    } else if (to.meta.guest && authStore.isAuthenticated) {
        // If guest tries to access login/register while authenticated, redirect to Dashboard
        next({ name: 'Dashboard' });
    } else {
        next();
    }
});

export default router;
