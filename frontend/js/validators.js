const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const NAME = /^[\p{L}\s-]+$/u;
const PHONE = /^\+?[0-9\s\-()]{7,20}$/;

const isEmpty = (value) => value === undefined || value === null || String(value).trim() === '';

export const rules = {
    required: (label) => (value) => (isEmpty(value) ? `Поле «${label}» обязательно для заполнения.` : null),
    accepted: (message) => (value) => (value === true || value === '1' || value === 'on' ? null : message),
    email: (label) => (value) => (isEmpty(value) || EMAIL.test(String(value).trim()) ? null : `Поле «${label}» должно быть корректным e-mail адресом.`),
    min: (label, n) => (value) => (isEmpty(value) || String(value).trim().length >= n ? null : `Поле «${label}» должно содержать не менее ${n} символов.`),
    max: (label, n) => (value) => (isEmpty(value) || String(value).trim().length <= n ? null : `Поле «${label}» не должно быть длиннее ${n} символов.`),
    name: () => (value) => (isEmpty(value) || NAME.test(String(value).trim()) ? null : 'Имя может содержать только буквы, пробелы и дефис.'),
    phone: () => (value) => (isEmpty(value) || PHONE.test(String(value).trim()) ? null : 'Введите телефон в формате +375 29 123-45-67.'),
    letterAndDigit: () => (value) => (isEmpty(value) || (/\p{L}/u.test(value) && /\d/.test(value)) ? null : 'Пароль должен содержать хотя бы одну букву и одну цифру.'),
    sameAs: (field, message) => (value, values) => (value === values[field] ? null : message),
    image: (maxKb) => (file) => {
        if (!file || !file.name) {
            return 'Выберите изображение.';
        }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            return 'Файл должен быть изображением JPG, PNG или WEBP.';
        }
        if (file.size > maxKb * 1024) {
            return `Размер файла не должен превышать ${Math.round(maxKb / 1024)} МБ.`;
        }
        return null;
    },
};

export function validate(values, schema) {
    const errors = {};

    for (const [field, fieldRules] of Object.entries(schema)) {
        for (const rule of fieldRules) {
            const error = rule(values[field], values);
            if (error) {
                errors[field] = error;
                break;
            }
        }
    }

    return errors;
}

export const schemas = {
    feedback: {
        name: [rules.required('Имя'), rules.min('Имя', 2), rules.max('Имя', 80), rules.name()],
        email: [rules.required('E-mail'), rules.email('E-mail')],
        phone: [rules.phone()],
        subject: [rules.required('Тема')],
        message: [rules.required('Сообщение'), rules.min('Сообщение', 10), rules.max('Сообщение', 2000)],
        agreement: [rules.accepted('Необходимо согласие на обработку персональных данных.')],
    },
    register: {
        name: [rules.required('Имя'), rules.min('Имя', 2), rules.max('Имя', 80)],
        email: [rules.required('E-mail'), rules.email('E-mail')],
        password: [rules.required('Пароль'), rules.min('Пароль', 8), rules.letterAndDigit()],
        password_confirmation: [rules.sameAs('password', 'Пароли не совпадают.')],
    },
    login: {
        email: [rules.required('E-mail'), rules.email('E-mail')],
        password: [rules.required('Пароль')],
    },
    photo: {
        category: [rules.required('Категория')],
        title: [rules.required('Название'), rules.min('Название', 3), rules.max('Название', 120)],
        description: [rules.max('Описание', 1000)],
        image: [rules.image(4096)],
    },
};
