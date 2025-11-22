<?php

namespace App\Controller;

use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{
    public function __construct(
        private readonly UserFactory $userFactory,
        private readonly UserManager $userManager,
    )
    {
    }

    public function __invoke(User $data): User
    {
        $user = $this->userFactory->create(
            $data->getFullname(),
            $data->getSurname(),
            $data->getAge(),
            $data->getPassword(),
            $data->getUsername()
        );

        $this->userManager->save($user);

        return $user;
    }
}
