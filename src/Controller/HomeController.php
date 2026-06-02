<?php

namespace App\Controller;

use App\Service\Database;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET', 'POST'])]
    public function index(Request $request, Database $database): Response
    {
        $values = [
            'first_name' => '',
            'last_name' => '',
            'birth_date' => '',
        ];
        $errors = [];
        $message = null;

        if ($request->isMethod('POST')) {
            $values = [
                'first_name' => trim((string) $request->request->get('first_name', '')),
                'last_name' => trim((string) $request->request->get('last_name', '')),
                'birth_date' => trim((string) $request->request->get('birth_date', '')),
            ];

            $birthDate = $this->parseBirthDate($values['birth_date']);
            $today = new DateTimeImmutable('today');

            if ($values['first_name'] === '') {
                $errors['first_name'] = 'Le prenom est obligatoire.';
            }

            if ($values['last_name'] === '') {
                $errors['last_name'] = 'Le nom est obligatoire.';
            }

            if ($birthDate === null) {
                $errors['birth_date'] = 'La date de naissance est invalide.';
            } elseif ($birthDate > $today) {
                $errors['birth_date'] = 'La date de naissance ne peut pas etre dans le futur.';
            }

            if ($errors === [] && $birthDate !== null) {
                $age = $birthDate->diff($today)->y;
                $message = sprintf('Bonjour, %s, vous avez %d ans.', $values['first_name'], $age);

                $database->savePerson(
                    $values['first_name'],
                    $values['last_name'],
                    $birthDate->format('Y-m-d'),
                    $age
                );
            }
        }

        return $this->render('home/index.html.twig', [
            'values' => $values,
            'errors' => $errors,
            'message' => $message,
        ]);
    }

    #[Route('/liste', name: 'people_list', methods: ['GET'])]
    public function list(Database $database): Response
    {
        return $this->render('home/list.html.twig', [
            'people' => $database->findPeople(),
        ]);
    }

    #[Route('/personnes/{id}/supprimer', name: 'person_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Database $database): Response
    {
        $database->deletePerson($id);

        return $this->redirectToRoute('people_list');
    }

    private function parseBirthDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        if (!$date || $date->format('Y-m-d') !== $value) {
            return null;
        }

        return $date;
    }
}
