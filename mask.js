// Маски ввода для полей с атрибутом data-mask

function onlyDigits(value) {
    return value.replace(/\D/g, '');
}

// Паспорт: 1234 567890
function maskPassport(value) {
    var d = onlyDigits(value).substring(0, 10);
    if (d.length > 4) {
        return d.substring(0, 4) + ' ' + d.substring(4);
    }
    return d;
}

// Телефон: +7 (999) 123-45-67
function maskPhone(value) {
    var d = onlyDigits(value);
    if (d.charAt(0) === '7' || d.charAt(0) === '8') {
        d = d.substring(1);
    }
    d = d.substring(0, 10);
    if (d.length === 0) {
        return '';
    }
    var result = '+7 (' + d.substring(0, 3);
    if (d.length >= 3) {
        result += ')';
    }
    if (d.length > 3) {
        result += ' ' + d.substring(3, 6);
    }
    if (d.length > 6) {
        result += '-' + d.substring(6, 8);
    }
    if (d.length > 8) {
        result += '-' + d.substring(8, 10);
    }
    return result;
}

var masks = {
    passport: maskPassport,
    phone: maskPhone
};

document.querySelectorAll('input[data-mask]').forEach(function (input) {
    var mask = masks[input.dataset.mask];
    input.value = mask(input.value);
    input.addEventListener('input', function () {
        input.value = mask(input.value);
    });
});
