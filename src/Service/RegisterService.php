<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RegisterService
{

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        private readonly ValidatorInterface $validator,
        private readonly UserPasswordHasherInterface $passwordHasher,
    )
    {}

    public function hash(User $user, string $password): string
    {
        return $this->passwordHasher->hashPassword($user, $password);
    }

    public function create(User $user, string $password): array
    {

        $user->setPassword($this->hash($user, $password));

        if ($this->userRepository->findOneBy(["email" => $user->getEmail()])) {
            return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
        }

        $errors = $this->validator->validate($user);

        if(count($errors) > 0) {
            return ["type"=>"warning", "message" =>$errors[0]->getMessage()];
        }

        try {
            $this->em->persist($user);
            $this->em->flush();
        } catch (ORMException $or) {
            return ["type" => "danger", "message" => "Enregistrement impossible"];
        }

        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été ajouté"];
    }

}
