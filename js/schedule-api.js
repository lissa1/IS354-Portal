
// ==========================================
// ЗАГРУЗКА РАСПИСАНИЯ ИЗ SQL
// ==========================================

let scheduleRequest = null;

async function loadScheduleFromSQL() {

    if (scheduleRequest) {
        return scheduleRequest;
    }

    scheduleRequest = (async () => {

        const response = await fetch(
            'api/schedule.php',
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
                'Не удалось получить расписание.'
            );
        }

        const loadedSchedule = {};

        days.forEach(day => {
            loadedSchedule[day] = [];
        });

        const loadedMap = {};

        data.items.forEach(item => {

            const day = days[
                Number(item.day_of_week) - 1
            ];

            if (!day) return;

            const subjectKey =
                item.lesson_type + ' ' + item.subject;

            loadedMap[subjectKey] = item.subject;

            loadedSchedule[day].push({

                time: item.start_time,
                end: item.end_time,
                w: item.week_type,
                s: subjectKey,
                teacher: item.teacher || '',
                room: item.room || ''

            });

        });

        // Обновляем существующие данные

        days.forEach(day => {

            scheduleData[day] =
                loadedSchedule[day];

        });

        Object.keys(disciplineMap).forEach(key => {
            delete disciplineMap[key];
        });

        Object.assign(
            disciplineMap,
            loadedMap
        );

        // Добавляем новые дисциплины,
        // сохраняя существующие

        const names = [
            ...new Set([
                ...disciplines,
                ...Object.values(loadedMap)
            ])
        ];

        disciplines.splice(
            0,
            disciplines.length,
            ...names
        );

        console.log(
            'Расписание загружено из SQL:',
            data.items.length
        );

        return true;

    })();

    try {

        return await scheduleRequest;

    } catch (error) {

        scheduleRequest = null;

        throw error;

    }

}
