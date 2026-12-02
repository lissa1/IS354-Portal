
const scheduleData = {
    'Понедельник': [],
    'Вторник': [],
    'Среда': [],
    'Четверг': [],
    'Пятница': [],
    'Суббота': [],
    'Воскресенье': []
};

const disciplineMap = {};

const disciplines = [];

const materialFiles = [];

const days = [
    'Понедельник',
    'Вторник',
    'Среда',
    'Четверг',
    'Пятница',
    'Суббота',
    'Воскресенье'
];


const shortDays = [
    'Пн',
    'Вт',
    'Ср',
    'Чт',
    'Пт',
    'Сб',
    'Вс'
];
let currentWeek='Нечётная',currentDay='Все',currentSubject='Все',currentType='Все',currentCategory='Все';
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));

function setupNav(){
  const nav=$('mainNav');
  document.querySelectorAll('[data-page-link]').forEach(link=>link.addEventListener('click',()=>{if(nav&&window.innerWidth<992){bootstrap.Collapse.getOrCreateInstance(nav).hide();}}));
}
function rows(){
  const out=[];
  for(const d of days){
    if(currentDay!=='Все'&&currentDay!==d)continue;
    for(const x of scheduleData[d]){
      if(currentWeek==='Нечётная'&&x.w==='even')continue;
      if(currentWeek==='Чётная'&&x.w==='odd')continue;
      const subject=disciplineMap[x.s]||x.s;
      const type=(x.s.match(/^(пр|лек|лаб)/)||['',''])[1];
      if(currentSubject!=='Все'&&subject!==currentSubject)continue;
      if(currentType!=='Все'&&type!==currentType)continue;
      out.push({...x,day:d,subject,type});
    }
  }
  return out;
}

