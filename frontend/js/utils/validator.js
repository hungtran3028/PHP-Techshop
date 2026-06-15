// Validation functions

const Validator = {
    // Kiểm tra email hợp lệ
    email: (email) => {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    // Kiểm tra số điện thoại Việt Nam
    phone: (phone) => {
        const re = /^(0|\+84)[0-9]{9}$/;
        return re.test(phone.replace(/\s/g, ''));
    },

    // Kiểm tra mật khẩu (ít nhất 6 ký tự)
    password: (password) => {
        return password && password.length >= 6;
    },

    // Kiểm tra text không rỗng
    required: (value) => {
        return value && value.trim().length > 0;
    },

    // Kiểm tra độ dài text
    minLength: (value, min) => {
        return value && value.length >= min;
    },

    maxLength: (value, max) => {
        return !value || value.length <= max;
    },

    // Kiểm tra số dương
    positiveNumber: (value) => {
        const num = parseFloat(value);
        return !isNaN(num) && num > 0;
    },

    // Validate form
    validateForm: (data, rules) => {
        const errors = {};

        for (const [field, validations] of Object.entries(rules)) {
            const value = data[field];

            for (const validation of validations) {
                if (validation.type === 'required' && !Validator.required(value)) {
                    errors[field] = validation.message || `${field} là bắt buộc`;
                    break;
                }
                if (validation.type === 'email' && value && !Validator.email(value)) {
                    errors[field] = validation.message || 'Email không hợp lệ';
                    break;
                }
                if (validation.type === 'phone' && value && !Validator.phone(value)) {
                    errors[field] = validation.message || 'Số điện thoại không hợp lệ';
                    break;
                }
                if (validation.type === 'password' && value && !Validator.password(value)) {
                    errors[field] = validation.message || 'Mật khẩu phải có ít nhất 6 ký tự';
                    break;
                }
                if (validation.type === 'minLength' && value && !Validator.minLength(value, validation.value)) {
                    errors[field] = validation.message || `Tối thiểu ${validation.value} ký tự`;
                    break;
                }
                if (validation.type === 'positiveNumber' && !Validator.positiveNumber(value)) {
                    errors[field] = validation.message || 'Phải là số dương';
                    break;
                }
            }
        }

        return {
            isValid: Object.keys(errors).length === 0,
            errors
        };
    }
};
