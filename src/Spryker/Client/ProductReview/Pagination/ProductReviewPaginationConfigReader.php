<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductReview\Pagination;

use Generated\Shared\Transfer\PaginationConfigTransfer;

class ProductReviewPaginationConfigReader implements ProductReviewPaginationConfigReaderInterface
{
    protected const int MIN_PAGE = 1;

    public function __construct(protected PaginationConfigTransfer $paginationConfigTransfer)
    {
    }

    public function getPaginationConfig(): PaginationConfigTransfer
    {
        return $this->paginationConfigTransfer;
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function getCurrentPage(array $requestParameters): int
    {
        $parameterName = $this->paginationConfigTransfer->getParameterNameOrFail();

        if (!isset($requestParameters[$parameterName])) {
            return static::MIN_PAGE;
        }

        return max((int)$requestParameters[$parameterName], static::MIN_PAGE);
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function getCurrentItemsPerPage(array $requestParameters): int
    {
        $itemsPerPageParameterName = $this->paginationConfigTransfer->getItemsPerPageParameterName();

        if (!$this->isValidItemsPerPage($itemsPerPageParameterName, $requestParameters)) {
            return $this->paginationConfigTransfer->getDefaultItemsPerPageOrFail();
        }

        return (int)$requestParameters[$itemsPerPageParameterName];
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    protected function isValidItemsPerPage(?string $itemsPerPageParameterName, array $requestParameters): bool
    {
        return !empty($requestParameters[$itemsPerPageParameterName])
            && in_array((int)$requestParameters[$itemsPerPageParameterName], (array)$this->paginationConfigTransfer->getValidItemsPerPageOptions());
    }
}
