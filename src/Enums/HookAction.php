<?php

namespace Whilesmart\Files\Enums;

enum HookAction: string
{
    case UPLOAD = 'upload';
    case DELETE = 'delete';
    case LIST = 'list';
    case SHOW = 'show';

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
