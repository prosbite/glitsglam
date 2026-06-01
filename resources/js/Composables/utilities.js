export function formatDate(value, options = {}) {
    if (value === null || value === undefined || value === '') {
        return '—';
    }

    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return new Intl.DateTimeFormat('en-PH', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        ...options,
    }).format(date);
}

export function formatCurrency(value) {
    if (value === null || value === undefined || value === '') {
        return '₱0.00';
    }

    const number = Number(value);
    if (Number.isNaN(number)) {
        return String(value);
    }

    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        currencyDisplay: 'symbol',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(number);
}

export function formatCustomerName(customer = {}) {
    const firstName = customer.first_name || customer.firstName || '';
    const lastName = customer.last_name || customer.lastName || '';
    const fullName = [firstName.trim(), lastName.trim()].filter(Boolean).join(' ');
    return fullName || '—';
}
