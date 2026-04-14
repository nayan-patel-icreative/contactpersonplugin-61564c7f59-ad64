<?php declare(strict_types=1);

namespace ICTECHContactPerson\Storefront\Subscriber;

use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Struct\ArrayStruct;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Page\Product\ProductPageLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ContactPersonSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly SystemConfigService $systemConfig,
        private readonly EntityRepository $contactPersonRepository
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ProductPageLoadedEvent::class => 'onProductPageLoaded',
        ];
    }

    public function onProductPageLoaded(ProductPageLoadedEvent $event): void
    {
        $salesChannelId = $event->getSalesChannelContext()->getSalesChannelId();

        $enabled = (bool) $this->systemConfig->get('ContactPersonPlugin.config.enabled', $salesChannelId);
        if (!$enabled) {
            return;
        }

        $displayMode = (string) ($this->systemConfig->get('ContactPersonPlugin.config.displayMode', $salesChannelId) ?? 'product');
        if ($displayMode !== 'product') {
            return;
        }

        $criteria = new Criteria();
        $criteria->addAssociation('group');

        $persons = $this->contactPersonRepository->search($criteria, $event->getContext())->getEntities()->getElements();

        $config = [
            'layout' => (string) ($this->systemConfig->get('ContactPersonPlugin.config.layout', $salesChannelId) ?? 'cards'),
            'showAddressBlock' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showAddressBlock', $salesChannelId),
            'showContactBlock' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showContactBlock', $salesChannelId),
            'showGroupName' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showGroupName', $salesChannelId),
            'showName' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showName', $salesChannelId),
            'showStreet' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showStreet', $salesChannelId),
            'showPostalCode' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showPostalCode', $salesChannelId),
            'showCountry' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showCountry', $salesChannelId),
            'showState' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showState', $salesChannelId),
            'showCity' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showCity', $salesChannelId),
            'showEmail' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showEmail', $salesChannelId),
            'showPhone' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showPhone', $salesChannelId),
            'showFax' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showFax', $salesChannelId),
            'showSkype' => (bool) $this->systemConfig->get('ContactPersonPlugin.config.showSkype', $salesChannelId),
        ];

        $event->getPage()->addExtension('ictechContactPersons', new ArrayStruct([
            'persons' => $persons,
            'config' => $config,
        ]));
    }
}
