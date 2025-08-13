<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе
 * установки. Необязательно использовать веб-интерфейс, можно
 * скопировать файл в "wp-config.php" и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки MySQL
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** Параметры MySQL: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'cement' );

/** Имя пользователя MySQL */
define( 'DB_USER', 'root' );

/** Пароль к базе данных MySQL */
define( 'DB_PASSWORD', '' );

/** Имя сервера MySQL */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу.
 * Можно сгенерировать их с помощью {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными. Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'X!Q{Z+gb0OO 0#&]p0WP$8A%1&/$PkZUF3/#:&p&%Ll.Msk~f*9XMXv{j()or$@m' );
define( 'SECURE_AUTH_KEY',  '?RvTcRnrRjds#x&a!v=k=$a%2eenpA$a0KnWUdTX*Xi>Z1(}k1c2Gt,8Yu2/2@q=' );
define( 'LOGGED_IN_KEY',    '<SCmFujY`+Y,;NMJ1>o+^^2!</HY[G|0.11rmQsL$Cve0p([]n=KiK&f%?su$+EP' );
define( 'NONCE_KEY',        'B]TwBdnvZG4{D9O@!xXbe:%3ecW=eqk|_!grdQC2zUCGyd[nf9Fj]ZX}lIr~]Gn<' );
define( 'AUTH_SALT',        '-x#0$C3^O71?4JTJrYIy>4Wiy}%e&pVhS}Dqw_Q-merd@~bi}R:5m[$y?VJdU m2' );
define( 'SECURE_AUTH_SALT', 'T; l[cW`]4UVAM[3mS:6YK>3-B^qS(Q-70Om]h_H}jcN,1*(*!9&5AwY&!KS$M0!' );
define( 'LOGGED_IN_SALT',   '8IAK0Jl}(*%qUJ]EwGZ0NCiKRX_?2`8>x2Fh-Hmn-!IjjG95=`:F{!2<{^Y:gnEq' );
define( 'NONCE_SALT',       '5xv2Ss@<KkL~8*7;=xkZ(^5oz@m7D(u*(0M].p%RZ0QpO9{:)N}[R[uTBo%88b2`' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в Кодексе.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', false );

/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once( ABSPATH . 'wp-settings.php' );
