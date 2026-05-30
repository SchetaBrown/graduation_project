<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
            <div class="bg-white rounded-xl max-w-md w-full mx-4 shadow-2xl">
                <div class="p-5 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-hotel text-indigo-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Общежитие</h3>
                            <p class="text-sm text-gray-500">{{ participantName }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700">Нужно общежитие</label>
                        <button @click="form.needs_hotel = !form.needs_hotel" :class="[
                            'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                            form.needs_hotel ? 'bg-indigo-600' : 'bg-gray-300'
                        ]">
                            <span :class="[
                                'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                                form.needs_hotel ? 'translate-x-6' : 'translate-x-1'
                            ]" />
                        </button>
                    </div>

                    <div v-if="form.needs_hotel">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Количество участников</label>
                            <input type="number" v-model="form.participants_count" min="1" max="100"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition" />
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата заезда</label>
                            <input type="datetime-local" v-model="form.check_in"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition" />
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата отъезда</label>
                            <input type="datetime-local" v-model="form.check_out"
                                class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition" />
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 flex gap-3 justify-end">
                    <button @click="close"
                        class="px-4 py-2 text-sm border border-gray-200 rounded-lg hover:bg-gray-50 transition font-medium">
                        Отмена
                    </button>
                    <button @click="save" :disabled="processing"
                        class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium shadow-md disabled:opacity-50">
                        {{ processing ? 'Сохранение...' : 'Сохранить' }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    show: Boolean,
    participantName: String,
    initialData: {
        type: Object,
        default: () => ({
            needs_hotel: false,
            check_in: '',
            check_out: '',
            participants_count: 1
        })
    },
    processing: Boolean
});

const emit = defineEmits(['close', 'save']);

const form = ref({ ...props.initialData });

watch(() => props.show, (newVal) => {
    if (newVal) {
        form.value = { ...props.initialData };
    }
});

const close = () => {
    emit('close');
};

const save = () => {
    if (form.value.needs_hotel && (!form.value.check_in || !form.value.check_out)) {
        alert('Укажите дату и время заезда и отъезда');
        return;
    }
    if (form.value.needs_hotel && (!form.value.participants_count || form.value.participants_count < 1)) {
        alert('Укажите количество участников');
        return;
    }
    emit('save', form.value);
};
</script>