function renderSchedule() {

    const subjectSelect = $('scheduleSubject');

    if (!subjectSelect) return;

    subjectSelect.innerHTML =
        '<option value="Все">Все дисциплины</option>' +
        disciplines.map(x =>
            `<option value="${esc(x)}">${esc(x)}</option>`
        ).join('');

    subjectSelect.value = currentSubject;

    $('scheduleType').value = currentType;

    // Кнопки дней недели
    $('dayTabs').innerHTML = ['Все', ...days].map(d => `
        <button type="button"
            class="btn ${d === currentDay
                ? 'btn-primary'
                : 'btn-outline-secondary'} day-btn"
            data-day="${esc(d)}"
            aria-pressed="${d === currentDay}">
            ${d === 'Все' ? 'Вся неделя' : esc(d)}
        </button>
    `).join('');

    const data = rows();

    const lessonTypes = {
        'лек': {
            name: 'Лекция',
            style: 'lecture'
        },
        'пр': {
            name: 'Практика',
            style: 'practice'
        },
        'лаб': {
            name: 'Лабораторная',
            style: 'laboratory'
        }
    };

    // Формируем расписание
    $('scheduleBox').innerHTML = data.length
        ? days.map(day => {

            const lessons = data.filter(x => x.day === day);

            if (!lessons.length) return '';

            return `
                <section class="schedule-day">

                    <div class="schedule-day-header">
                        <h2>${esc(day)}</h2>
                        <span>Занятий: ${lessons.length}</span>
                    </div>

                    ${lessons.map(x => {

                        const type = lessonTypes[x.type] || {
                            name: 'Занятие',
                            style: 'practice'
                        };

                        return `
                            <article class="lesson-card lesson-${type.style}">

                                <div class="lesson-layout">

                                    <div class="lesson-clock">
                                        <strong>${esc(x.time)}</strong>
                                        <span>${esc(x.end)}</span>
                                    </div>

                                    <div class="lesson-content">

                                        <div class="lesson-labels">
                                            <span class="lesson-type">
                                                ${type.name}
                                            </span>

                                            <span class="week-badge">
                                                ${x.w === 'both'
                                                    ? 'Обе недели'
                                                    : x.w === 'odd'
                                                    ? 'Нечётная'
                                                    : 'Чётная'}
                                            </span>
                                        </div>

                                        <h3 class="lesson-subject">
                                            ${esc(x.subject)}
                                        </h3>

                                        <div class="lesson-meta">
                                            ${esc(x.teacher ||
                                                'Преподаватель не указан')}
                                        </div>

                                    </div>

                                    <div class="lesson-room">
                                        <span>Аудитория</span>
                                        <strong>
                                            ${esc(x.room || '—')}
                                        </strong>
                                    </div>

                                </div>

                            </article>
                        `;
                    }).join('')}

                </section>
            `;

        }).join('')

        : `
            <div class="dashboard-empty">
                <span class="dashboard-empty-icon">📅</span>
                По выбранным фильтрам занятий нет
            </div>
        `;

    $('scheduleNotice').innerHTML = `
        <div class="schedule-summary">
            Показано занятий: <strong>${data.length}</strong>
        </div>
    `;
}
function initSchedule(){
  if(!$('scheduleBox'))return;
  document.querySelectorAll('[data-week]').forEach(b=>b.addEventListener('click',()=>{currentWeek=b.dataset.week;document.querySelectorAll('[data-week]').forEach(x=>{const active=x.dataset.week===currentWeek;x.classList.toggle('btn-primary',active);x.classList.toggle('btn-outline-primary',!active)});renderSchedule();}));
  $('scheduleSubject').addEventListener('change',e=>{currentSubject=e.target.value;renderSchedule();});
  $('scheduleType').addEventListener('change',e=>{currentType=e.target.value;renderSchedule();});
  document.addEventListener('click',e=>{const b=e.target.closest('[data-day]');if(b){currentDay=b.dataset.day;renderSchedule();}});
  const params=new URLSearchParams(location.search);if(params.get('subject'))currentSubject=params.get('subject');renderSchedule();
}
function renderSubjects(){
  if(!$('subjectCards'))return;
  $('subjectCountLabel').textContent=`${disciplines.length} дисциплин`;
  $('subjectCards').innerHTML=disciplines.map((name,i)=>{
    const list=Object.entries(scheduleData).flatMap(([day,arr])=>arr.map(x=>({...x,day}))).filter(x=>disciplineMap[x.s]===name);
    const teachers=[...new Set(list.map(x=>x.teacher).filter(Boolean))];
    const types=[...new Set(list.map(x=>(x.s.match(/^(пр|лек|лаб)/)||['',''])[1]))].map(t=>t==='лек'?'Лекции':t==='лаб'?'Лабораторные':'Практические');
    return `<article class="col-md-6 col-xl-4"><div class="subject-card h-100"><div class="d-flex justify-content-between align-items-start gap-3"><span class="subject-number">${String(i+1).padStart(2,'0')}</span><a class="subject-arrow" href="schedule.php?subject=${encodeURIComponent(name)}">Расписание →</a></div><h2 class="subject-title mt-3">${esc(name)}</h2><p class="subject-info mt-2 mb-1">${list.length} занятий · ${types.join(', ')}</p><p class="subject-info mb-0">${teachers.length?esc(teachers.join(', ')):'Преподаватель не указан'}</p></div></article>`;
  }).join('');
}
function fileExt(name){const lower=name.toLowerCase();if(lower.endsWith('.pdf'))return'PDF';if(lower.endsWith('.docx'))return'DOCX';if(lower.endsWith('.doc'))return'DOC';return'LINK';}


