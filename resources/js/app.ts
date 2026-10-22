import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import PageLoading from '@/components/PageLoading.vue';
import { initializeTheme } from '@/composables/useAppearance';
import AccessLayout from '@/layouts/AccessLayout.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import AdminMockLayout from '@/layouts/AdminMockLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SurveySheetLayout from '@/layouts/SurveySheetLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { ensurePageLoading } from '@/lib/pageLoading';
import { watchVisits } from '@/lib/recordVisit';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

ensurePageLoading();

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Error':
                return null;
            case name === 'public/LiveSurvey':
                return SurveySheetLayout;
            case name.startsWith('public/'):
                return PublicLayout;
            case name.startsWith('admin/'):
                return AdminMockLayout;
            case name.startsWith('access/'):
            case name.startsWith('master/'):
                return AccessLayout;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AccessLayout, SettingsLayout];
            default:
                return AdminLayout;
        }
    },
    progress: false,
    setup({ el, App, props, plugin }) {
        const vueApp = createApp({
            name: 'SukmadesRoot',
            render: () => h('div', { class: 'contents' }, [
                h(PageLoading),
                h(App, props),
            ]),
        });

        vueApp.use(plugin);
        vueApp.directive('focus', {
            mounted: (node: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    node.focus();
                }
            },
        });
        if (el) {
            vueApp.mount(el);
            document.getElementById('sukmades-boot')?.remove();
        }
    },
});

initializeTheme();
initializeFlashToast();
watchVisits();
