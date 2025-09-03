<?php
declare(strict_types=1);

namespace App\UserInterface\API;

use App\Modules\Invoice\Application\CustomerBalanceQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class CustomerController extends AbstractController
{
    public function __construct(
        private readonly CustomerBalanceQuery $balanceQuery,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('/api/customers/balances', methods: ['GET'])]
    public function get(Request $request): JsonResponse
    {
        $result = $this->balanceQuery->get($request->query->all('customerIds'));

        return new JsonResponse(
            data: $this->serializer->serialize($result, 'json'),
            json: true
        );
    }
}
