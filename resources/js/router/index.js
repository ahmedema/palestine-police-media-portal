import { ref } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';

export const isRouteNavigating = ref(false);

const routes = [
    {
        path: '/',
        name: 'home',
        component: () => import('@/views/HomeView.vue'),
        meta: { title: 'الرئيسية — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/news',
        name: 'news',
        component: () => import('@/views/NewsArchiveView.vue'),
        meta: { title: 'الأخبار والبيانات الصحفية — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/news/:id',
        alias: ['/news_details/:id'],
        name: 'news-detail',
        component: () => import('@/views/NewsDetailView.vue'),
        meta: { title: 'تفاصيل الخبر — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/departments',
        name: 'departments',
        component: () => import('@/views/DepartmentsView.vue'),
        meta: { title: 'الإدارات الشرطية — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/departments/:id',
        alias: ['/department_details/:id'],
        name: 'department-detail',
        component: () => import('@/views/DepartmentDetailView.vue'),
        meta: { title: 'تفاصيل الإدارة — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/albums',
        name: 'albums',
        component: () => import('@/views/AlbumsView.vue'),
        meta: { title: 'ألبومات الصور والإصدارات المرئية — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/albums/:id',
        alias: ['/album_details/:id'],
        name: 'album-detail',
        component: () => import('@/views/AlbumDetailView.vue'),
        meta: { title: 'تفاصيل الألبوم — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/magazine',
        name: 'magazine',
        component: () => import('@/views/MagazineView.vue'),
        meta: { title: 'مجلة الشرطة — المكتب الإعلامي للشرطة الفلسطينية' },
    },
    {
        path: '/:pathMatch(.*)*',
        redirect: '/',
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition;
        if (to.hash) return { el: to.hash, behavior: 'smooth' };
        return { left: 0, top: 0 };
    },
});

let navTimer = null;

router.beforeEach((to, from) => {
    if (from.matched.length > 0 && to.path !== from.path) {
        if (navTimer) clearTimeout(navTimer);
        isRouteNavigating.value = true;
    }
});

router.afterEach((to) => {
    if (to.meta?.title) {
        document.title = to.meta.title;
    }
    if (isRouteNavigating.value) {
        navTimer = setTimeout(() => {
            isRouteNavigating.value = false;
        }, 250);
    }
});

router.onError(() => {
    isRouteNavigating.value = false;
});

export default router;
