<?php

namespace App\Validator;

use App\Entity\Spielplatz;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueSpielplatzNameValidator extends ConstraintValidator
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {}

    public function validate($value, Constraint $constraint): void
    {
        if (null === $value || '' === $value) {
            return;
        }

        $existingSpielplatz = $this->entityManager
            ->getRepository(Spielplatz::class)
            ->findOneBy(['name' => $value]);

        if ($existingSpielplatz) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation();
        }
    }
}
