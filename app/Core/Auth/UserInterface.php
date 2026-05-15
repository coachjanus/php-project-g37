<?php

namespace App\Core\Auth;

/**
 * Interface UserInterface
 * @package App\Core\Auth
 */
interface UserInterface
{
    public function getId(): int;
    public function getUserEmail(): ?string;
    public function getUserName() :?string;
    public function getPassword() :?string;
    public function getRoles() : array;
    public function isEnabled(): bool;
}
