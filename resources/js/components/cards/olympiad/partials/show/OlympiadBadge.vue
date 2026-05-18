<script setup>
defineProps({
    status: {
        type: String,
        required: true
    },
    directionName: {
        type: String,
        default: null
    }
});

const getStatusText = (status) => {
    const statusMap = {
        'register_open': 'Регистрация открыта',
        'register_closed': 'Регистрация закрыта',
        'completed': 'Завершена',
        'will_be_available': 'Скоро'
    };
    return statusMap[status] || status;
};

const getStatusClass = (status) => {
    const classMap = {
        'register_open': 'bg-green-100 text-green-700 border-green-200',
        'register_closed': 'bg-red-100 text-red-700 border-red-200',
        'completed': 'bg-gray-100 text-gray-700 border-gray-200',
        'will_be_available': 'bg-yellow-100 text-yellow-700 border-yellow-200'
    };
    return classMap[status] || 'bg-gray-100 text-gray-700 border-gray-200';
};
</script>

<template>
    <div class="flex items-center gap-3 mb-4 flex-wrap">
        <span :class="[getStatusClass(status), 'px-3 py-1 rounded-full text-sm font-medium border']">
            {{ getStatusText(status) }}
        </span>
        <span v-if="directionName" class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm border border-indigo-200">
            <i class="fas fa-folder-open mr-1"></i>
            {{ directionName }}
        </span>
    </div>
</template>
