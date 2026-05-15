<?php

namespace App\Core\Auth\Token;

use App\Core\Auth\UserInterface;

/**
 * Interface UserTokenInterface
 * @package App\Core\Auth\Token
 */
interface UserTokenInterface
{
    const DEFAULT_PREFIX_KEY = 'user_security';

    public function getUser(): UserInterface;

    public function serialize(): string;
}