function renderFiles() {

    if (!$('fileList')) return;

    const q = $('fileSearch').value.trim().toLowerCase();

    const arr = materialFiles.filter(x =>
        (currentCategory === 'Все' ||
         x.cat === currentCategory) &&
        (!q || (x.cat + ' ' + x.name)
            .toLowerCase().includes(q))
    );

    const cats = [
        'Все',
        ...new Set(materialFiles.map(x => x.cat))
    ];

    // Категории материалов

    $('fileCategories').innerHTML = cats.map(c => {

        const count = c === 'Все'
            ? materialFiles.length
            : materialFiles.filter(x => x.cat === c).length;

        return `
            <button type="button"
                class="btn file-category-btn
                    ${c === currentCategory
                    ? 'btn-primary'
                    : 'btn-outline-secondary'}"
                data-category="${esc(c)}"
                aria-pressed="${c === currentCategory}">

                ${c === 'Все' ? 'Все файлы' : esc(c)}

                <span class="category-count">
                    ${count}
                </span>

            </button>
        `;

    }).join('');

    // Количество найденных материалов

    $('fileCount').textContent =
        `Найдено: ${arr.length} из ${materialFiles.length}`;

    // Карточки документов

    $('fileList').innerHTML = arr.length
        ? arr.map(x => {

            const target = x.url || x.path;

const viewTarget = x.url ||
    (x.path + '&mode=view');
            const ext = x.url ? 'LINK' : fileExt(x.name);

            const format = {
                PDF: 'PDF-документ',
                DOCX: 'Документ Word',
                DOC: 'Документ Word',
                LINK: 'Внешний источник'
            }[ext] || 'Документ';

            return `
                <article class="file-card">

                    <div class="file-layout">

                        <div class="file-icon file-${ext.toLowerCase()}">
                            <span class="file-symbol">
                                ${x.url ? '🔗' : '📄'}
                            </span>
                            <span>${esc(ext)}</span>
                        </div>

                        <div class="file-details">

                            <h2 class="file-name">
                                ${esc(x.name)}
                            </h2>

                            <p class="file-category">
                                ${esc(x.cat)}
                            </p>

                            <span class="file-format">
                                ${format}
                            </span>

                        </div>

                        <div class="file-actions">

                            <a class="btn btn-outline-primary btn-sm"
                               href="${esc(viewTarget)}"
                               target="_blank"
                               rel="noopener noreferrer">

                                ${x.url
                                    ? 'Перейти к источнику ↗'
                                    : 'Открыть'}

                            </a>

                            ${!x.url ? `
                                <a class="btn btn-primary btn-sm"
                                   href="${esc(target)}"
                                   download="${esc(x.name)}">
                                    ↓ Скачать
                                </a>
                            ` : ''}

                        </div>

                    </div>

                </article>
            `;

        }).join('')

        : `
            <div class="dashboard-empty">
                <span class="dashboard-empty-icon">🔍</span>
                <strong>Материалы не найдены</strong>
                <p class="mb-0 mt-2">
                    Попробуйте изменить поисковый запрос
                    или выбрать другую категорию.
                </p>
            </div>
        `;
}


function initFiles() {

    if (!$('fileList')) return;

    const search = $('fileSearch');

    const params = new URLSearchParams(location.search);

    search.value = params.get('q') || '';

    search.addEventListener('input', renderFiles);

    document.addEventListener('click', e => {

        const button = e.target.closest('[data-category]');

        if (button) {
            currentCategory = button.dataset.category;
            renderFiles();
        }

    });

    renderFiles();
}


function searchSite(q){
  q=q.trim().toLowerCase();
  const results=$('globalResults');if(!results)return;
  if(q.length<2){results.innerHTML='';return;}
  const out=[];
  disciplines.filter(x=>x.toLowerCase().includes(q)).slice(0,4).forEach(x=>out.push({title:x,kind:'Предмет',href:`subjects.php?focus=${encodeURIComponent(x)}`}));
  materialFiles.filter(x=>(x.cat+' '+x.name).toLowerCase().includes(q)).slice(0,5).forEach(x=>out.push({title:x.name,kind:'Файл',sub:x.cat,href:`files.php?q=${encodeURIComponent(x.name)}`}));
  rows().filter(x=>(x.subject+' '+x.teacher+' '+x.room+' '+x.day).toLowerCase().includes(q)).slice(0,4).forEach(x=>out.push({title:x.subject,kind:'Расписание',sub:`${x.day}, ${x.time}`,href:`schedule.php?subject=${encodeURIComponent(x.subject)}`}));
  results.innerHTML=out.length?out.slice(0,8).map(r=>`<a class="search-result" href="${r.href}"><strong>${esc(r.title)}</strong><small>${esc(r.kind)}${r.sub?' · '+esc(r.sub):''}</small></a>`).join(''):'<p class="search-empty">Ничего не найдено.</p>';
}
function initGlobalSearch(){const input=$('globalSearch');if(!input)return;input.addEventListener('input',()=>searchSite(input.value));input.addEventListener('focus',()=>searchSite(input.value));document.addEventListener('click',e=>{if(!e.target.closest('.site-search')){$('globalResults').innerHTML='';}});}
function formatDeadlineDate(value){
  if(!value)return '';
  const parts=value.split('-');
  if(parts.length!==3)return value;
  return `${parts[2]}.${parts[1]}.${parts[0]}`;
}


