import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const message = ref(null);
const type = ref('info');
const timeout = ref(null);

export const useFlashMessage = () => {
    const page = usePage();

    const showFlash = (msg, msgType = 'info', duration = 5000) => {
        if (timeout.value) {
            clearTimeout(timeout.value);
        }

        message.value = msg;
        type.value = msgType;

        timeout.value = setTimeout(() => {
            message.value = null;
            type.value = 'info';
        }, duration);
    };

    const hideFlash = () => {
        if (timeout.value) {
            clearTimeout(timeout.value);
        }
        message.value = null;
        type.value = 'info';
    };

    watch(
        () => page.props.flash,
        (flash) => {
            if (!flash) return;

            const types = ['success', 'error', 'warning', 'info'];

            for (const msgType of types) {
                const msg = flash[msgType];
                if (msg && typeof msg === 'string') {
                    setTimeout(() => {
                        showFlash(msg, msgType);
                    }, 0);
                    break;
                }
            }
        },
        { immediate: true, deep: true }
    );

    return {
        message,
        type,
        showFlash,
        hideFlash
    };
};
