<template>
    <Teleport to="body">
        <div v-if="show" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="close">
            <div class="bg-white rounded-xl p-6 max-w-md w-full mx-4">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-hotel text-indigo-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Общежитие</h3>
                        <p class="text-sm text-gray-500">{{ participantName }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <Checkbox v-model="form.needs_hotel" label="Нужно общежитие" />

                    <div v-if="form.needs_hotel">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время заезда</label>
                            <input type="datetime-local" v-model="form.check_in"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Дата и время отъезда</label>
                            <input type="datetime-local" v-model="form.check_out"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 justify-end mt-6">
                    <SecondaryButton @click="close">Отмена</SecondaryButton>
                    <PrimaryButton @click="save" :disabled="processing">
                        {{ processing ? 'Сохранение...' : 'Сохранить' }}
                    </PrimaryButton>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, watch } from 'vue';
import Checkbox from '../inputs/CheckboxInput.vue';
import PrimaryButton from '../buttons/PrimaryButton.vue';
import SecondaryButton from '../buttons/SecondaryButton.vue';

const props = defineProps({
    show: Boolean,
    participantName: String,
    initialData: {
        type: Object,
        default: () => ({ needs_hotel: false, check_in: '', check_out: '' })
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
    emit('save', form.value);
};
</script>
