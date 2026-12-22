<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'MyWPLocal' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'MyWPLocal' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'Makeev.7795' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '?w7f/LzcZr2LRn, R<Bdaw$[2,R`G%1^5e|U#2uJvhX5-)OO::<) !hQGzYm5[G!' );
define( 'SECURE_AUTH_KEY',  '5pdK*oVou0B+r3&2>GcA%|/codh+y)}GX3x4%1B].IE/G`1BFq`c8Y1(%*SBSfBK' );
define( 'LOGGED_IN_KEY',    '<Ggv9ri$(9YqYid8dnOmrIK^~{v5Q?MW(OU=}([Zf<ycpH|:Ef1#LAm1}w$s`GqR' );
define( 'NONCE_KEY',        'PZ3f-5S9V&daq7eH(49+A~Moz5 -:`3J5VciXU=1@OxB1D/`zRp18=.[O[vgszhs' );
define( 'AUTH_SALT',        'nnAyur,V$;O#=L34l4Q`|If)R;uxi?[AI_i)]/j4F{}>*W.KDvG<l[?D<?@gj/vJ' );
define( 'SECURE_AUTH_SALT', '!^2*@)rA!Z`BI@Y}S[o^Zl5m<?+/93xdYC,p;MkV(jwvb6%VR8-d=Zo.YAOR2_s_' );
define( 'LOGGED_IN_SALT',   'i[Z%^Di!o*@)w]A.-GvQ&gn1f`FM9cxLF(A}XwF$MGv.,k$29}n*9bQs:d1AF#{_' );
define( 'NONCE_SALT',       '26~$oFB,Q-j~D65*L#^B{Tlq-LgcdQx$/tH.u29^`m%JZ!v ^/]*g X:#`iLYnK:' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 *
 * В процессе установки указанный префикс добавляется к именам таблиц базы данных.
 * Если изменить это значение после установки WordPress, то сайт снова перейдёт
 * в режим установки.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_Makeev_7795';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
define( 'DUPLICATOR_AUTH_KEY', 'K|:tTDA)(-N5eYOY)H6,3nZJE>1J2alD/=ku6`n~1{XV7`de)8l?e&G%_,gCp%Y@' );
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