// ==========================================
// ПЛАНИРОВЩИК ДЕДЛАЙНОВ
// ==========================================

let deadlineFilter = 'all';
let editingDeadlineId = null;

const DEADLINE_STORAGE = 'portal_deadlines';

// Создание уникального идентификатора

function newDeadlineId() {
    return Date.now().toString(36) +
        Math.random().toString(36).slice(2);
}

// Получение заданий


let serverDeadlineItems = [];

function getDeadlines() {

    return serverDeadlineItems;

}

async function refreshServerDeadlines() {

    serverDeadlineItems =
        await loadServerDeadlines();

    renderDeadlines();

}

function showDeadlineError(error) {

    if (error.status === 401) {

        window.location.href = 'login.php';

        return;

    }

    $('deadlineResult').className =
        'small mt-3 text-danger';

    $('deadlineResult').textContent =
        error.message || 'Не удалось сохранить данные.';

    console.error(error);

}

// Сегодняшняя дата по времени университета

function deadlineToday() {

    const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Europe/Moscow',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    }).formatToParts(new Date());

    const get = type =>
        parts.find(p => p.type === type).value;

    return `${get('year')}-${get('month')}-${get('day')}`;
}

// Количество оставшихся дней

function deadlineDaysLeft(date) {

    const today = Date.parse(deadlineToday());
    const target = Date.parse(date);

    return Math.round(
        (target - today) / 86400000
    );
}

// Определение статуса

function getDeadlineStatus(item) {

    if (item.completed) return 'completed';

    if (item.date < deadlineToday()) {
        return 'overdue';
    }

    return 'pending';
}

// Текст оставшегося времени


function deadlineTimeText(item) {

    if (item.completed) {
        return 'Выполнено';
    }

    const remainingDays = deadlineDaysLeft(item.date);

    if (remainingDays < 0) {
        return `Просрочено: ${Math.abs(remainingDays)} дн.`;
    }

    if (remainingDays === 0) return 'Сегодня';

    if (remainingDays === 1) return 'Завтра';

    return `Осталось ${remainingDays} дн.`;
}

// Статистика

function updateDeadlineStats(items) {

    const total = items.length;

    const completed = items.filter(
        item => item.completed
    ).length;

    const overdue = items.filter(
        item => getDeadlineStatus(item) === 'overdue'
    ).length;

    const percent = total
        ? Math.round(completed / total * 100)
        : 0;

    $('deadlineTotal').textContent = total;

    $('deadlinePending').textContent =
        total - completed;

    $('deadlineCompleted').textContent = completed;

    $('deadlineOverdue').textContent = overdue;

    $('deadlinePercent').textContent =
        `${percent}%`;

    $('deadlineProgressBar').style.width =
        `${percent}%`;
}

// Отображение списка

