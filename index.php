<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Файловый менеджер - галерея</title>

    <link
        alt="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        href="bootstrap.min.css"
        rel="stylesheet"
    >
    <style>
        body {
            background: #f5f6f8;
        }

        .toolbar {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
        }

        .drop-zone {
            border: 2px dashed #adb5bd;
            border-radius: 10px;
            background: #fff;
            min-height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: #0d6efd;
            background: #f0f6ff;
        }

        /* =========================
           GRID
           ========================= */

        .file-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
            height: 100%;
            transition: .15s;
        }

        .file-card:hover {
            box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .08);
            transform: translateY(-1px);
        }

        .file-preview {
            height: 180px;
            background: #f1f3f5;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
        }

        .file-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .file-info {
            padding: 10px;
        }

        .file-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* =========================
           LIST
           ========================= */

        .file-list-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 6px;
        }

        .file-list-preview {
            width: 55px;
            height: 55px;
            flex: 0 0 55px;
            background: #f1f3f5;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
        }

        .file-list-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .file-list-main {
            flex: 1;
            min-width: 0;
        }

        /* =========================
           TABLE
           ========================= */

        .file-table-preview {
            width: 55px;
            height: 55px;
            background: #f1f3f5;
            border-radius: 5px;
            overflow: hidden;
        }

        .file-table-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .table > :not(caption) > * > * {
            vertical-align: middle;
        }

        /* =========================
           SORT HEADERS
           ========================= */

        .sort-button {
            border: 0;
            background: transparent;
            padding: 0;
            font-weight: 600;
            color: inherit;
            cursor: pointer;
        }

        .sort-button:hover {
            color: #0d6efd;
        }

        /* =========================
           EMPTY
           ========================= */

        .empty-state {
            padding: 70px 20px;
            text-align: center;
            color: #6c757d;
        }

        /* =========================
           MOBILE
           ========================= */

        @media (max-width: 575.98px) {

            .file-preview {
                height: 130px;
            }

            .toolbar .btn-group {
                width: 100%;
            }

            .toolbar .btn-group .btn {
                flex: 1;
            }

            .table-responsive {
                border-radius: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid px-3 px-md-4 py-3 py-md-4">
    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-1">
                <a href="<?= htmlspecialchars(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) ?>">Файловый менеджер</a>
            </h3>
            <div class="text-muted small">
                Изображения на сервере
            </div>
        </div>
        <button
            type="button"
            class="btn btn-primary"
            onclick="openFileDialog()"
        >
            + Загрузить
        </button>
    </div>


    <!-- DROP ZONE -->
    <div
        id="dropZone"
        class="drop-zone mb-3"
    >
        <div>
            <div class="fs-2 mb-1">
                📁
            </div>
            <div class="fw-semibold">
                Перетащите изображения сюда
            </div>
            <div class="small text-muted">
                или нажмите для выбора файлов
            </div>
        </div>

        <input
            type="file"
            id="fileInput"
            hidden
            multiple
            accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml"
        >
    </div>


    <!-- TOOLBAR -->
    <div class="toolbar p-2 mb-3">
        <div class="row g-2 align-items-center">
            <!-- SEARCH -->
            <div class="col-12 col-lg">
                <div class="input-group">
                    <span class="input-group-text">
                        🔍
                    </span>
                    <input
                        type="search"
                        id="searchInput"
                        class="form-control"
                        placeholder="Поиск по имени..."
                    >
                </div>
            </div>


            <!-- SORT -->
            <div class="col-12 col-sm-auto">
                <select
                    id="sortSelect"
                    class="form-select"
                >
                    <option value="name">
                        Сортировка: имя
                    </option>

                    <option value="created">
                        Сортировка: дата
                    </option>

                    <option value="size">
                        Сортировка: размер
                    </option>

                    <option value="type">
                        Сортировка: тип
                    </option>
                </select>
            </div>


            <!-- DIRECTION -->
            <div class="col-12 col-sm-auto">
                <button
                    type="button"
                    id="directionButton"
                    class="btn btn-outline-secondary w-100"
                    onclick="toggleDirection()"
                >
                    ↑ Возрастание
                </button>
            </div>


            <!-- VIEW -->
            <div class="col-12 col-sm-auto">
                <div class="btn-group w-100">
                    <button
                        class="btn btn-outline-secondary"
                        id="viewGrid"
                        onclick="setView('grid')"
                        title="Плитка"
                    >
                        ▦
                    </button>

                    <button
                        class="btn btn-outline-secondary"
                        id="viewList"
                        onclick="setView('list')"
                        title="Список"
                    >
                        ☰
                    </button>

                    <button
                        class="btn btn-outline-secondary"
                        id="viewTable"
                        onclick="setView('table')"
                        title="Таблица"
                    >
                        ▤
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- STATUS -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div
            id="fileCount"
            class="small text-muted"
        >
            Загрузка...
        </div>

        <button
            class="btn btn-sm btn-outline-secondary"
            onclick="loadFiles()"
        >
            ↻ Обновить
        </button>
    </div>


    <!-- MESSAGE -->
    <div id="message"></div>

    <!-- FILES -->
    <div id="filesContainer"></div>
	
	<!-- PAGINATION -->
	<div id="paginationContainer" class="mt-4"></div>
</div>


<!-- ======================================================
     PREVIEW MODAL
     ====================================================== -->

<div
    class="modal fade"
    id="previewModal"
    tabindex="-1"
>
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5
                    class="modal-title"
                    id="previewTitle"
                ></h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body text-center">
                <img
                    id="previewImage"
                    src=""
                    alt=""
                    class="img-fluid"
                    style="max-height:70vh"
                >
            </div>

            <div class="modal-footer justify-content-between">
                <div
                    id="previewInfo"
                    class="small text-muted"
                ></div>

                <div class="d-flex gap-2">
                    <button
                        class="btn btn-outline-secondary"
                        onclick="copyCurrentUrl()"
                    >
                        📋 Копировать URL
                    </button>

                    <button
                        class="btn btn-outline-danger"
                        onclick="deleteCurrentFile()"
                    >
                        🗑 Удалить
                    </button>

                    <button
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Закрыть
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================
     UPLOAD MODAL
     ====================================================== -->

<div
    class="modal fade"
    id="uploadModal"
    tabindex="-1"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Загрузка
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body">
                <div
                    id="uploadStatus"
                    class="small mb-2"
                ></div>

                <div class="progress">
                    <div
                        id="progressBar"
                        class="progress-bar"
                        style="width:0%"
                    >
                        0%
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="bootstrap.bundle.min.js" alt="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let files = [];

let currentView = localStorage.getItem('fileManagerView') || 'grid';
let sortField = localStorage.getItem('fileManagerSort') || 'name';
let sortDirection = localStorage.getItem('fileManagerDirection') || 'asc';

let currentFile = null;

const filesContainer = document.getElementById('filesContainer');
const searchInput = document.getElementById('searchInput');
const sortSelect = document.getElementById('sortSelect');
const directionButton = document.getElementById('directionButton');
const fileInput = document.getElementById('fileInput');
const dropZone = document.getElementById('dropZone');
const fileCount = document.getElementById('fileCount');
const message = document.getElementById('message');

let currentPage = 1;
let pageSize = Number(localStorage.getItem('fileManagerPageSize')) || 24;

const paginationContainer = document.getElementById('paginationContainer');

// ======================================================
// INIT
// ======================================================

document.addEventListener('DOMContentLoaded', () => {
    sortSelect.value = sortField;
    updateDirectionButton();
    updateViewButtons();
    loadFiles();
});

// ======================================================
// LOAD
// ======================================================

async function loadFiles() {
    filesContainer.innerHTML = `
        <div class="text-center py-5 text-muted">
            Загрузка...
        </div>
    `;
    try {
        const response = await fetch(
            'api.php?action=list'
        );
        const data = await response.json();
        if (!data.success) {
            throw new Error(data.message);
        }
        files = data.files || [];
        renderFiles();
    } catch (error) {
        filesContainer.innerHTML = `
            <div class="alert alert-danger">
                ${escapeHtml(error.message)}
            </div>
        `;
        fileCount.textContent = 'Ошибка';
    }
}


// ======================================================
// RENDER
// ======================================================

function renderFiles() {
    const search = searchInput.value.trim().toLowerCase();

    let filteredFiles = files.filter(file =>
        file.name.toLowerCase().includes(search)
    );

    // СОРТИРОВКА
    filteredFiles.sort((a, b) => {
        let result = 0;

        if (sortField === 'name') {
            result = a.name.localeCompare(b.name, 'ru', {
                numeric: true,
                sensitivity: 'base'
            });
        }
        else if (sortField === 'created') {
            result = Number(a.created) - Number(b.created);
        }
        else if (sortField === 'size') {
            result = Number(a.size) - Number(b.size);
        }
        else if (sortField === 'type') {
            result = a.extension.localeCompare(b.extension);
        }

        return sortDirection === 'asc' ? result : -result;
    });

    // ОБЩЕЕ КОЛИЧЕСТВО
    const totalFiles = filteredFiles.length;
    const totalPages = Math.ceil(totalFiles / pageSize);

    // Проверяем корректность текущей страницы
    if (currentPage > totalPages) {
        currentPage = Math.max(1, totalPages);
    }

    fileCount.textContent = totalFiles + ' из ' + files.length + ' файлов';

    // ПУСТОЙ РЕЗУЛЬТАТ
    if (!totalFiles) {
        filesContainer.innerHTML = `
            <div class="empty-state">
                <div class="fs-1 mb-3">🖼️</div>
                <div class="fs-5">
                    ${files.length ? 'Ничего не найдено' : 'Изображений пока нет'}
                </div>
                <div class="small">
                    ${files.length
                        ? 'Попробуйте изменить поисковый запрос'
                        : 'Загрузите первое изображение'}
                </div>
            </div>
        `;

        paginationContainer.innerHTML = '';
        return;
    }

    // ВЫБИРАЕМ ФАЙЛЫ ТЕКУЩЕЙ СТРАНИЦЫ
    const start = (currentPage - 1) * pageSize;
    const pageFiles = filteredFiles.slice(start, start + pageSize);

    // ОТОБРАЖЕНИЕ
    if (currentView === 'grid') {
        renderGrid(pageFiles);
    }
    else if (currentView === 'list') {
        renderList(pageFiles);
    }
    else {
        renderTable(pageFiles);
    }

    // ПОСТРАНИЧНАЯ НАВИГАЦИЯ
    renderPagination(totalFiles);
}

// ФУНКЦИЯ ПОСТРАНИЧНОЙ НАВИГАЦИИ
function renderPagination(totalFiles) {
    const totalPages = Math.ceil(totalFiles / pageSize);

    if (totalPages <= 1) {
        paginationContainer.innerHTML = '';
        return;
    }

    const start = (currentPage - 1) * pageSize + 1;
    const end = Math.min(currentPage * pageSize, totalFiles);

    // Формируем номера страниц
    let pages = [];

    if (totalPages <= 7) {
        pages = Array.from({ length: totalPages }, (_, i) => i + 1);
    } else {
        pages.push(1);

        if (currentPage > 3) {
            pages.push('...');
        }

        for (
            let i = Math.max(2, currentPage - 1);
            i <= Math.min(totalPages - 1, currentPage + 1);
            i++
        ) {
            pages.push(i);
        }

        if (currentPage < totalPages - 2) {
            pages.push('...');
        }

        pages.push(totalPages);
    }

    paginationContainer.innerHTML = `
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div class="small text-muted">
                Показано ${start}–${end} из ${totalFiles}
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">

                <select
                    class="form-select form-select-sm"
                    style="width:auto"
                    onchange="changePageSize(this.value)"
                >
                    ${[12, 24, 48, 96].map(size => `
                        <option value="${size}" ${pageSize === size ? 'selected' : ''}>
                            ${size} на странице
                        </option>
                    `).join('')}
                </select>

                <nav aria-label="Навигация по страницам">
                    <ul class="pagination pagination-sm mb-0">

                        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                            <button
                                class="page-link"
                                onclick="changePage(${currentPage - 1})"
                                ${currentPage === 1 ? 'disabled' : ''}
                            >
                                Назад
                            </button>
                        </li>

                        ${pages.map(page => page === '...'
                            ? `<li class="page-item disabled">
                                   <span class="page-link">…</span>
                               </li>`
                            : `<li class="page-item ${currentPage === page ? 'active' : ''}">
                                   <button
                                       class="page-link"
                                       onclick="changePage(${page})"
                                   >
                                       ${page}
                                   </button>
                               </li>`
                        ).join('')}

                        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                            <button
                                class="page-link"
                                onclick="changePage(${currentPage + 1})"
                                ${currentPage === totalPages ? 'disabled' : ''}
                            >
                                Вперёд
                            </button>
                        </li>

                    </ul>
                </nav>
            </div>
        </div>
    `;
}


// ФУНКЦИИ ПЕРЕКЛЮЧЕНИЯ СТРАНИЦ

function changePage(page) {
    const totalPages = Math.ceil(
        files.filter(file =>
            file.name.toLowerCase().includes(
                searchInput.value.trim().toLowerCase()
            )
        ).length / pageSize
    );

    if (page < 1 || page > totalPages) {
        return;
    }

    currentPage = page;
    renderFiles();

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function changePageSize(size) {
    pageSize = Number(size);
    currentPage = 1;

    localStorage.setItem('fileManagerPageSize', pageSize);

    renderFiles();
}


// ======================================================
// GRID
// ======================================================

function renderGrid(items) {
    filesContainer.innerHTML = `
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 row-cols-xl-6 g-3">

            ${items.map(file => `
                <div class="col">
                    <div class="file-card">
                        <div
                            class="file-preview"
                            onclick="previewFile('${escapeJs(file.name)}')"
                        >
                            <img
                                src="${escapeAttr(file.url)}"
                                alt=""
                                loading="lazy"
                            >
                        </div>

                        <div class="file-info">
                            <div
                                class="file-name fw-semibold small"
                                title="${escapeAttr(file.name)}"
                            >
                                ${escapeHtml(file.name)}
                            </div>
							<div class="text-muted small">
								${file.width && file.height ? `${file.width} × ${file.height}px` : ''}
							</div>
                            <div class="small text-muted mb-2">
                                ${formatSize(file.size)}
                                ·
                                ${escapeHtml(file.extension.toUpperCase())}
                            </div>

                            <div class="d-flex gap-1">
                                <button
                                    class="btn btn-sm btn-outline-primary flex-grow-1"
                                    onclick="previewFile('${escapeJs(file.name)}')"
                                >
                                    Просмотр
                                </button>

                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="deleteFile('${escapeJs(file.name)}')"
                                    title="Удалить"
                                >
                                    🗑
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}


// ======================================================
// LIST
// ======================================================

function renderList(items) {

    filesContainer.innerHTML = `
        <div>
            ${items.map(file => `
                <div class="file-list-item">
                    <div
                        class="file-list-preview"
                        onclick="previewFile('${escapeJs(file.name)}')"
                    >
                        <img
                            src="${escapeAttr(file.url)}"
                            alt=""
                            loading="lazy"
                        >
                    </div>

                    <div class="file-list-main">
                        <div
                            class="fw-semibold text-truncate"
                            title="${escapeAttr(file.name)}"
                        >
                            ${escapeHtml(file.name)}
                        </div>
                        <div class="small text-muted">
                            ${escapeHtml(file.extension.toUpperCase())}
                            ·
                            ${formatSize(file.size)}
                            ·
                            ${formatDate(file.created)}
                        </div>
                    </div>

                    <div class="d-flex gap-1">
                        <button
                            class="btn btn-sm btn-outline-primary"
                            onclick="previewFile('${escapeJs(file.name)}')"
                        >
                            👁
                        </button>

                        <button
                            class="btn btn-sm btn-outline-danger"
                            onclick="deleteFile('${escapeJs(file.name)}')"
                        >
                            🗑
                        </button>
                    </div>
                </div>
            `).join('')}
        </div>
    `;
}


// ======================================================
// TABLE
// ======================================================

function renderTable(items) {
    filesContainer.innerHTML = `
        <div class="table-responsive">
            <table class="table table-hover bg-white border rounded mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:75px">
                            Preview
                        </th>
                        <th>
                            <button
                                class="sort-button"
                                onclick="sortBy('name')"
                            >
                                Имя
                                ${sortIcon('name')}
                            </button>
                        </th>
                        <th>
                            Тип
                        </th>
                        <th>
                            <button
                                class="sort-button"
                                onclick="sortBy('size')"
                            >
                                Размер
                                ${sortIcon('size')}
                            </button>
                        </th>
                        <th>
                            <button
                                class="sort-button"
                                onclick="sortBy('created')"
                            >
                                Дата
                                ${sortIcon('created')}
                            </button>
                        </th>
                        <th style="width:130px">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    ${items.map(file => `
                        <tr>
                            <td>
                                <div
                                    class="file-table-preview"
                                    onclick="previewFile('${escapeJs(file.name)}')"
                                    style="cursor:pointer"
                                >
                                    <img
                                        src="${escapeAttr(file.url)}"
                                        alt=""
                                        loading="lazy"
                                    >
                                </div>
                            </td>
                            <td>
                                <div
                                    class="fw-semibold text-truncate"
                                    style="max-width:350px"
                                    title="${escapeAttr(file.name)}"
                                >
                                    ${escapeHtml(file.name)}
                                </div>
                            </td>
                            <td>
                                ${escapeHtml(file.extension.toUpperCase())}
                            </td>
                            <td>
                                ${formatSize(file.size)}
                            </td>
                            <td>
                                ${formatDate(file.created)}
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="previewFile('${escapeJs(file.name)}')"
                                    >
                                        👁
                                    </button>
                                    <button
                                        class="btn btn-sm btn-outline-secondary"
                                        onclick="copyUrl('${escapeJs(file.name)}')"
                                    >
                                        📋
                                    </button>
                                    <button
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="deleteFile('${escapeJs(file.name)}')"
                                    >
                                        🗑
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}


// ======================================================
// SORT
// ======================================================

function sortBy(field) {
    if (sortField === field) {
        sortDirection =
            sortDirection === 'asc'
                ? 'desc'
                : 'asc';
    } else {
        sortField = field;
        sortDirection = 'asc';
    }

    localStorage.setItem(
        'fileManagerSort',
        sortField
    );

    localStorage.setItem(
        'fileManagerDirection',
        sortDirection
    );

    sortSelect.value = sortField;
    updateDirectionButton();
	currentPage = 1;
    renderFiles();
}


sortSelect.addEventListener(
    'change',
    function () {
        sortField = this.value;
        sortDirection = 'asc';
        localStorage.setItem(
            'fileManagerSort',
            sortField
        );
        localStorage.setItem(
            'fileManagerDirection',
            sortDirection
        );
        updateDirectionButton();
		currentPage = 1;
        renderFiles();
    }
);


function toggleDirection() {
    sortDirection =
        sortDirection === 'asc'
            ? 'desc'
            : 'asc';

    localStorage.setItem(
        'fileManagerDirection',
        sortDirection
    );

    updateDirectionButton();
    renderFiles();
}


function updateDirectionButton() {
    directionButton.textContent =
        sortDirection === 'asc'
            ? '↑ Возрастание'
            : '↓ Убывание';

}


function sortIcon(field) {
    if (sortField !== field) {
        return '';
    }

    return sortDirection === 'asc'
        ? ' ↑'
        : ' ↓';
}


// ======================================================
// VIEW
// ======================================================

function setView(view) {
    currentView = view;

    localStorage.setItem(
        'fileManagerView',
        view
    );

    updateViewButtons();

    renderFiles();
}


function updateViewButtons() {
    document
        .getElementById('viewGrid')
        .classList.toggle(
            'active',
            currentView === 'grid'
        );

    document
        .getElementById('viewList')
        .classList.toggle(
            'active',
            currentView === 'list'
        );

    document
        .getElementById('viewTable')
        .classList.toggle(
            'active',
            currentView === 'table'
        );
}


// ======================================================
// SEARCH
// ======================================================

searchInput.addEventListener('input', () => {
    currentPage = 1;
    renderFiles();
});

// ======================================================
// PREVIEW
// ======================================================

function previewFile(filename) {
    const file =
        files.find(item =>
            item.name === filename
        );

    if (!file) {
        return;
    }

    currentFile = file;

    document.getElementById(
        'previewTitle'
    ).textContent = file.name;

    document.getElementById(
        'previewImage'
    ).src = file.url;

    document.getElementById(
        'previewImage'
    ).alt = file.name;

    document.getElementById(
        'previewInfo'
    ).textContent =
        file.extension.toUpperCase() + ' · ' +
        formatSize(file.size) + ' · ' +
		'(' + file.width  + '×' +  file.height  + ' px) · ' + 
        formatDate(file.created);

    bootstrap.Modal
        .getOrCreateInstance(
            document.getElementById('previewModal')
        )
        .show();
}


function copyCurrentUrl() {
    if (!currentFile) {
        return;
    }

    copyUrl(currentFile.name);
}


// ======================================================
// COPY URL
// ======================================================

async function copyUrl(filename) {
    const file =
        files.find(item =>
            item.name === filename
        );

    if (!file) {
        return;
    }

    const url =
        new URL(
            file.url,
            window.location.origin
        ).href;

    try {
        await navigator.clipboard.writeText(url);

        showMessage(
            'success',
            'URL скопирован в буфер обмена'
        );
    } catch (error) {
        showMessage(
            'danger',
            'Не удалось скопировать URL'
        );
    }
}


// ======================================================
// DELETE
// ======================================================

async function deleteFile(filename) {
    const file =
        files.find(item =>
            item.name === filename
        );

    if (!file) {
        return;
    }

    if (!confirm(
        `Удалить файл "${filename}"?`
    )) {
        return;
    }

    const formData = new FormData();

    formData.append(
        'filename',
        filename
    );

    try {
        const response =
            await fetch(
                'api.php?action=delete',
                {
                    method: 'POST',
                    body: formData
                }
            );

        const data = await response.json();


        if (!data.success) {
            throw new Error(data.message);
        }

        showMessage(
            'success',
            'Файл удалён'
        );


        if (
            currentFile &&
            currentFile.name === filename
        ) {
            bootstrap.Modal
                .getInstance(
                    document.getElementById('previewModal')
                )
                ?.hide();

            currentFile = null;
        }

        loadFiles();

    } catch (error) {
        showMessage(
            'danger',
            error.message
        );
    }
}


function deleteCurrentFile() {
    if (!currentFile) {
        return;
    }

    deleteFile(currentFile.name);
}


// ======================================================
// UPLOAD
// ======================================================

function openFileDialog() {
    fileInput.click();
}


fileInput.addEventListener(
    'change',
    function () {
        if (this.files.length) {
            uploadFiles(this.files);
        }
    }
);


// ======================================================
// DRAG & DROP
// ======================================================

dropZone.addEventListener(
    'click',
    openFileDialog
);


dropZone.addEventListener(
    'dragover',
    event => {
        event.preventDefault();

        dropZone.classList.add(
            'dragover'
        );
    }
);


dropZone.addEventListener(
    'dragleave',
    () => {
        dropZone.classList.remove(
            'dragover'
        );
    }
);


dropZone.addEventListener(
    'drop',
    event => {
        event.preventDefault();

        dropZone.classList.remove(
            'dragover'
        );

        if (
            event.dataTransfer.files.length
        ) {
            uploadFiles(
                event.dataTransfer.files
            );
        }
    }
);


// ======================================================
// UPLOAD REQUEST
// ======================================================

function uploadFiles(fileList) {
    const formData = new FormData();

    for (
        const file of fileList
    ) {
        formData.append(
            'files[]',
            file
        );
    }

    const modalElement =
        document.getElementById(
            'uploadModal'
        );

    const modal =
        bootstrap.Modal
            .getOrCreateInstance(
                modalElement
            );

    const progressBar =
        document.getElementById(
            'progressBar'
        );

    const uploadStatus =
        document.getElementById(
            'uploadStatus'
        );

    progressBar.style.width = '0%';
    progressBar.textContent = '0%';

    uploadStatus.textContent = 'Загрузка...';

    modal.show();

    const xhr = new XMLHttpRequest();

    xhr.open(
        'POST',
        'api.php?action=upload'
    );

    xhr.upload.addEventListener(
        'progress',
        event => {
            if (!event.lengthComputable) {
                return;
            }

            const percent =
                Math.round(
                    event.loaded /
                    event.total *
                    100
                );

            progressBar.style.width =
                percent + '%';

            progressBar.textContent =
                percent + '%';
        }
    );


    xhr.onload = () => {
        try {
            const data =
                JSON.parse(
                    xhr.responseText
                );

            if (!data.success) {
                throw new Error(
                    data.message
                );
            }

            uploadStatus.textContent = data.message;

            progressBar.style.width = '100%';

            progressBar.textContent = 'Готово';

            loadFiles();

            setTimeout(() => {
                modal.hide();
            }, 700);


            if (
                data.errors &&
                data.errors.length
            ) {
                showMessage(
                    'warning',
                    data.errors.join('; ')
                );
            } else {
                showMessage(
                    'success',
                    data.message
                );
            }

        } catch (error) {
            uploadStatus.textContent = error.message;

            showMessage(
                'danger',
                error.message
            );
        }

        fileInput.value = '';
    };

    xhr.onerror = () => {
        uploadStatus.textContent =
            'Ошибка соединения с сервером';

        showMessage(
            'danger',
            'Ошибка соединения с сервером'
        );
    };

    xhr.send(formData);
}


// ======================================================
// MESSAGE
// ======================================================

function showMessage(type, text) {
    message.innerHTML = `
        <div
            class="alert alert-${type}
                   alert-dismissible
                   fade show"
        >
            ${escapeHtml(text)}
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    `;
}


// ======================================================
// HELPERS
// ======================================================

function formatSize(bytes) {
    bytes = Number(bytes);

    if (bytes < 1024) {
        return bytes + ' Б';
    }

    if (bytes < 1024 * 1024) {
        return (
            bytes / 1024
        ).toFixed(1) + ' КБ';
    }

    if (bytes < 1024 * 1024 * 1024) {
        return (
            bytes /
            1024 /
            1024
        ).toFixed(1) + ' МБ';
    }

    return (
        bytes /
        1024 /
        1024 /
        1024
    ).toFixed(1) + ' ГБ';
}

function formatDate(timestamp) {
    const date =
        new Date(
            Number(timestamp) * 1000
        );

    return date.toLocaleString(
        'ru-RU',
        {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }
    );
}


function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function escapeAttr(value) {
    return escapeHtml(value);
}

function escapeJs(value) {
    return String(value)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, '\\n')
        .replace(/\r/g, '\\r');
}
</script>
</body>
</html>