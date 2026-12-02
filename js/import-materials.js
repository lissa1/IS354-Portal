
document.addEventListener('DOMContentLoaded', () => {

    const button = document.createElement('button');

    button.className = 'btn btn-primary m-3';

    button.textContent = 'Скачать SQL каталога';

    document.querySelector('main').prepend(button);

    button.addEventListener('click', () => {

        // Безопасное преобразование строк для SQL

        function sqlString(value) {

            const bytes = new TextEncoder()
                .encode(String(value ?? ''));

            const hex = Array.from(bytes)
                .map(b => b.toString(16).padStart(2, '0'))
                .join('');

            return `CONVERT(X'${hex}' USING utf8mb4) COLLATE utf8mb4_unicode_ci`;

        }

        const queries = materialFiles.map(item => {

            const subject = item.cat === 'Английский язык'
                ? 'Иностранный язык'
                : item.cat;

            const path = item.url || item.path;

            if (!path) {
                throw new Error(
                    'Не указан путь: ' + item.name
                );
            }

            const type = item.url
                ? 'LINK'
                : fileExt(item.name);

            return `
INSERT INTO materials
(subject_id, name, file_path, file_type, is_external)
VALUES (
    (SELECT id FROM subjects
     WHERE name = ${sqlString(subject)}),
    ${sqlString(item.name)},
    ${sqlString(path)},
    ${sqlString(type)},
    ${item.url ? 1 : 0}
);`;

        });

        const sql = [
            'USE student_portal;',
            'START TRANSACTION;',
            ...queries,
            'COMMIT;'
        ].join('\n');

        const blob = new Blob(
            [sql],
            { type: 'text/plain;charset=utf-8' }
        );

        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');

        link.href = url;

        link.download = 'materials-import.sql';

        link.click();

        setTimeout(() => {
            URL.revokeObjectURL(url);
        }, 1000);

    });

});
