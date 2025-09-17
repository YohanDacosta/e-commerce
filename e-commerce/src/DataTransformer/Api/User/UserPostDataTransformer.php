<?php

namespace App\DataTransformer\Api\User;

use App\Entity\User;
use App\Dto\UserDto;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use ApiPlatform\Validator\ValidatorInterface;
use Symfony\Component\Uid\Uuid;

class UserPostDataTransformer
{
    public function __construct(
        private ValidatorInterface $validator,
        private UserPasswordHasherInterface $userPasswordHasher
    )
    {}

    public function transform(UserDto $data): User
    {

        $user = new User();
        $user->setFirstname($data->getFirstname());
        $user->setLastname($data->getLastname());
        $user->setEmail($data->getEmail());
        $user->setPassword($this->userPasswordHasher->hashPassword($user, $data->getPassword()));
        $user->setFile($data->getFile());
        $user->setToken(Uuid::v4()->toRfc4122());

        return $user;
    }
}