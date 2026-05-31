import { ref, watch, onUnmounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

export function useFlashMessage() {
    const page = usePage();
    const message = ref(null);
    const type = ref('info');
    let timeoutId = null;

    const clearFlash = () => {
        if (timeoutId) {
            clearTimeout(timeoutId);
            timeoutId = null;
        }
        message.value = null;
        type.value = 'info';
    };

    const hideFlash = () => {
        clearFlash();
        // POST-запрос убран — роута flash.clear нет
    };

    // Следим за flash в пропсах
    watch(() => page.props.flash, (flash) => {
        if (!flash) return;

        const msg = flash.message || flash.success || flash.error || flash.warning || flash.info;
        const msgType = flash.type ||
            (flash.success ? 'success' :
                flash.error ? 'error' :
                    flash.warning ? 'warning' : 'info');

        if (msg) {
            message.value = msg;
            type.value = msgType;

            if (timeoutId) clearTimeout(timeoutId);
            timeoutId = setTimeout(() => hideFlash(), 5000);
        }
    }, { immediate: true, deep: true });

    router.on('start', () => {
        clearFlash();
    });

    onUnmounted(() => {
        if (timeoutId) clearTimeout(timeoutId);
    });

    return {
        message,
        type,
        hideFlash,
        clearFlash
    };
}
