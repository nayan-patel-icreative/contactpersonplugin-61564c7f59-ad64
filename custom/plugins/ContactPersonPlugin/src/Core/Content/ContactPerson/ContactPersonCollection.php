<?php declare(strict_types=1);

namespace ICTECHContactPerson\Core\Content\ContactPerson;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

class ContactPersonCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return ContactPersonEntity::class;
    }
}
