<?php
namespace App\Command;
use App\Entity\{Prestation, Chantier};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'app:seed-demo', description: 'Ajoute des contenus de démonstration en développement uniquement.')]
class SeedDemoCommand extends Command
{
    public function __construct(private EntityManagerInterface $em, #[Autowire('%kernel.environment%')] private string $environment) { parent::__construct(); }
    protected function execute(InputInterface $input, OutputInterface $output): int {
        if ($this->environment !== 'dev') { $output->writeln('Commande réservée au développement.'); return Command::FAILURE; }
        $prestations = [];
        foreach (['ite'=>'Isolation thermique extérieure', 'ravalement'=>'Ravalement de façade', 'etancheite'=>'Étanchéité'] as $slug=>$titre) {
            $p = $this->em->getRepository(Prestation::class)->findOneBy(['slug'=>$slug]);
            if (!$p) { $p=(new Prestation())->setSlug($slug)->setTitre($titre)->setDescription('Texte de démonstration à remplacer par le contenu validé.')->setPublie(true); $this->em->persist($p); }
            $prestations[$slug] = $p;
        }
        foreach ([
            ['maison-montpellier-2026','Maison individuelle','Montpellier',2026,'ite'],
            ['maison-sommieres-2026','Maison individuelle','Sommières',2026,'ravalement'],
            ['garages-montpellier-2026','Garages','Montpellier',2026,'ravalement'],
            ['terrasse-montpellier-2026','Toiture-terrasse','Montpellier',2026,'etancheite'],
            ['immeuble-montpellier-2025','Immeuble collectif','Montpellier',2025,'ite'],
        ] as [$slug,$titre,$ville,$annee,$prestation]) {
            if ($this->em->getRepository(Chantier::class)->findOneBy(['slug'=>$slug])) continue;
            $c=(new Chantier())->setSlug($slug)->setTitre($titre)->setVille($ville)->setAnnee($annee)->setAvantCreation($annee===2025)->setPublie(true)->setDescription('Démonstration pour intégration. Détails et prestations associées à confirmer avec le book.')->addPrestation($prestations[$prestation]);
            $this->em->persist($c);
        }
        $this->em->flush();
        $output->writeln('Démonstration prête. Les données existantes sont conservées. Aucun compte administrateur créé.');
        return Command::SUCCESS;
    }
}
