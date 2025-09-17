<?php

namespace App\Controller;

use App\Service\ApiKeyValidator;
use App\Service\DeviceRegistry;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use OpenApi\Attributes as OA;

class ApiAuthController extends AbstractController
{
    public function __construct(
        private readonly ApiKeyValidator $apiKeyValidator,
        private readonly DeviceRegistry $deviceRegistry,
        private readonly JWTTokenManagerInterface $JWTManager,
        private readonly ValidatorInterface $validator,
        private readonly RateLimiterFactory $authLimiter
    ) {}

    #[Route('/api/auth/token', name: 'api_auth_token', methods: ['POST'])]
    #[OA\Post(
        path: '/api/auth/token',
        summary: 'Get JWT token for API access',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['device_id'],
                properties: [
                    new OA\Property(property: 'device_id', type: 'string'),
                    new OA\Property(property: 'device_name', type: 'string'),
                ]
            )
        ),
        tags: ['Authentication'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Returns JWT token',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'token', type: 'string'),
                        new OA\Property(property: 'expires_in', type: 'integer')
                    ]
                )
            )
        ]
    )]
    public function getToken(Request $request): JsonResponse
    {
        // Rate limiting
        $limiter = $this->authLimiter->create($request->getClientIp());
        if (!$limiter->consume(1)->isAccepted()) {
            return new JsonResponse(
                ['message' => 'Too many authentication attempts. Please try again later.'],
                Response::HTTP_TOO_MANY_REQUESTS
            );
        }

        // Validate API key
        $apiKey = $request->headers->get('X-API-Key');
        try {
            $this->apiKeyValidator->validate($apiKey);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_UNAUTHORIZED);
        }

        // Validate request body
        $content = json_decode($request->getContent(), true);
        $constraints = new Assert\Collection([
            'device_id' => [new Assert\NotBlank(), new Assert\Uuid()],
            'device_name' => [new Assert\Optional([new Assert\Length(['min' => 1, 'max' => 255])])],
        ]);

        $violations = $this->validator->validate($content, $constraints);
        if (count($violations) > 0) {
            return new JsonResponse(['message' => 'Invalid request data'], Response::HTTP_BAD_REQUEST);
        }

        // Check if device is blocked
        if ($this->deviceRegistry->isDeviceBlocked($content['device_id'])) {
            return new JsonResponse(['message' => 'Device is blocked'], Response::HTTP_FORBIDDEN);
        }

        // Register device
        $this->deviceRegistry->registerDevice($content['device_id'], [
            'name' => $content['device_name'] ?? null,
            'api_version' => $request->headers->get('X-API-Version'),
        ]);

        // Generate JWT token
        $token = $this->JWTManager->create([
            'device_id' => $content['device_id'],
            'roles' => ['ROLE_APP'],
            'iat' => time(),
            'exp' => time() + 3600 // 1 hour
        ]);

        return new JsonResponse([
            'token' => $token,
            'expires_in' => 3600
        ]);
    }

    #[Route('/api/auth/refresh', name: 'api_auth_refresh', methods: ['POST'])]
    #[OA\Post(
        path: '/api/auth/refresh',
        summary: 'Refresh JWT token',
        security: [['Bearer' => []]],
        tags: ['Authentication'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Returns new JWT token',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'token', type: 'string'),
                        new OA\Property(property: 'expires_in', type: 'integer')
                    ]
                )
            )
        ]
    )]
    public function refreshToken(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['message' => 'Invalid token'], Response::HTTP_UNAUTHORIZED);
        }

        $token = $this->JWTManager->create($user);

        return new JsonResponse([
            'token' => $token,
            'expires_in' => 3600
        ]);
    }
}
