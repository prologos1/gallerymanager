<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');


// ======================================================
// НАСТРОЙКИ
// ======================================================

// Физическая директория изображений.
//
// Если file-manager находится:
// /var/www/site/admin/file-manager/
//
// то:
// /var/www/site/uploads/images/
//
$uploadDir = dirname(__DIR__) . '/uploads/images/';


// URL директории относительно сайта.
//
// Например:
// https://example.com/uploads/images/
$uploadUrl = '/uploads/images/';



// Максимальный размер одного изображения.
// 10 MB
$maxFileSize = 10 * 1024 * 1024;


// Разрешённые MIME-типы.
$allowedMimeTypes = [
    'image/jpeg'   => 'jpg',
    'image/png'    => 'png',
    'image/gif'    => 'gif',
    'image/webp'   => 'webp',
    'image/svg+xml' => 'svg',
];


// ======================================================
// ПОДГОТОВКА ДИРЕКТОРИИ
// ======================================================

if (!is_dir($uploadDir)) {

    if (!mkdir($uploadDir, 0755, true)) {

        response(
            false,
            'Не удалось создать директорию загрузки'
        );

    }

}


// ======================================================
// ACTION
// ======================================================

$action = $_GET['action'] ?? '';


switch ($action) {

    case 'list':

        listFiles();

        break;


    case 'upload':

        uploadFiles();

        break;


    case 'delete':

        deleteFile();

        break;


    default:

        response(
            false,
            'Неизвестная операция'
        );
}


// ======================================================
// LIST
// ======================================================

function listFiles(): void
{
    global $uploadDir;
    global $uploadUrl;

    $files = [];

    $items = scandir($uploadDir);

    if ($items === false) {
        response(
            false,
            'Не удалось прочитать директорию'
        );
    }


    $finfo = new finfo(
        FILEINFO_MIME_TYPE
    );


    foreach ($items as $filename) {
        if (
            $filename === '.' ||
            $filename === '..'
        ) {
            continue;
        }

        $path = $uploadDir . $filename;


        if (!is_file($path)) {
            continue;
        }

        $mime = $finfo->file($path);

        if (
            !isset(
                getAllowedMimeTypes()[$mime]
            )
        ) {
            continue;
        }
		
        $extension = getAllowedMimeTypes()[$mime];

		$width = null;
		$height = null;

		$imageInfo = @getimagesize($path);

		if ($imageInfo !== false) {
			$width = $imageInfo[0];
			$height = $imageInfo[1];
		}

        $files[] = [
            'name' => $filename,

            'size' => filesize($path),

            // В Linux это время изменения inode.
            // Используем как дату файла.
            'created' => filectime($path),

            'modified' => filemtime($path),

            'mime' => $mime,

            'extension' => $extension,

            'url' => $uploadUrl . rawurlencode($filename),
			
			'width' => $width,
			'height' => $height
        ];

    }


    response(
        true,
        '',
        [
            'files' => $files
        ]
    );

}


// ======================================================
// UPLOAD
// ======================================================

