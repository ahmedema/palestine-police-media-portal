import { usePortalStore } from '@/stores/portalStore';

export function useClipboard() {
    const store = usePortalStore();

    const fallbackCopy = (text, successMsg) => {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
        } catch {
            // ignore fallback failure
        }
        document.body.removeChild(ta);
        store.showToast(successMsg);
    };

    const copyText = (text, successMsg) => {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard
                .writeText(text)
                .then(() => store.showToast(successMsg))
                .catch(() => fallbackCopy(text, successMsg));
        } else {
            fallbackCopy(text, successMsg);
        }
    };

    return { copyText };
}