function renderDeadlines() {

    const list = $('deadlinesList');

    if (!list) return;

    const items = getDeadlines();

    updateDeadlineStats(items);

    const priorities = {
        low: 'Низкий',
        medium: 'Средний',
        high: 'Высокий'
    };

    const filtered = items.filter(item => {

        if (deadlineFilter === 'all') return true;

        if (deadlineFilter === 'pending') {
            return !item.completed;
        }

        return getDeadlineStatus(item) === deadlineFilter;

    }).sort((a, b) =>

        Number(a.completed) - Number(b.completed) ||
        a.date.localeCompare(b.date)

    );

    if (!filtered.length) {

        list.innerHTML = `
            <div class="dashboard-empty">
                
<span class="dashboard-empty-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none"
         stroke="currentColor"
         stroke-width="1.7"
         stroke-linecap="round"
         stroke-linejoin="round">
        <rect x="8" y="2" width="8" height="4" rx="1"/>
        <path d="M16 4h3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h3"/>
        <path d="M8 10h8M8 14h8M8 18h5"/>
    </svg>
</span>

                <strong>Заданий нет</strong>
                <p class="mb-0 mt-2">
                    Добавьте новое задание
                    или измените фильтр.
                </p>
            </div>
        `;

        return;
    }

    list.innerHTML = filtered.map(item => {

        const status = getDeadlineStatus(item);

        return `
            <article class="deadline-card ${status}">

                <div class="deadline-card-top">

                    <input type="checkbox"
                           class="deadline-checkbox"
                           aria-label="Отметить задание выполненным"
                           data-toggle-deadline="${esc(item.id)}"
                           ${item.completed ? 'checked' : ''}>

                    <div class="deadline-content">

                        <h3 class="deadline-name">
                            ${esc(item.title)}
                        </h3>

                        <div class="deadline-subject">
                            ${esc(item.subject)}
                        </div>

                        ${item.description ? `
                            <div class="deadline-description">
                                ${esc(item.description)}
                            </div>
                        ` : ''}

                    </div>

                </div>

                <div class="deadline-card-bottom">

                    <span class="deadline-date">
                        📅 ${esc(formatDeadlineDate(item.date))}
                    </span>

                    <span class="deadline-priority
                                 priority-${item.priority}">
                        ${priorities[item.priority]}
                    </span>

                    <span class="deadline-status
                                 status-${status}">
                        ${esc(deadlineTimeText(item))}
                    </span>

                </div>

                <div class="deadline-actions">

                    <button type="button"
                            class="btn btn-outline-primary"
                            data-edit-deadline="${esc(item.id)}">
                        Редактировать
                    </button>

                    <button type="button"
                            class="btn btn-outline-danger"
                            data-delete-deadline="${esc(item.id)}">
                        Удалить
                    </button>

                </div>

            </article>
        `;

    }).join('');
}

// Сброс формы

function resetDeadlineForm() {

    editingDeadlineId = null;

    $('deadlineForm').reset();

    $('deadlineOtherWrap').classList.add('d-none');

    $('deadlineFormHeading').textContent =
        'Добавить задание';

    $('deadlineSubmitBtn').textContent =
        '+ Добавить задание';

    $('cancelDeadlineEdit').classList.add('d-none');

    $('deadlineForm')
        .querySelectorAll('.is-valid, .is-invalid')
        .forEach(el => {
            el.classList.remove('is-valid', 'is-invalid');
        });

    $('deadlineResult').textContent = '';
}

// Редактирование задания

function editDeadline(id) {

    const item = getDeadlines().find(
        x => x.id === id
    );

    if (!item) return;

    resetDeadlineForm();

    editingDeadlineId = id;

    $('deadlineTitle').value = item.title;

    $('deadlineDate').value = item.date;

    $('deadlinePriority').value = item.priority;

    $('deadlineDescription').value =
        item.description;

    if (disciplines.includes(item.subject)) {

        $('deadlineSubject').value = item.subject;

    } else {

        $('deadlineSubject').value = '__other__';

        $('deadlineOtherWrap')
            .classList.remove('d-none');

        $('deadlineOther').value = item.subject;
    }

    $('deadlineFormHeading').textContent =
        'Редактировать задание';

    $('deadlineSubmitBtn').textContent =
        'Сохранить изменения';

    $('cancelDeadlineEdit').classList.remove('d-none');

    $('deadlineTitle').focus();

    $('deadlineFormHeading').scrollIntoView({
        block: 'center',
        behavior: 'smooth'
    });
}

// Инициализация страницы


