<?php declare(strict_types=1);

namespace ICTECHContactPerson\Core\Content\ContactPerson;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class ContactPersonEntity extends Entity
{
    use EntityIdTrait;

    protected ?string $groupId = null;
    protected string $name;
    protected ?string $street = null;
    protected ?string $postalCode = null;
    protected ?string $country = null;
    protected ?string $state = null;
    protected ?string $city = null;
    protected ?string $email = null;
    protected ?string $phone = null;
    protected ?string $fax = null;
    protected ?string $skype = null;
    protected ?string $mediaId = null;

    public function getGroupId(): ?string { return $this->groupId; }
    public function setGroupId(?string $groupId): void { $this->groupId = $groupId; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }
    public function getStreet(): ?string { return $this->street; }
    public function setStreet(?string $street): void { $this->street = $street; }
    public function getPostalCode(): ?string { return $this->postalCode; }
    public function setPostalCode(?string $postalCode): void { $this->postalCode = $postalCode; }
    public function getCountry(): ?string { return $this->country; }
    public function setCountry(?string $country): void { $this->country = $country; }
    public function getState(): ?string { return $this->state; }
    public function setState(?string $state): void { $this->state = $state; }
    public function getCity(): ?string { return $this->city; }
    public function setCity(?string $city): void { $this->city = $city; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $phone): void { $this->phone = $phone; }
    public function getFax(): ?string { return $this->fax; }
    public function setFax(?string $fax): void { $this->fax = $fax; }
    public function getSkype(): ?string { return $this->skype; }
    public function setSkype(?string $skype): void { $this->skype = $skype; }
    public function getMediaId(): ?string { return $this->mediaId; }
    public function setMediaId(?string $mediaId): void { $this->mediaId = $mediaId; }
}
