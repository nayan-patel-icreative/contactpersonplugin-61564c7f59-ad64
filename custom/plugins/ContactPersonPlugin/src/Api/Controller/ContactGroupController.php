<?php declare(strict_types=1);

namespace ICTECHContactPerson\Api\Controller;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Routing\Annotation\RouteScope;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @RouteScope(scopes={"api"})
 */
class ContactGroupController
{
    public function __construct(private readonly EntityRepository $contactGroupRepository)
    {
    }

    /**
     * @Route("/api/ictech-contact-person/groups", name="api.ictech_contact_person.groups.list", methods={"GET"})
     */
    public function list(Request $request, Context $context): JsonResponse
    {
        $criteria = new Criteria();
        $criteria->addAssociation('persons');

        $result = $this->contactGroupRepository->search($criteria, $context);
        return new JsonResponse([
            'total' => $result->getTotal(),
            'data' => $result->getEntities()->jsonSerialize(),
        ]);
    }

    /**
     * @Route("/api/ictech-contact-person/groups", name="api.ictech_contact_person.groups.create", methods={"POST"})
     */
    public function create(Request $request, Context $context): JsonResponse
    {
        $payload = json_decode((string) $request->getContent(), true);
        if (!is_array($payload)) {
            return new JsonResponse(['error' => 'Invalid JSON body.'], 400);
        }

        if (!isset($payload['name']) || !is_string($payload['name']) || trim($payload['name']) === '') {
            return new JsonResponse(['error' => 'Field "name" is required.'], 400);
        }

        $data = [
            'name' => trim($payload['name']),
            'technicalName' => isset($payload['technicalName']) && is_string($payload['technicalName']) ? trim($payload['technicalName']) : null,
        ];
        $this->contactGroupRepository->create([$data], $context);

        return new JsonResponse(['ok' => true], 201);
    }

    /**
     * @Route("/api/ictech-contact-person/groups/{id}", name="api.ictech_contact_person.groups.update", methods={"PATCH"})
     */
    public function update(string $id, Request $request, Context $context): JsonResponse
    {
        $payload = json_decode((string) $request->getContent(), true);
        if (!is_array($payload)) {
            return new JsonResponse(['error' => 'Invalid JSON body.'], 400);
        }

        $data = ['id' => $id];
        if (isset($payload['name'])) {
            if (!is_string($payload['name']) || trim($payload['name']) === '') {
                return new JsonResponse(['error' => 'Field "name" must be a non-empty string.'], 400);
            }
            $data['name'] = trim($payload['name']);
        }
        if (array_key_exists('technicalName', $payload)) {
            $data['technicalName'] = is_string($payload['technicalName']) ? trim($payload['technicalName']) : null;
        }

        $this->contactGroupRepository->update([$data], $context);
        return new JsonResponse(['ok' => true]);
    }

    /**
     * @Route("/api/ictech-contact-person/groups/{id}", name="api.ictech_contact_person.groups.delete", methods={"DELETE"})
     */
    public function delete(string $id, Context $context): JsonResponse
    {
        $this->contactGroupRepository->delete([['id' => $id]], $context);
        return new JsonResponse(['ok' => true]);
    }
}
