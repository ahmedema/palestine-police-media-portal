import apiClient from '@/bootstrap';

export const portalApi = {
    async fetchPortalBootstrap() {
        const { data } = await apiClient.get('/portal');
        return data.data;
    },

    async searchPortal(query, scope = 'بحث شامل') {
        const { data } = await apiClient.get('/search', {
            params: { q: query, scope },
        });
        return data.data;
    },

    async fetchNews({ category = null, province = null, q = '', page = 1, perPage = 12 } = {}) {
        const params = { page, per_page: perPage };
        if (category && category !== 'الكل') params.category = category;
        if (province && province !== 'الكل') params.province = province;
        if (q && q.trim()) params.q = q.trim();

        const { data } = await apiClient.get('/news', { params });
        return data;
    },

    async fetchNewsArticle(id) {
        const { data } = await apiClient.get(`/news/${id}`);
        return data;
    },

    async fetchDepartments(q = '') {
        const params = q && q.trim() ? { q: q.trim() } : {};
        const { data } = await apiClient.get('/departments', { params });
        return data.data;
    },

    async fetchDepartment(id) {
        const { data } = await apiClient.get(`/departments/${id}`);
        return data.data;
    },

    async fetchAlbums(q = '') {
        const params = q && q.trim() ? { q: q.trim() } : {};
        const { data } = await apiClient.get('/albums', { params });
        return data.data;
    },

    async fetchAlbum(id) {
        const { data } = await apiClient.get(`/albums/${id}`);
        return data.data;
    },

    async fetchVideos(limit = 12) {
        const { data } = await apiClient.get('/videos', { params: { limit } });
        return data.data;
    },

    async fetchMagazines(q = '') {
        const params = q && q.trim() ? { q: q.trim() } : {};
        const { data } = await apiClient.get('/magazines', { params });
        return data.data;
    },

    async fetchMediaAssets(type = null) {
        const { data } = await apiClient.get('/media-assets', {
            params: type && type !== 'الكل' ? { type } : {},
        });
        return data.data;
    },

    async submitPressInquiry(payload) {
        const { data } = await apiClient.post('/press-inquiries', {
            name: payload.name,
            organization: payload.organization,
            email: payload.email,
            request_type: payload.requestType,
            message: payload.message,
        });
        return data.data;
    },
};
