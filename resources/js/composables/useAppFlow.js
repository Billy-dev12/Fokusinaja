import { ref, computed, watch, onMounted, markRaw } from 'vue';
import axios from 'axios';
import Login from '../components/Login.vue';
import ModeTransition from '../components/ModeTransition.vue';
import SuggestedTask from '../components/SuggestedTask.vue';
import Dashboard from '../components/Dashboard.vue';
import TasksPage from '../components/TasksPage.vue';
import Register from '../components/Register.vue';
import WelcomeState from '../components/WelcomeState.vue';
import CreateTaskPage from '../components/CreateTaskPage.vue';
import ShopPage from '../components/ShopPage.vue';

export function useAppFlow() {
    // ---- State ----
    const currentView = ref('welcome');
    const previousView = ref(null);
    const selectedTask = ref(null);
    const suggestedTask = ref(null);
    const selectedMode = ref(localStorage.getItem('selected_mode') || null);
    const loadingSuggestion = ref(false);
    const directDashboardMode = ref(localStorage.getItem('direct_dashboard_mode') !== 'false');

    // Auth State
    let storedUser = null;
    try {
        const rawUser = localStorage.getItem('auth_user');
        if (rawUser && rawUser !== "undefined") storedUser = JSON.parse(rawUser);
    } catch (e) {
        console.error('Failed to parse auth_user', e);
        localStorage.removeItem('auth_user');
    }

    // Restore selectedTask
    try {
        const rawTask = localStorage.getItem('selected_task');
        if (rawTask && rawTask !== "undefined") selectedTask.value = JSON.parse(rawTask);
    } catch (e) {
        localStorage.removeItem('selected_task');
    }

    const currentUser = ref(storedUser);
    const authToken = ref(localStorage.getItem('auth_token'));
    if (!authToken.value || authToken.value === 'undefined' || authToken.value === 'null') {
        authToken.value = null;
        localStorage.removeItem('auth_token');
    }

    const isCheckingAuth = ref(true);
    const currentMood = ref(null);
    const showThemeModal = ref(false);

    // ---- Computed ----
    const currentComponent = computed(() => {
        if (isCheckingAuth.value) return null;
        switch (currentView.value) {
            case 'login': return markRaw(Login);
            case 'register': return markRaw(Register);
            case 'welcome': return markRaw(WelcomeState);
            case 'transition': return markRaw(ModeTransition);
            case 'suggestion': return markRaw(SuggestedTask);
            case 'dashboard': return markRaw(Dashboard);
            case 'tasks': return markRaw(TasksPage);
            case 'create-task': return markRaw(CreateTaskPage);
            case 'shop': return markRaw(ShopPage);
            default: return markRaw(WelcomeState);
        }
    });

    const secondaryColor = computed(() => '#3b82f6');

    const modeColors = {
        chill: '#10b981',
        focus: '#3b82f6',
        beast: '#ef4444'
    };

    const hexToRgb = (hex) => {
        const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return result ? {
            r: parseInt(result[1], 16),
            g: parseInt(result[2], 16),
            b: parseInt(result[3], 16)
        } : null;
    };

    const themeColor = computed(() => {
        // Default to purple for login/register/welcome
        if (!authToken.value || ['login', 'register', 'welcome'].includes(currentView.value)) {
            return '#a855f7'; // Purple
        }
        if (selectedMode.value === 'custom') {
            return currentUser.value?.custom_theme_color || '#a855f7';
        }
        return modeColors[selectedMode.value] || currentMood.value?.color_hex || '#3b82f6';
    });

    const themeColorRgb = computed(() => {
        const rgb = hexToRgb(themeColor.value);
        return rgb ? `${rgb.r}, ${rgb.g}, ${rgb.b}` : '168, 85, 247';
    });

    // ---- Watchers ----
    watch(selectedTask, (task) => {
        if (task) localStorage.setItem('selected_task', JSON.stringify(task));
        else localStorage.removeItem('selected_task');
    }, { deep: true });

    watch(currentView, (view) => localStorage.setItem('current_view', view));

    // ---- Methods ----

    const fetchSuggestedTask = async (mode, preserveTask = false) => {
        loadingSuggestion.value = true;
        try {
            const res = await axios.get('/api/tasks', {
                headers: { Authorization: `Bearer ${authToken.value}` }
            });
            const tasks = res.data.data;
            if (tasks && tasks.length > 0) {
                let filtered = tasks.filter(t => t.status !== 'completed');

                if (mode === 'beast') {
                    filtered = filtered.sort((a, b) => (b.priority === 'urgent' ? 1 : -1));
                } else if (mode === 'chill') {
                    filtered = filtered.sort((a, b) => (a.priority === 'low' ? 1 : -1));
                }

                suggestedTask.value = filtered[0] || null;

                if (directDashboardMode.value && filtered[0]) {
                    if (!preserveTask || !selectedTask.value) {
                        selectedTask.value = filtered[0];
                    }
                }
            } else {
                suggestedTask.value = null;
                if (!preserveTask) selectedTask.value = null;
            }
        } catch (e) {
            console.error("Failed to fetch suggestion", e);
        } finally {
            loadingSuggestion.value = false;
        }
    };

    const handleModeSelection = async (mode, preserveTask = false) => {
        selectedMode.value = mode;
        localStorage.setItem('selected_mode', mode);
        console.log('Mode selected:', mode);

        // Persist mode to backend (fire and forget to not block UI)
        if (authToken.value) {
            axios.put('/api/user/profile', {
                current_mode: mode
            }, {
                headers: { Authorization: `Bearer ${authToken.value}` }
            }).catch(e => console.error('Failed to save mode to backend:', e));
        }

        currentView.value = 'transition';
        fetchSuggestedTask(mode, preserveTask);
    };

    const handleTransitionFinished = () => {
        if (!suggestedTask.value) {
            currentView.value = 'create-task';
            return;
        }
        if (directDashboardMode.value) {
            currentView.value = 'dashboard';
        } else {
            currentView.value = 'suggestion';
        }
    };

    const handleStartFocus = (task) => {
        selectedTask.value = task;
        currentView.value = 'dashboard';
    };

    const handleSkipSuggestion = () => {
        currentView.value = 'tasks';
    };

    const handleGoShopFromModal = () => {
        showThemeModal.value = false;
        previousView.value = currentView.value;
        currentView.value = 'shop';
    };

    const autoRouteAfterAuth = async () => {
        try {
            const res = await axios.get('/api/tasks', {
                headers: { Authorization: `Bearer ${authToken.value}` }
            });
            const tasks = res.data.data;
            const pendingTasks = tasks ? tasks.filter(t => t.status !== 'completed') : [];

            if (pendingTasks.length > 0) {
                selectedTask.value = pendingTasks[0];
                currentView.value = 'dashboard';
            } else {
                currentView.value = 'welcome';
            }
        } catch (e) {
            console.error('Auto-route failed:', e);
            currentView.value = 'create-task';
        }
    };

    const checkAuth = async (shouldRedirect = true) => {
        if (authToken.value) {
            try {
                const response = await axios.get('/api/user', {
                    headers: { Authorization: `Bearer ${authToken.value}` }
                });
                currentUser.value = response.data;
                localStorage.setItem('auth_user', JSON.stringify(response.data));

                if (response.data.current_mood) {
                    currentMood.value = response.data.current_mood;
                }

                if (shouldRedirect) {
                    const savedView = localStorage.getItem('current_view');

                    // Prioritize backend current_mode, fallback to localStorage last_mode
                    let lastMode = response.data.current_mode;
                    if (!lastMode) lastMode = localStorage.getItem('selected_mode') || localStorage.getItem('last_mode');

                    if (savedView && savedView !== 'login' && savedView !== 'register') {
                        // If we are restoring view but mode changed in backend on other device
                        if (response.data.current_mode) {
                            selectedMode.value = response.data.current_mode;
                            localStorage.setItem('selected_mode', response.data.current_mode);
                        }
                        currentView.value = savedView;
                    } else if (lastMode) {
                        selectedMode.value = lastMode;
                        localStorage.setItem('selected_mode', lastMode); // Ensure localStorage is synced
                        await autoRouteAfterAuth();
                    } else {
                        currentView.value = 'welcome';
                    }
                }
            } catch (error) {
                console.error('Session expired or invalid:', error);
                handleLogout();
            }
        } else {
            currentView.value = 'login';
        }
        isCheckingAuth.value = false;
    };

    const updateTheme = async (color) => {
        // 1. Instantly update local state so UI reacts immediately
        if (currentUser.value) {
            currentUser.value = { ...currentUser.value, custom_theme_color: color };
            localStorage.setItem('auth_user', JSON.stringify(currentUser.value));
        }
        showThemeModal.value = false;

        // 2. Persist to backend
        try {
            await axios.put('/api/user/profile', {
                custom_theme_color: color
            }, {
                headers: { Authorization: `Bearer ${authToken.value}` }
            });
        } catch (e) {
            console.error('Failed to save theme to backend:', e);
        }
    };

    const handleSelectTheme = (colorHex) => {
        updateTheme(colorHex);
    };

    const mutateUserStats = (xpDiff, coinsDiff, aiChatDiff = 0) => {
        if (currentUser.value) {
            // Ensure numbers
            const xp = Number(currentUser.value.xp || 0);
            const level = Number(currentUser.value.level || 1);
            const coins = Number(currentUser.value.f_coins || 0);
            const aiChats = Number(currentUser.value.daily_ai_chats || 0);

            let newXp = xp + xpDiff;
            let newLevel = level;
            let newCoins = coins + coinsDiff;
            let newAiChats = aiChats + aiChatDiff;

            // Simple level up logic
            let requiredXp = newLevel * 100;
            while (newXp >= requiredXp) {
                newXp -= requiredXp;
                newLevel++;
                requiredXp = newLevel * 100;
            }

            // Sync state
            currentUser.value.xp = newXp;
            currentUser.value.level = newLevel;
            currentUser.value.f_coins = newCoins;
            currentUser.value.daily_ai_chats = newAiChats;

            localStorage.setItem('auth_user', JSON.stringify(currentUser.value));
        }
    };

    const handleLoginSuccess = async (data) => {
        currentUser.value = data.user;
        authToken.value = data.access_token;

        localStorage.setItem('auth_token', data.access_token);
        localStorage.setItem('auth_user', JSON.stringify(data.user));

        if (data.user?.current_mood) {
            currentMood.value = data.user.current_mood;
        }

        let lastMode = data.user?.current_mode;
        if (!lastMode) lastMode = localStorage.getItem('selected_mode') || localStorage.getItem('last_mode');

        if (lastMode) {
            selectedMode.value = lastMode;
            localStorage.setItem('selected_mode', lastMode);

            // Go to transition first for smooth entry
            currentView.value = 'transition';
            setTimeout(() => {
                autoRouteAfterAuth();
            }, 500); // Small buffer
        } else {
            currentView.value = 'welcome';
        }
    };

    const handleViewAllTasks = () => {
        previousView.value = currentView.value;
        currentView.value = 'tasks';
    };

    const handleGoBack = () => {
        if (previousView.value === 'dashboard' || (selectedTask.value && selectedTask.value.id)) {
            currentView.value = 'dashboard';
        } else {
            currentView.value = 'welcome';
        }
        previousView.value = null;
    };

    const handleSelectTask = (task) => {
        selectedTask.value = task;
        currentView.value = 'dashboard';
    };

    const handleAddTask = () => {
        previousView.value = currentView.value;
        currentView.value = 'create-task';
    };

    const handleChangeMode = (mode = null) => {
        if (mode && typeof mode === 'string') {
            handleModeSelection(mode, true);
        } else {
            selectedTask.value = null;
            currentView.value = 'welcome';
        }
    };

    const handleDirectModeChanged = (val) => {
        directDashboardMode.value = val;
        localStorage.setItem('direct_dashboard_mode', val ? 'true' : 'false');
    };

    const handleTaskCreated = (task) => {
        selectedTask.value = task;
        currentView.value = 'dashboard';
    };

    const handleLogout = () => {
        currentUser.value = null;
        authToken.value = '';
        currentMood.value = null;
        selectedTask.value = null;

        localStorage.removeItem('auth_token');
        localStorage.removeItem('auth_user');
        localStorage.removeItem('selected_task');
        localStorage.removeItem('current_view');
        localStorage.removeItem('last_mode');

        currentView.value = 'login';
    };

    onMounted(() => {
        checkAuth();
    });

    return {
        // State
        currentView,
        previousView,
        selectedTask,
        suggestedTask,
        selectedMode,
        loadingSuggestion,
        directDashboardMode,
        currentUser,
        authToken,
        isCheckingAuth,
        currentMood,
        showThemeModal,
        themeColor,
        themeColorRgb,

        // Computed
        currentComponent,
        secondaryColor,

        // Methods
        handleModeSelection,
        handleTransitionFinished,
        handleStartFocus,
        handleSkipSuggestion,
        handleGoShopFromModal,
        handleSelectTheme,
        handleLoginSuccess,
        handleViewAllTasks,
        handleGoBack,
        handleSelectTask,
        handleAddTask,
        handleChangeMode,
        handleDirectModeChanged,
        handleTaskCreated,
        handleLogout,
        checkAuth,
        mutateUserStats
    };
}