async function initDeadlines() {

    if (!$('deadlinesList')) return;

    const form = $('deadlineForm');
    const select = $('deadlineSubject');
    const list = $('deadlinesList');

    let busy = false;

    select.innerHTML =
        '<option value="">Выберите дисциплину</option>' +
        disciplines.map(x =>
            `<option value="${esc(x)}">${esc(x)}</option>`
        ).join('') +
        '<option value="__other__">Другое</option>';

    select.addEventListener('change', () => {

        $('deadlineOtherWrap').classList.toggle(
            'd-none',
            select.value !== '__other__'
        );

    });

    // Выполнение серверного запроса

    async function perform(action, data = {}, message = '') {

        if (busy) return;

        busy = true;

        $('deadlineSubmitBtn').disabled = true;
        $('clearDeadlinesBtn').disabled = true;

        try {

            await changeServerDeadline(action, data);

            await refreshServerDeadlines();

            if (
                action === 'create' ||
                action === 'update' ||
                action === 'clear' ||
                (action === 'delete' &&
                    editingDeadlineId === data.id)
            ) {

                resetDeadlineForm();

            }

            $('deadlineResult').className =
                'small mt-3 text-success';

            $('deadlineResult').textContent = message;

        } catch (error) {

            showDeadlineError(error);

            renderDeadlines();

        } finally {

            busy = false;

            $('deadlineSubmitBtn').disabled = false;
            $('clearDeadlinesBtn').disabled = false;

        }

    }

    // Добавление и редактирование

    form.addEventListener('submit', async e => {

        e.preventDefault();

        if (busy) return;

        const title =
            $('deadlineTitle').value.trim();

        const date =
            $('deadlineDate').value;

        const subject = select.value === '__other__'
            ? $('deadlineOther').value.trim()
            : select.value;

        const priority =
            $('deadlinePriority').value;

        const description =
            $('deadlineDescription').value.trim();

        if (
            title.length < 2 ||
            title.length > 255 ||
            !date ||
            subject.length < 2 ||
            subject.length > 255
        ) {

            $('deadlineResult').className =
                'small mt-3 text-danger';

            $('deadlineResult').textContent =
                'Введите название, дату и дисциплину.';

            return;

        }

        const data = {
            title,
            date,
            subject,
            priority,
            description
        };

        if (editingDeadlineId !== null) {

            data.id = editingDeadlineId;

            await perform(
                'update',
                data,
                'Изменения сохранены.'
            );

        } else {

            await perform(
                'create',
                data,
                'Задание добавлено в базу данных.'
            );

        }

    });

    // Отметка о выполнении

    list.addEventListener('change', async e => {

        const checkbox = e.target.closest(
            '[data-toggle-deadline]'
        );

        if (!checkbox) return;

        if (busy) {
            renderDeadlines();
            return;
        }

        await perform('toggle', {
            id: checkbox.dataset.toggleDeadline,
            completed: checkbox.checked
        });

    });

    // Редактирование и удаление

    list.addEventListener('click', async e => {

        if (busy) return;

        const edit = e.target.closest(
            '[data-edit-deadline]'
        );

        if (edit) {

            editDeadline(
                edit.dataset.editDeadline
            );

            return;

        }

        const remove = e.target.closest(
            '[data-delete-deadline]'
        );

        if (remove) {

            if (!confirm('Удалить это задание?')) return;

            await perform(
                'delete',
                {
                    id: remove.dataset.deleteDeadline
                },
                'Задание удалено.'
            );

        }

    });

    // Фильтрация

    $('deadlineFilters').addEventListener('click', e => {

        const button = e.target.closest('[data-status]');

        if (!button) return;

        deadlineFilter = button.dataset.status;

        $('deadlineFilters')
            .querySelectorAll('[data-status]')
            .forEach(btn => {

                const active = btn === button;

                btn.classList.toggle(
                    'btn-primary',
                    active
                );

                btn.classList.toggle(
                    'btn-outline-secondary',
                    !active
                );

            });

        renderDeadlines();

    });

    // Отмена редактирования

    $('cancelDeadlineEdit').addEventListener(
        'click',
        resetDeadlineForm
    );

    // Очистка списка

    $('clearDeadlinesBtn').addEventListener(
        'click',
        async () => {

            if (busy) return;

            if (!confirm('Удалить все ваши задания?')) {
                return;
            }

            await perform(
                'clear',
                {},
                'Список заданий очищен.'
            );

        }
    );

    // Первая загрузка заданий из SQL

    list.textContent = 'Загрузка заданий...';

    busy = true;

    $('deadlineSubmitBtn').disabled = true;
    $('clearDeadlinesBtn').disabled = true;

    try {

        await refreshServerDeadlines();

    } catch (error) {

        showDeadlineError(error);

        list.textContent =
            'Не удалось загрузить задания.';

    } finally {

        busy = false;

        $('deadlineSubmitBtn').disabled = false;
        $('clearDeadlinesBtn').disabled = false;

    }

}


