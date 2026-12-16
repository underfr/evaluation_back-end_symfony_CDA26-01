<?php

namespace App\Security\Voter;

use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class ArticleVoter extends Voter
{

    public const MANAGE = 'ARTICLE_MANAGE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute == self::MANAGE
            && $subject instanceof \App\Entity\Article;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof UserInterface) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        if ($attribute == self::MANAGE) {
            if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
                return true;
            }
            if ($subject->getAuthor() === $user) {
                return true;
            }
        }

        return false;
    }
}
