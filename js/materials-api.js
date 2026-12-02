
// ==========================================
// ЗАГРУЗКА МАТЕРИАЛОВ ИЗ SQL
// ==========================================

let materialsRequest = null;

async function loadMaterialsFromSQL() {

    if (materialsRequest) {
        return materialsRequest;
    }

    materialsRequest = (async () => {

        const response = await fetch(
            'api/materials.php',
            {
                method: 'GET',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error(
                'Ошибка HTTP: ' + response.status
            );
        }

        const data = await response.json();

        if (!data.success || !Array.isArray(data.items)) {

            throw new Error(
                'Не удалось загрузить материалы.'
            );

        }

        const loadedMaterials = data.items.map(item => {

            const external =
                Number(item.is_external) === 1;

            const material = {

                id: item.id,
                cat: item.category,
                name: item.name

            };

            if (external) {

                const url = new URL(item.file_path);

                if (!['http:', 'https:'].includes(url.protocol)) {
                    throw new Error('Недопустимая ссылка.');
                }

                material.url = url.href;

            } else {

                const path = String(item.file_path);
                const decoded = decodeURIComponent(path);

                if (
                    !decoded.startsWith('materials/') ||
                    decoded.includes('..') ||
                    decoded.includes('\\')
                ) {
                    throw new Error('Недопустимый путь к файлу.');
                }

                material.path = 'download.php?id=' +
    encodeURIComponent(item.id);

            }

            return material;

        });

        // Обновляем существующий массив

        materialFiles.splice(
            0,
            materialFiles.length,
            ...loadedMaterials
        );

        console.log(
            'Материалы загружены из SQL:',
            materialFiles.length
        );

        return true;

    })();

    try {

        return await materialsRequest;

    } catch (error) {

        materialsRequest = null;

        throw error;

    }

}
