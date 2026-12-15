<?php

declare(strict_types=1);

namespace Smile\Offer\Model;

use Magento\Framework\Api\SearchResults;
use Smile\Offer\Api\Data\OfferSearchResultsInterface;

/**
 * Search results typed for offers.
 *
 * The parent class has no native return types, while OfferSearchResultsInterface declares them:
 * getItems() and setItems() are overridden only to add these types.
 */
class OfferSearchResults extends SearchResults implements OfferSearchResultsInterface
{
    /**
     * @inheritdoc
     */
    public function getItems(): array
    {
        return parent::getItems();
    }

    /**
     * @inheritdoc
     */
    public function setItems(array $items): self
    {
        return parent::setItems($items);
    }
}
