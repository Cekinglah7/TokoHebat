<?php

namespace App\Interfaces;

interface AuthInterface
{
    public function createUser(array $data);
    public function findByEmail(string $email);
}
