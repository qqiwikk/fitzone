import { test } from 'node:test';
import assert from 'node:assert/strict';
import { feedbackQuery, statsCards, statusLabel, toggleLabel } from '../js/admin.js';

test('статус заявки подписывается по-русски', () => {
    assert.equal(statusLabel(false), 'Новая');
    assert.equal(statusLabel(true), 'Обработана');
});

test('кнопка переключает статус в обратную сторону', () => {
    assert.equal(toggleLabel(false), 'Обработана');
    assert.equal(toggleLabel(true), 'Вернуть в новые');
});

test('запрос заявок без фильтра содержит только страницу', () => {
    assert.equal(feedbackQuery(), '/admin/feedback?page=1');
    assert.equal(feedbackQuery({ page: 3 }), '/admin/feedback?page=3');
});

test('запрос заявок с фильтром по статусу', () => {
    assert.equal(feedbackQuery({ status: 'new', page: 2 }), '/admin/feedback?page=2&status=new');
    assert.equal(feedbackQuery({ status: 'processed' }), '/admin/feedback?page=1&status=processed');
});

test('неизвестный статус не попадает в запрос', () => {
    assert.equal(feedbackQuery({ status: 'hack' }), '/admin/feedback?page=1');
});

test('карточки статистики идут в нужном порядке', () => {
    const cards = statsCards({ users: 5, photos: 12, feedback: 7, feedback_new: 3 });

    assert.deepEqual(cards.map(([value]) => value), [3, 7, 12, 5]);
    assert.equal(cards[0][1], 'Новые заявки');
});
