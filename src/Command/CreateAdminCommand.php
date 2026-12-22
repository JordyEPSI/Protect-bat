<?php
namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(name: 'app:create-admin', description: 'Crée un compte administrateur.')]
final class CreateAdminCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private ValidatorInterface $validator,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, "E-mail de l'administrateur");
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = mb_strtolower(trim((string) $input->getArgument('email')));

        if (count($this->validator->validate($email, new Assert\Email())) > 0) {
            $io->error('E-mail invalide.');
            return Command::FAILURE;
        }
        if ($this->em->getRepository(User::class)->findOneBy(['email' => $email])) {
            $io->error('Un compte existe déjà avec cet e-mail.');
            return Command::FAILURE;
        }

        $password = $io->askHidden('Mot de passe (12 caractères minimum)', function (?string $value): string {
            if ($value === null || mb_strlen($value) < 12) {
                throw new \RuntimeException('12 caractères minimum.');
            }
            return $value;
        });

        $user = (new User())->setEmail($email)->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, $password));
        $this->em->persist($user);
        $this->em->flush();

        $io->success("Administrateur $email créé.");
        return Command::SUCCESS;
    }
}