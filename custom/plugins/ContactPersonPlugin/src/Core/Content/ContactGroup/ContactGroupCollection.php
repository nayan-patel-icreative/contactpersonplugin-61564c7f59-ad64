<?php declare(strict_types=1);

namespace ICTECHContactPerson\Core\Content\ContactGroup;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

class ContactGroupCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return ContactGroupEntity::class;
    }
}
