
document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById(
        'feedbackSqlForm'
    );

    if (!form) return;

    const field = document.getElementById('fbText');

    const result = document.getElementById('fbResult');

    const token = document.getElementById('feedbackCsrf');

    const button = form.querySelector(
        'button[type="submit"]'
    );

    form.addEventListener('submit', async e => {

        e.preventDefault();

        const message = field.value.trim();

        field.classList.remove('is-invalid');

        result.textContent = '';

        // Проверка сообщения

        if (
            message.length < 10 ||
            message.length > 2000
        ) {

            field.classList.add('is-invalid');

            document.getElementById(
                'fbTextErr'
            ).textContent =
                'Введите от 10 до 2000 символов.';

            return;

        }

        button.disabled = true;

        button.textContent = 'Отправляем...';

        try {

            const response = await fetch(
                'api/feedback.php',
                {
                    method: 'POST',

                    credentials: 'same-origin',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify({
                        message: message,
                        csrf_token: token.value
                    })
                }
            );

            if (response.status === 401) {

                window.location.href = 'login.php';

                return;

            }

            const data = await response.json();

            if (!response.ok || !data.success) {

                throw new Error(
                    data.message || 'Ошибка отправки.'
                );

            }

            result.className =
                'alert alert-success mt-3';

            result.textContent = data.message;

            field.value = '';

        } catch (error) {

            result.className =
                'alert alert-danger mt-3';

            result.textContent =
                error.message || 'Ошибка соединения.';

            console.error(error);

        } finally {

            button.disabled = false;

            button.textContent = 'Отправить сообщение';

        }

    });

});