function validName(value){return /^[A-Za-zА-Яа-яЁё]+(?:[ -][A-Za-zА-Яа-яЁё]+)*$/.test(value.trim())&&value.trim().length>=2;}
function validEmail(value){return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value.trim());}
function validateField(input,error,test,message){const ok=test(input.value);input.classList.toggle('is-invalid',!ok);input.classList.toggle('is-valid',ok);error.textContent=ok?'':message;return ok;}
function initCabinet(){
  if(!$('profileName'))return;
  const profileName=$('profileName'),profileEmail=$('profileEmail');
  $('saveProfileBtn').addEventListener('click',()=>{const okName=validateField(profileName,$('profileNameErr'),validName,'Имя должно содержать только буквы; допускаются пробел и дефис.');const okEmail=validateField(profileEmail,$('profileEmailErr'),validEmail,'Введите корректный адрес электронной почты.');$('profileMessage').className=okName&&okEmail?'small mt-2 text-success':'small mt-2 text-danger';$('profileMessage').textContent=okName&&okEmail?'Данные профиля заполнены корректно.':'Исправьте данные профиля. Заполнение не отправляет данные на сервер.';});
  $('feedbackForm').addEventListener('submit',e=>{e.preventDefault();const ok1=validateField($('fbName'),$('fbNameErr'),validName,'Имя должно содержать только буквы; допускаются пробел и дефис.');const ok2=validateField($('fbEmail'),$('fbEmailErr'),validEmail,'Введите корректный адрес электронной почты.');const ok3=validateField($('fbText'),$('fbTextErr'),v=>v.trim().length>=10,'Сообщение должно содержать не менее 10 символов.');$('fbResult').innerHTML=ok1&&ok2&&ok3?'<span class="text-success">Форма заполнена корректно. Данные не отправляются на сервер.</span>':'';});
  loadUniversityLocation();
}
async function loadUniversityLocation(){
  const box=$('mapStatus');if(!box)return;
  const map=$('yandexMap');box.className='small text-secondary';box.textContent='Загрузка координат адреса…';map.setAttribute('aria-busy','true');
  try{const q=encodeURIComponent('1-я Красноармейская улица, 1, Санкт-Петербург');const r=await fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&q='+q,{headers:{Accept:'application/json'}});if(!r.ok)throw new Error('HTTP '+r.status);const d=await r.json();if(!d.length)throw new Error('Адрес не найден');box.className='small text-success';box.textContent='Координаты адреса получены через внешний JSON-источник.';map.src='https://yandex.ru/map-widget/v1/?ll='+encodeURIComponent(d[0].lon+','+d[0].lat)+'&z=16&pt='+encodeURIComponent(d[0].lon+','+d[0].lat+',pm2rdm')+'&text='+encodeURIComponent('БГТУ ВОЕНМЕХ');}catch(error){box.className='small text-danger';box.textContent='Сетевой запрос не выполнен. Карта остаётся доступной по адресу университета.';}finally{map.setAttribute('aria-busy','false');}
}

document.addEventListener(
    'DOMContentLoaded',
    async () => {

        setupNav();

        try {

            await loadScheduleFromSQL();

        } catch (error) {

            console.error(
                'Ошибка загрузки расписания:',
                error
            );

            const notice =
                document.createElement('div');

            notice.className =
                'alert alert-warning mx-3 mt-3';

            notice.textContent =
                'Сервер расписания недоступен. ' +
                'Войдите в аккаунт или повторите попытку позже.';

            document.body.prepend(notice);

        }

try {

    await loadMaterialsFromSQL();

} catch (error) {

    console.error(
        'Ошибка загрузки материалов:',
        error
    );

    const notice = document.createElement('div');

    notice.className =
        'alert alert-warning mx-3 mt-3';

    notice.textContent =
        'Сервер материалов недоступен. ' +
        'Войдите в аккаунт или повторите попытку позже.';

    document.body.prepend(notice);

}

        initGlobalSearch();

        initSchedule();

        renderSubjects();

        initFiles();

        initDeadlines();

        initCabinet();

        const count = $('materialCount');

        if (count) {
            count.textContent =
                materialFiles.length;
        }

    }
);


document.addEventListener('DOMContentLoaded',()=>{
  const current=location.pathname.split('/').pop()||'index.html';
  document.querySelectorAll('.nav-pages a').forEach(link=>link.classList.toggle('active',link.getAttribute('href')===current));
});

// ==========================================
// ГЛАВНАЯ СТРАНИЦА
// ==========================================

async function initDashboard() {
        try {

        await loadScheduleFromSQL();

    } catch (error) {

        console.error(
            'Расписание недоступно:',
            error
        );

    }
    const dateBox = document.getElementById('dashboardDate');
    const scheduleBox = document.getElementById('todaySchedule');
    const deadlineBox = document.getElementById('nearestDeadlines');
    const weekSelect = document.getElementById('dashboardWeek');

    // Запускаем только на главной странице
    if (!dateBox || !scheduleBox || !deadlineBox || !weekSelect) {
        return;
    }

    const now = new Date();
    const timezone = 'Europe/Moscow';

    // Текущая дата
    dateBox.textContent = now.toLocaleDateString('ru-RU', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: timezone
    });

    const dayName = now.toLocaleDateString('ru-RU', {
        weekday: 'long',
        timeZone: timezone
    });

    const todayName =
        dayName.charAt(0).toUpperCase() + dayName.slice(1);

    // Формируем сегодняшнюю дату для сравнения дедлайнов
    const dateParts = new Intl.DateTimeFormat('en-CA', {
        timeZone: timezone,
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    }).formatToParts(now);

    const getPart = type =>
        dateParts.find(part => part.type === type).value;

    const todayDate =
        `${getPart('year')}-${getPart('month')}-${getPart('day')}`;

    // Расписание на сегодня
    function renderTodaySchedule() {

        const week = weekSelect.value;

        const lessons = (scheduleData[todayName] || [])
            .filter(lesson =>
                lesson.w === 'both' || lesson.w === week
            );

        if (!lessons.length) {
            scheduleBox.innerHTML = `
                <div class="dashboard-empty">
                    <span class="dashboard-empty-icon">☕</span>
                    Сегодня занятий нет
                </div>
            `;
            return;
        }

        scheduleBox.innerHTML = lessons.map(lesson => {

            const subject =
                disciplineMap[lesson.s] || lesson.s;

            const type = lesson.s.startsWith('лек')
                ? 'Лекция'
                : lesson.s.startsWith('лаб')
                ? 'Лабораторная работа'
                : 'Практическое занятие';

            return `
                <div class="dashboard-item">
                    <div class="dashboard-item-time">
                        ${esc(lesson.time)} — ${esc(lesson.end)}
                    </div>

                    <div class="dashboard-item-title">
                        ${esc(subject)}
                    </div>

                    <div class="dashboard-item-info">
                        ${type} ·
                        ${esc(lesson.room
                            ? 'Ауд. ' + lesson.room
                            : 'Аудитория не указана')}
                    </div>

                    <div class="dashboard-item-info">
                        ${esc(lesson.teacher || '')}
                    </div>
                </div>
            `;
        }).join('');
    }

    weekSelect.addEventListener('change', renderTodaySchedule);

    renderTodaySchedule();

    // Ближайшие дедлайны
    
    try {

        const saved = await loadServerDeadlines();

        const upcoming = saved
            .filter(item =>
                !item.completed &&
                item.date >= todayDate
            )
            .sort((a, b) =>
                a.date.localeCompare(b.date)
            )
            .slice(0, 3);

        if (!upcoming.length) {

            deadlineBox.innerHTML = `
                <div class="dashboard-empty">
                    <span class="dashboard-empty-icon">✓</span>
                    Нет ближайших дедлайнов
                </div>
            `;

        } else {

            deadlineBox.innerHTML = upcoming.map(item => `
                <div class="dashboard-item">

                    <div class="dashboard-item-time">
                        ${esc(item.date.split('-').reverse().join('.'))}
                    </div>

                    <div class="dashboard-item-title">
                        ${esc(item.title)}
                    </div>

                    <div class="dashboard-item-info">
                        ${esc(item.subject)}
                    </div>

                </div>
            `).join('');

        }

    } catch (error) {

        if (error.status === 401) {

            deadlineBox.innerHTML = `
                <div class="dashboard-empty">
                    <span class="dashboard-empty-icon">🔒</span>

                    <p>Войдите в аккаунт, чтобы увидеть свои задания.</p>

                    <a href="login.php"
                       class="btn btn-primary">
                        Войти
                    </a>
                </div>
            `;

        } else {

            deadlineBox.textContent =
                'Не удалось загрузить задания.';

            console.error(error);

        }

    }
}
document.addEventListener('DOMContentLoaded', initDashboard);