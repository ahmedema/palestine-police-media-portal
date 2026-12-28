import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { translations } from '@/i18n/translations';
import { portalApi } from '@/services/portalApi';
import router from '@/router';

export const usePortalStore = defineStore('portal', () => {
    // UI & Accessibility State (High contrast locked enabled per design requirement)
    const lang = ref('ar');
    const fontScale = ref(100);
    const highContrast = ref(true);
    const isNavigating = ref(false);
    const activeInstitutionTab = ref('vision');
    const toastMessage = ref('');
    let toastTimer = null;

    // Domain Data (hydrated from Laravel /api/v1/portal)
    const isLoading = ref(false);
    const isLoaded = ref(false);
    const heroSlides = ref([]);
    const newsItems = ref([]);
    const focusTopics = ref([]);
    const mediaAssets = ref([]);
    const latestMagazine = ref(null);
    const featuredAlbums = ref([]);
    const featuredVideos = ref([]);
    const featuredDepartments = ref([]);
    const institutionalValues = ref([]);
    const institutionalDuties = ref([]);
    const spokespersonImage = ref('/images/news/277458014_505942020898019_2458316484104094799_n.jpg');

    // News & Media Filtering
    const selectedNewsCategory = ref('الكل');
    const newsCarouselIndex = ref(0);
    const mediaTabs = ['الكل', 'الصور الرسمية', 'الفيديوهات', 'حقائب صحفية'];
    const selectedMediaFilter = ref('الكل');

    // Modals & Search Overlay
    const activeArticle = ref(null);
    const selectedFocusTopic = ref(null);
    const activeLightboxItem = ref(null);
    const searchOpen = ref(false);
    const searchScope = ref('بحث شامل');
    const searchQuery = ref('');

    const t = (key) => translations[lang.value]?.[key] ?? key;

    const filteredNews = computed(() => {
        if (selectedNewsCategory.value === 'الكل') return newsItems.value;
        return newsItems.value.filter((n) => n.category === selectedNewsCategory.value);
    });

    const filteredMedia = computed(() => {
        if (selectedMediaFilter.value === 'الكل') return mediaAssets.value;
        return mediaAssets.value.filter((m) => m.type === selectedMediaFilter.value);
    });

    const searchResults = computed(() => {
        const q = searchQuery.value.trim().toLowerCase();
        const pool = [];

        if (searchScope.value === 'بحث شامل' || searchScope.value === 'أهم الأخبار') {
            newsItems.value.forEach((n) =>
                pool.push({
                    uid: `n-${n.id}`,
                    kind: 'news',
                    refObj: n,
                    scope: n.category,
                    date: n.date,
                    title: n.title,
                    snippet: n.excerpt,
                })
            );
        }
        if (searchScope.value === 'بحث شامل' || searchScope.value === 'تحت المجهر') {
            focusTopics.value.forEach((f) =>
                pool.push({
                    uid: `f-${f.id}`,
                    kind: 'focus',
                    refObj: f,
                    scope: 'تحت المجهر',
                    date: f.department,
                    title: f.title,
                    snippet: f.summary,
                })
            );
        }
        if (searchScope.value === 'بحث شامل' || searchScope.value === 'معرض الوسائط') {
            mediaAssets.value.forEach((m) =>
                pool.push({
                    uid: `m-${m.id}`,
                    kind: 'media',
                    refObj: m,
                    scope: m.type,
                    date: m.date,
                    title: m.title,
                    snippet: m.meta,
                })
            );
        }
        if (searchScope.value === 'بحث شامل' || searchScope.value === 'الإدارات') {
            featuredDepartments.value.forEach((d) =>
                pool.push({
                    uid: `d-${d.id}`,
                    kind: 'department',
                    refObj: d,
                    scope: 'الإدارات الشرطية',
                    date: 'إدارة متخصصة',
                    title: d.name,
                    snippet: d.description,
                })
            );
        }
        if (searchScope.value === 'بحث شامل' || searchScope.value === 'الألبومات') {
            featuredAlbums.value.forEach((a) =>
                pool.push({
                    uid: `a-${a.id}`,
                    kind: 'album',
                    refObj: a,
                    scope: 'ألبومات الصور',
                    date: a.publishedDate || 'أرشيف الصور',
                    title: a.title,
                    snippet: `${a.photosCount || 0} صورة رسمية`,
                })
            );
        }
        if ((searchScope.value === 'بحث شامل' || searchScope.value === 'مجلة الشرطة') && latestMagazine.value) {
            pool.push({
                uid: `mag-${latestMagazine.value.id}`,
                kind: 'magazine',
                refObj: latestMagazine.value,
                scope: 'مجلة الشرطة',
                date: latestMagazine.value.publishedDate || 'إصدار رسمي',
                title: latestMagazine.value.issueTitle,
                snippet: 'نسخة إلكترونية PDF قابلة للعرض والتحميل',
            });
        }

        if (!q) return pool.slice(0, 8);
        return pool.filter(
            (item) =>
                item.title.toLowerCase().includes(q) ||
                (item.snippet || '').toLowerCase().includes(q) ||
                item.scope.toLowerCase().includes(q)
        );
    });

    const loadPortalData = async () => {
        if (isLoaded.value) return;
        isLoading.value = true;
        try {
            const payload = await portalApi.fetchPortalBootstrap();
            heroSlides.value = payload.heroSlides || [];
            newsItems.value = payload.newsItems || [];
            focusTopics.value = payload.focusTopics || [];
            mediaAssets.value = payload.mediaAssets || [];
            latestMagazine.value = payload.latestMagazine || null;
            featuredAlbums.value = payload.featuredAlbums || [];
            featuredVideos.value = payload.featuredVideos || [];
            featuredDepartments.value = payload.featuredDepartments || [];
            institutionalValues.value = payload.institutional?.values || [];
            institutionalDuties.value = payload.institutional?.duties || [];
            if (payload.institutional?.spokespersonImage) {
                spokespersonImage.value = payload.institutional.spokespersonImage;
            }
            isLoaded.value = true;
        } catch (err) {
            console.error('Failed to bootstrap portal from Laravel API:', err);
            showToast('تعذر الاتصال بالخادم، يرجى المحاولة مجدداً');
        } finally {
            isLoading.value = false;
        }
    };

    const showToast = (msg) => {
        toastMessage.value = msg;
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastMessage.value = '';
        }, 3200);
    };

    const setFontScale = (val) => {
        fontScale.value = val;
        document.documentElement.style.fontSize = `${val}%`;
        showToast(val === 100 ? 'تمت استعادة حجم الخط الافتراضي' : 'تم تحديث حجم الخط لسهولة التصفح');
    };

    const toggleLanguage = () => {
        lang.value = lang.value === 'ar' ? 'en' : 'ar';
        document.documentElement.dir = lang.value === 'ar' ? 'rtl' : 'ltr';
        document.documentElement.lang = lang.value;
        showToast(lang.value === 'ar' ? 'تم التحويل إلى الواجهة العربية' : 'Switched interface chrome to English');
    };

    const scrollToSection = async (id) => {
        if (router.currentRoute.value.name !== 'home') {
            await router.push({ name: 'home' });
            setTimeout(() => {
                const el = document.getElementById(id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 120);
            return;
        }
        const el = document.getElementById(id);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    const openInstitutionTab = (tab) => {
        activeInstitutionTab.value = tab;
        scrollToSection('institution');
    };

    const jumpToNews = (category) => {
        selectedNewsCategory.value = category;
        newsCarouselIndex.value = 0;
        scrollToSection('news');
    };

    const openArticle = (article) => {
        activeArticle.value = article;
    };

    const openArticleById = (id) => {
        const found = newsItems.value.find((n) => n.id === id);
        if (found) activeArticle.value = found;
        else router.push({ name: 'news-detail', params: { id } });
    };

    const openSearch = (scope = 'بحث شامل') => {
        searchScope.value = scope;
        searchOpen.value = true;
    };

    const openSearchResult = (res) => {
        searchOpen.value = false;
        if (res.kind === 'news') {
            activeArticle.value = res.refObj;
        } else if (res.kind === 'focus') {
            selectedFocusTopic.value = res.refObj;
        } else if (res.kind === 'media') {
            activeLightboxItem.value = res.refObj;
        } else if (res.kind === 'department') {
            router.push({ name: 'department-detail', params: { id: res.refObj.id } });
        } else if (res.kind === 'album') {
            router.push({ name: 'album-detail', params: { id: res.refObj.id } });
        } else if (res.kind === 'magazine') {
            router.push({ name: 'magazine' });
        }
    };

    return {
        lang,
        fontScale,
        highContrast,
        isNavigating,
        activeInstitutionTab,
        toastMessage,
        isLoading,
        isLoaded,
        heroSlides,
        newsItems,
        focusTopics,
        mediaAssets,
        latestMagazine,
        featuredAlbums,
        featuredVideos,
        featuredDepartments,
        institutionalValues,
        institutionalDuties,
        spokespersonImage,
        selectedNewsCategory,
        newsCarouselIndex,
        mediaTabs,
        selectedMediaFilter,
        activeArticle,
        selectedFocusTopic,
        activeLightboxItem,
        searchOpen,
        searchScope,
        searchQuery,
        t,
        filteredNews,
        filteredMedia,
        searchResults,
        loadPortalData,
        showToast,
        setFontScale,
        toggleLanguage,
        scrollToSection,
        openInstitutionTab,
        jumpToNews,
        openArticle,
        openArticleById,
        openSearch,
        openSearchResult,
    };
});
