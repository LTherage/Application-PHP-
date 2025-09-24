<?php

namespace Ludovic\Tp5\Utils;

use eftec\bladeone\BladeOne;
use Ludovic\Tp5\DataBase\BDMapper;

class Bootstrap {
    private static ?Bootstrap $instance = null;
    private static ?BladeOne $bladeOne = null;
    private static ?BDMapper $bdMapper = null;

    private function __construct() {
        $views = __DIR__ . '/../views';
        $cache = __DIR__ . '/../cache';

        if (!is_dir($cache)) {
            mkdir($cache, 0777, true);
        }

        self::$bladeOne = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
    }

    public static function getBladeInstance(): BladeOne {
        if (self::$instance === null) {
            self::$instance = new Bootstrap();
        }
        return self::$bladeOne;
    }

    public static function getBDInstance(): BDMapper {
        if (self::$bdMapper === null) {
            self::$bdMapper = BDMapper::getInstance();
        }
        return self::$bdMapper;
    }
}
