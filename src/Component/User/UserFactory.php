<?php

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

readonly class UserFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function create(string $fullName, string $surname, int $age, string $password, string $username): User
    {
        $user = new User();

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user
            ->setFullName($fullName)
            ->setSurname($surname)
            ->setAge($age)
            ->setPassword($hashedPassword)
            ->setUsername($username);

        return $user;
    }
}
