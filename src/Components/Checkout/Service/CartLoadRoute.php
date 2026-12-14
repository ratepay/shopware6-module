<?php declare(strict_types=1);

namespace Ratepay\RpayPayments\Components\Checkout\Service;

use Shopware\Core\Checkout\Cart\SalesChannel\AbstractCartLoadRoute;
use Shopware\Core\Checkout\Cart\SalesChannel\CartResponse;
use Shopware\Core\Framework\Deprecation\BCChange\NewOptionalParameter;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\HttpFoundation\Request;

class CartLoadRoute extends AbstractCartLoadRoute
{
    public function __construct(
        private readonly AbstractCartLoadRoute $innerService,
        private readonly SecciService $secciService
    ) {
    }

    public function getDecorated(): AbstractCartLoadRoute
    {
        return $this->innerService;
    }

    public function load(Request $request, SalesChannelContext $context): CartResponse
    {
        $result = $this->innerService->load($request, $context);
        $this->secciService->handleAutomaticSecciDelivery($result->getCart(), $context);
        return $result;
    }

}