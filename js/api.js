
// ==========================================
// ВЗАИМОДЕЙСТВИЕ С PHP API
// ==========================================

let deadlineCsrfToken = '';

async function requestDeadlines(data = null) {

    const options = {
        method: data === null ? 'GET' : 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        headers: {
            'Accept': 'application/json'
        }
    };

    if (data !== null) {

        options.headers['Content-Type'] =
            'application/json';

        options.body = JSON.stringify({
            ...data,
            csrf_token: deadlineCsrfToken
        });

    }

    const response = await fetch(
        'api/deadlines.php',
        options
    );

    if (response.status === 401) {

        const error = new Error(
            'Необходимо войти в аккаунт.'
        );

        error.status = 401;

        throw error;

    }

    const result = await response.json();

    if (!response.ok || !result.success) {

        throw new Error(
            result.message || 'Ошибка сервера.'
        );

    }

    if (result.csrf_token) {

        deadlineCsrfToken = result.csrf_token;

    }

    return result;
}

async function loadServerDeadlines() {

    const result = await requestDeadlines();

    return result.items;

}

async function changeServerDeadline(action, data = {}) {

    if (!deadlineCsrfToken) {
        await loadServerDeadlines();
    }

    return requestDeadlines({
        ...data,
        action
    });

}
