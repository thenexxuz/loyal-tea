<?php
namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/users')]
class UserApiController extends AbstractController
{
    #[Route('/{id}/loyalty-points', name: 'api_user_get_loyalty_points', methods: ['GET'])]
    public function getLoyaltyPoints(string $id, EntityManagerInterface $entityManager, SerializerInterface $serializer): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $user = $entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $data = [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'username' => $user->getUsername(),
            'loyaltyPoints' => $user->getLoyaltyPoints(),
        ];

        $json = $serializer->serialize($data, 'json', ['groups' => 'user:read']);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/{id}/loyalty-points', name: 'api_user_update_loyalty_points', methods: ['PUT'])]
    public function updateLoyaltyPoints(string $id, Request $request, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $user = $entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $data = $request->get('loyaltyPoints');

        if (is_null($data) || !is_int(intval($data)) || intval($data) < 0) {
            return $this->json(['error' => 'Invalid or missing loyaltyPoints'], 400);
        }

        $user->setLoyaltyPoints(intval($data));
        $errors = $validator->validate($user, null, ['Default']);

        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json(['message' => 'Loyalty points updated', 'loyaltyPoints' => $user->getLoyaltyPoints()], 200);
    }
}
