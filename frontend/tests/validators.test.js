import assert from 'node:assert/strict';
import { describe, it } from 'node:test';
import { rules, schemas, validate } from '../js/validators.js';

const validFeedback = {
    name: 'Иван Петров',
    email: 'ivan@example.com',
    phone: '+375 29 123-45-67',
    subject: 'Персональный тренер',
    message: 'Хочу прийти на пробную тренировку вечером.',
    agreement: true,
};

describe('форма заявки', () => {
    it('пропускает корректные данные', () => {
        assert.deepEqual(validate(validFeedback, schemas.feedback), {});
    });

    it('требует обязательные поля и согласие', () => {
        const errors = validate({}, schemas.feedback);
        assert.deepEqual(Object.keys(errors).sort(), ['agreement', 'email', 'message', 'name', 'subject']);
        assert.equal(errors.email, 'Поле «E-mail» обязательно для заполнения.');
    });

    it('проверяет формат имени, почты, телефона и длину сообщения', () => {
        const errors = validate({ ...validFeedback, name: 'R2-D2', email: 'bad', phone: 'abc', message: 'Коротко' }, schemas.feedback);
        assert.deepEqual(Object.keys(errors).sort(), ['email', 'message', 'name', 'phone']);
    });

    it('телефон необязателен', () => {
        assert.deepEqual(validate({ ...validFeedback, phone: '' }, schemas.feedback), {});
    });
});

describe('регистрация', () => {
    const valid = { name: 'Мария', email: 'maria@example.com', password: 'secret123', password_confirmation: 'secret123' };

    it('пропускает корректные данные', () => {
        assert.deepEqual(validate(valid, schemas.register), {});
    });

    it('требует буквы и цифры в пароле', () => {
        assert.match(validate({ ...valid, password: 'onlyletters', password_confirmation: 'onlyletters' }, schemas.register).password, /букву и одну цифру/);
    });

    it('проверяет совпадение паролей', () => {
        assert.equal(validate({ ...valid, password_confirmation: 'other123' }, schemas.register).password_confirmation, 'Пароли не совпадают.');
    });
});

describe('загрузка фото', () => {
    const image = rules.image(4096);

    it('принимает JPG до 4 МБ', () => {
        assert.equal(image({ name: 'a.jpg', type: 'image/jpeg', size: 1024 * 1024 }), null);
    });

    it('отклоняет другие типы и большие файлы', () => {
        assert.ok(image({ name: 'virus.exe', type: 'application/x-msdownload', size: 10 }));
        assert.ok(image({ name: 'big.png', type: 'image/png', size: 5 * 1024 * 1024 }));
        assert.ok(image(null));
    });
});
