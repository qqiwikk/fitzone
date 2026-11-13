export const STATUS_FILTERS = [
    ['', 'Все'],
    ['new', 'Новые'],
    ['processed', 'Обработанные'],
];

export function statusLabel(isProcessed) {
    return isProcessed ? 'Обработана' : 'Новая';
}

export function toggleLabel(isProcessed) {
    return isProcessed ? 'Вернуть в новые' : 'Обработана';
}

export function feedbackQuery({ status = '', page = 1 } = {}) {
    const params = new URLSearchParams({ page: String(page) });

    if (STATUS_FILTERS.some(([key]) => key && key === status)) {
        params.set('status', status);
    }

    return `/admin/feedback?${params}`;
}

export function statsCards(stats) {
    return [
        [stats.feedback_new, 'Новые заявки'],
        [stats.feedback, 'Всего заявок'],
        [stats.photos, 'Фото в галерее'],
        [stats.users, 'Пользователи'],
    ];
}
