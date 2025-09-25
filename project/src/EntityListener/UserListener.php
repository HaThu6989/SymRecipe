<?php
namespace App\EntityListener;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserListener
{
    private UserPasswordHasherInterface $hasher1;

    public function __construct(UserPasswordHasherInterface $hasher2)
    {
        $this->hasher1 = $hasher2;
    }

    public function prePersist(User $user)
    {
        $this->encodePassword($user);
    }

    public function preUpdate(User $user)
    {     
        $this->encodePassword($user);
    }

    /**
     * Encode pss based on plain password
     * @param \App\Entity\User $user
     * @return void
     */
    public function encodePassword(User $user)
    {
        if($user->getPlainPassword() === null) {
            return;
        }
        $user->setPassword(
            $this->hasher1->hashPassword($user, $user->getPlainPassword())
        );
        $user->setPlainPassword(null);
    }
}