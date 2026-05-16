import { useVuelidate } from '@vuelidate/core';
import { helpers, required, email, minLength, maxLength } from '@vuelidate/validators';

// Custom error messages in Indonesian
export const messageHelpers = {
    required: helpers.withMessage('Field ini wajib diisi', required),
    email: helpers.withMessage('Format email tidak valid', email),
    minLength: (min) => helpers.withMessage(`Minimal ${min} karakter`, minLength(min)),
    maxLength: (max) => helpers.withMessage(`Maksimal ${max} karakter`, maxLength(max)),
};

export function useValidation(rules, state) {
    const v$ = useVuelidate(rules, state);

    const getErrorMessage = (field) => {
        if (!v$.value[field]) return '';
        const errors = v$.value[field].$errors;
        return errors.length > 0 ? errors[0].$message : '';
    };

    const isInvalid = (field) => {
        if (!v$.value[field]) return false;
        return v$.value[field].$error;
    };

    const validate = async () => {
        const result = await v$.value.$validate();
        return result;
    };

    return {
        v$,
        getErrorMessage,
        isInvalid,
        validate
    };
}
