import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { pageNumbers } from '../js/pagination.js';

describe('номера страниц пагинации', () => {
    it('показывает все страницы, если их мало', () => {
        assert.deepEqual(pageNumbers(2, 3), [1, 2, 3]);
    });

    it('сокращает длинный список многоточием', () => {
        assert.deepEqual(pageNumbers(5, 10), [1, '…', 4, 5, 6, '…', 10]);
    });

    it('не выходит за границы на первой и последней странице', () => {
        assert.deepEqual(pageNumbers(1, 10), [1, 2, '…', 10]);
        assert.deepEqual(pageNumbers(10, 10), [1, '…', 9, 10]);
    });
});
