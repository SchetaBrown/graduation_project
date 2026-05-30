<template>
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-hotel text-indigo-500"></i>
                Общежитие
            </h2>
            <label class="flex items-center gap-2 cursor-pointer">
                <span class="text-sm text-gray-600">Нужно общежитие</span>
                <button @click="toggleNeedsHotel" :disabled="processing" :class="[
                    'relative inline-flex h-5 w-10 items-center rounded-full transition-colors',
                    localNeedsHotel ? 'bg-indigo-600' : 'bg-gray-300',
                    processing ? 'opacity-50 cursor-not-allowed' : ''
                ]">
                    <span :class="[
                        'inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform',
                        localNeedsHotel ? 'translate-x-5.5' : 'translate-x-0.5'
                    ]" />
                </button>
            </label>
        </div>

        <!-- Отображение текущей информации -->
        <div v-if="hasHotelInfo && !isEditing" class="mb-4 p-3 bg-green-50 rounded-lg">
            <div class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                <div class="flex-1">
                    <p class="text-sm font-medium text-green-800 mb-2">Общежитие требуется</p>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-users text-green-600 w-4"></i>
                            <span class="text-gray-600">Участников:</span>
                            <span class="font-medium text-gray-800">{{ localParticipantCount || 1 }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-check text-green-600 w-4"></i>
                            <span class="text-gray-600">Заезд:</span>
                            <span class="font-medium text-gray-800">{{ formatDateTime(localCheckIn) || '—' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-times text-green-600 w-4"></i>
                            <span class="text-gray-600">Отъезд:</span>
                            <span class="font-medium text-gray-800">{{ formatDateTime(localCheckOut) || '—' }}</span>
                        </div>
                    </div>
                    <button @click="startEdit"
                        class="mt-3 text-sm text-green-700 hover:text-green-800 font-medium flex items-center gap-1">
                        <i class="fas fa-edit"></i> Редактировать
                    </button>
                </div>
            </div>
        </div>

        <div v-if="hasHotelInfo && !localNeedsHotel && !isEditing"
            class="mb-4 p-3 bg-blue-50 rounded-lg text-sm text-blue-700">
            <i class="fas fa-info-circle mr-2"></i>
            Общежитие не требуется. Чтобы изменить, включите переключатель выше.
        </div>

        <!-- Форма редактирования -->
        <div v-if="isEditing && localNeedsHotel" class="flex flex-wrap items-end gap-4">
            <div class="w-32">
                <label class="block text-xs font-medium text-gray-500 mb-1">Кол-во участников</label>
                <input type="number" v-model="localParticipantCount" min="1" max="100"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
            </div>
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Дата заезда</label>
                <input type="datetime-local" v-model="localCheckIn"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
            </div>
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Дата отъезда</label>
                <input type="datetime-local" v-model="localCheckOut"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
            </div>
            <div class="flex gap-2">
                <button @click="cancelEdit"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                    Отмена
                </button>
                <button @click="saveChanges" :disabled="processing"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-medium disabled:opacity-50">
                    {{ processing ? 'Сохранение...' : 'Сохранить' }}
                </button>
            </div>
        </div>

        <div v-else-if="!isEditing && !hasHotelInfo && !localNeedsHotel" class="text-sm text-gray-400 italic">
            Заполните данные об общежитии при необходимости
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    hotelForm: {
        type: Object,
        required: true
    },
    processing: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['save', 'toggle-needs-hotel']);

const isEditing = ref(false);
const localNeedsHotel = ref(props.hotelForm.needs_hotel || false);
const localParticipantCount = ref(props.hotelForm.participant_count || 1);
const localCheckIn = ref(props.hotelForm.check_in || '');
const localCheckOut = ref(props.hotelForm.check_out || '');

// Следим за изменением пропсов из родителя
watch(() => props.hotelForm, (newVal) => {
    if (!isEditing.value) {
        localNeedsHotel.value = newVal.needs_hotel || false;
        localParticipantCount.value = newVal.participant_count || 1;
        localCheckIn.value = newVal.check_in || '';
        localCheckOut.value = newVal.check_out || '';
    }
}, { deep: true });

const hasHotelInfo = computed(() => {
    return localNeedsHotel.value ||
        localCheckIn.value ||
        localCheckOut.value ||
        (localParticipantCount.value && localParticipantCount.value > 1);
});

const formatDateTime = (date) => {
    if (!date) return null;
    return new Date(date).toLocaleString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const toggleNeedsHotel = () => {
    const newValue = !localNeedsHotel.value;
    localNeedsHotel.value = newValue;
    // Если выключили общежитие, сразу отправляем
    if (!newValue) {
        const formData = {
            needs_hotel: false,
            participant_count: 1,
            check_in: '',
            check_out: ''
        };
        emit('save', formData);
    }
};

const startEdit = () => {
    isEditing.value = true;
};

const cancelEdit = () => {
    localNeedsHotel.value = props.hotelForm.needs_hotel || false;
    localParticipantCount.value = props.hotelForm.participant_count || 1;
    localCheckIn.value = props.hotelForm.check_in || '';
    localCheckOut.value = props.hotelForm.check_out || '';
    isEditing.value = false;
};

const saveChanges = () => {
    const formData = {
        needs_hotel: localNeedsHotel.value,
        participant_count: localParticipantCount.value,
        check_in: localCheckIn.value,
        check_out: localCheckOut.value
    };
    emit('save', formData);
    isEditing.value = false;
};
</script>
