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
class ContactPersonController
{
    public function __construct(private readonly EntityRepository $contactPersonRepository)
    {
    }

    /**
     * @Route("/api/ictech-contact-person/persons", name="api.ictech_contact_person.persons.list", methods={"GET"})
     */
    public function list(Request $request, Context $context): JsonResponse
    {
        $criteria = new Criteria();
        $criteria->addAssociation('group');

        $result = $this->contactPersonRepository->search($criteria, $context);
        return new JsonResponse([
            'total' => $result->getTotal(),
            'data' => $result->getEntities()->jsonSerialize(),
        ]);
    }

    /**
     * @Route("/api/ictech-contact-person/persons", name="api.ictech_contact_person.persons.create", methods={"POST"})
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
            'groupId' => isset($payload['groupId']) && is_string($payload['groupId']) ? $payload['groupId'] : null,
            'street' => isset($payload['street']) && is_string($payload['street']) ? trim($payload['street']) : null,
            'postalCode' => isset($payload['postalCode']) && is_string($payload['postalCode']) ? trim($payload['postalCode']) : null,
            'country' => isset($payload['country']) && is_string($payload['country']) ? trim($payload['country']) : null,
            'state' => isset($payload['state']) && is_string($payload['state']) ? trim($payload['state']) : null,
            'city' => isset($payload['city']) && is_string($payload['city']) ? trim($payload['city']) : null,
            'email' => isset($payload['email']) && is_string($payload['email']) ? trim($payload['email']) : null,
            'phone' => isset($payload['phone']) && is_string($payload['phone']) ? trim($payload['phone']) : null,
            'fax' => isset($payload['fax']) && is_string($payload['fax']) ? trim($payload['fax']) : null,
            'skype' => isset($payload['skype']) && is_string($payload['skype']) ? trim($payload['skype']) : null,
            'mediaId' => isset($payload['mediaId']) && is_string($payload['mediaId']) ? trim($payload['mediaId']) : null,
        ];

        $this->contactPersonRepository->create([$data], $context);
        return new JsonResponse(['ok' => true], 201);
    }

    /**
     * @Route("/api/ictech-contact-person/persons/{id}", name="api.ictech_contact_person.persons.update", methods={"PATCH"})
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
        if (array_key_exists('groupId', $payload)) {
            $data['groupId'] = is_string($payload['groupId']) ? $payload['groupId'] : null;
        }

        foreach (['street','postalCode','country','state','city','email','phone','fax','skype','mediaId'] as $field) {
            if (array_key_exists($field, $payload)) {
                $data[$field] = is_string($payload[$field]) ? trim($payload[$field]) : null;
            }
        }

        $this->contactPersonRepository->update([$data], $context);
        return new JsonResponse(['ok' => true]);
    }

    /**
     * @Route("/api/ictech-contact-person/persons/{id}", name="api.ictech_contact_person.persons.delete", methods={"DELETE"})
     */
    public function delete(string $id, Context $context): JsonResponse
    {
        $this->contactPersonRepository->delete([['id' => $id]], $context);
        return new JsonResponse(['ok' => true]);
    }
}
