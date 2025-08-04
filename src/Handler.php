<?php

namespace AgnosticErrorHandler;

/**
 * Agnostic PHP Error Handler.
 *
 * @author Marcin Matras <marcin.matras@gmail.com>
 */
class Handler
{
    private static $config_path = __DIR__.'/../config/errors.php';
    private static ?array $config = null;

    public static function init(array $user_config = [])
    {
        self::getConfig($user_config);

        \Logger\Logger::initPhpLogErrors(isset($user_config['log_file']) && is_array($user_config['log_file']) ? $user_config['log_file'] : []);

        register_shutdown_function(function () {
            $error = error_get_last();

            if ($error && $error['type']) {
                switch (in_array($error['type'], self::$config['handle_types'])) {
                    case true:
                        self::handleView();
                        self::handleMail($error);
                        self::handleLog($error);
                        self::setResponseCode();
                        break;

                    default:
                        break;
                }
                exit;
            }
        });
    }

    public static function handleException(\Throwable $e)
    {
        if (!($e instanceof \Core\Base\Exception\BaseException)) { // to avoid duplicate logging for `BaseException`
            \Logger\Logger::logException($e);
        }
    }

    private static function getConfig(array $user_config = [])
    {
        if (!is_array(self::$config)) {
            $config = include self::$config_path;
            self::$config = array_replace_recursive($config['nm_errors'], $user_config);
        }

        return self::$config;
    }

    private static function handleView()
    {
        $view = new View(self::$config);
        $view->render();
    }

    private static function handleMail(array $error)
    {
        if (self::$config['report']['send']) {
            $mail = new Mail(self::$config, $error);
            $mail->send();
        }
    }

    private static function handleLog(array $error)
    {
        $info = \Logger\Logger::prepareLogExceptionServerInfo();

        $msg = '';
        $msg .= "\n--- Server info ---";
        foreach ($info as $k => $v) {
            $msg .= "\n{$k}: {$v}";
        }
        $msg .= "\n--- Exception ---";
        $msg .= "\n".json_encode(['error' => $error], JSON_THROW_ON_ERROR);

        \Logger\Log\StaticLogger::err($msg);
    }

    private static function setResponseCode($code = 500)
    {
        http_response_code($code);
    }
}
