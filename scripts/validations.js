/**
 * Form field restriction logic
 */

function onlyNumbers(e) {
    const charCode = (e.which) ? e.which : e.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

function onlyNumbersAndDecimal(e) {
    const charCode = (e.which) ? e.which : e.keyCode;
    // Allow numbers and one decimal point
    if (charCode === 46) {
        if (e.target.value.indexOf('.') !== -1) {
            return false;
        }
        return true;
    }
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}

function onlyLetters(e) {
    const key = e.key;
    const regex = /^[a-zA-Z\sñÑáéíóúÁÉÍÓÚ]+$/;
    if (!regex.test(key)) {
        return false;
    }
    return true;
}

// Initial setup for all forms
document.addEventListener('DOMContentLoaded', function() {
    // We can add global listeners here if we use common classes
    const numericInputs = document.querySelectorAll('.numeric-input');
    numericInputs.forEach(input => {
        input.addEventListener('keypress', onlyNumbersAndDecimal);
    });

    const letterInputs = document.querySelectorAll('.letter-input');
    letterInputs.forEach(input => {
        input.addEventListener('keypress', onlyLetters);
    });

    const dniInputs = document.querySelectorAll('.dni-input');
    dniInputs.forEach(input => {
        input.addEventListener('keypress', onlyNumbers);
    });

    const telInputs = document.querySelectorAll('.tel-input');
    telInputs.forEach(input => {
        input.addEventListener('keypress', onlyNumbers);
    });
});
