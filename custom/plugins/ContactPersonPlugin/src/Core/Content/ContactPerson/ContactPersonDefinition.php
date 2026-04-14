<?php declare(strict_types=1);

namespace ICTECHContactPerson\Core\Content\ContactPerson;

use ICTECHContactPerson\Core\Content\ContactGroup\ContactGroupDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Collection\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\CreatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\UpdatedAtField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\ApiAware;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;

class ContactPersonDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'ictech_contact_person';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return ContactPersonEntity::class;
    }

    public function getCollectionClass(): string
    {
        return ContactPersonCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required(), new ApiAware()),
            (new FkField('group_id', 'groupId', ContactGroupDefinition::class))->addFlags(new ApiAware()),
            (new ManyToOneAssociationField('group', 'group_id', ContactGroupDefinition::class, 'id', false))->addFlags(new ApiAware()),
            (new StringField('name', 'name'))->addFlags(new Required(), new ApiAware()),
            (new StringField('street', 'street'))->addFlags(new ApiAware()),
            (new StringField('postal_code', 'postalCode'))->addFlags(new ApiAware()),
            (new StringField('country', 'country'))->addFlags(new ApiAware()),
            (new StringField('state', 'state'))->addFlags(new ApiAware()),
            (new StringField('city', 'city'))->addFlags(new ApiAware()),
            (new StringField('email', 'email'))->addFlags(new ApiAware()),
            (new StringField('phone', 'phone'))->addFlags(new ApiAware()),
            (new StringField('fax', 'fax'))->addFlags(new ApiAware()),
            (new StringField('skype', 'skype'))->addFlags(new ApiAware()),
            (new StringField('media_id', 'mediaId'))->addFlags(new ApiAware()),
            new CreatedAtField(),
            new UpdatedAtField(),
        ]);
    }
}