function uploadFiles(): void
{
    global $uploadDir;
    global $maxFileSize;


    if (
        !isset($_FILES['files']) ||
        !is_array($_FILES['files']['name'])
    ) {

        response(
            false,
            'Файлы не переданы'
        );

    }


    $uploaded = [];

    $errors = [];


    $count =
        count(
            $_FILES['files']['name']
        );


    $finfo = new finfo(
        FILEINFO_MIME_TYPE
    );


    for (
        $i = 0;
        $i < $count;
        $i++
    ) {

        $originalName =
            $_FILES['files']['name'][$i];


        $tmpName =
            $_FILES['files']['tmp_name'][$i];


        $size =
            (int)$_FILES['files']['size'][$i];


        $error =
            (int)$_FILES['files']['error'][$i];


        // ---------------------------------------------
        // Ошибка PHP upload
        // ---------------------------------------------

        if (
            $error !== UPLOAD_ERR_OK
        ) {

            $errors[] =
                $originalName .
                ': ошибка загрузки';

            continue;

        }


        // ---------------------------------------------
        // Проверяем размер
        // ---------------------------------------------

        if (
            $size <= 0
        ) {

            $errors[] =
                $originalName .
                ': пустой файл';

            continue;

        }


        if (
            $size > $maxFileSize
        ) {

            $errors[] =
                $originalName .
                ': размер больше 10 МБ';

            continue;

        }


        // ---------------------------------------------
        // Проверяем временный файл
        // ---------------------------------------------

        if (
            !is_uploaded_file($tmpName)
        ) {

            $errors[] =
                $originalName .
                ': некорректный upload';

            continue;

        }


        // ---------------------------------------------
        // Определяем реальный MIME
        // ---------------------------------------------

        $mime =
            $finfo->file($tmpName);


        $allowed =
            getAllowedMimeTypes();


        if (
            !isset($allowed[$mime])
        ) {

            $errors[] =
                $originalName .
                ': тип файла запрещён';

            continue;

        }


        $extension =
            $allowed[$mime];


        // ---------------------------------------------
        // Дополнительная проверка изображения
        // ---------------------------------------------

        if (
            $mime !== 'image/svg+xml'
        ) {

            if (
                @getimagesize($tmpName) === false
            ) {

                $errors[] =
                    $originalName .
                    ': файл не является корректным изображением';

                continue;

            }

        }


        // ---------------------------------------------
        // Безопасное имя
        // ---------------------------------------------

        $baseName =
            pathinfo(
                $originalName,
                PATHINFO_FILENAME
            );


        $baseName =
            sanitizeFileName(
                $baseName
            );


        if ($baseName === '') {
            $baseName = 'image';
        }


        // ---------------------------------------------
        // Уникальное имя
        // ---------------------------------------------

        $filename =
            $baseName .
            '.' .
            $extension;


        $counter = 1;


        while (
            file_exists(
                $uploadDir .
                $filename
            )
        ) {

            $filename =
                $baseName .
                '_' .
                $counter .
                '.' .
                $extension;

            $counter++;

        }


        // ---------------------------------------------
        // Перемещаем
        // ---------------------------------------------

        if (
            !move_uploaded_file(
                $tmpName,
                $uploadDir . $filename
            )
        ) {

            $errors[] =
                $originalName .
                ': не удалось сохранить файл';

            continue;

        }


        // Дополнительная защита прав файла.
        @chmod(
            $uploadDir . $filename,
            0644
        );


        $uploaded[] =
            $filename;

    }


    // ---------------------------------------------
    // Все файлы завершились ошибкой
    // ---------------------------------------------

    if (
        count($uploaded) === 0 &&
        count($errors) > 0
    ) {

        response(
            false,
            implode(
                "\n",
                $errors
            ),
            [
                'uploaded' => [],
                'errors' => $errors
            ]
        );

    }


    $message =
        'Загружено файлов: ' .
        count($uploaded);


    if (
        count($errors) > 0
    ) {

        $message .=
            '. Ошибок: ' .
            count($errors);

    }


    response(
        true,
        $message,
        [
            'uploaded' => $uploaded,
            'errors' => $errors
        ]
    );

}


// ======================================================
// DELETE
// ======================================================

function deleteFile(): void
{
    global $uploadDir;


    $filename =
        $_POST['filename'] ?? '';


    if (
        $filename === ''
    ) {

        response(
            false,
            'Имя файла не указано'
        );

    }


    // --------------------------------------------------
    // Берём только имя файла.
    // ../ и пути автоматически отбрасываются.
    // --------------------------------------------------

    $filename =
        basename($filename);


    if (
        $filename === '.' ||
        $filename === '..'
    ) {

        response(
            false,
            'Некорректное имя файла'
        );

    }


    $path =
        $uploadDir .
        $filename;


    if (
        !is_file($path)
    ) {

        response(
            false,
            'Файл не найден'
        );

    }


    // --------------------------------------------------
    // Не позволяем удалить что-либо вне каталога.
    // --------------------------------------------------

    $realUploadDir =
        realpath($uploadDir);


    $realFile =
        realpath($path);


    if (
        $realUploadDir === false ||
        $realFile === false ||
        !str_starts_with(
            $realFile,
            $realUploadDir .
            DIRECTORY_SEPARATOR
        )
    ) {

        response(
            false,
            'Недопустимый путь'
        );

    }


    // --------------------------------------------------
    // Удаление
    // --------------------------------------------------

    if (
        !unlink($realFile)
    ) {

        response(
            false,
            'Не удалось удалить файл'
        );

    }


    response(
        true,
        'Файл удалён'
    );

}


// ======================================================
// MIME
// ======================================================

function getAllowedMimeTypes(): array
{
    return [

        'image/jpeg' =>
            'jpg',

        'image/png' =>
            'png',

        'image/gif' =>
            'gif',

        'image/webp' =>
            'webp',

        'image/svg+xml' =>
            'svg',

    ];
}


// ======================================================
// SAFE FILE NAME
// ======================================================

function sanitizeFileName(
    string $name
): string {

    // Пробелы превращаем в _
    $name =
        preg_replace(
            '/\s+/u',
            '_',
            $name
        );


    // Оставляем буквы, цифры,
    // кириллицу, _, -
    $name =
        preg_replace(
            '/[^a-zA-Z0-9а-яА-ЯёЁ_-]/u',
            '',
            $name
        );


    // Убираем повторяющиеся _
    $name =
        preg_replace(
            '/_+/u',
            '_',
            $name
        );


    // Ограничиваем длину.
    $name =
        mb_substr(
            $name,
            0,
            100
        );


    return trim(
        $name,
        '_-'
    );

}


// ======================================================
// JSON RESPONSE
// ======================================================

function response(
    bool $success,
    string $message = '',
    array $data = []
): never {

    echo json_encode(
        array_merge(
            [
                'success' =>
                    $success,

                'message' =>
                    $message,
            ],
            $data
        ),
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );


    exit;

}

